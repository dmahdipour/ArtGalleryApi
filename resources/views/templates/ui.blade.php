<!DOCTYPE html>
<html dir="rtl" lang="fa">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <title>@yield('title')</title>
    <link rel="stylesheet" href="{{url('fonts/font.css')}}">
    <link rel="stylesheet" href="{{url('css/style.css')}}">  
    <link rel="manifest" href="{{ asset('manifest.json') }}">
    <meta name="theme-color" content="#17352a">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="default">
    <link rel="apple-touch-icon" href="{{ asset('images/icon-192.png') }}">
    <link rel="icon" type="image/png" href="{{ asset('images/icon-192.png') }}">
</head>
@include('ui.components.pwa.install-modal')
<body dir="rtl" class="font-YekanBakh-Regular bg-slate-50 pb-16 lg:pb-0">
    <div class="min-h-screen bg-[#f7f5ef]">
        {{-- ======================= HEADER ========================= --}}
        @include('ui.components.header')
        
        @section('main-content')
            مطلبی برای نمایش وجود ندارد
        @show

    </div>

    {{-- ======================= FOOTER ========================= --}}
    @include('ui.components.footer')

    {{-- ================= PUSH NOTIFICATIONS =================== --}}
    @include('ui.components.push-subscription')

    @section('page-js')
    @show 

    <script>
        window.samfonyServiceWorkerRegistration = null;
        if ('serviceWorker' in navigator) {
            window.samfonyServiceWorkerRegistration =
                navigator.serviceWorker.register('/sw.js?version=2', {
                    scope: '/',
                    updateViaCache: 'none',
                }).then((registration) => {
                    console.log(
                        'Service Worker registered:',
                        registration.scope
                    );
                    return registration;
                }).catch((error) => {
                    console.error(
                        'Service Worker registration failed:',
                        error
                    );
                    throw error;
                });
        }
    </script>
</body>
</html>