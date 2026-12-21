<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'TokCer POS & Grosir') }}</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body {
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
        }
    </style>
</head>
<body class="antialiased bg-[#F7F6F2] text-[#1C1917] selection:bg-[#1F4E3D]/15 selection:text-[#1F4E3D]">
    <div class="min-h-screen flex flex-col justify-center items-center px-4 py-10">
        <div class="w-full max-w-md bg-white rounded-3xl border border-[#E6E2DA] shadow-[0_8px_30px_rgba(28,25,23,0.05)] p-7 sm:p-8">
            {{ $slot ?? '' }}
            @yield('content')
        </div>

        <p class="mt-6 text-[11px] font-medium text-[#A8A29E]">
            &copy; {{ date('Y') }} TokCer — Sistem Kelontong & Grosir
        </p>
    </div>
</body>
</html>
