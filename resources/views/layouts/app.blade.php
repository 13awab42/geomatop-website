<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth"
      x-data="{ 
          darkMode: localStorage.getItem('darkMode') === 'true' || (!localStorage.getItem('darkMode') && window.matchMedia('(prefers-color-scheme: dark)').matches)
      }"
      x-init="
          $watch('darkMode', value => {
              localStorage.setItem('darkMode', value);
          });
      "
      :class="darkMode ? 'dark' : ''">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Espace Client – Geomatop')</title>
    <meta name="description" content="@yield('meta_description', 'Espace utilisateur Geomatop')">

    {{-- AlpineJS CDN --}}
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
    
    <style>
        [x-cloak] { display: none !important; }
    </style>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-slate-50 dark:bg-slate-900 font-sans antialiased transition-colors duration-300 text-slate-900 dark:text-slate-100">

@include('layouts.navigation')

@isset($header)
<header class="bg-white dark:bg-slate-800 border-b border-slate-200 dark:border-slate-700 transition-colors duration-300">
    <div class="max-w-7xl mx-auto px-6 py-6">
        {{ $header }}
    </div>
</header>
@endisset

<main class="max-w-7xl mx-auto px-6 py-10">
    @yield('content')
</main>

<footer class="text-center text-xs text-slate-400 dark:text-slate-500 py-6 transition-colors duration-300">
    © {{ date('Y') }} Geomatop
</footer>

</body>
</html>
