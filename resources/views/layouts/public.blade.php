<!DOCTYPE html>
<html lang="fr" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    
    {{-- Titre SEO DYNAMIQUE --}}
    <title>@yield('title', page_content('site.meta_title', 'GEOMATOP – Expertise en Topographie & Géomatique aux Comores'))</title>
    
    {{-- Meta Description DYNAMIQUE --}}
    <meta name="description" content="@yield('meta_description', page_content('site.meta_description', 'Geomatop, leader en solutions géospatiales aux Comores. Cartographie, SIG, topographie et analyse spatiale de haute précision pour vos projets.'))">
    
    <meta name="keywords" content="{{ page_content('site.meta_keywords', 'géomatique, cartographie, SIG, topographie, Comores, analyse spatiale, géolocalisation') }}">
    <meta name="author" content="{{ page_content('site.author', 'Geomatop') }}">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    {{-- Favicon DYNAMIQUE --}}
    @php
        $favicon = page_media('site.favicon');
        $appleTouchIcon = page_media('site.apple_touch_icon');
    @endphp
    
    <link rel="icon" type="image/x-icon" href="{{ $favicon ? asset('storage/' . $favicon->fichier) : '/favicon.ico' }}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ $appleTouchIcon ? asset('storage/' . $appleTouchIcon->fichier) : '/apple-touch-icon.png' }}">
    
    {{-- Theme Color DYNAMIQUE --}}
    <meta name="theme-color" content="{{ page_content('site.theme_color', '#1e3a8a') }}">
    <meta name="msapplication-TileColor" content="{{ page_content('site.theme_color', '#1e3a8a') }}">
    
    {{-- OpenGraph DYNAMIQUE --}}
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="{{ page_content('site.name', 'Geomatop') }}">
    <meta property="og:title" content="@yield('title', page_content('site.meta_title', 'Geomatop – Expert en Géomatique aux Comores'))">
    <meta property="og:description" content="@yield('meta_description', page_content('site.meta_description', 'Solutions géospatiales professionnelles aux Comores'))">
    <meta property="og:url" content="{{ url()->current() }}">
    
    @php
        $ogImage = page_media('site.og_image');
    @endphp
    <meta property="og:image" content="@yield('og_image', $ogImage ? asset('storage/' . $ogImage->fichier) : asset('images/geomatop-og.jpg'))">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <meta property="og:locale" content="fr_KM">
    
    {{-- Twitter Card DYNAMIQUE --}}
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="@yield('title', page_content('site.meta_title', 'Geomatop'))">
    <meta name="twitter:description" content="@yield('meta_description', page_content('site.meta_description'))">
    <meta name="twitter:image" content="@yield('og_image', $ogImage ? asset('storage/' . $ogImage->fichier) : asset('images/geomatop-og.jpg'))">
    
    {{-- Schema.org JSON-LD DYNAMIQUE --}}
    @php
    $schemaLogo = page_media('site.logo');
    $schema = [
        "@context" => "https://schema.org",
        "@type" => "Organization",
        "name" => page_content('site.name', 'Geomatop'),
        "url" => url('/'),
        "logo" => $schemaLogo ? asset('storage/' . $schemaLogo->fichier) : asset('images/geomatop-logo.png'),
        "description" => page_content('site.description', 'Expert en géomatique, cartographie et SIG aux Comores'),
        "address" => [
            "@type" => "PostalAddress",
            "addressCountry" => page_content('contact.country', 'KM'),
            "addressLocality" => page_content('contact.city', 'Moroni'),
            "addressRegion" => page_content('contact.region', 'Ngazidja'),
            "streetAddress" => page_content('contact.address', '')
        ],
        "contactPoint" => [
            "@type" => "ContactPoint",
            "telephone" => page_content('contact.phone', '+269-3643431'),
            "contactType" => "customer service",
            "email" => page_content('contact.email', 'contact@geomatop.com')
        ],
        "sameAs" => array_filter([
            page_content('social.facebook', ''),
            page_content('social.twitter', ''),
            page_content('social.linkedin', ''),
            page_content('social.instagram', '')
        ])
    ];
    @endphp
    <script type="application/ld+json">@json($schema)</script>
    
    {{-- AlpineJS CDN - CHARGÉ EN PREMIER --}}
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
    
    {{-- Preload Critical Resources --}}
    <link rel="preload" href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" as="style">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    
    {{-- Fonts --}}
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    
    {{-- AlpineJS - IMPORTANT POUR x-cloak --}}
    <style>
        [x-cloak] { display: none !important; }
    </style>
    
    {{-- Styles Stack --}}
    @stack('styles')
    
    {{-- Vite Assets --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    {{-- Custom Styles --}}
    <style>
        :root {
            --primary: 30 58 138;
            --primary-mid: 67 56 202;
            --primary-dark: 17 24 39;
            --secondary: 16 185 129;
            --accent: 139 92 246;
        }
        
        html { 
            scroll-behavior: smooth; 
            font-family: 'Inter', sans-serif;
        }
        
        img { 
            content-visibility: auto; 
        }
        
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        @keyframes slideDown {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        @keyframes pulse-ring {
            0% { transform: scale(1); opacity: 1; }
            100% { transform: scale(1.5); opacity: 0; }
        }
        
        .animate-fadeInUp { 
            animation: fadeInUp 0.6s ease-out forwards; 
        }
        
        .animate-slideDown { 
            animation: slideDown 0.3s ease-out forwards; 
        }
        
        .pulse-ring {
            animation: pulse-ring 1.5s ease-out infinite;
        }
        
        .glass {
            background: rgba(255, 255, 255, 0.08);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.15);
        }
        
        .dark .glass {
            background: rgba(15, 23, 42, 0.8);
            border: 1px solid rgba(51, 65, 85, 0.4);
        }
        
        .hover-lift {
            transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }
        
        .hover-lift:hover { 
            transform: translateY(-4px); 
        }
        
        /* Logo rond */
        .logo-round {
            border-radius: 50% !important;
            overflow: hidden;
        }

        /* Transitions pour le dark mode */
        *, *::before, *::after {
            transition: background-color 0.3s ease, color 0.3s ease, border-color 0.3s ease;
        }
    </style>
</head>

{{-- 
    CORRECTION CLEF : 
    - Mode clair : bg-slate-50 text-slate-900 (fond très clair, texte très sombre → lisible partout)
    - Mode sombre : bg-slate-900 text-slate-100 (fond très sombre, texte très clair → lisible partout)
    - On évite bg-blue-600 text-white en mode clair car cela causait des conflits
      avec le dark mode système du téléphone (le body bleu + texte blanc s'appliquait
      en dehors de la zone de contenu, rendant certains titres invisibles)
--}}
<body class="font-inter antialiased overflow-x-hidden" 
      x-data="{ 
          darkMode: localStorage.getItem('darkMode') === 'true' || (!localStorage.getItem('darkMode') && window.matchMedia('(prefers-color-scheme: dark)').matches),
          mobileMenuOpen: false,
          init() {
              this.$watch('darkMode', value => {
                  if (value) {
                      document.documentElement.classList.add('dark');
                  } else {
                      document.documentElement.classList.remove('dark');
                  }
                  localStorage.setItem('darkMode', value);
              });
              
              // Appliquer immédiatement au chargement
              if (this.darkMode) {
                  document.documentElement.classList.add('dark');
              }
          }
      }" 
      :class="darkMode ? 'bg-slate-900 text-slate-100' : 'bg-slate-50 text-slate-900'">


    {{-- Skip Link --}}
    <a href="#main-content" class="sr-only focus:not-sr-only focus:absolute focus:top-2 focus:left-2 bg-blue-700 text-white px-4 py-2 rounded-md z-50">
        {{ page_content('accessibility.skip_to_content', 'Passer au contenu principal') }}
    </a>

    {{-- Header Premium --}}
    <header class="sticky top-0 z-50 backdrop-blur-lg border-b transition-all duration-300"
            :class="darkMode ? 'bg-slate-900/90 border-slate-700/60 shadow-slate-900/50' : 'bg-white/95 border-slate-200/80 shadow-slate-200/50'"
            x-data="{ 
                scrolled: false,
                handleScroll() {
                    this.scrolled = window.scrollY > 20;
                }
            }"
            x-init="
                handleScroll();
                window.addEventListener('scroll', () => handleScroll());
            "
            :class="{ 'shadow-lg': scrolled }">
        
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16 lg:h-20">
                
                {{-- Logo Premium DYNAMIQUE --}}
                <div class="flex-shrink-0 flex items-center group">
                    <a href="{{ route('home') }}" class="flex items-center space-x-3 transition-all duration-300 hover-lift">
                        <div class="relative">
                            @php
                                $headerLogo = page_media('header.logo');
                                $headerLogoUrl = page_content('header.logo_url');
                            @endphp
                            
                            {{-- PRIORITÉ MEDIA UPLOADÉ - LOGO ROND --}}
                            @if($headerLogo)
                                <img src="{{ asset('storage/' . $headerLogo->fichier) }}" 
                                     alt="{{ $headerLogo->alt ?? page_content('site.name', 'Geomatop') }}"
                                     class="w-10 h-10 object-cover rounded-full ring-2 ring-blue-200 dark:ring-blue-800 shadow-md">
                            
                            {{-- SINON URL EXTERNE - LOGO ROND --}}
                            @elseif($headerLogoUrl)
                                <img src="{{ $headerLogoUrl }}" 
                                     alt="{{ page_content('site.name', 'Geomatop') }}"
                                     class="w-10 h-10 object-cover rounded-full ring-2 ring-blue-200 dark:ring-blue-800 shadow-md">
                            
                            {{-- FALLBACK SVG ROND --}}
                            @else
                                <div class="w-10 h-10 bg-gradient-to-br from-blue-700 via-indigo-700 to-violet-700 rounded-full flex items-center justify-center shadow-lg ring-2 ring-blue-200 dark:ring-blue-800 group-hover:shadow-blue-500/30 transition-all duration-300">
                                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"/>
                                    </svg>
                                </div>
                            @endif
                            
                            <div class="absolute -top-0.5 -right-0.5 w-3 h-3 bg-emerald-500 rounded-full opacity-0 group-hover:opacity-100 transition-opacity duration-300 ring-2 ring-white dark:ring-slate-900"></div>
                        </div>
                        <div class="hidden sm:block">
                            <h1 class="text-xl lg:text-2xl font-bold bg-gradient-to-r from-blue-700 via-indigo-600 to-violet-700 bg-clip-text text-transparent dark:from-blue-400 dark:via-indigo-400 dark:to-violet-400">
                                {{ page_content('header.site_name', 'GEOMATOP') }}
                            </h1>
                            <p class="text-xs -mt-0.5 font-medium" :class="darkMode ? 'text-slate-400' : 'text-indigo-600'">
                                {{ page_content('header.tagline', 'Topographie & Géomatique • Comores') }}
                            </p>
                        </div>
                    </a>
                </div>

                {{-- Navigation Desktop --}}
                <nav class="hidden lg:flex items-center space-x-1">
                    <a href="{{ route('home') }}" 
                       class="group relative px-4 py-2 rounded-lg text-sm font-medium transition-all duration-300"
                       :class="darkMode 
                           ? '{{ request()->routeIs('home') ? 'text-blue-400 bg-blue-950/50' : 'text-slate-300 hover:text-blue-400 hover:bg-slate-800/60' }}'
                           : '{{ request()->routeIs('home') ? 'text-blue-700 bg-blue-50' : 'text-slate-700 hover:text-blue-700 hover:bg-blue-50/80' }}'">
                        {{ page_content('menu.home', 'Accueil') }}
                    </a>
                    <a href="{{ route('services') }}" 
                       class="group relative px-4 py-2 rounded-lg text-sm font-medium transition-all duration-300"
                       :class="darkMode 
                           ? '{{ request()->routeIs('services*') ? 'text-blue-400 bg-blue-950/50' : 'text-slate-300 hover:text-blue-400 hover:bg-slate-800/60' }}'
                           : '{{ request()->routeIs('services*') ? 'text-blue-700 bg-blue-50' : 'text-slate-700 hover:text-blue-700 hover:bg-blue-50/80' }}'">
                        {{ page_content('menu.services', 'Services') }}
                    </a>
                    <a href="{{ route('realisations') }}" 
                       class="group relative px-4 py-2 rounded-lg text-sm font-medium transition-all duration-300"
                       :class="darkMode 
                           ? '{{ request()->routeIs('realisations*') || request()->routeIs('projets.*') ? 'text-blue-400 bg-blue-950/50' : 'text-slate-300 hover:text-blue-400 hover:bg-slate-800/60' }}'
                           : '{{ request()->routeIs('realisations*') || request()->routeIs('projets.*') ? 'text-blue-700 bg-blue-50' : 'text-slate-700 hover:text-blue-700 hover:bg-blue-50/80' }}'">
                        {{ page_content('menu.realisations', 'Réalisations') }}
                    </a>
                    <a href="{{ route('articles.index') }}" 
                       class="group relative px-4 py-2 rounded-lg text-sm font-medium transition-all duration-300"
                       :class="darkMode 
                           ? '{{ request()->routeIs('articles.*') ? 'text-blue-400 bg-blue-950/50' : 'text-slate-300 hover:text-blue-400 hover:bg-slate-800/60' }}'
                           : '{{ request()->routeIs('articles.*') ? 'text-blue-700 bg-blue-50' : 'text-slate-700 hover:text-blue-700 hover:bg-blue-50/80' }}'">
                        {{ page_content('menu.articles', 'Articles') }}
                    </a>
                    <a href="{{ route('contact.create') }}" 
                       class="group relative px-4 py-2 rounded-lg text-sm font-medium transition-all duration-300"
                       :class="darkMode 
                           ? '{{ request()->routeIs('contact.*') ? 'text-blue-400 bg-blue-950/50' : 'text-slate-300 hover:text-blue-400 hover:bg-slate-800/60' }}'
                           : '{{ request()->routeIs('contact.*') ? 'text-blue-700 bg-blue-50' : 'text-slate-700 hover:text-blue-700 hover:bg-blue-50/80' }}'">
                        {{ page_content('menu.contact', 'Contact') }}
                    </a>
                </nav>

                {{-- Actions Desktop --}}
                <div class="hidden lg:flex items-center space-x-3">
                    {{-- Theme Toggle --}}
                    <button @click="darkMode = !darkMode" 
                            class="p-2 rounded-full transition-all duration-200 border"
                            :class="darkMode ? 'text-slate-300 hover:bg-slate-800 border-slate-700 hover:border-slate-600' : 'text-slate-600 hover:bg-slate-100 border-slate-200 hover:border-slate-300'"
                            :aria-label="darkMode ? '{{ page_content('accessibility.light_mode', 'Activer le mode clair') }}' : '{{ page_content('accessibility.dark_mode', 'Activer le mode sombre') }}'">
                        <svg x-show="!darkMode" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/>
                        </svg>
                        <svg x-show="darkMode" x-cloak class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"/>
                        </svg>
                    </button>
                    
                    {{-- CTA Button --}}
                    <a href="{{ route('contact.create') }}" 
                       class="inline-flex items-center px-5 py-2.5 bg-gradient-to-r from-blue-700 via-indigo-700 to-violet-700 hover:from-blue-800 hover:via-indigo-800 hover:to-violet-800 text-white text-sm font-semibold rounded-full shadow-lg hover:shadow-xl hover:shadow-blue-900/30 transform hover:scale-105 transition-all duration-300">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
                        </svg>
                        {{ page_content('header.cta_text', 'Devis Gratuit') }}
                    </a>
                </div>

                {{-- Mobile Menu Button --}}
                <div class="lg:hidden flex items-center space-x-2">
                    <button @click="darkMode = !darkMode" 
                            class="p-2 rounded-full transition-all duration-200 border"
                            :class="darkMode ? 'text-slate-300 hover:bg-slate-800 border-slate-700' : 'text-slate-600 hover:bg-slate-100 border-slate-200'">
                        <svg x-show="!darkMode" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/>
                        </svg>
                        <svg x-show="darkMode" x-cloak class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"/>
                        </svg>
                    </button>
                    
                    <button @click="mobileMenuOpen = !mobileMenuOpen" 
                            class="p-2 rounded-lg transition-all duration-200 border"
                            :class="darkMode ? 'text-slate-300 hover:bg-slate-800 border-slate-700' : 'text-slate-600 hover:bg-slate-100 border-slate-200'"
                            aria-label="{{ page_content('accessibility.mobile_menu', 'Menu mobile') }}">
                        <svg x-show="!mobileMenuOpen" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                        </svg>
                        <svg x-show="mobileMenuOpen" x-cloak class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>
            </div>
        </div>

        {{-- Mobile Menu --}}
        <div x-show="mobileMenuOpen" 
             x-cloak
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0 transform -translate-y-2"
             x-transition:enter-end="opacity-100 transform translate-y-0"
             x-transition:leave="transition ease-in duration-150"
             x-transition:leave-start="opacity-100 transform translate-y-0"
             x-transition:leave-end="opacity-0 transform -translate-y-2"
             class="lg:hidden border-t shadow-lg animate-slideDown"
             :class="darkMode ? 'bg-slate-900 border-slate-700/60' : 'bg-white border-slate-200'">
            
            <div class="px-4 py-6 space-y-2">
                <a href="{{ route('home') }}" 
                   @click="mobileMenuOpen = false"
                   class="flex items-center px-4 py-3 rounded-xl text-base font-medium transition-all duration-300"
                   :class="darkMode 
                       ? '{{ request()->routeIs('home') ? 'text-blue-400 bg-blue-950/50' : 'text-slate-300 hover:text-blue-400 hover:bg-slate-800/60' }}'
                       : '{{ request()->routeIs('home') ? 'text-blue-700 bg-blue-50' : 'text-slate-700 hover:text-blue-700 hover:bg-blue-50' }}'">
                    {{ page_content('menu.home', 'Accueil') }}
                </a>
                <a href="{{ route('services') }}" 
                   @click="mobileMenuOpen = false"
                   class="flex items-center px-4 py-3 rounded-xl text-base font-medium transition-all duration-300"
                   :class="darkMode 
                       ? '{{ request()->routeIs('services*') ? 'text-blue-400 bg-blue-950/50' : 'text-slate-300 hover:text-blue-400 hover:bg-slate-800/60' }}'
                       : '{{ request()->routeIs('services*') ? 'text-blue-700 bg-blue-50' : 'text-slate-700 hover:text-blue-700 hover:bg-blue-50' }}'">
                    {{ page_content('menu.services', 'Services') }}
                </a>
                <a href="{{ route('realisations') }}" 
                   @click="mobileMenuOpen = false"
                   class="flex items-center px-4 py-3 rounded-xl text-base font-medium transition-all duration-300"
                   :class="darkMode 
                       ? '{{ request()->routeIs('realisations*') || request()->routeIs('projets.*') ? 'text-blue-400 bg-blue-950/50' : 'text-slate-300 hover:text-blue-400 hover:bg-slate-800/60' }}'
                       : '{{ request()->routeIs('realisations*') || request()->routeIs('projets.*') ? 'text-blue-700 bg-blue-50' : 'text-slate-700 hover:text-blue-700 hover:bg-blue-50' }}'">
                    {{ page_content('menu.realisations', 'Réalisations') }}
                </a>
                <a href="{{ route('articles.index') }}" 
                   @click="mobileMenuOpen = false"
                   class="flex items-center px-4 py-3 rounded-xl text-base font-medium transition-all duration-300"
                   :class="darkMode 
                       ? '{{ request()->routeIs('articles.*') ? 'text-blue-400 bg-blue-950/50' : 'text-slate-300 hover:text-blue-400 hover:bg-slate-800/60' }}'
                       : '{{ request()->routeIs('articles.*') ? 'text-blue-700 bg-blue-50' : 'text-slate-700 hover:text-blue-700 hover:bg-blue-50' }}'">
                    {{ page_content('menu.articles', 'Articles') }}
                </a>
                <a href="{{ route('contact.create') }}" 
                   @click="mobileMenuOpen = false"
                   class="flex items-center px-4 py-3 rounded-xl text-base font-medium transition-all duration-300"
                   :class="darkMode 
                       ? '{{ request()->routeIs('contact.*') ? 'text-blue-400 bg-blue-950/50' : 'text-slate-300 hover:text-blue-400 hover:bg-slate-800/60' }}'
                       : '{{ request()->routeIs('contact.*') ? 'text-blue-700 bg-blue-50' : 'text-slate-700 hover:text-blue-700 hover:bg-blue-50' }}'">
                    {{ page_content('menu.contact', 'Contact') }}
                </a>
                
                {{-- CTA Mobile --}}
                <div class="pt-4 border-t" :class="darkMode ? 'border-slate-700' : 'border-slate-200'">
                    <a href="{{ route('contact.create') }}" 
                       @click="mobileMenuOpen = false"
                       class="flex items-center justify-center w-full px-4 py-3 bg-gradient-to-r from-blue-700 via-indigo-700 to-violet-700 text-white font-semibold rounded-full shadow-lg hover:shadow-xl hover:shadow-blue-900/30 transition-all duration-300">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
                        </svg>
                        {{ page_content('header.cta_text', 'Devis Gratuit') }}
                    </a>
                </div>
            </div>
        </div>
    </header>

    {{-- Main Content --}}
    <main id="main-content" class="min-h-screen">
        @yield('content')
    </main>

    {{-- Footer Premium --}}
    <footer class="relative overflow-hidden" :class="darkMode ? 'bg-slate-950 text-white' : 'bg-gradient-to-br from-slate-900 via-blue-950 to-indigo-950 text-white'">
        <div class="absolute inset-0 bg-gradient-to-br from-blue-900/10 to-violet-900/10"></div>
        
        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="py-16">
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
                    
                    {{-- Brand Column --}}
                    <div class="lg:col-span-2">
                        <div class="flex items-center space-x-3 mb-6">
                            @php
                                $footerLogo = page_media('footer.logo');
                                $footerLogoUrl = page_content('footer.logo_url');
                            @endphp
                            
                            {{-- PRIORITÉ MEDIA UPLOADÉ - LOGO ROND --}}
                            @if($footerLogo)
                                <img src="{{ asset('storage/' . $footerLogo->fichier) }}" 
                                     alt="{{ $footerLogo->alt ?? page_content('site.name', 'Geomatop') }}"
                                     class="w-12 h-12 object-cover rounded-full ring-2 ring-white/20 shadow-lg">
                            
                            {{-- SINON URL EXTERNE - LOGO ROND --}}
                            @elseif($footerLogoUrl)
                                <img src="{{ $footerLogoUrl }}" 
                                     alt="{{ page_content('site.name', 'Geomatop') }}"
                                     class="w-12 h-12 object-cover rounded-full ring-2 ring-white/20 shadow-lg">
                            
                            {{-- FALLBACK SVG ROND --}}
                            @else
                                <div class="w-12 h-12 bg-gradient-to-br from-blue-600 via-indigo-600 to-violet-600 rounded-full flex items-center justify-center ring-2 ring-white/20 shadow-lg">
                                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"/>
                                    </svg>
                                </div>
                            @endif
                            
                            <div>
                                <h2 class="text-2xl font-bold text-white">{{ page_content('footer.brand_name', 'GEOMATOP') }}</h2>
                                <p class="text-blue-300 text-sm font-medium">{{ page_content('footer.brand_subtitle', 'Expert en Topographie & Géomatique') }}</p>
                            </div>
                        </div>
                        
                        <p class="text-slate-300 leading-relaxed max-w-md mb-6">
                            {{ page_content('footer.description', 'Solutions géospatiales de pointe aux Comores. Topographie, Cartographie, SIG et analyse spatiale pour tous vos projets de développement territorial.') }}
                        </p>
                        
                        {{-- Social Links --}}
                        <div class="flex space-x-3">
                            @if(page_content('social.facebook'))
                            <a href="{{ page_content('social.facebook') }}" 
                               target="_blank" 
                               rel="noopener noreferrer"
                               class="w-10 h-10 bg-white/10 hover:bg-blue-600 rounded-full flex items-center justify-center transition-all duration-300 hover:scale-110" 
                               aria-label="Facebook">
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/>
                                </svg>
                            </a>
                            @endif
                            
                            @if(page_content('social.twitter'))
                            <a href="{{ page_content('social.twitter') }}" 
                               target="_blank" 
                               rel="noopener noreferrer"
                               class="w-10 h-10 bg-white/10 hover:bg-sky-500 rounded-full flex items-center justify-center transition-all duration-300 hover:scale-110" 
                               aria-label="Twitter">
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M23.953 4.57a10 10 0 01-2.825.775 4.958 4.958 0 002.163-2.723c-.951.555-2.005.959-3.127 1.184a4.92 4.92 0 00-8.384 4.482C7.69 8.095 4.067 6.13 1.64 3.162a4.822 4.822 0 00-.666 2.475c0 1.71.87 3.213 2.188 4.096a4.904 4.904 0 01-2.228-.616v.06a4.923 4.923 0 003.946 4.827 4.996 4.996 0 01-2.212.085 4.936 4.936 0 004.604 3.417 9.867 9.867 0 01-6.102 2.105c-.39 0-.779-.023-1.17-.067a13.995 13.995 0 007.557 2.209c9.053 0 13.998-7.496 13.998-13.985 0-.21 0-.42-.015-.63A9.935 9.935 0 0024 4.59z"/>
                                </svg>
                            </a>
                            @endif
                            
                            @if(page_content('social.linkedin'))
                            <a href="{{ page_content('social.linkedin') }}" 
                               target="_blank" 
                               rel="noopener noreferrer"
                               class="w-10 h-10 bg-white/10 hover:bg-blue-700 rounded-full flex items-center justify-center transition-all duration-300 hover:scale-110" 
                               aria-label="LinkedIn">
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433c-1.144 0-2.063-.926-2.063-2.065 0-1.138.92-2.063 2.063-2.063 1.14 0 2.064.925 2.064 2.063 0 1.139-.925 2.065-2.064 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/>
                                </svg>
                            </a>
                            @endif
                            
                            @if(page_content('social.instagram'))
                            <a href="{{ page_content('social.instagram') }}" 
                               target="_blank" 
                               rel="noopener noreferrer"
                               class="w-10 h-10 bg-white/10 hover:bg-pink-600 rounded-full flex items-center justify-center transition-all duration-300 hover:scale-110" 
                               aria-label="Instagram">
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M12 0C8.74 0 8.333.015 7.053.072 5.775.132 4.905.333 4.14.63c-.789.306-1.459.717-2.126 1.384S.935 3.35.63 4.14C.333 4.905.131 5.775.072 7.053.012 8.333 0 8.74 0 12s.015 3.667.072 4.947c.06 1.277.261 2.148.558 2.913.306.788.717 1.459 1.384 2.126.667.666 1.336 1.079 2.126 1.384.766.296 1.636.499 2.913.558C8.333 23.988 8.74 24 12 24s3.667-.015 4.947-.072c1.277-.06 2.148-.262 2.913-.558.788-.306 1.459-.718 2.126-1.384.666-.667 1.079-1.335 1.384-2.126.296-.765.499-1.636.558-2.913.06-1.28.072-1.687.072-4.947s-.015-3.667-.072-4.947c-.06-1.277-.262-2.149-.558-2.913-.306-.789-.718-1.459-1.384-2.126C21.319 1.347 20.651.935 19.86.63c-.765-.297-1.636-.499-2.913-.558C15.667.012 15.26 0 12 0zm0 2.16c3.203 0 3.585.016 4.85.071 1.17.055 1.805.249 2.227.415.562.217.96.477 1.382.896.419.42.679.819.896 1.381.164.422.36 1.057.413 2.227.057 1.266.07 1.646.07 4.85s-.015 3.585-.074 4.85c-.061 1.17-.256 1.805-.421 2.227-.224.562-.479.96-.899 1.382-.419.419-.824.679-1.38.896-.42.164-1.065.36-2.235.413-1.274.057-1.649.07-4.859.07-3.211 0-3.586-.015-4.859-.074-1.171-.061-1.816-.256-2.236-.421-.569-.224-.96-.479-1.379-.899-.421-.419-.69-.824-.9-1.38-.165-.42-.359-1.065-.42-2.235-.045-1.26-.061-1.649-.061-4.844 0-3.196.016-3.586.061-4.861.061-1.17.255-1.814.42-2.234.21-.57.479-.96.9-1.381.419-.419.81-.689 1.379-.898.42-.166 1.051-.361 2.221-.421 1.275-.045 1.65-.06 4.859-.06l.045.03zm0 3.678c-3.405 0-6.162 2.76-6.162 6.162 0 3.405 2.76 6.162 6.162 6.162 3.405 0 6.162-2.76 6.162-6.162 0-3.405-2.76-6.162-6.162-6.162zM12 16c-2.21 0-4-1.79-4-4s1.79-4 4-4 4 1.79 4 4-1.79 4-4 4zm7.846-10.405c0 .795-.646 1.44-1.44 1.44-.795 0-1.44-.646-1.44-1.44 0-.794.646-1.439 1.44-1.439.793-.001 1.44.645 1.44 1.439z"/>
                                </svg>
                            </a>
                            @endif
                        </div>
                    </div>
                    
                    {{-- Liens rapides --}}
                    <div>
                        <h3 class="text-base font-semibold mb-5 text-white uppercase tracking-wider">{{ page_content('footer.quick_links_title', 'Liens rapides') }}</h3>
                        <ul class="space-y-3">
                            <li>
                                <a href="{{ route('home') }}" class="text-slate-300 hover:text-blue-400 transition-colors duration-200 flex items-center text-sm group">
                                    <svg class="w-3.5 h-3.5 mr-2 text-blue-500 group-hover:translate-x-1 transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                    </svg>
                                    {{ page_content('menu.home', 'Accueil') }}
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('services') }}" class="text-slate-300 hover:text-blue-400 transition-colors duration-200 flex items-center text-sm group">
                                    <svg class="w-3.5 h-3.5 mr-2 text-blue-500 group-hover:translate-x-1 transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                    </svg>
                                    {{ page_content('menu.services', 'Services') }}
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('realisations') }}" class="text-slate-300 hover:text-blue-400 transition-colors duration-200 flex items-center text-sm group">
                                    <svg class="w-3.5 h-3.5 mr-2 text-blue-500 group-hover:translate-x-1 transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                    </svg>
                                    {{ page_content('menu.realisations', 'Réalisations') }}
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('articles.index') }}" class="text-slate-300 hover:text-blue-400 transition-colors duration-200 flex items-center text-sm group">
                                    <svg class="w-3.5 h-3.5 mr-2 text-blue-500 group-hover:translate-x-1 transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                    </svg>
                                    {{ page_content('menu.articles', 'Articles') }}
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('contact.create') }}" class="text-slate-300 hover:text-blue-400 transition-colors duration-200 flex items-center text-sm group">
                                    <svg class="w-3.5 h-3.5 mr-2 text-blue-500 group-hover:translate-x-1 transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                    </svg>
                                    {{ page_content('menu.contact', 'Contact') }}
                                </a>
                            </li>
                        </ul>
                    </div>
                    
                    {{-- Contact --}}
                    <div>
                        <h3 class="text-base font-semibold mb-5 text-white uppercase tracking-wider">{{ page_content('footer.contact_title', 'Contact') }}</h3>
                        <ul class="space-y-4 text-slate-300">
                            <li class="flex items-start">
                                <svg class="w-4 h-4 mr-3 mt-0.5 text-blue-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                </svg>
                                <span class="text-sm leading-relaxed">
                                    {{ page_content('contact.address', 'Moroni, Ngazidja') }}<br>
                                    {{ page_content('contact.country', 'Union des Comores') }}
                                </span>
                            </li>
                            <li class="flex items-center">
                                <svg class="w-4 h-4 mr-3 text-blue-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                </svg>
                                <a href="mailto:{{ page_content('contact.email', 'contact@geomatop.com') }}" 
                                   class="text-sm hover:text-blue-400 transition-colors">
                                    {{ page_content('contact.email', 'contact@geomatop.com') }}
                                </a>
                            </li>
                            <li class="flex items-center">
                                <svg class="w-4 h-4 mr-3 text-blue-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                                </svg>
                                <a href="tel:{{ str_replace([' ', '-'], '', page_content('contact.phone', '+269 3643431')) }}" 
                                   class="text-sm hover:text-blue-400 transition-colors">
                                    {{ page_content('contact.phone', '+269 3643431') }}
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
            
            {{-- Copyright --}}
            <div class="border-t border-white/10 py-6">
                <div class="flex flex-col md:flex-row justify-between items-center space-y-4 md:space-y-0">
                    <p class="text-center text-slate-400 text-sm">
                        {{ page_content('footer.copyright', '© ' . date('Y') . ' Geomatop. Tous droits réservés.') }}
                    </p>
                    <div class="flex space-x-6 text-sm text-slate-400">
                        @if(page_content('footer.privacy_policy_url'))
                        <a href="{{ page_content('footer.privacy_policy_url') }}" 
                           class="hover:text-blue-400 transition-colors">
                            {{ page_content('footer.privacy_policy_text', 'Politique de confidentialité') }}
                        </a>
                        @endif
                        
                        @if(page_content('footer.terms_url'))
                        <a href="{{ page_content('footer.terms_url') }}" 
                           class="hover:text-blue-400 transition-colors">
                            {{ page_content('footer.terms_text', 'Conditions d\'utilisation') }}
                        </a>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </footer>

    {{-- Scripts Stack --}}
    @stack('scripts')

    {{-- WhatsApp Button DYNAMIQUE --}}
    @php
        $whatsappNumber = page_content('contact.whatsapp', '2693643431');
        $whatsappClean = preg_replace('/[^0-9]/', '', $whatsappNumber);
        $whatsappMessage = page_content('whatsapp.default_message', 'Bonjour, je suis intéressé par vos services de géomatique.');
    @endphp
    
    <a href="https://wa.me/{{ $whatsappClean }}?text={{ urlencode($whatsappMessage) }}"
       target="_blank"
       rel="noopener noreferrer"
       class="fixed bottom-24 right-6 w-14 h-14 bg-emerald-500 hover:bg-emerald-600 text-white rounded-full shadow-2xl flex items-center justify-center transition-all duration-300 hover:scale-110 z-40 group"
       aria-label="{{ page_content('whatsapp.aria_label', 'Contactez-nous sur WhatsApp') }}"
       x-data="{ show: false }"
       x-show="show"
       x-cloak
       @scroll.window="show = window.pageYOffset > 300"
       x-transition:enter="transition ease-out duration-300"
       x-transition:enter-start="opacity-0 transform scale-0"
       x-transition:enter-end="opacity-100 transform scale-100">
        
        <span class="absolute inset-0 rounded-full bg-emerald-500 opacity-60 pulse-ring"></span>
        
        <svg class="w-7 h-7 relative z-10" fill="currentColor" viewBox="0 0 24 24">
            <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L0 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.890-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z"/>
        </svg>
        
        <span class="absolute right-full mr-3 top-1/2 -translate-y-1/2 px-3 py-2 bg-slate-900 text-white text-sm rounded-lg whitespace-nowrap opacity-0 group-hover:opacity-100 transition-opacity duration-200 pointer-events-none shadow-lg">
            {{ page_content('whatsapp.tooltip', 'Discutez avec nous') }}
            <span class="absolute left-full top-1/2 -translate-y-1/2 border-4 border-transparent border-l-slate-900"></span>
        </span>
    </a>

    {{-- Scroll to Top Button --}}
    <button x-data="{ show: false }" 
            x-show="show" 
            x-cloak
            @scroll.window="show = window.pageYOffset > 300"
            @click="window.scrollTo({ top: 0, behavior: 'smooth' })"
            class="fixed bottom-6 right-6 w-12 h-12 text-white rounded-full shadow-lg flex items-center justify-center transition-all duration-300 hover:scale-110 z-40"
            :class="darkMode ? 'bg-blue-700 hover:bg-blue-600' : 'bg-gradient-to-r from-blue-700 via-indigo-700 to-violet-700 hover:from-blue-800 hover:via-indigo-800 hover:to-violet-800'"
            :aria-label="'{{ page_content('accessibility.back_to_top', 'Retour en haut') }}'">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 10l7-7m0 0l7 7m-7-7v18"/>
        </svg>
    </button>
</body>
</html>
