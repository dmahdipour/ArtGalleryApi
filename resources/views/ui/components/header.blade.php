<header class="sticky top-0 z-50 border-b border-[#e3dfd5] bg-[#faf9f5]/95 backdrop-blur-sm">
    @php
        $user = auth()->guard('web')->user();

        $logoSetting = \App\Models\Setting::query()
            ->where('name', 'logo')
            ->first();
        $site_logo = $logoSetting?->file_path ?: 'images/logo.png';

        $titleSetting = \App\Models\Setting::query()
            ->where('name', 'site-title')
            ->first();
        $site_title = $titleSetting?->value ?: 'سمفونی رنگ';
    @endphp
    <div class="mx-auto max-w-[1500px] px-5 sm:px-8">
        <div class="flex h-[90px] items-center justify-between">
            {{-- Logo --}}
            <a
                href="{{ route('home') }}"
                class="shrink-0 flex items-center absolute left-1/2 -translate-x-1/2 lg:static lg:translate-x-0"
            >
                <img src="{{ \Illuminate\Support\Str::startsWith($site_logo, ['http://', 'https://', '/']) ? $site_logo : '/storage/' . $site_logo }}" class="w-16 h-16" alt="لوگوی سمفونی رنگ" />
                <span class="text-lg font-bold tracking-[0.08em] text-[#17352a] mr-1">
                    {{ $site_title }}
                </span>
            </a>

            {{-- Desktop Navigation --}}
            <nav class="hidden items-center gap-10 lg:flex">
                <a
                    href="{{ route('projectIndex') }}"
                    class="relative flex flex-col items-center py-3 text-sm transition
                    {{ request()->routeIs('projectIndex', 'projectInfo', 'projectTag')
                        ? 'text-[#b38c3f] after:absolute after:bottom-0 after:left-1/2 after:h-[2px] after:w-10 after:-translate-x-1/2 after:bg-[#c69b43]'
                        : 'text-[#17352a] hover:text-[#b38c3f]' }}"
                >
                    <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="1.7">
                        <rect x="3" y="3" width="18" height="18" rx="3"/>
                        <circle cx="8.5" cy="8.5" r="1.5"/>
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="m21 15-5-5L5 21"/>
                    </svg>
                    <span>آثار</span>
                </a>
                <a
                    href="{{ route('memberIndex') }}"
                    class="relative flex flex-col items-center py-3 text-sm transition
                    {{ request()->routeIs('memberIndex', 'memberInfo')
                        ? 'text-[#b38c3f] after:absolute after:bottom-0 after:left-1/2 after:h-[2px] after:w-10 after:-translate-x-1/2 after:bg-[#c69b43]'
                        : 'text-[#17352a] hover:text-[#b38c3f]' }}"
                >
                    <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="1.7">
                        <circle cx="9" cy="8" r="4"/>
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M2 21v-2a7 7 0 0 1 14 0v2M16 4.5a4 4 0 0 1 0 7.5M18 14a5 5 0 0 1 4 5v2"/>
                    </svg>
                    <span>هنرمندان</span>
                </a>
                <a
                    href="{{ route('galleryIndex') }}"
                    class="relative flex flex-col items-center py-3 text-sm transition hover:text-[#b38c3f]"
                >
                    <svg class="h-6 w-6" stroke="currentColor" fill="currentColor" stroke-width="0" viewBox="0 0 32 32" xmlns="http://www.w3.org/2000/svg">
                        <path d="M 10 2 L 10 9 L 12 9 L 12 4 L 14 4 L 14 5 L 16 5 L 16 4 L 25 4 L 25 5 L 27 5 L 27 4 L 29 4 L 29 16 L 27 16 L 27 15 L 25 15 L 25 18 L 31 18 L 31 2 L 10 2 z M 14 7 L 14 9 L 16 9 L 16 7 L 14 7 z M 25 7 L 25 9 L 27 9 L 27 7 L 25 7 z M 2 11 L 2 29 L 23 29 L 23 11 L 2 11 z M 25 11 L 25 13 L 27 13 L 27 11 L 25 11 z M 4 13 L 21 13 L 21 22.78125 L 18.40625 20.1875 L 17.6875 19.5 L 14.875 22.3125 L 10.59375 18 L 9.90625 17.28125 L 4 23.1875 L 4 13 z M 15.5 15 C 14.671 15 14 15.671 14 16.5 C 14 17.329 14.671 18 15.5 18 C 16.329 18 17 17.329 17 16.5 C 17 15.671 16.329 15 15.5 15 z M 9.9042969 20.125 L 14.904297 25.125 L 15.59375 24.40625 L 17.6875 22.3125 L 21 25.625 L 21 27 L 4 27 L 4 26.03125 L 9.9042969 20.125 z"></path>
                    </svg>
                    <span>گالری</span>
                </a>
                <a
                    href="{{ route('about') }}"
                    class="relative flex flex-col items-center py-3 text-sm transition hover:text-[#b38c3f]"
                >
                    <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="1.7">
                        <circle cx="12" cy="12" r="9"/>
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M12 11v5m0-8h.01"/>
                    </svg>
                    <span>تماس با ما</span>
                </a>

            </nav>

            {{-- Header Actions --}}
            <div class="flex items-center gap-3">
                {{-- Search --}}
                <!-- <button
                    type="button"
                    class="hidden h-11 w-11 items-center justify-center rounded-full
                    border border-[#ded8cb] bg-white transition
                    hover:border-[#b99959] sm:flex"
                >
                    <svg
                        class="h-5 w-5"
                        fill="none"
                        stroke="currentColor"
                        viewBox="0 0 24 24"
                    >
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="1.5"
                            d="m21 21-4.35-4.35m2.1-5.4a7.5 7.5 0 1 1-15 0 7.5 7.5 0 0 1 15 0Z"
                        />
                    </svg>
                </button> -->


                {{-- Notifications --}}
                @if($user)
                    <div class="relative" id="site-notifications">
                        <button type="button" id="notification-bell" aria-label="اعلان‌ها" aria-expanded="false"
                            class="relative flex h-11 w-11 items-center justify-center rounded-full border border-[#ded8cb] bg-white text-[#17352a] transition hover:border-[#b99959]">
                            <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9M10 21h4"/>
                            </svg>
                            <span id="notification-unread-dot" class="absolute right-2 top-2 hidden h-2.5 w-2.5 rounded-full border-2 border-white bg-red-600"></span>
                        </button>
                        <div id="notification-dropdown" class="absolute right-0 left-auto top-14 z-[70] hidden w-[min(360px,calc(100vw-24px))] overflow-hidden rounded-2xl border border-[#e3dfd5] bg-white text-right shadow-xl">
                            <div class="flex items-center justify-between border-b border-[#eee9df] px-4 py-3">
                                <strong class="text-sm text-[#17352a]">اعلان‌ها</strong>
                                <button type="button" id="notification-mark-all" class="text-xs text-[#8d7650] hover:underline">خواندن همه</button>
                            </div>
                            <div id="notification-list" class="max-h-[420px] overflow-y-auto">
                                <p class="p-5 text-center text-sm text-[#8b806d]">در حال دریافت اعلان‌ها...</p>
                            </div>
                        </div>
                    </div>
                @endif

                {{-- Login --}}
                @if($user)
                    <div class="hidden sm:block">
                        <p>
                            <a href="{{ route('home') }}/dmy" class="text-blue-700">{{ $user->name }}</a>
                            خوش آمدید!
                        </p>
                    </div>
                @else
                    <a
                        href="/dmy"
                        class="hidden sm:flex flex-row items-center justify-center gap-2
                        rounded-full border border-[#c8a45b]
                        px-5 py-2.5 text-xs"
                    >
                        <svg
                            class="h-6 w-6 shrink-0"
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="1.7"
                        >
                            <circle cx="12" cy="8" r="4"/>
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                d="M4 21a8 8 0 0 1 16 0"
                            />
                        </svg>
                        <span class="whitespace-nowrap">ورود / ثبت‌نام</span>
                    </a>
                @endif
            </div>
        </div>
    </div>
    @if($user)
    <script>
    document.addEventListener('DOMContentLoaded', () => {
        const bell = document.getElementById('notification-bell');
        const dropdown = document.getElementById('notification-dropdown');
        const list = document.getElementById('notification-list');
        const dot = document.getElementById('notification-unread-dot');
        const csrf = @json(csrf_token());
        if (!bell || !dropdown || !list) return;

        const updateBadge = count => dot.classList.toggle('hidden', Number(count) < 1);
        const loadNotifications = async () => {
            try {
                const response = await fetch(@json(route('notifications.index')), { headers: { 'Accept': 'application/json' } });
                if (!response.ok) throw new Error('Unable to load notifications');
                const result = await response.json();
                updateBadge(result.unread_count);
                list.innerHTML = '';
                if (!result.notifications.length) {
                    list.innerHTML = '<p class="p-5 text-center text-sm text-[#8b806d]">اعلان جدیدی ندارید.</p>';
                    return;
                }
                result.notifications.forEach(notification => {
                    const data = notification.data || {};
                    const link = document.createElement('a');
                    link.href = data.url || '#';
                    link.className = `block border-b border-[#f0ece4] px-4 py-3 transition hover:bg-[#faf9f5] ${notification.read_at ? '' : 'bg-[#fbf8ef]'}`;
                    const message = document.createElement('p');
                    message.className = 'text-sm leading-6 text-[#39372f]';
                    message.textContent = data.message || 'اعلان جدید';
                    const date = document.createElement('span');
                    date.className = 'mt-1 block text-xs text-[#9a917f]';
                    date.textContent = notification.created_at || '';
                    link.append(message, date);
                    link.addEventListener('click', async event => {
                        if (notification.read_at) return;
                        event.preventDefault();
                        const readUrl = @json(route('notifications.read', '__ID__')).replace('__ID__', notification.id);
                        await fetch(readUrl, { method: 'POST', headers: { 'X-CSRF-TOKEN': csrf, 'Accept': 'application/json' } });
                        window.location.href = link.href;
                    });
                    list.appendChild(link);
                });
            } catch (error) {
                list.innerHTML = '<p class="p-5 text-center text-sm text-red-600">دریافت اعلان‌ها انجام نشد.</p>';
            }
        };

        bell.addEventListener('click', async () => {
            const opening = dropdown.classList.contains('hidden');
            dropdown.classList.toggle('hidden');
            bell.setAttribute('aria-expanded', opening ? 'true' : 'false');
            if (opening) await loadNotifications();
        });

        document.getElementById('notification-mark-all')?.addEventListener('click', async () => {
            await fetch(@json(route('notifications.read-all')), { method: 'POST', headers: { 'X-CSRF-TOKEN': csrf, 'Accept': 'application/json' } });
            await loadNotifications();
        });

        document.addEventListener('click', event => {
            if (!event.target.closest('#site-notifications')) {
                dropdown.classList.add('hidden');
                bell.setAttribute('aria-expanded', 'false');
            }
        });

        loadNotifications();
    });
    </script>
    @endif
</header>
