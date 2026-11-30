@extends('layouts.public')

@php
use Illuminate\Support\Str;
@endphp

@section('title', page_content('realisations.meta_title', 'Nos Réalisations – Geomatop | Projets Géomatiques aux Comores'))
@section('meta_description', page_content('realisations.meta_description', 'Découvrez nos projets réalisés avec rigueur, innovation et expertise technique en géomatique et topographie aux Comores.'))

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
    .realisation-card { transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1); }
    .realisation-card:hover {
        transform: translateY(-12px) scale(1.02);
        box-shadow: 0 30px 60px -12px rgba(0, 0, 0, 0.25);
    }
    .realisation-card:hover .realisation-image { transform: scale(1.1); }
    .realisation-image { transition: transform 0.6s cubic-bezier(0.4, 0, 0.2, 1); }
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
                        <li><a href="{{ route('home') }}" class="hover:text-blue-600 transition">{{ page_content('realisations.breadcrumb.home', 'Accueil') }}</a></li>
                        <li class="before:content-['/'] before:mx-2 font-medium" :class="darkMode ? 'text-slate-200' : 'text-slate-700'">{{ page_content('realisations.breadcrumb.current', 'Réalisations') }}</li>
                    </ul>
                </nav>

                <div class="inline-flex items-center px-4 py-2 rounded-full text-sm font-semibold"
                     :class="darkMode ? 'bg-blue-900/40 text-blue-300 ring-1 ring-blue-700/50' : 'bg-blue-50 text-blue-700 ring-1 ring-blue-200'">
                    <span class="w-2 h-2 bg-blue-500 rounded-full mr-2 animate-pulse"></span>
                    {{ page_content('realisations.hero.badge', 'Portfolio & Références') }}
                </div>

                <div class="space-y-6">
                    <h1 class="text-5xl lg:text-6xl font-bold leading-tight" :class="darkMode ? 'text-white' : 'text-slate-900'">
                        {!! page_content('realisations.hero.title', 'Nos <span class="gradient-text">réalisations</span>') !!}
                    </h1>
                    <p class="text-xl leading-relaxed max-w-2xl" :class="darkMode ? 'text-slate-300' : 'text-slate-600'">
                        {!! page_content('realisations.hero.description', 'Découvrez nos <strong>projets réalisés</strong> avec rigueur, innovation et expertise technique dans le domaine de la <strong>géomatique et de la topographie</strong>.') !!}
                    </p>
                </div>

                <div class="flex flex-wrap gap-4">
                    <a href="{{ page_content('realisations.hero.cta_primary_link', route('contact.create')) }}"
                       class="group inline-flex items-center px-8 py-4 bg-gradient-to-r from-blue-700 via-indigo-700 to-violet-700 hover:from-blue-800 hover:via-indigo-800 hover:to-violet-800 text-white font-semibold rounded-full shadow-xl hover:shadow-2xl hover:shadow-blue-900/30 transform hover:scale-105 transition-all duration-300">
                        <svg class="w-5 h-5 mr-2 group-hover:rotate-12 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
                        </svg>
                        {{ page_content('realisations.hero.cta_primary_text', 'Démarrer votre projet') }}
                    </a>
                    <a href="#realisations-list"
                       class="inline-flex items-center px-8 py-4 font-semibold rounded-full shadow-lg hover:shadow-xl border-2 transition-all duration-300"
                       :class="darkMode ? 'bg-slate-800 text-slate-100 border-slate-700 hover:border-blue-500 hover:text-blue-400' : 'bg-white text-slate-800 border-slate-200 hover:border-blue-500 hover:text-blue-700'">
                        {{ page_content('realisations.hero.cta_secondary_text', 'Voir les projets') }}
                        <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </a>
                </div>

                <div class="grid grid-cols-3 gap-6 pt-8 border-t" :class="darkMode ? 'border-slate-700' : 'border-slate-200'">
                    <div class="stat-item text-center">
                        <div class="text-3xl font-bold text-blue-600 dark:text-blue-400 mb-1">{{ page_content('realisations.hero.stat1_number', $projets->count() . '+') }}</div>
                        <div class="text-sm" :class="darkMode ? 'text-slate-400' : 'text-slate-500'">{{ page_content('realisations.hero.stat1_label', 'Projets réalisés') }}</div>
                    </div>
                    <div class="stat-item text-center">
                        <div class="text-3xl font-bold text-emerald-600 dark:text-emerald-400 mb-1">{{ page_content('realisations.hero.stat2_number', '100%') }}</div>
                        <div class="text-sm" :class="darkMode ? 'text-slate-400' : 'text-slate-500'">{{ page_content('realisations.hero.stat2_label', 'Satisfaction') }}</div>
                    </div>
                    <div class="stat-item text-center">
                        <div class="text-3xl font-bold text-violet-600 dark:text-violet-400 mb-1">{{ page_content('realisations.hero.stat3_number', '10+') }}</div>
                        <div class="text-sm" :class="darkMode ? 'text-slate-400' : 'text-slate-500'">{{ page_content('realisations.hero.stat3_label', 'Ans d\'expérience') }}</div>
                    </div>
                </div>
            </div>

            {{-- Image illustrative --}}
            <div class="relative animate-fadeInUp" style="animation-delay: 0.2s;">
                <div class="relative group">
                    <div class="absolute inset-0 bg-gradient-to-r from-blue-500/15 to-violet-500/15 rounded-3xl blur-2xl transition-all duration-500"></div>
                    <div class="relative rounded-3xl overflow-hidden shadow-2xl border"
                         :class="darkMode ? 'border-slate-700/60' : 'border-slate-200'">
                        @php
                            $heroImage = page_media('realisations.hero.image');
                            $heroImageUrl = page_content('realisations.hero.image_url');
                        @endphp
                        @if($heroImage)
                            <img src="{{ asset('storage/' . $heroImage->fichier) }}"
                                 alt="{{ $heroImage->alt ?? page_content('realisations.hero.image_alt', 'Réalisations géomatiques Geomatop') }}"
                                 class="w-full h-auto object-cover">
                        @elseif($heroImageUrl)
                            <img src="{{ $heroImageUrl }}"
                                 alt="{{ page_content('realisations.hero.image_alt', 'Réalisations géomatiques Geomatop') }}"
                                 class="w-full h-auto object-cover">
                        @else
                            <div class="w-full h-96 flex items-center justify-center"
                                 :class="darkMode ? 'bg-gradient-to-br from-blue-900/40 to-indigo-900/40' : 'bg-gradient-to-br from-blue-50 to-indigo-50'">
                                <svg class="w-32 h-32" :class="darkMode ? 'text-blue-800' : 'text-blue-200'" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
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
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"/>
                                </svg>
                            </div>
                            <div>
                                <p class="text-sm font-semibold" :class="darkMode ? 'text-white' : 'text-slate-900'">{{ page_content('realisations.hero.badge_title', 'Excellence') }}</p>
                                <p class="text-xs" :class="darkMode ? 'text-slate-400' : 'text-slate-500'">{{ page_content('realisations.hero.badge_subtitle', 'Projets d\'envergure') }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- LISTE DES RÉALISATIONS -->
<section id="realisations-list" class="py-20" :class="darkMode ? 'bg-slate-800' : 'bg-white'">
    <div class="max-w-7xl mx-auto px-6">

        <div class="text-center mb-14 animate-fadeInUp">
            <h2 class="text-4xl lg:text-5xl font-bold mb-4" :class="darkMode ? 'text-white' : 'text-slate-900'">
                {{ page_content('realisations.list.title', 'Portfolio de nos projets') }}
            </h2>
            <p class="text-xl max-w-3xl mx-auto" :class="darkMode ? 'text-slate-300' : 'text-slate-600'">
                {{ page_content('realisations.list.description', 'Des projets variés et d\'envergure qui témoignent de notre expertise en géomatique') }}
            </p>
        </div>

        @if($projets->count() > 0)
            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach($projets as $index => $projet)
                    <a href="{{ route('realisations.show', $projet->slug) }}"
                       class="realisation-card rounded-3xl shadow-lg overflow-hidden block animate-scaleIn border"
                       :class="darkMode ? 'bg-slate-900 border-slate-700/60' : 'bg-slate-50 border-slate-200'"
                       style="animation-delay: {{ $index * 0.1 }}s;">

                        <div class="h-64 overflow-hidden relative group"
                             :class="darkMode ? 'bg-gradient-to-br from-blue-900/30 to-indigo-900/30' : 'bg-gradient-to-br from-blue-50 to-indigo-50'">
                            @if($projet->mediaAffiche())
                                <img src="{{ asset('storage/'.$projet->mediaAffiche()->fichier) }}"
                                     alt="{{ $projet->mediaAffiche()->alt ?? $projet->titre }}"
                                     loading="lazy"
                                     class="realisation-image w-full h-full object-cover">
                            @else
                                <div class="w-full h-full flex items-center justify-center">
                                    <svg class="w-20 h-20" :class="darkMode ? 'text-blue-800' : 'text-blue-200'" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
                                    </svg>
                                </div>
                            @endif
                            <div class="absolute inset-0 bg-gradient-to-t from-black/50 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                            <div class="absolute top-4 right-4 opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                                <span class="inline-block px-3 py-1 text-xs font-semibold text-white bg-blue-700 rounded-full">
                                    {{ page_content('realisations.card.badge', 'Projet réalisé') }}
                                </span>
                            </div>
                        </div>

                        <div class="p-8">
                            <h3 class="text-2xl font-bold mb-4 group-hover:text-blue-600 transition-colors"
                                :class="darkMode ? 'text-white' : 'text-slate-900'">
                                {{ $projet->titre }}
                            </h3>
                            <p class="text-sm leading-relaxed mb-6" :class="darkMode ? 'text-slate-300' : 'text-slate-600'">
                                {{ Str::limit(strip_tags($projet->description), 140) }}
                            </p>
                            @if($projet->date_realisation)
                                <div class="flex items-center text-sm mb-6" :class="darkMode ? 'text-slate-500' : 'text-slate-400'">
                                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                    </svg>
                                    {{ $projet->date_realisation->format('F Y') }}
                                </div>
                            @endif
                            <div class="inline-flex items-center font-semibold group-hover:translate-x-1 transition-transform"
                                 :class="darkMode ? 'text-blue-400' : 'text-blue-700'">
                                {{ page_content('realisations.card.cta_text', 'Voir le projet') }}
                                <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                                </svg>
                            </div>
                        </div>
                    </a>
                @endforeach
            </div>
        @else
            <div class="text-center py-20">
                <svg class="w-24 h-24 mx-auto mb-6" :class="darkMode ? 'text-slate-600' : 'text-slate-300'" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
                </svg>
                <h3 class="text-2xl font-bold mb-2" :class="darkMode ? 'text-white' : 'text-slate-900'">{{ page_content('realisations.empty.title', 'Aucun projet disponible') }}</h3>
                <p :class="darkMode ? 'text-slate-400' : 'text-slate-600'">{{ page_content('realisations.empty.description', 'Nos réalisations seront bientôt disponibles.') }}</p>
            </div>
        @endif
    </div>
</section>

<!-- CTA FINAL -->
<section class="py-20 bg-gradient-to-br from-blue-800 via-indigo-900 to-violet-900">
    <div class="max-w-4xl mx-auto px-6 text-center">
        <h2 class="text-4xl lg:text-5xl font-bold text-white mb-6">
            {{ page_content('realisations.cta.title', 'Vous avez un projet en tête ?') }}
        </h2>
        <p class="text-xl text-blue-200 mb-10 max-w-2xl mx-auto">
            {{ page_content('realisations.cta.description', 'Transformons ensemble vos idées en réalisations concrètes avec notre expertise géomatique.') }}
        </p>
        <div class="flex flex-wrap justify-center gap-4">
            <a href="{{ page_content('realisations.cta.primary_link', route('contact.create')) }}"
               class="inline-flex items-center px-8 py-4 bg-white text-blue-800 font-semibold rounded-full shadow-xl hover:shadow-2xl hover:scale-105 transition-all duration-300">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
                </svg>
                {{ page_content('realisations.cta.primary_text', 'Démarrer un projet') }}
            </a>
            <a href="{{ page_content('realisations.cta.secondary_link', route('services')) }}"
               class="inline-flex items-center px-8 py-4 bg-transparent text-white font-semibold rounded-full border-2 border-white/60 hover:bg-white/10 hover:border-white transition-all duration-300">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                </svg>
                {{ page_content('realisations.cta.secondary_text', 'Nos services') }}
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
