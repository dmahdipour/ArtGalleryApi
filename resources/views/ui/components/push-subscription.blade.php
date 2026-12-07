@if (config('webpush.vapid.public_key'))
    <div
        id="push-subscription-box"
        data-public-key="{{ config('webpush.vapid.public_key') }}"
        data-subscribe-url="{{ route('push.subscribe') }}"
        data-unsubscribe-url="{{ route('push.unsubscribe') }}"
        data-csrf="{{ csrf_token() }}"
        class="fixed bottom-20 left-4 z-40 flex flex-col items-start gap-2"
    >
        <button
            type="button"
            id="push-subscribe-button"
            class="hidden rounded-xl bg-[#17352a] px-4 py-3 text-sm text-white shadow-lg transition hover:bg-[#244b3b]"
        >
            <span>🔔</span>
            فعال‌سازی اعلان‌ها
        </button>

        <button
            type="button"
            id="push-unsubscribe-button"
            class="hidden rounded-xl border border-[#8d7650] bg-[#f7f5ef] px-4 py-3 text-sm text-[#17352a] shadow-lg transition hover:bg-[#e9e3d5]"
        >
            <span>🔕</span>
            غیرفعال‌سازی اعلان‌ها
        </button>

        <div
            id="push-subscription-status"
            role="status"
            aria-live="polite"
            class="hidden max-w-xs rounded-lg bg-white px-3 py-2 text-xs text-[#17352a] shadow-md"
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
                unsubscribeButton.classList.add('hidden');
            }

            function showUnsubscribeButton() {
                subscribeButton.classList.add('hidden');
                unsubscribeButton.classList.remove('hidden');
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

            async function sendRequest(url, method, data) {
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
                if (!registration) {
                    if (!window.samfonyServiceWorkerRegistration) {
                        throw new Error('ثبت Service Worker انجام نشده است.');
                    }

                    registration = await window.samfonyServiceWorkerRegistration;
                    registration = await navigator.serviceWorker.ready;
                }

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

                if (!window.isSecureContext) {
                    showStatus(
                        'برای فعال‌سازی اعلان‌ها باید سایت با HTTPS باز شود.'
                    );

                    return;
                }

                try {
                    if (!window.samfonyServiceWorkerRegistration) {
                        throw new Error('ثبت Service Worker انجام نشده است.');
                    }

                    registration = await window.samfonyServiceWorkerRegistration;
                    registration = await navigator.serviceWorker.ready;

                    const subscription =
                        await registration.pushManager.getSubscription();

                    if (subscription) {
                        await saveSubscription(subscription);
                        showUnsubscribeButton();
                    } else {
                        showSubscribeButton();
                    }

                    if (Notification.permission === 'denied') {
                        subscribeButton.disabled = true;

                        showStatus(
                            'اجازه اعلان‌ها در تنظیمات مرورگر مسدود شده است.'
                        );
                    }
                } catch (error) {
                    console.error(
                        'Push initialization error:',
                        error
                    );

                    showStatus(
                        'امکان بررسی وضعیت اعلان‌ها وجود ندارد.'
                    );
                }
            }

            subscribeButton.addEventListener('click', async () => {
                subscribeButton.disabled = true;
                showStatus('در حال بررسی مجوز اعلان‌ها...');

                try {
                    if (Notification.permission === 'denied') {
                        throw new Error(
                            'اجازه اعلان‌ها در تنظیمات Chrome مسدود شده است.'
                        );
                    }

                    showStatus('در حال دریافت مجوز نمایش اعلان‌ها...');

                    const permission = await Notification.requestPermission();

                    if (permission !== 'granted') {
                        throw new Error(
                            'اجازه نمایش اعلان‌ها داده نشد. وضعیت: ' + permission
                        );
                    }

                    showStatus('در حال اتصال به سرویس اعلان‌ها...');

                    if (!window.samfonyServiceWorkerRegistration) {
                        throw new Error('ثبت Service Worker انجام نشده است.');
                    }

                    registration = await window.samfonyServiceWorkerRegistration;
                    registration = await navigator.serviceWorker.ready;

                    let subscription =
                        await registration.pushManager.getSubscription();

                    if (!subscription) {
                        showStatus('در حال ثبت اشتراک دستگاه...');

                        subscription =
                            await registration.pushManager.subscribe({
                                userVisibleOnly: true,
                                applicationServerKey:
                                    urlBase64ToUint8Array(publicKey),
                            });
                    }

                    showStatus('در حال ذخیره اشتراک در سرور...');

                    await saveSubscription(subscription);

                    showUnsubscribeButton();

                    showStatus('اعلان‌های سمفونی رنگ با موفقیت فعال شدند.');

                } catch (error) {
                    console.error('Push subscription error:', error);

                    showStatus(
                        'خطا در فعال‌سازی: ' +
                        (error.message || 'خطای نامشخص')
                    );

                } finally {
                    subscribeButton.disabled = false;
                }
            });

            unsubscribeButton.addEventListener('click', async () => {
                unsubscribeButton.disabled = true;
                hideStatus();

                try {
                    const subscription =
                        await getCurrentSubscription();

                    if (!subscription) {
                        showSubscribeButton();
                        return;
                    }

                    await sendRequest(
                        unsubscribeUrl,
                        'DELETE',
                        {
                            endpoint: subscription.endpoint,
                        }
                    );

                    await subscription.unsubscribe();

                    showSubscribeButton();

                    showStatus(
                        'اعلان‌های سمفونی رنگ غیرفعال شدند.'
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

            showSubscribeButton();
            initialize();
        })();
    </script>
@endif
