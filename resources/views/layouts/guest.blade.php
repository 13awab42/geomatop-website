<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Connexion – Geomatop</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gradient-to-br from-slate-900 via-blue-950 to-indigo-900 text-white">

<div class="min-h-screen flex items-center justify-center px-4">
    <div class="w-full max-w-md bg-white text-slate-900 rounded-2xl shadow-2xl p-8">
        <div class="text-center mb-6">
            <div class="mx-auto mb-4 w-14 h-14 rounded-full bg-gradient-to-br from-blue-600 via-indigo-600 to-purple-700 flex items-center justify-center shadow-lg">
                <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"/>
                </svg>
            </div>
            <h1 class="text-2xl font-bold text-slate-900">Geomatop</h1>
            <p class="text-sm text-slate-500">Accès sécurisé</p>
        </div>

        {{ $slot }}
    </div>
</div>

</body>
</html>
