@extends('layouts.public')

@php
use Illuminate\Support\Str;
@endphp

@section('title', $projet->meta_title ?? $projet->titre)
@section('meta_description', $projet->meta_description ?? Str::limit(strip_tags($projet->description), 155))

@push('styles')
<style>
    @keyframes fadeInUp {
        0% { opacity: 0; transform: translateY(30px); }
        100% { opacity: 1; transform: translateY(0); }
    }
    @keyframes float {
        0%, 100% { transform: translateY(0px); }
        50% { transform: translateY(-10px); }
    }
    @keyframes scaleIn {
        0% { opacity: 0; transform: scale(0.9); }
        100% { opacity: 1; transform: scale(1); }
    }
    .animate-fadeInUp { animation: fadeInUp 0.8s ease-out forwards; }
    .animate-float { animation: float 3s ease-in-out infinite; }
    .animate-scaleIn { animation: scaleIn 0.6s ease-out forwards; }
    .gradient-text {
        background: linear-gradient(135deg, #3B82F6 0%, #4F46E5 50%, #7C3AED 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }
    .gallery-image { transition: transform 0.4s cubic-bezier(0.4, 0, 0.2, 1); }
    .gallery-image:hover { transform: scale(1.05); }
</style>
@endpush

@section('content')

<!-- HERO SECTION -->
<section class="relative h-[70vh] min-h-[500px] overflow-hidden">
    @if($projet->mediaAffiche())
        <img src="{{ asset('storage/'.$projet->mediaAffiche()->fichier) }}"
             alt="{{ $projet->mediaAffiche()->alt ?? $projet->titre }}"
             class="absolute inset-0 w-full h-full object-cover">
    @else
        <div class="absolute inset-0 bg-gradient-to-br from-blue-800 via-indigo-900 to-violet-900"></div>
    @endif

    <div class="absolute inset-0 bg-gradient-to-t from-slate-900/90 via-slate-900/50 to-slate-900/20"></div>

    <div class="relative z-10 h-full flex items-end">
        <div class="max-w-7xl mx-auto px-6 pb-16 w-full">
            <div class="max-w-4xl animate-fadeInUp">
                <nav class="text-sm mb-6">
                    <ul class="flex items-center space-x-2 text-slate-300">
                        <li><a href="{{ route('home') }}" class="hover:text-white transition">{{ page_content('realisation_show.breadcrumb.home', 'Accueil') }}</a></li>
                        <li class="before:content-['/'] before:mx-2">
                            <a href="{{ route('realisations') }}" class="hover:text-white transition">{{ page_content('realisation_show.breadcrumb.realisations', 'Réalisations') }}</a>
                        </li>
                        <li class="before:content-['/'] before:mx-2 text-white font-medium">{{ Str::limit($projet->titre, 40) }}</li>
                    </ul>
                </nav>

                <div class="inline-flex items-center px-4 py-2 rounded-full bg-blue-600/70 backdrop-blur-sm text-white text-sm font-semibold mb-5">
                    <span class="w-2 h-2 bg-white rounded-full mr-2 animate-pulse"></span>
                    {{ page_content('realisation_show.hero.badge', 'Projet réalisé') }}
                </div>

                <h1 class="text-4xl md:text-6xl font-bold text-white mb-5 leading-tight">
                    {{ $projet->titre }}
                </h1>

                @if($projet->date_realisation)
                    <div class="flex items-center text-slate-300 text-base">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                        {{ page_content('realisation_show.hero.date_label', 'Réalisation') }} – {{ $projet->date_realisation->format('F Y') }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</section>

<!-- INFORMATIONS DU PROJET -->
<section class="py-20" :class="darkMode ? 'bg-slate-900' : 'bg-white'">
    <div class="max-w-7xl mx-auto px-6">
        <div class="grid lg:grid-cols-3 gap-12">

            {{-- Contenu principal --}}
            <div class="lg:col-span-2 space-y-12">
                <div class="animate-fadeInUp">
                    <h2 class="text-3xl font-bold mb-6" :class="darkMode ? 'text-white' : 'text-slate-900'">
                        {{ page_content('realisation_show.content.description_title', 'À propos du projet') }}
                    </h2>
                    <article class="prose prose-lg prose-blue dark:prose-invert max-w-none">
                        {!! $projet->description !!}
                    </article>
                </div>

                @if($projet->media->count() > 1)
                    <div class="animate-fadeInUp" style="animation-delay: 0.2s;">
                        <h2 class="text-3xl font-bold mb-8" :class="darkMode ? 'text-white' : 'text-slate-900'">
                            {{ page_content('realisation_show.content.gallery_title', 'Galerie du projet') }}
                        </h2>
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
                            @foreach($projet->media as $media)
                                <div class="overflow-hidden rounded-2xl shadow-lg border"
                                     :class="darkMode ? 'border-slate-700/50' : 'border-slate-200'">
                                    <img src="{{ asset('storage/'.$media->fichier) }}"
                                         alt="{{ $media->alt ?? $projet->titre }}"
                                         loading="lazy"
                                         class="gallery-image w-full h-56 object-cover cursor-pointer">
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>

            {{-- Sidebar --}}
            <div class="lg:col-span-1">
                <div class="sticky top-6 space-y-6">

                    {{-- Card Informations --}}
                    <div class="rounded-2xl p-7 shadow-lg border animate-fadeInUp"
                         :class="darkMode ? 'bg-slate-800 border-slate-700/60' : 'bg-slate-50 border-slate-200'"
                         style="animation-delay: 0.1s;">
                        <h3 class="text-lg font-bold mb-5" :class="darkMode ? 'text-white' : 'text-slate-900'">
                            {{ page_content('realisation_show.info.title', 'Informations du projet') }}
                        </h3>
                        <div class="space-y-5">
                            @if($projet->client)
                                <div>
                                    <p class="text-xs font-semibold uppercase tracking-wider mb-1"
                                       :class="darkMode ? 'text-slate-500' : 'text-slate-400'">
                                        {{ page_content('realisation_show.info.client_label', 'Client') }}
                                    </p>
                                    <p class="font-semibold" :class="darkMode ? 'text-white' : 'text-slate-900'">{{ $projet->client }}</p>
                                </div>
                            @endif
                            @if($projet->date_realisation)
                                <div>
                                    <p class="text-xs font-semibold uppercase tracking-wider mb-1"
                                       :class="darkMode ? 'text-slate-500' : 'text-slate-400'">
                                        {{ page_content('realisation_show.info.date_label', 'Date de réalisation') }}
                                    </p>
                                    <p class="font-semibold" :class="darkMode ? 'text-white' : 'text-slate-900'">{{ $projet->date_realisation->format('F Y') }}</p>
                                </div>
                            @endif
                            @if($projet->localisation)
                                <div>
                                    <p class="text-xs font-semibold uppercase tracking-wider mb-1"
                                       :class="darkMode ? 'text-slate-500' : 'text-slate-400'">
                                        {{ page_content('realisation_show.info.location_label', 'Localisation') }}
                                    </p>
                                    <p class="font-semibold" :class="darkMode ? 'text-white' : 'text-slate-900'">{{ $projet->localisation }}</p>
                                </div>
                            @endif
                            @if($projet->duree)
                                <div>
                                    <p class="text-xs font-semibold uppercase tracking-wider mb-1"
                                       :class="darkMode ? 'text-slate-500' : 'text-slate-400'">
                                        {{ page_content('realisation_show.info.duration_label', 'Durée du projet') }}
                                    </p>
                                    <p class="font-semibold" :class="darkMode ? 'text-white' : 'text-slate-900'">{{ $projet->duree }}</p>
                                </div>
                            @endif
                        </div>
                    </div>

                    {{-- Card Caractéristiques --}}
                    @if($projet->caracteristiques && count($projet->caracteristiques) > 0)
                        <div class="rounded-2xl p-7 shadow-lg border animate-fadeInUp"
                             :class="darkMode ? 'bg-blue-900/20 border-blue-800/40' : 'bg-blue-50 border-blue-100'"
                             style="animation-delay: 0.2s;">
                            <h3 class="text-lg font-bold mb-1" :class="darkMode ? 'text-white' : 'text-slate-900'">
                                {{ page_content('realisation_show.features.title', 'Caractéristiques du projet') }}
                            </h3>
                            <p class="text-xs mb-5" :class="darkMode ? 'text-slate-400' : 'text-slate-500'">
                                {{ page_content('realisation_show.features.description', 'Points clés et technologies utilisées') }}
                            </p>
                            <ul class="space-y-3">
                                @foreach($projet->caracteristiques as $caracteristique)
                                    <li class="flex items-start">
                                        <svg class="w-5 h-5 mr-3 mt-0.5 flex-shrink-0"
                                             :class="darkMode ? 'text-blue-400' : 'text-blue-600'"
                                             fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                        </svg>
                                        <span :class="darkMode ? 'text-slate-300' : 'text-slate-700'">{{ $caracteristique }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    {{-- Card Résultats --}}
                    @if($projet->resultats && count($projet->resultats) > 0)
                        <div class="rounded-2xl p-7 shadow-lg border animate-fadeInUp"
                             :class="darkMode ? 'bg-emerald-900/20 border-emerald-800/40' : 'bg-emerald-50 border-emerald-100'"
                             style="animation-delay: 0.3s;">
                            <h3 class="text-lg font-bold mb-1" :class="darkMode ? 'text-white' : 'text-slate-900'">
                                {{ page_content('realisation_show.results.title', 'Résultats obtenus') }}
                            </h3>
                            <p class="text-xs mb-5" :class="darkMode ? 'text-slate-400' : 'text-slate-500'">
                                {{ page_content('realisation_show.results.description', 'Les bénéfices concrets de ce projet') }}
                            </p>
                            <ul class="space-y-3">
                                @foreach($projet->resultats as $resultat)
                                    <li class="flex items-start">
                                        <svg class="w-5 h-5 mr-3 mt-0.5 flex-shrink-0"
                                             :class="darkMode ? 'text-emerald-400' : 'text-emerald-600'"
                                             fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"/>
                                        </svg>
                                        <span :class="darkMode ? 'text-slate-300' : 'text-slate-700'">{{ $resultat }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA -->
<section class="py-24 bg-gradient-to-br from-blue-800 via-indigo-900 to-violet-900">
    <div class="max-w-4xl mx-auto px-6 text-center">
        <div class="animate-fadeInUp">
            <h2 class="text-4xl lg:text-5xl font-bold text-white mb-6">
                {{ page_content('realisation_show.cta.title', 'Un projet similaire ?') }}
            </h2>
            <p class="text-xl text-blue-200 mb-10 max-w-2xl mx-auto">
                {{ page_content('realisation_show.cta.description', 'Parlons de vos besoins et construisons ensemble une solution sur mesure avec notre expertise géomatique.') }}
            </p>
            <div class="flex flex-wrap justify-center gap-4 mb-8">
                <a href="{{ page_content('realisation_show.cta.primary_link', route('contact.create')) }}"
                   class="inline-flex items-center px-8 py-4 bg-white text-blue-800 font-semibold rounded-full shadow-xl hover:shadow-2xl hover:scale-105 transition-all duration-300">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                    </svg>
                    {{ page_content('realisation_show.cta.primary_text', 'Nous contacter') }}
                </a>
                <a href="{{ route('realisations') }}"
                   class="inline-flex items-center px-8 py-4 bg-transparent text-white font-semibold rounded-full border-2 border-white/60 hover:bg-white/10 hover:border-white transition-all duration-300">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
                    </svg>
                    {{ page_content('realisation_show.cta.secondary_text', 'Voir toutes les réalisations') }}
                </a>
            </div>
            <p class="text-sm text-blue-300">
                {!! page_content('realisation_show.cta.reassurance', '✨ Consultation gratuite • 🎯 Solutions sur mesure • 🏆 Expertise reconnue') !!}
            </p>
        </div>
    </div>
</section>

<!-- PROJETS SIMILAIRES -->
@if(isset($projetsSimilaires) && $projetsSimilaires->count() > 0)
    <section class="py-20" :class="darkMode ? 'bg-slate-800' : 'bg-slate-50'">
        <div class="max-w-7xl mx-auto px-6">
            <div class="text-center mb-14 animate-fadeInUp">
                <h2 class="text-4xl font-bold mb-4" :class="darkMode ? 'text-white' : 'text-slate-900'">
                    {{ page_content('realisation_show.related.title', 'Projets similaires') }}
                </h2>
                <p class="text-xl max-w-2xl mx-auto" :class="darkMode ? 'text-slate-300' : 'text-slate-600'">
                    {{ page_content('realisation_show.related.description', 'Découvrez d\'autres réalisations dans le même domaine') }}
                </p>
            </div>

            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach($projetsSimilaires as $index => $projetSimilaire)
                    <a href="{{ route('realisations.show', $projetSimilaire->slug) }}"
                       class="group rounded-2xl shadow-lg hover:shadow-xl overflow-hidden block transition-all duration-300 hover:-translate-y-2 animate-scaleIn border"
                       :class="darkMode ? 'bg-slate-900 border-slate-700/60' : 'bg-white border-slate-200'"
                       style="animation-delay: {{ $index * 0.1 }}s;">

                        <div class="h-52 overflow-hidden relative"
                             :class="darkMode ? 'bg-gradient-to-br from-blue-900/30 to-indigo-900/30' : 'bg-gradient-to-br from-blue-50 to-indigo-50'">
                            @if($projetSimilaire->mediaAffiche())
                                <img src="{{ asset('storage/'.$projetSimilaire->mediaAffiche()->fichier) }}"
                                     alt="{{ $projetSimilaire->mediaAffiche()->alt ?? $projetSimilaire->titre }}"
                                     loading="lazy"
                                     class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                            @else
                                <div class="w-full h-full flex items-center justify-center">
                                    <svg class="w-14 h-14" :class="darkMode ? 'text-blue-800' : 'text-blue-200'"
                                         fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
                                    </svg>
                                </div>
                            @endif
                            <div class="absolute inset-0 bg-gradient-to-t from-black/40 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                        </div>

                        <div class="p-6">
                            <h3 class="text-lg font-bold mb-2 group-hover:text-blue-600 transition-colors"
                                :class="darkMode ? 'text-white' : 'text-slate-900'">
                                {{ $projetSimilaire->titre }}
                            </h3>
                            <p class="text-sm line-clamp-2 mb-3" :class="darkMode ? 'text-slate-400' : 'text-slate-500'">
                                {{ Str::limit(strip_tags($projetSimilaire->description), 100) }}
                            </p>
                            @if($projetSimilaire->date_realisation)
                                <p class="text-xs" :class="darkMode ? 'text-slate-500' : 'text-slate-400'">
                                    {{ $projetSimilaire->date_realisation->format('Y') }}
                                </p>
                            @endif
                        </div>
                    </a>
                @endforeach
            </div>

            <div class="text-center mt-12">
                <a href="{{ route('realisations.index') }}"
                   class="inline-flex items-center px-7 py-3 bg-gradient-to-r from-blue-700 to-indigo-700 hover:from-blue-800 hover:to-indigo-800 text-white font-semibold rounded-full shadow-lg hover:shadow-xl transition-all duration-300">
                    {{ page_content('realisation_show.related.view_all_text', 'Voir toutes les réalisations') }}
                    <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                    </svg>
                </a>
            </div>
        </div>
    </section>
@endif

@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const galleryImages = document.querySelectorAll('.gallery-image');
        galleryImages.forEach(image => {
            image.addEventListener('click', function() {
                console.log('Image cliquée:', this.src);
            });
        });
    });
</script>
@endpush
