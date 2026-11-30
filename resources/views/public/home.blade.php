@extends('layouts.public')

@section('title', page_content('home.meta_title', 'Accueil – Geomatop | Expert en Géomatique aux Comores'))
@section('meta_description', page_content('home.meta_description', 'Experts en cartographie, SIG et analyse spatiale aux Comores. Solutions professionnelles pour vos projets géospatiaux.'))

@push('styles')
<style>
    @keyframes fadeInUp {
        0% { opacity: 0; transform: translateY(30px); }
        100% { opacity: 1; transform: translateY(0); }
    }
    
    @keyframes float {
        0%, 100% { transform: translateY(0px); }
        50% { transform: translateY(-20px); }
    }
    
    @keyframes scaleIn {
        0% { opacity: 0; transform: scale(0.9); }
        100% { opacity: 1; transform: scale(1); }
    }
    
    @keyframes slideInRight {
        0% { opacity: 0; transform: translateX(30px); }
        100% { opacity: 1; transform: translateX(0); }
    }
    
    .animate-fadeInUp { animation: fadeInUp 0.8s ease-out forwards; }
    .animate-float { animation: float 4s ease-in-out infinite; }
    .animate-scaleIn { animation: scaleIn 0.6s ease-out forwards; }
    .animate-slideInRight { animation: slideInRight 0.8s ease-out forwards; }
    
    .gradient-text {
        background: linear-gradient(135deg, #3B82F6 0%, #4F46E5 50%, #7C3AED 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }
    
    .service-card {
        transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    }
    
    .service-card:hover {
        transform: translateY(-12px);
        box-shadow: 0 30px 60px -12px rgba(0, 0, 0, 0.2);
    }
    
    .stat-item {
        transition: all 0.3s ease;
    }
    
    .stat-item:hover {
        transform: scale(1.05);
    }
</style>
@endpush

@section('content')

<!-- ============================================ -->
<!-- HERO SECTION -->
<!-- ============================================ -->
<section class="relative py-20 lg:py-32 overflow-hidden" :class="darkMode ? 'bg-slate-900' : 'bg-slate-50'">

    <!-- Particules -->
    <div class="absolute inset-0 overflow-hidden pointer-events-none">
        <div class="absolute -top-40 -right-40 w-96 h-96 rounded-full bg-gradient-to-r from-blue-400/15 to-violet-400/15 animate-float"></div>
        <div class="absolute -bottom-40 -left-40 w-96 h-96 rounded-full bg-gradient-to-r from-indigo-400/10 to-blue-400/10 animate-float" style="animation-delay: 2s;"></div>
        <div class="absolute top-1/2 left-1/2 w-72 h-72 rounded-full bg-gradient-to-r from-violet-400/8 to-indigo-400/8 animate-float" style="animation-delay: 1s;"></div>
    </div>

    <div class="relative max-w-7xl mx-auto px-6">
        <div class="grid lg:grid-cols-2 gap-16 items-center">

            <!-- TEXTE -->
            <div class="space-y-8 animate-fadeInUp">

                <!-- Badge -->
                <div class="inline-flex items-center px-4 py-2 rounded-full text-sm font-semibold"
                     :class="darkMode ? 'bg-blue-900/40 text-blue-300 ring-1 ring-blue-700/50' : 'bg-blue-50 text-blue-700 ring-1 ring-blue-200'">
                    <span class="w-2 h-2 bg-blue-500 rounded-full mr-2 animate-pulse"></span>
                    {{ page_content('home.hero.badge', 'Géomatique & SIG') }}
                </div>

                <!-- Titre -->
                <h1 class="text-4xl sm:text-5xl lg:text-6xl xl:text-7xl font-bold leading-tight"
                    :class="darkMode ? 'text-white' : 'text-slate-900'">
                    {!! page_content('home.hero.title', 'Solutions professionnelles en <span class="gradient-text">Topographie</span> et analyse spatiale') !!}
                </h1>

                <!-- Description -->
                <p class="text-lg sm:text-xl leading-relaxed max-w-2xl"
                   :class="darkMode ? 'text-slate-300' : 'text-slate-600'">
                    {!! page_content('home.hero.description', '<strong>Geomatop</strong> accompagne les institutions publiques et entreprises dans la collecte, analyse et visualisation de données géospatiales.') !!}
                </p>

                <!-- CTA -->
                <div class="flex flex-wrap gap-4">
                    <a href="{{ page_content('home.hero.cta_primary_link', route('contact.create')) }}"
                       class="group inline-flex items-center px-8 py-4 bg-gradient-to-r from-blue-700 via-indigo-700 to-violet-700 hover:from-blue-800 hover:via-indigo-800 hover:to-violet-800 text-white font-semibold rounded-full shadow-xl hover:shadow-2xl hover:shadow-blue-900/30 transform hover:scale-105 transition-all duration-300">
                        <svg class="w-5 h-5 mr-2 group-hover:rotate-12 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
                        </svg>
                        {{ page_content('home.hero.cta_primary_text', 'Nous contacter') }}
                    </a>

                    <a href="{{ page_content('home.hero.cta_secondary_link', url('/services')) }}"
                       class="inline-flex items-center px-8 py-4 font-semibold rounded-full shadow-lg hover:shadow-xl border-2 transition-all duration-300"
                       :class="darkMode ? 'bg-slate-800 text-slate-100 border-slate-700 hover:border-blue-500 hover:text-blue-400' : 'bg-white text-slate-800 border-slate-200 hover:border-blue-500 hover:text-blue-700'">
                        {{ page_content('home.hero.cta_secondary_text', 'Nos services') }}
                        <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                        </svg>
                    </a>
                </div>

                <!-- Stats -->
                <div class="grid grid-cols-3 gap-6 pt-8 border-t"
                     :class="darkMode ? 'border-slate-700' : 'border-slate-200'">
                    <div class="text-center">
                        <div class="text-3xl font-bold text-blue-600 dark:text-blue-400">{{ page_content('home.hero.stat1_number', '10+') }}</div>
                        <div class="text-sm" :class="darkMode ? 'text-slate-400' : 'text-slate-500'">{{ page_content('home.hero.stat1_label', 'Projets') }}</div>
                    </div>
                    <div class="text-center">
                        <div class="text-3xl font-bold text-emerald-600 dark:text-emerald-400">{{ page_content('home.hero.stat2_number', '5+') }}</div>
                        <div class="text-sm" :class="darkMode ? 'text-slate-400' : 'text-slate-500'">{{ page_content('home.hero.stat2_label', 'Années') }}</div>
                    </div>
                    <div class="text-center">
                        <div class="text-3xl font-bold text-violet-600 dark:text-violet-400">{{ page_content('home.hero.stat3_number', '100%') }}</div>
                        <div class="text-sm" :class="darkMode ? 'text-slate-400' : 'text-slate-500'">{{ page_content('home.hero.stat3_label', 'Précision') }}</div>
                    </div>
                </div>
            </div>

            <!-- VISUEL -->
            <div class="relative animate-slideInRight">
                @php
                    $heroMedia = page_media('home.hero.image');
                    $heroImageUrl = page_content('home.hero.image_url');
                @endphp

                <div class="relative group">
                    <div class="absolute -inset-6 bg-gradient-to-r from-blue-500/15 to-violet-500/15 rounded-3xl blur-3xl"></div>
                    <div class="relative rounded-3xl h-64 sm:h-80 lg:h-[500px] overflow-hidden border shadow-2xl"
                         :class="darkMode ? 'border-slate-700/60' : 'border-slate-200/80'">

                        @if($heroMedia)
                            <img src="{{ asset('storage/' . $heroMedia->fichier) }}"
                                 alt="{{ $heroMedia->alt ?? page_content('home.hero.image_alt', 'Expert en géomatique') }}"
                                 class="w-full h-full object-cover">
                        @elseif($heroImageUrl)
                            <img src="{{ $heroImageUrl }}"
                                 alt="{{ page_content('home.hero.image_alt', 'Expert en géomatique') }}"
                                 class="w-full h-full object-cover">
                        @else
                            <div class="w-full h-full flex items-center justify-center"
                                 :class="darkMode ? 'bg-gradient-to-br from-blue-900/40 to-indigo-900/40' : 'bg-gradient-to-br from-blue-50 to-indigo-50'">
                                <svg class="w-48 h-48" :class="darkMode ? 'text-blue-800' : 'text-blue-200'" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="0.5" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"/>
                                </svg>
                            </div>
                        @endif

                        <!-- Badge flottant -->
                        <div class="absolute bottom-6 left-6 right-6 rounded-2xl p-5 shadow-xl backdrop-blur-md border"
                             :class="darkMode ? 'bg-slate-900/90 border-slate-700/50' : 'bg-white/90 border-white/50'">
                            <div class="flex items-center space-x-4">
                                <div class="w-11 h-11 bg-gradient-to-br from-blue-600 via-indigo-600 to-violet-700 rounded-full flex items-center justify-center flex-shrink-0">
                                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                </div>
                                <div>
                                    <p class="text-sm font-semibold" :class="darkMode ? 'text-white' : 'text-slate-900'">
                                        {{ page_content('home.hero.badge_title', 'Expertise reconnue') }}
                                    </p>
                                    <p class="text-xs" :class="darkMode ? 'text-slate-400' : 'text-slate-500'">
                                        {{ page_content('home.hero.badge_subtitle', 'Cartographie & SIG') }}
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ============================================ -->
<!-- SERVICES / EXPERTISES -->
<!-- ============================================ -->
<section class="py-20" :class="darkMode ? 'bg-slate-800' : 'bg-white'">
    <div class="max-w-7xl mx-auto px-6">

        <div class="text-center max-w-3xl mx-auto mb-16 animate-fadeInUp">
            <h2 class="text-3xl sm:text-4xl lg:text-5xl font-bold mb-4"
                :class="darkMode ? 'text-white' : 'text-slate-900'">
                {{ page_content('home.services.title', 'Nos expertises') }}
            </h2>
            <p class="text-lg sm:text-xl" :class="darkMode ? 'text-slate-300' : 'text-slate-600'">
                {{ page_content('home.services.description', 'Une maîtrise complète de la chaîne géospatiale, de la donnée brute à l\'aide à la décision.') }}
            </p>
        </div>

        <div class="grid md:grid-cols-3 gap-8">

            <!-- Service 1 -->
            <div class="service-card p-8 rounded-3xl shadow-lg border animate-scaleIn"
                 :class="darkMode ? 'bg-slate-900 border-slate-700/60' : 'bg-slate-50 border-slate-200'">
                @php $service1Icon = page_media('home.services.service1.icon'); @endphp
                <div class="w-16 h-16 bg-blue-100 dark:bg-blue-900/30 rounded-2xl flex items-center justify-center mb-6 overflow-hidden">
                    @if($service1Icon)
                        <img src="{{ asset('storage/' . $service1Icon->fichier) }}" alt="{{ $service1Icon->alt ?? '' }}" class="w-8 h-8 object-contain">
                    @else
                        <svg class="w-8 h-8 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"/>
                        </svg>
                    @endif
                </div>
                <h3 class="font-bold text-2xl mb-3" :class="darkMode ? 'text-white' : 'text-slate-900'">
                    {{ page_content('home.services.service1.title', 'Cartographie SIG') }}
                </h3>
                <p class="leading-relaxed mb-6" :class="darkMode ? 'text-slate-300' : 'text-slate-600'">
                    {{ page_content('home.services.service1.description', 'Conception de cartes thématiques, interactives et analytiques adaptées aux besoins institutionnels et opérationnels.') }}
                </p>
                <a href="{{ page_content('home.services.service1.link', route('services')) }}"
                   class="inline-flex items-center font-semibold transition-colors"
                   :class="darkMode ? 'text-blue-400 hover:text-blue-300' : 'text-blue-700 hover:text-blue-800'">
                    {{ page_content('home.services.service1.link_text', 'En savoir plus') }}
                    <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                    </svg>
                </a>
            </div>

            <!-- Service 2 -->
            <div class="service-card p-8 rounded-3xl shadow-lg border animate-scaleIn" style="animation-delay: 0.1s;"
                 :class="darkMode ? 'bg-slate-900 border-slate-700/60' : 'bg-slate-50 border-slate-200'">
                @php $service2Icon = page_media('home.services.service2.icon'); @endphp
                <div class="w-16 h-16 bg-emerald-100 dark:bg-emerald-900/30 rounded-2xl flex items-center justify-center mb-6 overflow-hidden">
                    @if($service2Icon)
                        <img src="{{ asset('storage/' . $service2Icon->fichier) }}" alt="{{ $service2Icon->alt ?? '' }}" class="w-8 h-8 object-contain">
                    @else
                        <svg class="w-8 h-8 text-emerald-600 dark:text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                        </svg>
                    @endif
                </div>
                <h3 class="font-bold text-2xl mb-3" :class="darkMode ? 'text-white' : 'text-slate-900'">
                    {{ page_content('home.services.service2.title', 'Analyse spatiale') }}
                </h3>
                <p class="leading-relaxed mb-6" :class="darkMode ? 'text-slate-300' : 'text-slate-600'">
                    {{ page_content('home.services.service2.description', 'Études géographiques, diagnostics territoriaux, modélisation spatiale et aide à la prise de décision.') }}
                </p>
                <a href="{{ page_content('home.services.service2.link', route('services')) }}"
                   class="inline-flex items-center font-semibold transition-colors"
                   :class="darkMode ? 'text-blue-400 hover:text-blue-300' : 'text-blue-700 hover:text-blue-800'">
                    {{ page_content('home.services.service2.link_text', 'En savoir plus') }}
                    <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                    </svg>
                </a>
            </div>

            <!-- Service 3 -->
            <div class="service-card p-8 rounded-3xl shadow-lg border animate-scaleIn" style="animation-delay: 0.2s;"
                 :class="darkMode ? 'bg-slate-900 border-slate-700/60' : 'bg-slate-50 border-slate-200'">
                @php $service3Icon = page_media('home.services.service3.icon'); @endphp
                <div class="w-16 h-16 bg-violet-100 dark:bg-violet-900/30 rounded-2xl flex items-center justify-center mb-6 overflow-hidden">
                    @if($service3Icon)
                        <img src="{{ asset('storage/' . $service3Icon->fichier) }}" alt="{{ $service3Icon->alt ?? '' }}" class="w-8 h-8 object-contain">
                    @else
                        <svg class="w-8 h-8 text-violet-600 dark:text-violet-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 7v10c0 2.21 3.582 4 8 4s8-1.79 8-4V7M4 7c0 2.21 3.582 4 8 4s8-1.79 8-4M4 7c0-2.21 3.582-4 8-4s8 1.79 8 4m0 5c0 2.21-3.582 4-8 4s-8-1.79-8-4"/>
                        </svg>
                    @endif
                </div>
                <h3 class="font-bold text-2xl mb-3" :class="darkMode ? 'text-white' : 'text-slate-900'">
                    {{ page_content('home.services.service3.title', 'Gestion de données') }}
                </h3>
                <p class="leading-relaxed mb-6" :class="darkMode ? 'text-slate-300' : 'text-slate-600'">
                    {{ page_content('home.services.service3.description', 'Structuration, traitement et visualisation de bases de données géospatiales fiables et exploitables.') }}
                </p>
                <a href="{{ page_content('home.services.service3.link', route('services')) }}"
                   class="inline-flex items-center font-semibold transition-colors"
                   :class="darkMode ? 'text-blue-400 hover:text-blue-300' : 'text-blue-700 hover:text-blue-800'">
                    {{ page_content('home.services.service3.link_text', 'En savoir plus') }}
                    <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                    </svg>
                </a>
            </div>
        </div>
    </div>
</section>

<!-- ============================================ -->
<!-- STATISTIQUES -->
<!-- ============================================ -->
<section class="py-16 sm:py-20 border-y" :class="darkMode ? 'bg-slate-900 border-slate-700/60' : 'bg-slate-50 border-slate-200'">
    <div class="max-w-7xl mx-auto px-6">
        <div class="grid grid-cols-2 md:grid-cols-4 gap-6 sm:gap-8 text-center">
            <div class="stat-item">
                <div class="text-4xl sm:text-5xl font-bold text-blue-600 dark:text-blue-400 mb-2">{{ page_content('home.stats.stat1_number', '10+') }}</div>
                <div class="text-sm sm:text-base font-medium" :class="darkMode ? 'text-slate-400' : 'text-slate-600'">{{ page_content('home.stats.stat1_label', 'Projets réalisés') }}</div>
            </div>
            <div class="stat-item">
                <div class="text-4xl sm:text-5xl font-bold text-emerald-600 dark:text-emerald-400 mb-2">{{ page_content('home.stats.stat2_number', '5+') }}</div>
                <div class="text-sm sm:text-base font-medium" :class="darkMode ? 'text-slate-400' : 'text-slate-600'">{{ page_content('home.stats.stat2_label', 'Années d\'expertise') }}</div>
            </div>
            <div class="stat-item">
                <div class="text-4xl sm:text-5xl font-bold text-violet-600 dark:text-violet-400 mb-2">{{ page_content('home.stats.stat3_number', '100%') }}</div>
                <div class="text-sm sm:text-base font-medium" :class="darkMode ? 'text-slate-400' : 'text-slate-600'">{{ page_content('home.stats.stat3_label', 'Satisfaction client') }}</div>
            </div>
            <div class="stat-item">
                <div class="text-4xl sm:text-5xl font-bold text-amber-600 dark:text-amber-400 mb-2">{{ page_content('home.stats.stat4_number', '24/7') }}</div>
                <div class="text-sm sm:text-base font-medium" :class="darkMode ? 'text-slate-400' : 'text-slate-600'">{{ page_content('home.stats.stat4_label', 'Support disponible') }}</div>
            </div>
        </div>
    </div>
</section>

<!-- ============================================ -->
<!-- POURQUOI NOUS CHOISIR -->
<!-- ============================================ -->
<section class="py-20" :class="darkMode ? 'bg-slate-800' : 'bg-white'">
    <div class="max-w-7xl mx-auto px-6">
        <div class="text-center max-w-3xl mx-auto mb-16">
            <h2 class="text-3xl sm:text-4xl font-bold mb-4" :class="darkMode ? 'text-white' : 'text-slate-900'">
                {!! page_content('home.why.title', 'Pourquoi choisir <span class="gradient-text">Geomatop</span> ?') !!}
            </h2>
            <p class="text-lg sm:text-xl" :class="darkMode ? 'text-slate-300' : 'text-slate-600'">
                {{ page_content('home.why.description', 'Une expertise reconnue au service de votre développement territorial') }}
            </p>
        </div>

        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
            <!-- Avantage 1 -->
            <div class="rounded-2xl p-8 shadow-lg hover:shadow-xl transition border"
                 :class="darkMode ? 'bg-slate-900 border-slate-700/60' : 'bg-slate-50 border-slate-200'">
                @php $advantage1Icon = page_media('home.why.advantage1.icon'); @endphp
                <div class="w-12 h-12 bg-blue-100 dark:bg-blue-900/30 rounded-xl flex items-center justify-center mb-4 overflow-hidden">
                    @if($advantage1Icon)
                        <img src="{{ asset('storage/' . $advantage1Icon->fichier) }}" alt="{{ $advantage1Icon->alt ?? '' }}" class="w-6 h-6 object-contain">
                    @else
                        <svg class="w-6 h-6 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    @endif
                </div>
                <h3 class="text-xl font-bold mb-2" :class="darkMode ? 'text-white' : 'text-slate-900'">{{ page_content('home.why.advantage1.title', 'Expertise locale') }}</h3>
                <p :class="darkMode ? 'text-slate-300' : 'text-slate-600'">{{ page_content('home.why.advantage1.description', 'Connaissance approfondie du territoire comorien') }}</p>
            </div>

            <!-- Avantage 2 -->
            <div class="rounded-2xl p-8 shadow-lg hover:shadow-xl transition border"
                 :class="darkMode ? 'bg-slate-900 border-slate-700/60' : 'bg-slate-50 border-slate-200'">
                @php $advantage2Icon = page_media('home.why.advantage2.icon'); @endphp
                <div class="w-12 h-12 bg-emerald-100 dark:bg-emerald-900/30 rounded-xl flex items-center justify-center mb-4 overflow-hidden">
                    @if($advantage2Icon)
                        <img src="{{ asset('storage/' . $advantage2Icon->fichier) }}" alt="{{ $advantage2Icon->alt ?? '' }}" class="w-6 h-6 object-contain">
                    @else
                        <svg class="w-6 h-6 text-emerald-600 dark:text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 3v2m6-2v2M9 19v2m6-2v2M5 9H3m2 6H3m18-6h-2m2 6h-2M7 19h10a2 2 0 002-2V7a2 2 0 00-2-2H7a2 2 0 00-2 2v10a2 2 0 002 2zM9 9h6v6H9V9z"/>
                        </svg>
                    @endif
                </div>
                <h3 class="text-xl font-bold mb-2" :class="darkMode ? 'text-white' : 'text-slate-900'">{{ page_content('home.why.advantage2.title', 'Technologies avancées') }}</h3>
                <p :class="darkMode ? 'text-slate-300' : 'text-slate-600'">{{ page_content('home.why.advantage2.description', 'GPS/GNSS RTK, drones et logiciels SIG dernière génération') }}</p>
            </div>

            <!-- Avantage 3 -->
            <div class="rounded-2xl p-8 shadow-lg hover:shadow-xl transition border"
                 :class="darkMode ? 'bg-slate-900 border-slate-700/60' : 'bg-slate-50 border-slate-200'">
                @php $advantage3Icon = page_media('home.why.advantage3.icon'); @endphp
                <div class="w-12 h-12 bg-violet-100 dark:bg-violet-900/30 rounded-xl flex items-center justify-center mb-4 overflow-hidden">
                    @if($advantage3Icon)
                        <img src="{{ asset('storage/' . $advantage3Icon->fichier) }}" alt="{{ $advantage3Icon->alt ?? '' }}" class="w-6 h-6 object-contain">
                    @else
                        <svg class="w-6 h-6 text-violet-600 dark:text-violet-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192l-3.536 3.536M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-5 0a4 4 0 11-8 0 4 4 0 018 0z"/>
                        </svg>
                    @endif
                </div>
                <h3 class="text-xl font-bold mb-2" :class="darkMode ? 'text-white' : 'text-slate-900'">{{ page_content('home.why.advantage3.title', 'Support dédié') }}</h3>
                <p :class="darkMode ? 'text-slate-300' : 'text-slate-600'">{{ page_content('home.why.advantage3.description', 'Accompagnement personnalisé tout au long du projet') }}</p>
            </div>
        </div>
    </div>
</section>

<!-- ============================================ -->
<!-- CTA FINAL -->
<!-- ============================================ -->
<section class="relative py-16 sm:py-20 overflow-hidden">
    <div class="absolute inset-0 bg-gradient-to-br from-blue-800 via-indigo-900 to-violet-900"></div>
    <div class="absolute inset-0 opacity-5">
        <div class="absolute inset-0" style="background-image: url('data:image/svg+xml,%3Csvg width=&quot;60&quot; height=&quot;60&quot; viewBox=&quot;0 0 60 60&quot; xmlns=&quot;http://www.w3.org/2000/svg&quot;%3E%3Cg fill=&quot;none&quot; fill-rule=&quot;evenodd&quot;%3E%3Cg fill=&quot;%23ffffff&quot; fill-opacity=&quot;1&quot;%3E%3Cpath d=&quot;M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z&quot;/%3E%3C/g%3E%3C/g%3E%3C/svg%3E');"></div>
    </div>

    <div class="relative max-w-5xl mx-auto px-6 text-center">
        <div class="space-y-6 sm:space-y-8">
            <h2 class="text-3xl sm:text-4xl lg:text-5xl font-bold text-white">
                {{ page_content('home.cta.title', 'Vous avez un projet cartographique ?') }}
            </h2>
            <p class="text-lg sm:text-xl text-blue-200 max-w-2xl mx-auto">
                {{ page_content('home.cta.description', 'Discutons de vos besoins et construisons une solution géomatique sur mesure adaptée à vos objectifs.') }}
            </p>
            <div class="flex flex-col sm:flex-row flex-wrap justify-center gap-4">
                <a href="{{ page_content('home.cta.primary_link', route('contact.create')) }}"
                   class="inline-flex items-center justify-center px-8 sm:px-10 py-4 bg-white text-blue-800 font-semibold rounded-full shadow-2xl hover:scale-105 transition-all duration-300">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                    </svg>
                    {{ page_content('home.cta.primary_text', 'Demander un devis gratuit') }}
                </a>
                <a href="tel:{{ page_content('home.cta.phone', '+2693412345') }}"
                   class="inline-flex items-center justify-center px-8 sm:px-10 py-4 bg-transparent text-white font-semibold rounded-full border-2 border-white/60 hover:bg-white/10 hover:border-white transition-all duration-300">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                    </svg>
                    {{ page_content('home.cta.secondary_text', 'Appelez-nous') }}
                </a>
            </div>
        </div>
    </div>
</section>

@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const observerOptions = { threshold: 0.1, rootMargin: '0px 0px -50px 0px' };
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('animate-fadeInUp');
                    observer.unobserve(entry.target);
                }
            });
        }, observerOptions);
        document.querySelectorAll('section').forEach(section => observer.observe(section));
    });
</script>
@endpush
