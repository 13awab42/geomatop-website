@extends('layouts.public')

@php
use Illuminate\Support\Str;
@endphp

@section('title', page_content('services.meta_title', 'Nos Services – Geomatop | Solutions Géospatiales aux Comores'))
@section('meta_description', page_content('services.meta_description', 'Découvrez nos services professionnels en géomatique, SIG, cartographie et analyse spatiale. Expertise reconnue aux Comores.'))

@push('styles')
<style>
    @keyframes fadeInUp {
        0% { opacity: 0; transform: translateY(30px); }
        100% { opacity: 1; transform: translateY(0); }
    }
    @keyframes float {
        0%, 100% { transform: translateY(0px); }
        50% { transform: translateY(-15px); }
    }
    @keyframes scaleIn {
        0% { opacity: 0; transform: scale(0.9); }
        100% { opacity: 1; transform: scale(1); }
    }
    .animate-fadeInUp { animation: fadeInUp 0.8s ease-out forwards; }
    .animate-float { animation: float 4s ease-in-out infinite; }
    .animate-scaleIn { animation: scaleIn 0.6s ease-out forwards; }
    .gradient-text {
        background: linear-gradient(135deg, #3B82F6 0%, #4F46E5 50%, #7C3AED 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }
    .service-card { transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1); }
    .service-card:hover {
        transform: translateY(-12px) scale(1.02);
        box-shadow: 0 30px 60px -12px rgba(0, 0, 0, 0.25);
    }
    .service-card:hover .service-image { transform: scale(1.1); }
    .service-image { transition: transform 0.6s cubic-bezier(0.4, 0, 0.2, 1); }
    .stat-item { transition: all 0.3s ease; }
    .stat-item:hover { transform: scale(1.05); }
</style>
@endpush

@section('content')

<!-- HERO SECTION -->
<section class="relative py-20 lg:py-32 overflow-hidden" :class="darkMode ? 'bg-slate-900' : 'bg-slate-50'">
    <div class="absolute inset-0 overflow-hidden pointer-events-none">
        <div class="absolute -top-40 -right-40 w-96 h-96 rounded-full bg-gradient-to-r from-blue-400/12 to-violet-400/12 animate-float"></div>
        <div class="absolute -bottom-40 -left-40 w-96 h-96 rounded-full bg-gradient-to-r from-indigo-400/8 to-blue-400/8 animate-float" style="animation-delay: 2s;"></div>
        <div class="absolute top-1/3 right-1/3 w-72 h-72 rounded-full bg-gradient-to-r from-violet-400/6 to-indigo-400/6 animate-float" style="animation-delay: 1s;"></div>
    </div>

    <div class="relative max-w-7xl mx-auto px-6">
        <div class="grid lg:grid-cols-2 gap-16 items-center">

            {{-- Contenu textuel --}}
            <div class="space-y-8 animate-fadeInUp">
                <nav class="text-sm">
                    <ul class="flex items-center space-x-2" :class="darkMode ? 'text-slate-400' : 'text-slate-500'">
                        <li><a href="{{ route('home') }}" class="hover:text-blue-600 transition">{{ page_content('services.breadcrumb.home', 'Accueil') }}</a></li>
                        <li class="before:content-['/'] before:mx-2 font-medium" :class="darkMode ? 'text-slate-200' : 'text-slate-700'">{{ page_content('services.breadcrumb.current', 'Services') }}</li>
                    </ul>
                </nav>

                <div class="inline-flex items-center px-4 py-2 rounded-full text-sm font-semibold"
                     :class="darkMode ? 'bg-blue-900/40 text-blue-300 ring-1 ring-blue-700/50' : 'bg-blue-50 text-blue-700 ring-1 ring-blue-200'">
                    <span class="w-2 h-2 bg-blue-500 rounded-full mr-2 animate-pulse"></span>
                    {{ page_content('services.hero.badge', 'Excellence & Innovation') }}
                </div>

                <div class="space-y-6">
                    <h1 class="text-5xl lg:text-6xl font-bold leading-tight" :class="darkMode ? 'text-white' : 'text-slate-900'">
                        {!! page_content('services.hero.title', 'Nos services en <span class="gradient-text">géomatique</span>') !!}
                    </h1>
                    <p class="text-xl leading-relaxed max-w-2xl" :class="darkMode ? 'text-slate-300' : 'text-slate-600'">
                        {!! page_content('services.hero.description', 'Des solutions géospatiales <strong>sur mesure</strong> pour analyser, comprendre et valoriser vos territoires avec une <strong>précision millimétrique</strong>.') !!}
                    </p>
                </div>

                <div class="flex flex-wrap gap-4">
                    <a href="{{ page_content('services.hero.cta_primary_link', route('contact.create')) }}"
                       class="group inline-flex items-center px-8 py-4 bg-gradient-to-r from-blue-700 via-indigo-700 to-violet-700 hover:from-blue-800 hover:via-indigo-800 hover:to-violet-800 text-white font-semibold rounded-full shadow-xl hover:shadow-2xl hover:shadow-blue-900/30 transform hover:scale-105 transition-all duration-300">
                        <svg class="w-5 h-5 mr-2 group-hover:rotate-12 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
                        </svg>
                        {{ page_content('services.hero.cta_primary_text', 'Discuter de votre projet') }}
                    </a>
                    <a href="#services-list"
                       class="inline-flex items-center px-8 py-4 font-semibold rounded-full shadow-lg hover:shadow-xl border-2 transition-all duration-300"
                       :class="darkMode ? 'bg-slate-800 text-slate-100 border-slate-700 hover:border-blue-500 hover:text-blue-400' : 'bg-white text-slate-800 border-slate-200 hover:border-blue-500 hover:text-blue-700'">
                        {{ page_content('services.hero.cta_secondary_text', 'Voir nos services') }}
                        <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </a>
                </div>

                <div class="grid grid-cols-3 gap-6 pt-8 border-t" :class="darkMode ? 'border-slate-700' : 'border-slate-200'">
                    <div class="stat-item text-center">
                        <div class="text-3xl font-bold text-blue-600 dark:text-blue-400 mb-1">{{ page_content('services.hero.stat1_number', $services->count() . '+') }}</div>
                        <div class="text-sm" :class="darkMode ? 'text-slate-400' : 'text-slate-500'">{{ page_content('services.hero.stat1_label', 'Services') }}</div>
                    </div>
                    <div class="stat-item text-center">
                        <div class="text-3xl font-bold text-emerald-600 dark:text-emerald-400 mb-1">{{ page_content('services.hero.stat2_number', '100%') }}</div>
                        <div class="text-sm" :class="darkMode ? 'text-slate-400' : 'text-slate-500'">{{ page_content('services.hero.stat2_label', 'Sur mesure') }}</div>
                    </div>
                    <div class="stat-item text-center">
                        <div class="text-3xl font-bold text-violet-600 dark:text-violet-400 mb-1">{{ page_content('services.hero.stat3_number', '24/7') }}</div>
                        <div class="text-sm" :class="darkMode ? 'text-slate-400' : 'text-slate-500'">{{ page_content('services.hero.stat3_label', 'Support') }}</div>
                    </div>
                </div>
            </div>

            {{-- Image illustrative --}}
            <div class="relative animate-fadeInUp" style="animation-delay: 0.2s;">
                <div class="relative group">
                    <div class="absolute inset-0 bg-gradient-to-r from-blue-500/12 to-violet-500/12 rounded-3xl blur-2xl transition-all duration-500"></div>
                    <div class="relative rounded-3xl overflow-hidden shadow-2xl border"
                         :class="darkMode ? 'border-slate-700/60' : 'border-slate-200'">
                        @php
                            $heroImage = page_media('services.hero.image');
                            $heroImageUrl = page_content('services.hero.image_url');
                        @endphp
                        @if($heroImage)
                            <img src="{{ asset('storage/' . $heroImage->fichier) }}"
                                 alt="{{ $heroImage->alt ?? page_content('services.hero.image_alt', 'Services géomatiques Geomatop') }}"
                                 class="w-full h-auto object-cover">
                        @elseif($heroImageUrl)
                            <img src="{{ $heroImageUrl }}"
                                 alt="{{ page_content('services.hero.image_alt', 'Services géomatiques Geomatop') }}"
                                 class="w-full h-auto object-cover">
                        @else
                            <div class="w-full h-96 flex items-center justify-center"
                                 :class="darkMode ? 'bg-gradient-to-br from-blue-900/40 to-indigo-900/40' : 'bg-gradient-to-br from-blue-50 to-indigo-50'">
                                <svg class="w-32 h-32" :class="darkMode ? 'text-blue-800' : 'text-blue-200'" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"/>
                                </svg>
                            </div>
                        @endif
                    </div>

                    {{-- Badge flottant --}}
                    <div class="absolute bottom-6 left-6 rounded-2xl px-5 py-4 shadow-2xl border"
                         :class="darkMode ? 'bg-slate-900/95 border-slate-700/50' : 'bg-white/95 border-white/50'">
                        <div class="flex items-center space-x-3">
                            <div class="w-11 h-11 bg-gradient-to-br from-blue-600 via-indigo-600 to-violet-700 rounded-xl flex items-center justify-center flex-shrink-0">
                                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                            </div>
                            <div>
                                <p class="text-sm font-semibold" :class="darkMode ? 'text-white' : 'text-slate-900'">{{ page_content('services.hero.badge_title', 'Certifié') }}</p>
                                <p class="text-xs" :class="darkMode ? 'text-slate-400' : 'text-slate-500'">{{ page_content('services.hero.badge_subtitle', 'Expertise reconnue') }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- LISTE DES SERVICES -->
<section id="services-list" class="py-20" :class="darkMode ? 'bg-slate-800' : 'bg-slate-50'">
    <div class="max-w-7xl mx-auto px-6">

        <div class="text-center mb-14 animate-fadeInUp">
            <h2 class="text-4xl lg:text-5xl font-bold mb-4" :class="darkMode ? 'text-white' : 'text-slate-900'">
                {{ page_content('services.list.title', 'Notre expertise à votre service') }}
            </h2>
            <p class="text-xl max-w-3xl mx-auto" :class="darkMode ? 'text-slate-300' : 'text-slate-600'">
                {{ page_content('services.list.description', 'Solutions professionnelles adaptées à vos besoins spécifiques en géomatique et analyse territoriale') }}
            </p>
        </div>

        @if($services->count() > 0)
            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach($services as $index => $service)
                    <div class="service-card rounded-3xl shadow-lg overflow-hidden animate-scaleIn border"
                         :class="darkMode ? 'bg-slate-900 border-slate-700/60' : 'bg-white border-slate-200'"
                         style="animation-delay: {{ $index * 0.1 }}s;">

                        <div class="h-56 overflow-hidden relative group"
                             :class="darkMode ? 'bg-gradient-to-br from-blue-900/30 to-indigo-900/30' : 'bg-gradient-to-br from-blue-50 to-indigo-50'">
                            @if($service->mediaAffiche())
                                <img src="{{ asset('storage/'.$service->mediaAffiche()->fichier) }}"
                                     alt="{{ $service->mediaAffiche()->alt ?? $service->titre }}"
                                     loading="lazy"
                                     class="service-image w-full h-full object-cover">
                            @else
                                <div class="w-full h-full flex items-center justify-center">
                                    <svg class="w-20 h-20" :class="darkMode ? 'text-blue-800' : 'text-blue-200'" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"/>
                                    </svg>
                                </div>
                            @endif
                            <div class="absolute inset-0 bg-gradient-to-t from-black/50 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                        </div>

                        <div class="p-8">
                            <div class="mb-4">
                                <span class="inline-block px-3 py-1 text-xs font-semibold rounded-full"
                                      :class="darkMode ? 'text-blue-300 bg-blue-900/40' : 'text-blue-700 bg-blue-100'">
                                    {{ page_content('services.card.badge', 'Service professionnel') }}
                                </span>
                            </div>
                            <h3 class="text-2xl font-bold mb-4" :class="darkMode ? 'text-white' : 'text-slate-900'">
                                {{ $service->titre }}
                            </h3>
                            <p class="text-sm leading-relaxed mb-6" :class="darkMode ? 'text-slate-300' : 'text-slate-600'">
                                {{ Str::limit(strip_tags($service->description), 140) }}
                            </p>
                            <a href="{{ route('services.show', $service->slug) }}"
                               class="group inline-flex items-center font-semibold transition-colors"
                               :class="darkMode ? 'text-blue-400 hover:text-blue-300' : 'text-blue-700 hover:text-blue-800'">
                                {{ page_content('services.card.cta_text', 'En savoir plus') }}
                                <svg class="w-5 h-5 ml-2 group-hover:translate-x-2 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                                </svg>
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="text-center py-20">
                <svg class="w-24 h-24 mx-auto mb-6" :class="darkMode ? 'text-slate-600' : 'text-slate-300'" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"/>
                </svg>
                <h3 class="text-2xl font-bold mb-2" :class="darkMode ? 'text-white' : 'text-slate-900'">{{ page_content('services.empty.title', 'Aucun service disponible') }}</h3>
                <p :class="darkMode ? 'text-slate-400' : 'text-slate-600'">{{ page_content('services.empty.description', 'Nos services seront bientôt disponibles.') }}</p>
            </div>
        @endif
    </div>
</section>

<!-- PROCESSUS DE TRAVAIL -->
<section class="py-20" :class="darkMode ? 'bg-slate-900' : 'bg-white'">
    <div class="max-w-7xl mx-auto px-6">
        <div class="text-center mb-14">
            <h2 class="text-4xl font-bold mb-4" :class="darkMode ? 'text-white' : 'text-slate-900'">
                {{ page_content('services.process.title', 'Notre processus de travail') }}
            </h2>
            <p class="text-xl max-w-2xl mx-auto" :class="darkMode ? 'text-slate-300' : 'text-slate-600'">
                {{ page_content('services.process.description', 'Une méthodologie éprouvée pour garantir la réussite de vos projets') }}
            </p>
        </div>

        <div class="grid md:grid-cols-4 gap-8">
            <div class="text-center group">
                <div class="relative mb-5">
                    <div class="w-20 h-20 mx-auto bg-gradient-to-br from-blue-600 to-indigo-700 rounded-2xl flex items-center justify-center shadow-xl group-hover:scale-110 transition-transform duration-300">
                        <span class="text-3xl font-bold text-white">1</span>
                    </div>
                    <div class="hidden md:block absolute top-10 left-full w-full h-0.5 bg-gradient-to-r from-blue-500/60 to-blue-300/20"></div>
                </div>
                <h3 class="text-lg font-bold mb-2" :class="darkMode ? 'text-white' : 'text-slate-900'">{{ page_content('services.process.step1_title', 'Analyse') }}</h3>
                <p class="text-sm" :class="darkMode ? 'text-slate-400' : 'text-slate-500'">{{ page_content('services.process.step1_description', 'Étude approfondie de vos besoins') }}</p>
            </div>

            <div class="text-center group">
                <div class="relative mb-5">
                    <div class="w-20 h-20 mx-auto bg-gradient-to-br from-emerald-500 to-emerald-700 rounded-2xl flex items-center justify-center shadow-xl group-hover:scale-110 transition-transform duration-300">
                        <span class="text-3xl font-bold text-white">2</span>
                    </div>
                    <div class="hidden md:block absolute top-10 left-full w-full h-0.5 bg-gradient-to-r from-emerald-500/60 to-emerald-300/20"></div>
                </div>
                <h3 class="text-lg font-bold mb-2" :class="darkMode ? 'text-white' : 'text-slate-900'">{{ page_content('services.process.step2_title', 'Planification') }}</h3>
                <p class="text-sm" :class="darkMode ? 'text-slate-400' : 'text-slate-500'">{{ page_content('services.process.step2_description', 'Stratégie et méthodologie') }}</p>
            </div>

            <div class="text-center group">
                <div class="relative mb-5">
                    <div class="w-20 h-20 mx-auto bg-gradient-to-br from-violet-500 to-violet-700 rounded-2xl flex items-center justify-center shadow-xl group-hover:scale-110 transition-transform duration-300">
                        <span class="text-3xl font-bold text-white">3</span>
                    </div>
                    <div class="hidden md:block absolute top-10 left-full w-full h-0.5 bg-gradient-to-r from-violet-500/60 to-violet-300/20"></div>
                </div>
                <h3 class="text-lg font-bold mb-2" :class="darkMode ? 'text-white' : 'text-slate-900'">{{ page_content('services.process.step3_title', 'Exécution') }}</h3>
                <p class="text-sm" :class="darkMode ? 'text-slate-400' : 'text-slate-500'">{{ page_content('services.process.step3_description', 'Réalisation avec expertise') }}</p>
            </div>

            <div class="text-center group">
                <div class="relative mb-5">
                    <div class="w-20 h-20 mx-auto bg-gradient-to-br from-amber-500 to-amber-700 rounded-2xl flex items-center justify-center shadow-xl group-hover:scale-110 transition-transform duration-300">
                        <span class="text-3xl font-bold text-white">4</span>
                    </div>
                </div>
                <h3 class="text-lg font-bold mb-2" :class="darkMode ? 'text-white' : 'text-slate-900'">{{ page_content('services.process.step4_title', 'Livraison') }}</h3>
                <p class="text-sm" :class="darkMode ? 'text-slate-400' : 'text-slate-500'">{{ page_content('services.process.step4_description', 'Support et suivi continu') }}</p>
            </div>
        </div>
    </div>
</section>

<!-- CTA FINAL -->
<section class="py-20 bg-gradient-to-br from-blue-800 via-indigo-900 to-violet-900">
    <div class="max-w-4xl mx-auto px-6 text-center">
        <h2 class="text-4xl lg:text-5xl font-bold text-white mb-6">
            {{ page_content('services.cta.title', 'Prêt à démarrer votre projet ?') }}
        </h2>
        <p class="text-xl text-blue-200 mb-10 max-w-2xl mx-auto">
            {{ page_content('services.cta.description', 'Discutons de vos besoins en géomatique et trouvons ensemble la solution idéale pour votre territoire.') }}
        </p>
        <div class="flex flex-wrap justify-center gap-4">
            <a href="{{ page_content('services.cta.primary_link', route('contact.create')) }}"
               class="inline-flex items-center px-8 py-4 bg-white text-blue-800 font-semibold rounded-full shadow-xl hover:shadow-2xl hover:scale-105 transition-all duration-300">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                </svg>
                {{ page_content('services.cta.primary_text', 'Demander un devis gratuit') }}
            </a>
            <a href="tel:{{ page_content('services.cta.phone', '+2693412345') }}"
               class="inline-flex items-center px-8 py-4 bg-transparent text-white font-semibold rounded-full border-2 border-white/60 hover:bg-white/10 hover:border-white transition-all duration-300">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                </svg>
                {{ page_content('services.cta.secondary_text', 'Appelez-nous') }}
            </a>
        </div>
    </div>
</section>

@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        document.querySelectorAll('a[href^="#"]').forEach(link => {
            link.addEventListener('click', function(e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) target.scrollIntoView({ behavior: 'smooth', block: 'start' });
            });
        });
    });
</script>
@endpush
