<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>YaQoot | {{ $title ?? config('app.name') }}</title>
    <script src="https://unpkg.com/@tailwindcss/browser@4"></script>
    <script>
        const t = localStorage.getItem('yaqoot-theme');
        if (t) document.documentElement.setAttribute('data-theme', t);
    </script>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">

    <link rel="stylesheet" href="{{ asset('assets/css/all.css') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>

<body class="h-screen w-screen flex flex-col md:flex-row overflow-y-scroll font-cairo " style="zoom: 100%;">
    <main class="flex-1 flex flex-col w-full h-full  overflow-hidden bg-[var(--bg-dark)] font-cairo">
        <div class="px-4 lg:px-8 pt-4 w-full">
            @include('backend.tools.header')
        </div>
        <div class="flex-1 w-full h-full overflow-y-auto custom-scrollbar p-4 lg:p-8 mb-1 font-cairo">
            <div class="w-full h-full font-cairo">
                {{ $slot }}
                <br>
            </div>
        </div>
    </main>
    @livewireScripts
    <script src="{{ asset('assets/js/dashboard.js') }}"></script>
    <script src="https://unpkg.com/html5-qrcode" type="text/javascript"></script>
    @stack('js')
    <script src="{{ asset('assets/js/all.js') }}"></script>
    <script src="{{ asset('assets/js/messages.js') }}"></script>

</body>

</html>
