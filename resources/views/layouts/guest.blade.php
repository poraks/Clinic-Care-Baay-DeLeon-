<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'ClinicCare') }} — Medical Center Portal</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-slate-800 antialiased bg-slate-200/70">
        <div class="min-h-screen flex flex-col sm:justify-center items-center px-4 py-8 bg-gradient-to-br from-slate-200 via-slate-100 to-blue-100/60">
            <!-- ClinicCare Brand Header -->
            <div class="flex flex-col items-center text-center mb-6">
                <a href="/" class="flex items-center gap-3 group">
                    <div class="w-12 h-12 rounded-2xl bg-blue-600 flex items-center justify-center shadow-lg shadow-blue-600/25 group-hover:bg-blue-700 transition">
                        <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                        </svg>
                    </div>
                    <div class="text-left">
                        <span class="block text-2xl font-bold tracking-tight text-slate-900">ClinicCare</span>
                        <span class="block text-[11px] font-bold tracking-widest uppercase text-blue-600">Medical Center Portal</span>
                    </div>
                </a>
            </div>

            <!-- Main Auth Card (Soft off-white surface) -->
            <div class="w-full sm:max-w-md bg-slate-50/95 border border-slate-200/90 shadow-xl shadow-slate-300/50 rounded-2xl overflow-hidden">
                <div class="h-1.5 w-full bg-gradient-to-r from-slate-900 via-blue-700 to-blue-500"></div>
                <div class="px-7 py-7">
                    {{ $slot }}
                </div>
            </div>

            <p class="mt-6 text-xs text-slate-500">
                &copy; {{ date('Y') }} ClinicCare Medical Center. Secure Patient &amp; Staff Access.
            </p>
        </div>
    </body>
</html>