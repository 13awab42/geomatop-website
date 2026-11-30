<!DOCTYPE html>
<html lang="fr" class="scroll-smooth h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Dashboard') – Administration GEOMATOP</title>

    <!-- Favicon -->
    <link rel="icon" href="/favicon.ico">
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    @livewireStyles
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <style>
        * {
            font-family: 'Inter', sans-serif;
        }
        
        .sidebar-link {
            @apply flex items-center px-4 py-3 rounded-lg transition-all duration-200 ease-in-out;
            @apply hover:bg-white/10 hover:translate-x-1 hover:shadow-lg;
            @apply active:scale-95;
        }
        
        .sidebar-link.active {
            @apply bg-white text-blue-900 font-semibold shadow-xl;
        }
        
        .sidebar-link i {
            @apply w-5 text-center mr-3;
        }
        
        .nav-category {
            @apply flex items-center space-x-2 px-3 py-2 mb-2 mt-4;
            @apply bg-gradient-to-r from-blue-800/30 to-transparent;
            @apply border-l-4 border-blue-400;
            @apply rounded-r-lg;
        }
        
        .nav-category:first-child {
            @apply mt-0;
        }
        
        .nav-category-icon {
            @apply w-8 h-8 rounded-lg flex items-center justify-center;
            @apply bg-gradient-to-br from-blue-400 to-blue-500;
            @apply shadow-md;
        }
        
        .nav-category-title {
            @apply text-xs font-bold uppercase tracking-wider text-blue-200;
            @apply flex-1;
        }
        
        /* Scrollbar personnalisée */
        ::-webkit-scrollbar {
            width: 8px;
            height: 8px;
        }
        
        ::-webkit-scrollbar-track {
            background: #f1f5f9;
        }
        
        ::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 4px;
        }
        
        ::-webkit-scrollbar-thumb:hover {
            background: #94a3b8;
        }
        
        /* Scrollbar pour sidebar */
        .sidebar-scroll::-webkit-scrollbar {
            width: 6px;
        }
        
        .sidebar-scroll::-webkit-scrollbar-track {
            background: transparent;
        }
        
        .sidebar-scroll::-webkit-scrollbar-thumb {
            background: rgba(255, 255, 255, 0.2);
            border-radius: 3px;
        }
        
        .sidebar-scroll::-webkit-scrollbar-thumb:hover {
            background: rgba(255, 255, 255, 0.3);
        }
        
        /* Animation d'entrée */
        @keyframes slideInRight {
            from {
                opacity: 0;
                transform: translateX(20px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }
        
        .animate-slide-in {
            animation: slideInRight 0.3s ease-out;
        }
        
        /* Animation pour les catégories */
        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(-5px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .nav-category {
            animation: fadeIn 0.4s ease-out;
        }
    </style>
    
    @stack('styles')
</head>

<body class="bg-gradient-to-br from-gray-50 via-blue-50 to-indigo-50 antialiased h-full overflow-hidden">

<div class="flex h-full">

    <!-- Sidebar Desktop -->
    <aside class="w-72 bg-gradient-to-b from-blue-950 via-blue-900 to-blue-800 text-white hidden lg:flex flex-col shadow-2xl relative overflow-hidden">
        
        <!-- Effet de fond décoratif -->
        <div class="absolute inset-0 bg-gradient-to-br from-blue-400/10 via-transparent to-purple-400/10 pointer-events-none"></div>
        <div class="absolute -top-24 -right-24 w-96 h-96 bg-blue-500/10 rounded-full blur-3xl pointer-events-none"></div>
        <div class="absolute -bottom-24 -left-24 w-96 h-96 bg-purple-500/10 rounded-full blur-3xl pointer-events-none"></div>
        
        <!-- Logo et branding (Fixe en haut) -->
        <div class="relative p-6 border-b border-white/10 flex-shrink-0">
            <div class="flex items-center space-x-3 mb-2">
                <div class="w-12 h-12 bg-gradient-to-br from-blue-400 to-blue-600 rounded-xl flex items-center justify-center shadow-lg transform hover:scale-110 transition-transform duration-300">
                    <i class="fas fa-globe-africa text-white text-xl"></i>
                </div>
                <div>
                    <h1 class="text-2xl font-bold tracking-tight bg-gradient-to-r from-white to-blue-200 bg-clip-text text-transparent">
                        GEOMATOP
                    </h1>
                    <p class="text-xs text-blue-300 font-medium">Comores</p>
                </div>
            </div>
            <div class="mt-4 px-3 py-2 bg-white/5 rounded-lg border border-white/10 backdrop-blur-sm">
                <p class="text-xs text-blue-200">Espace Administration</p>
            </div>
        </div>

        <!-- Navigation (Scrollable) -->
        <nav class="flex-1 p-4 text-sm font-medium overflow-y-auto sidebar-scroll">

            <!-- Dashboard -->
            <a href="{{ route('admin.dashboard') }}" class="sidebar-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <i class="fas fa-chart-line"></i>
                <span>Tableau de bord</span>
            </a>

            <!-- Section: Contenu du site -->
            <div class="nav-category">
                <div class="nav-category-icon">
                    <i class="fas fa-layer-group text-white text-sm"></i>
                </div>
                <span class="nav-category-title">Contenu du site</span>
            </div>

            <div class="space-y-1">
                <a href="{{ route('admin.services.index') }}" class="sidebar-link {{ request()->routeIs('admin.services.*') ? 'active' : '' }}">
                    <i class="fas fa-briefcase"></i>
                    <span>Services</span>
                </a>

                <a href="{{ route('admin.projets.index') }}" class="sidebar-link {{ request()->routeIs('admin.projets.*') ? 'active' : '' }}">
                    <i class="fas fa-project-diagram"></i>
                    <span>Projets</span>
                </a>

                <a href="{{ route('admin.articles.index') }}" class="sidebar-link {{ request()->routeIs('admin.articles.*') ? 'active' : '' }}">
                    <i class="fas fa-newspaper"></i>
                    <span>Articles</span>
                </a>
            </div>

            <!-- Section: Communication -->
            <div class="nav-category">
                <div class="nav-category-icon">
                    <i class="fas fa-bullhorn text-white text-sm"></i>
                </div>
                <span class="nav-category-title">Communication</span>
            </div>

            <div class="space-y-1">
                <a href="{{ route('admin.contacts.index') }}" class="sidebar-link {{ request()->routeIs('admin.contacts.*') ? 'active' : '' }}">
                    <i class="fas fa-envelope"></i>
                    <span>Messages</span>
                    @php
                        try {
                            $unreadCount = \App\Models\Contact::whereNull('lu')->count();
                        } catch (\Exception $e) {
                            $unreadCount = 0;
                        }
                    @endphp
                    @if($unreadCount > 0)
                        <span class="ml-auto bg-red-500 text-white text-xs px-2 py-0.5 rounded-full shadow-lg animate-pulse">{{ $unreadCount }}</span>
                    @endif
                </a>

                <a href="{{ route('admin.newsletters.index') }}" 
                   class="sidebar-link {{ request()->routeIs('admin.newsletters.*') ? 'active' : '' }}">
                    <i class="fas fa-paper-plane"></i>
                    <span>Newsletter</span>
                </a>
            </div>

            <!-- Section: Pages & Médias -->
            <div class="nav-category">
                <div class="nav-category-icon">
                    <i class="fas fa-palette text-white text-sm"></i>
                </div>
                <span class="nav-category-title">Pages & Médias</span>
            </div>

            <div class="space-y-1">
                <a href="{{ route('admin.page-contents.index') }}" class="sidebar-link {{ request()->routeIs('admin.page-contents.*') ? 'active' : '' }}">
                    <i class="fas fa-file-alt"></i>
                    <span>Contenus de pages</span>
                </a>

                <a href="{{ route('admin.medias.index') }}" class="sidebar-link {{ request()->routeIs('admin.medias.*') ? 'active' : '' }}">
                    <i class="fas fa-images"></i>
                    <span>Médiathèque</span>
                </a>
            </div>

        </nav>

        <!-- User profile et déconnexion (Fixe en bas) -->
        <div class="relative p-4 border-t border-white/10 bg-white/5 backdrop-blur-sm flex-shrink-0">
            <div class="flex items-center space-x-3 mb-3">
                <div class="w-10 h-10 bg-gradient-to-br from-blue-400 to-blue-600 rounded-full flex items-center justify-center shadow-lg">
                    <i class="fas fa-user text-white"></i>
                </div>
                <div class="flex-1 min-w-0">
                    <p class="text-sm font-semibold text-white truncate">{{ Auth::user()->name ?? 'Administrateur' }}</p>
                    <p class="text-xs text-blue-300 truncate">{{ Auth::user()->email ?? 'admin@geomatop.com' }}</p>
                </div>
            </div>
            
            <form method="POST" action="{{ route('logout') }}" class="w-full">
                @csrf
                <button type="submit" class="w-full flex items-center justify-center px-4 py-2.5 bg-red-500/20 hover:bg-red-500/30 border border-red-500/50 text-red-200 hover:text-white rounded-lg transition-all duration-200 text-sm font-medium group">
                    <i class="fas fa-sign-out-alt mr-2 group-hover:translate-x-1 transition-transform"></i>
                    Déconnexion
                </button>
            </form>
            
            <div class="mt-3 text-center">
                <p class="text-xs text-blue-300">© {{ date('Y') }} GEOMATOP</p>
                <p class="text-xs text-blue-400/60">Tous droits réservés</p>
            </div>
        </div>
    </aside>

    <!-- Mobile menu button -->
    <div class="lg:hidden fixed top-4 left-4 z-50">
        <button id="mobile-menu-btn" class="p-3 bg-blue-900 text-white rounded-xl shadow-lg hover:bg-blue-800 transition-colors">
            <i class="fas fa-bars"></i>
        </button>
    </div>

    <!-- Mobile sidebar overlay -->
    <div id="mobile-sidebar" class="lg:hidden fixed inset-0 bg-black/50 backdrop-blur-sm z-40 hidden">
        <div class="w-80 h-full bg-gradient-to-b from-blue-950 via-blue-900 to-blue-800 text-white flex flex-col transform -translate-x-full transition-transform duration-300" id="mobile-sidebar-content">
            
            <!-- Header mobile -->
            <div class="p-6 border-b border-white/10 flex-shrink-0">
                <div class="flex items-center justify-between mb-4">
                    <div class="flex items-center space-x-3">
                        <div class="w-12 h-12 bg-gradient-to-br from-blue-400 to-blue-600 rounded-xl flex items-center justify-center">
                            <i class="fas fa-globe-africa text-white text-xl"></i>
                        </div>
                        <div>
                            <h1 class="text-xl font-bold text-white">GEOMATOP</h1>
                            <p class="text-xs text-blue-300">Comores</p>
                        </div>
                    </div>
                    <button id="close-mobile-menu" class="text-white hover:bg-white/10 p-2 rounded-lg">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
            </div>
            
            <!-- Navigation mobile (scrollable) -->
            <nav class="flex-1 p-4 text-sm font-medium overflow-y-auto sidebar-scroll">
                <!-- Dashboard -->
                <a href="{{ route('admin.dashboard') }}" class="sidebar-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    <i class="fas fa-chart-line"></i>
                    <span>Tableau de bord</span>
                </a>

                <!-- Section: Contenu du site -->
                <div class="nav-category">
                    <div class="nav-category-icon">
                        <i class="fas fa-layer-group text-white text-sm"></i>
                    </div>
                    <span class="nav-category-title">Contenu du site</span>
                </div>

                <div class="space-y-1">
                    <a href="{{ route('admin.services.index') }}" class="sidebar-link">
                        <i class="fas fa-briefcase"></i>
                        <span>Services</span>
                    </a>
                    <a href="{{ route('admin.projets.index') }}" class="sidebar-link">
                        <i class="fas fa-project-diagram"></i>
                        <span>Projets</span>
                    </a>
                    <a href="{{ route('admin.articles.index') }}" class="sidebar-link">
                        <i class="fas fa-newspaper"></i>
                        <span>Articles</span>
                    </a>
                </div>

                <!-- Section: Communication -->
                <div class="nav-category">
                    <div class="nav-category-icon">
                        <i class="fas fa-bullhorn text-white text-sm"></i>
                    </div>
                    <span class="nav-category-title">Communication</span>
                </div>

                <div class="space-y-1">
                    <a href="{{ route('admin.contacts.index') }}" class="sidebar-link">
                        <i class="fas fa-envelope"></i>
                        <span>Messages</span>
                        @if($unreadCount ?? 0 > 0)
                            <span class="ml-auto bg-red-500 text-white text-xs px-2 py-0.5 rounded-full shadow-lg animate-pulse">{{ $unreadCount }}</span>
                        @endif
                    </a>
                    <a href="{{ route('admin.newsletters.index') }}" class="sidebar-link">
                        <i class="fas fa-paper-plane"></i>
                        <span>Newsletter</span>
                    </a>
                </div>

                <!-- Section: Pages & Médias -->
                <div class="nav-category">
                    <div class="nav-category-icon">
                        <i class="fas fa-palette text-white text-sm"></i>
                    </div>
                    <span class="nav-category-title">Pages & Médias</span>
                </div>

                <div class="space-y-1">
                    <a href="{{ route('admin.page-contents.index') }}" class="sidebar-link">
                        <i class="fas fa-file-alt"></i>
                        <span>Contenus de pages</span>
                    </a>
                    <a href="{{ route('admin.medias.index') }}" class="sidebar-link">
                        <i class="fas fa-images"></i>
                        <span>Médiathèque</span>
                    </a>
                </div>
            </nav>

            <!-- Footer mobile (fixe en bas) -->
            <div class="p-4 border-t border-white/10 bg-white/5 backdrop-blur-sm flex-shrink-0">
                <div class="flex items-center space-x-3 mb-3">
                    <div class="w-10 h-10 bg-gradient-to-br from-blue-400 to-blue-600 rounded-full flex items-center justify-center">
                        <i class="fas fa-user text-white"></i>
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-semibold text-white truncate">{{ Auth::user()->name ?? 'Administrateur' }}</p>
                        <p class="text-xs text-blue-300 truncate">{{ Auth::user()->email ?? 'admin@geomatop.com' }}</p>
                    </div>
                </div>
                
                <form method="POST" action="{{ route('logout') }}" class="w-full">
                    @csrf
                    <button type="submit" class="w-full flex items-center justify-center px-4 py-2 bg-red-500/20 hover:bg-red-500/30 border border-red-500/50 text-red-200 hover:text-white rounded-lg transition-all duration-200 text-sm font-medium">
                        <i class="fas fa-sign-out-alt mr-2"></i>
                        Déconnexion
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <main class="flex-1 flex flex-col h-full overflow-hidden">
        
        <!-- Top bar -->
        <header class="bg-white/80 backdrop-blur-md border-b border-gray-200 shadow-sm flex-shrink-0">
            <div class="px-6 lg:px-10 py-4">
                <div class="flex items-center justify-between">
                    <div>
                        <h2 class="text-2xl font-bold text-gray-900">@yield('page-title', 'Dashboard')</h2>
                        <p class="text-sm text-gray-600 mt-1">@yield('page-description', 'Bienvenue dans votre espace d\'administration')</p>
                    </div>
                    
                    <div class="flex items-center space-x-4">
                        <!-- Notifications -->
                        <button class="relative p-2 text-gray-600 hover:text-gray-900 hover:bg-gray-100 rounded-lg transition-colors">
                            <i class="fas fa-bell text-xl"></i>
                            @if(isset($unreadCount) && $unreadCount > 0)
                                <span class="absolute top-1 right-1 w-2 h-2 bg-red-500 rounded-full animate-pulse"></span>
                            @endif
                        </button>
                        
                        <!-- Quick actions -->
                        <a href="{{ route('home') }}" target="_blank" class="hidden md:flex items-center px-4 py-2 bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 text-white rounded-lg shadow-md hover:shadow-lg transition-all duration-200 text-sm font-medium group">
                            <i class="fas fa-eye mr-2 group-hover:scale-110 transition-transform"></i>
                            Voir le site
                        </a>
                    </div>
                </div>
            </div>
        </header>

        <!-- Content Area (Scrollable) -->
        <div class="flex-1 overflow-y-auto">
            <div class="p-6 lg:p-10">
                <div class="animate-slide-in">
                    
                    <!-- Alerts -->
                    @if(session('success'))
                        <div class="mb-6 bg-green-50 border-l-4 border-green-500 rounded-lg p-4 shadow-md flex items-start space-x-3">
                            <i class="fas fa-check-circle text-green-500 text-xl mt-0.5"></i>
                            <div class="flex-1">
                                <h4 class="text-green-900 font-semibold">Succès !</h4>
                                <p class="text-green-700 text-sm mt-1">{{ session('success') }}</p>
                            </div>
                            <button onclick="this.parentElement.remove()" class="text-green-500 hover:text-green-700">
                                <i class="fas fa-times"></i>
                            </button>
                        </div>
                    @endif

                    @if(session('error'))
                        <div class="mb-6 bg-red-50 border-l-4 border-red-500 rounded-lg p-4 shadow-md flex items-start space-x-3">
                            <i class="fas fa-exclamation-circle text-red-500 text-xl mt-0.5"></i>
                            <div class="flex-1">
                                <h4 class="text-red-900 font-semibold">Erreur</h4>
                                <p class="text-red-700 text-sm mt-1">{{ session('error') }}</p>
                            </div>
                            <button onclick="this.parentElement.remove()" class="text-red-500 hover:text-red-700">
                                <i class="fas fa-times"></i>
                            </button>
                        </div>
                    @endif

                    @if($errors->any())
                        <div class="mb-6 bg-red-50 border-l-4 border-red-500 rounded-lg p-4 shadow-md">
                            <div class="flex items-start space-x-3">
                                <i class="fas fa-exclamation-triangle text-red-500 text-xl mt-0.5"></i>
                                <div class="flex-1">
                                    <h4 class="text-red-900 font-semibold mb-2">Des erreurs ont été détectées</h4>
                                    <ul class="list-disc list-inside text-red-700 text-sm space-y-1">
                                        @foreach($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            </div>
                        </div>
                    @endif

                    <!-- Main content -->
                    @yield('content')
                </div>
            </div>

            <!-- Footer -->
            <footer class="bg-white/80 backdrop-blur-md border-t border-gray-200 px-6 lg:px-10 py-4 flex-shrink-0">
                <div class="flex flex-col md:flex-row items-center justify-between text-sm text-gray-600">
                    <p>© {{ date('Y') }} <span class="font-semibold text-blue-900">GEOMATOP</span> – Tous droits réservés</p>
                    <div class="flex items-center space-x-6 mt-2 md:mt-0">
                        <a href="#" class="hover:text-blue-600 transition-colors">Documentation</a>
                        <a href="#" class="hover:text-blue-600 transition-colors">Support</a>
                        <a href="#" class="hover:text-blue-600 transition-colors">Version 1.0.0</a>
                    </div>
                </div>
            </footer>
        </div>
    </main>

</div>

@livewireScripts

<!-- Mobile menu script -->
<script>
    // Mobile menu toggle
    const mobileMenuBtn = document.getElementById('mobile-menu-btn');
    const mobileSidebar = document.getElementById('mobile-sidebar');
    const mobileSidebarContent = document.getElementById('mobile-sidebar-content');
    const closeMobileMenu = document.getElementById('close-mobile-menu');
    
    if (mobileMenuBtn) {
        mobileMenuBtn.addEventListener('click', () => {
            mobileSidebar.classList.remove('hidden');
            setTimeout(() => {
                mobileSidebarContent.classList.remove('-translate-x-full');
            }, 10);
        });
    }
    
    if (closeMobileMenu) {
        closeMobileMenu.addEventListener('click', () => {
            mobileSidebarContent.classList.add('-translate-x-full');
            setTimeout(() => {
                mobileSidebar.classList.add('hidden');
            }, 300);
        });
    }
    
    if (mobileSidebar) {
        mobileSidebar.addEventListener('click', (e) => {
            if (e.target === mobileSidebar) {
                mobileSidebarContent.classList.add('-translate-x-full');
                setTimeout(() => {
                    mobileSidebar.classList.add('hidden');
                }, 300);
            }
        });
    }
    
    // Auto-hide alerts after 5 seconds
    setTimeout(() => {
        const alerts = document.querySelectorAll('[class*="bg-green-50"], [class*="bg-red-50"]');
        alerts.forEach(alert => {
            alert.style.opacity = '0';
            alert.style.transition = 'opacity 0.3s';
            setTimeout(() => alert.remove(), 300);
        });
    }, 5000);
</script>

@stack('scripts')
</body>
</html>
