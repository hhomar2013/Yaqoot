<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ __('login') }} | {{ $title ?? config('app.name') }}</title>
    <script src="https://unpkg.com/@tailwindcss/browser@4"></script>
    <link rel="icon" type="image/png" href="{{ asset('assets/images/nour.png') }}" />

    @if (app()->getLocale() == 'ar')
        <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;600;700&display=swap" rel="stylesheet">
    @else
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap"
            rel="stylesheet">
    @endif
    <style>
        body {
            font-family: 'Cairo', sans-serif;
            background-color: #050505;
            color: #e5e5e5;
            overflow: hidden;
        }

        .gold-gradient {
            background: linear-gradient(135deg, #d4af37 0%, #f9e29c 50%, #b8860b 100%);
        }

        /* تأثير الحركة في الخلفية الذهب */
        .bg-animate {
            background: linear-gradient(-45deg, #050505, #3d3413, #050505, #050505);
            background-size: 400% 400%;
            animation: gradient 15s ease infinite;
        }

        @keyframes gradient {
            0% {
                background-position: 0% 50%;
            }

            50% {
                background-position: 100% 50%;
            }

            100% {
                background-position: 0% 50%;
            }
        }

        .glass-card {
            background: rgba(255, 255, 255, 0.01);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.05);
        }

        .input-focus:focus {
            border-color: #d4af37;
            box-shadow: 0 0 20px rgba(212, 175, 55, 0.1);
            outline: none;
        }

        .invalid {
            border-color: red !important;
            box-shadow: 0 0 20px rgba(255, 0, 0, 0.1);
            outline-color: red !important;
        }

        /* تأثير الذهب المتوهج */
        .glow-hover:hover {
            box-shadow: 0 0 30px rgba(212, 175, 55, 0.3);
            transform: translateY(-2px);
            transition: all 0.3s ease;

        }
    </style>
    @livewireStyles
</head>

<body class="bg-animate h-screen flex items-center justify-center p-4">
    {{ $slot }}
    @livewireScripts
</body>

</html>
