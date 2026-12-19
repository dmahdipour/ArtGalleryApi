@if (config('webpush.vapid.public_key'))
    <div
        id="push-subscription-box"
        data-public-key="{{ config('webpush.vapid.public_key') }}"
        data-subscribe-url="{{ route('push.subscribe') }}"
        data-unsubscribe-url="{{ route('push.unsubscribe') }}"
        data-csrf="{{ csrf_token() }}"
        class="fixed bottom-20 left-4 z-40 flex max-w-[calc(100vw-2rem)] flex-col items-start gap-2"
        dir="rtl"
    >
        {{-- فعال‌سازی اعلان‌ها --}}
        <button
            type="button"
            id="push-subscribe-button"
            class="hidden items-center gap-2 rounded-xl bg-[#17352a] px-4 py-3 text-sm font-medium text-white shadow-lg transition hover:bg-[#244b3b] disabled:cursor-not-allowed disabled:opacity-60"
        >
            <span>🔔</span>
            <span>فعال‌سازی اعلان‌ها</span>
        </button>

        {{-- غیرفعال‌سازی اعلان‌ها --}}
        <button
            type="button"
            id="push-unsubscribe-button"
            class="hidden items-center gap-2 rounded-xl border border-[#8d7650] bg-[#f7f5ef] px-2 py-2 shadow-lg transition hover:bg-[#e9e3d5]"
        >
            <span>🔕</span>
        </button>

        {{-- پیام وضعیت اعلان‌ها --}}
        <div
            id="push-subscription-status"
            role="status"
            aria-live="polite"
            class="hidden max-w-xs rounded-xl border border-[#e3dfd5] bg-white px-4 py-3 text-xs leading-6 text-[#17352a] shadow-lg"
        ></div>
    </div>

    <script>
        (() => {
            const box = document.getElementById('push-subscription-box');
            if (!box) {
                return;
            }
            const subscribeButton = document.getElementById(
                'push-subscribe-button'
            );
            const unsubscribeButton = document.getElementById(
                'push-unsubscribe-button'
            );
            const statusBox = document.getElementById(
                'push-subscription-status'
            );
            const publicKey = box.dataset.publicKey;
            const subscribeUrl = box.dataset.subscribeUrl;
            const unsubscribeUrl = box.dataset.unsubscribeUrl;
            const csrfToken = box.dataset.csrf;

            let registration = null;

            function showStatus(message) {
                statusBox.textContent = message;
                statusBox.classList.remove('hidden');
            }
            function hideStatus() {
                statusBox.classList.add('hidden');
                statusBox.textContent = '';
            }
            function showSubscribeButton() {
                subscribeButton.classList.remove('hidden');
                subscribeButton.classList.add('flex');

                unsubscribeButton.classList.add('hidden');
                unsubscribeButton.classList.remove('flex');
            }
            function showUnsubscribeButton() {
                subscribeButton.classList.add('hidden');
                subscribeButton.classList.remove('flex');

                unsubscribeButton.classList.remove('hidden');
                unsubscribeButton.classList.add('flex');
            }
            function urlBase64ToUint8Array(base64String) {
                const padding = '='.repeat(
                    (4 - base64String.length % 4) % 4
                );
                const base64 = (
                    base64String + padding
                )
                    .replace(/-/g, '+')
                    .replace(/_/g, '/');
                const rawData = window.atob(base64);
                const outputArray = new Uint8Array(rawData.length);
                for (let i = 0; i < rawData.length; ++i) {
                    outputArray[i] = rawData.charCodeAt(i);
                }
                return outputArray;
            }

            async function sendRequest(url, method, data = {}) {
                const response = await fetch(url, {
                    method: method,
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                    },
                    credentials: 'same-origin',
                    body: JSON.stringify(data),
                });
                const result = await response.json().catch(() => ({}));
                if (!response.ok) {
                    throw new Error(
                        result.message || 'خطا در ارتباط با سرور'
                    );
                }
                return result;
            }

            async function getCurrentSubscription() {
                registration = await navigator.serviceWorker.ready;

                return registration.pushManager.getSubscription();
            }

            async function saveSubscription(subscription) {
                const data = subscription.toJSON();
                data.content_encoding = 'aes128gcm';
                await sendRequest(
                    subscribeUrl,
                    'POST',
                    data
                );
            }

            async function initialize() {
                // بررسی پشتیبانی مرورگر
                if (
                    !('serviceWorker' in navigator) ||
                    !('PushManager' in window) ||
                    !('Notification' in window)
                ) {
                    showStatus(
                        'مرورگر شما از اعلان‌های Push پشتیبانی نمی‌کند.'
                    );

                    return;
                }

                // بررسی HTTPS
                if (!window.isSecureContext) {
                    showStatus(
                        'برای دریافت اعلان‌ها باید سایت با اتصال امن HTTPS باز شود.'
                    );

                    return;
                }

                try {
                    registration = await navigator.serviceWorker.ready;

                    const subscription =
                        await registration.pushManager.getSubscription();

                    // حالت اول: مجوز اعلان‌ها توسط کاربر مسدود شده است.
                    if (Notification.permission === 'denied') {
                        showSubscribeButton();
                        subscribeButton.disabled = true;
                        showStatus(
                            'اعلان‌های سمفونی رنگ در تنظیمات مرورگر مسدود شده‌اند. برای دریافت اعلان‌ها، ابتدا اجازه نمایش اعلان‌ها را از تنظیمات مرورگر فعال کنید.'
                        );
                        return;
                    }

                    // حالت دوم: اشتراک قبلاً فعال شده است.
                    if (
                        Notification.permission === 'granted' &&
                        subscription
                    ) {
                        await saveSubscription(subscription);
                        showUnsubscribeButton();
                        hideStatus();
                        return;
                    }

                    // حالت سوم: مجوز داده شده ولی اشتراک وجود ندارد.
                    if (Notification.permission === 'granted') {
                        showSubscribeButton();
                        showStatus(
                            'مجوز اعلان‌ها صادر شده، اما اشتراک دستگاه شما کامل نیست. برای دریافت اعلان‌های جدید، روی دکمه فعال‌سازی بزنید.'
                        );
                        return;
                    }

                    // حالت چهارم: کاربر هنوز مجوز اعلان‌ها را نداده است.
                    showSubscribeButton();
                    showStatus(
                        'از آثار جدید، گالری‌ها و اتفاقات تازه سمفونی رنگ باخبر شوید. برای دریافت اعلان‌ها، دکمه فعال‌سازی را انتخاب کنید.'
                    );

                } catch (error) {
                    console.error('Push initialization error:', error);
                    showSubscribeButton();
                    showStatus(
                        'بررسی وضعیت اعلان‌ها با خطا مواجه شد. لطفاً صفحه را دوباره بارگذاری کنید.'
                    );
                }
            }

            // فعال‌سازی اعلان‌ها
            subscribeButton.addEventListener('click', async () => {
                subscribeButton.disabled = true;
                showStatus(
                    'در حال بررسی مجوز اعلان‌ها...'
                );
                try {
                    if (Notification.permission === 'denied') {
                        throw new Error(
                            'اجازه اعلان‌ها در تنظیمات مرورگر مسدود شده است.'
                        );
                    }

                    // درخواست مجوز فقط با کلیک کاربر
                    let permission = Notification.permission;
                    if (permission !== 'granted') {
                        showStatus(
                            'لطفاً اجازه نمایش اعلان‌ها را صادر کنید.'
                        );

                        permission = await Notification.requestPermission();
                    }
                    if (permission !== 'granted') {
                        if (permission === 'denied') {
                            throw new Error(
                                'اجازه نمایش اعلان‌ها داده نشد. برای فعال‌سازی، تنظیمات مرورگر را بررسی کنید.'
                            );
                        }
                        throw new Error(
                            'برای فعال‌سازی اعلان‌ها باید اجازه نمایش آن‌ها را صادر کنید.'
                        );
                    }
                    showStatus(
                        'در حال اتصال به سرویس اعلان‌ها...'
                    );
                    if (!window.samfonyServiceWorkerRegistration) {
                        throw new Error(
                            'ثبت Service Worker انجام نشده است. لطفاً صفحه را دوباره بارگذاری کنید.'
                        );
                    }
                    registration = await window.samfonyServiceWorkerRegistration;
                    registration = await navigator.serviceWorker.ready;
                    let subscription =
                        await registration.pushManager.getSubscription();

                    // اگر اشتراک وجود نداشته باشد، ایجاد می‌شود.
                    if (!subscription) {
                        showStatus(
                            'در حال ثبت اشتراک دستگاه...'
                        );
                        subscription =
                            await registration.pushManager.subscribe({
                                userVisibleOnly: true,

                                applicationServerKey:
                                    urlBase64ToUint8Array(publicKey),
                            });
                    }

                    // ذخیره اشتراک در سرور
                    showStatus(
                        'در حال ذخیره اشتراک در سرور...'
                    );

                    await saveSubscription(subscription);
                    showUnsubscribeButton();
                    showStatus(
                        'اعلان‌های سمفونی رنگ با موفقیت فعال شدند. از این پس از آثار و اتفاقات جدید باخبر خواهید شد.'
                    );

                } catch (error) {
                    console.error(
                        'Push subscription error:',
                        error
                    );
                    showStatus(
                        'خطا در فعال‌سازی: ' +
                        (error.message || 'خطای نامشخص')
                    );
                } finally {
                    subscribeButton.disabled = false;
                }
            });

            // غیرفعال‌سازی اعلان‌ها
            unsubscribeButton.addEventListener('click', async () => {
                unsubscribeButton.disabled = true;
                hideStatus();
                try {
                    const subscription =
                        await getCurrentSubscription();

                    if (!subscription) {
                        showSubscribeButton();

                        showStatus(
                            'اشتراک فعالی برای این دستگاه پیدا نشد.'
                        );

                        return;
                    }

                    // حذف اشتراک از سرور
                    await sendRequest(
                        unsubscribeUrl,
                        'DELETE',
                        {
                            endpoint: subscription.endpoint,
                        }
                    );

                    // لغو اشتراک در مرورگر
                    await subscription.unsubscribe();
                    showSubscribeButton();
                    showStatus(
                        'اعلان‌های سمفونی رنگ در این دستگاه غیرفعال شدند.'
                    );
                } catch (error) {
                    console.error(
                        'Push unsubscribe error:',
                        error
                    );
                    showStatus(
                        error.message || 'لغو اشتراک ناموفق بود.'
                    );
                } finally {
                    unsubscribeButton.disabled = false;
                }
            });
            // بررسی وضعیت در هر بار ورود به صفحه
            initialize();
        })();
    </script>
@endif
