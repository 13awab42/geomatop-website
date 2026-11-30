@extends('layouts.public')

@php
use Illuminate\Support\Str;
@endphp

@section('title', $service->meta_title ?: $service->titre . ' – Geomatop')
@section('meta_description', $service->meta_description ?: Str::limit(strip_tags($service->description), 160))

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
    .animate-fadeInUp { animation: fadeInUp 0.8s ease-out forwards; }
    .animate-float { animation: float 3s ease-in-out infinite; }
    .gradient-text {
        background: linear-gradient(135deg, #3B82F6 0%, #4F46E5 50%, #7C3AED 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }
    .hover-lift { transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1); }
    .hover-lift:hover {
        transform: translateY(-8px);
        box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.2);
    }
    .prose-custom { color: inherit; }
    .prose-custom h2 { font-size: 2rem; font-weight: 700; margin-top: 2.5rem; margin-bottom: 1.5rem; }
    .prose-custom h3 { font-size: 1.5rem; font-weight: 600; margin-top: 2rem; margin-bottom: 1rem; }
    .prose-custom p { margin-bottom: 1.5rem; line-height: 1.8; }
    .prose-custom ul, .prose-custom ol { margin-bottom: 1.5rem; padding-left: 1.5rem; }
    .prose-custom li { margin-bottom: 0.5rem; }
    .prose-custom strong { font-weight: 600; color: #1D4ED8; }
    .dark .prose-custom strong { color: #60A5FA; }
    .prose-custom a { color: #2563EB; text-decoration: underline; }
    .prose-custom a:hover { color: #1E40AF; }
    .dark .prose-custom a { color: #60A5FA; }
    .dark .prose-custom a:hover { color: #93C5FD; }
</style>
@endpush

@section('content')

<!-- HERO SECTION -->
<section class="relative py-20 lg:py-32 overflow-hidden" :class="darkMode ? 'bg-slate-900' : 'bg-slate-50'">
    <div class="absolute inset-0 overflow-hidden pointer-events-none">
        <div class="absolute -top-40 -right-40 w-80 h-80 rounded-full bg-gradient-to-r from-blue-400/12 to-violet-400/12 animate-float"></div>
        <div class="absolute -bottom-40 -left-40 w-80 h-80 rounded-full bg-gradient-to-r from-indigo-400/8 to-blue-400/8 animate-float" style="animation-delay: 2s;"></div>
    </div>

    <div class="relative max-w-7xl mx-auto px-6">
        <div class="grid lg:grid-cols-2 gap-16 items-center">

            {{-- Colonne texte --}}
            <div class="space-y-8 animate-fadeInUp">
                <nav class="text-sm">
                    <ul class="flex items-center space-x-2" :class="darkMode ? 'text-slate-400' : 'text-slate-500'">
                        <li><a href="{{ route('home') }}" class="hover:text-blue-600 transition">{{ page_content('service_show.breadcrumb.home', 'Accueil') }}</a></li>
                        <li class="before:content-['/'] before:mx-2">
                            <a href="{{ route('services') }}" class="hover:text-blue-600 transition">{{ page_content('service_show.breadcrumb.services', 'Services') }}</a>
                        </li>
                        <li class="before:content-['/'] before:mx-2 font-medium" :class="darkMode ? 'text-white' : 'text-slate-900'">{{ $service->titre }}</li>
                    </ul>
                </nav>

                <div class="inline-flex items-center px-4 py-2 rounded-full text-sm font-semibold"
                     :class="darkMode ? 'bg-blue-900/40 text-blue-300 ring-1 ring-blue-700/50' : 'bg-blue-50 text-blue-700 ring-1 ring-blue-200'">
                    <span class="w-2 h-2 bg-blue-500 rounded-full mr-2 animate-pulse"></span>
                    {{ page_content('service_show.hero.badge', 'Service professionnel') }}
                </div>

                <div class="space-y-6">
                    <h1 class="text-5xl lg:text-6xl font-bold leading-tight" :class="darkMode ? 'text-white' : 'text-slate-900'">
                        {{ $service->titre }}
                    </h1>
                    <p class="text-xl leading-relaxed" :class="darkMode ? 'text-slate-300' : 'text-slate-600'">
                        {{ Str::limit(strip_tags($service->description), 200) }}
                    </p>
                </div>

                <div class="flex flex-wrap gap-4">
                    <a href="{{ page_content('service_show.hero.cta_primary_link', route('contact.create')) }}"
                       class="group inline-flex items-center px-8 py-4 bg-gradient-to-r from-blue-700 via-indigo-700 to-violet-700 hover:from-blue-800 hover:via-indigo-800 hover:to-violet-800 text-white font-semibold rounded-full shadow-xl hover:shadow-2xl transform hover:scale-105 transition-all duration-300">
                        <svg class="w-5 h-5 mr-2 group-hover:rotate-12 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
                        </svg>
                        {{ page_content('service_show.hero.cta_primary_text', 'Demander un devis') }}
                    </a>
                    <a href="{{ route('services') }}"
                       class="inline-flex items-center px-8 py-4 font-semibold rounded-full shadow-lg hover:shadow-xl border-2 transition-all duration-300"
                       :class="darkMode ? 'bg-slate-800 text-slate-100 border-slate-700 hover:border-blue-500 hover:text-blue-400' : 'bg-white text-slate-800 border-slate-200 hover:border-blue-500 hover:text-blue-700'">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                        </svg>
                        {{ page_content('service_show.hero.cta_secondary_text', 'Tous les services') }}
                    </a>
                </div>

                <div class="grid grid-cols-3 gap-6 pt-8 border-t" :class="darkMode ? 'border-slate-700' : 'border-slate-200'">
                    <div class="text-center">
                        <div class="text-3xl font-bold text-blue-600 dark:text-blue-400 mb-1">{{ page_content('service_show.hero.stat1_number', '100%') }}</div>
                        <div class="text-sm" :class="darkMode ? 'text-slate-400' : 'text-slate-500'">{{ page_content('service_show.hero.stat1_label', 'Sur mesure') }}</div>
                    </div>
                    <div class="text-center">
                        <div class="text-3xl font-bold text-emerald-600 dark:text-emerald-400 mb-1">{{ page_content('service_show.hero.stat2_number', '24h') }}</div>
                        <div class="text-sm" :class="darkMode ? 'text-slate-400' : 'text-slate-500'">{{ page_content('service_show.hero.stat2_label', 'Réponse') }}</div>
                    </div>
                    <div class="text-center">
                        <div class="text-3xl font-bold text-violet-600 dark:text-violet-400 mb-1">{{ page_content('service_show.hero.stat3_number', 'Expert') }}</div>
                        <div class="text-sm" :class="darkMode ? 'text-slate-400' : 'text-slate-500'">{{ page_content('service_show.hero.stat3_label', 'Certifié') }}</div>
                    </div>
                </div>
            </div>

            {{-- Colonne image --}}
            <div class="relative animate-fadeInUp" style="animation-delay: 0.2s;">
                <div class="relative group">
                    <div class="absolute inset-0 bg-gradient-to-r from-blue-500/12 to-violet-500/12 rounded-3xl blur-2xl transition-all duration-500"></div>
                    <div class="relative rounded-3xl overflow-hidden shadow-2xl border"
                         :class="darkMode ? 'border-slate-700/60' : 'border-slate-200'">
                        @if($service->mediaAffiche())
                            <img src="{{ asset('storage/'.$service->mediaAffiche()->fichier) }}"
                                 alt="{{ $service->mediaAffiche()->alt ?? $service->titre }}"
                                 loading="lazy"
                                 class="w-full h-auto object-cover hover:scale-105 transition-transform duration-700">
                        @else
                            <div class="w-full h-96 flex items-center justify-center"
                                 :class="darkMode ? 'bg-gradient-to-br from-blue-900/40 to-indigo-900/40' : 'bg-gradient-to-br from-blue-50 to-indigo-50'">
                                <svg class="w-32 h-32" :class="darkMode ? 'text-blue-800' : 'text-blue-200'" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"/>
                                </svg>
                            </div>
                        @endif
                    </div>

                    {{-- Badge qualité --}}
                    <div class="absolute -bottom-6 -right-6 rounded-2xl px-5 py-4 shadow-2xl border"
                         :class="darkMode ? 'bg-slate-900/95 border-slate-700/50' : 'bg-white/95 border-white/50'">
                        <div class="flex items-center space-x-3">
                            <div class="w-11 h-11 bg-gradient-to-br from-emerald-500 to-emerald-700 rounded-xl flex items-center justify-center flex-shrink-0">
                                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                                </svg>
                            </div>
                            <div>
                                <p class="text-sm font-semibold" :class="darkMode ? 'text-white' : 'text-slate-900'">{{ page_content('service_show.hero.badge_title', 'Qualité') }}</p>
                                <p class="text-xs" :class="darkMode ? 'text-slate-400' : 'text-slate-500'">{{ page_content('service_show.hero.badge_subtitle', 'Garantie') }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- DESCRIPTION DÉTAILLÉE -->
<section class="py-20" :class="darkMode ? 'bg-slate-800' : 'bg-white'">
    <div class="max-w-4xl mx-auto px-6">
        <div class="mb-10">
            <h2 class="text-3xl font-bold mb-4" :class="darkMode ? 'text-white' : 'text-slate-900'">
                {{ page_content('service_show.content.title', 'Description détaillée') }}
            </h2>
            <div class="w-20 h-1 bg-gradient-to-r from-blue-600 via-indigo-600 to-violet-600 rounded-full"></div>
        </div>
        <article class="prose prose-lg prose-blue max-w-none prose-custom"
                 :class="darkMode ? 'text-slate-300' : 'text-slate-700'">
            {!! $service->description !!}
        </article>
    </div>
</section>

<!-- AVANTAGES -->
<section class="py-20" :class="darkMode ? 'bg-slate-900' : 'bg-slate-50'">
    <div class="max-w-7xl mx-auto px-6">
        <div class="text-center mb-14">
            <h2 class="text-4xl font-bold mb-4" :class="darkMode ? 'text-white' : 'text-slate-900'">
                {{ page_content('service_show.advantages.title', 'Pourquoi choisir ce service ?') }}
            </h2>
            <p class="text-xl max-w-2xl mx-auto" :class="darkMode ? 'text-slate-300' : 'text-slate-600'">
                {{ page_content('service_show.advantages.description', 'Des avantages concrets pour votre projet') }}
            </p>
        </div>

        <div class="grid md:grid-cols-3 gap-8">
            {{-- Avantage 1 --}}
            <div class="rounded-2xl p-8 shadow-lg hover-lift border"
                 :class="darkMode ? 'bg-slate-800 border-slate-700/60' : 'bg-white border-slate-200'">
                @php $advantage1Icon = page_media('service_show.advantages.advantage1.icon'); @endphp
                <div class="w-14 h-14 rounded-2xl flex items-center justify-center mb-5 overflow-hidden"
                     :class="darkMode ? 'bg-blue-900/30' : 'bg-blue-100'">
                    @if($advantage1Icon)
                        <img src="{{ asset('storage/' . $advantage1Icon->fichier) }}" alt="{{ $advantage1Icon->alt ?? 'Icône' }}" class="w-7 h-7 object-contain">
                    @else
                        <svg class="w-7 h-7" :class="darkMode ? 'text-blue-400' : 'text-blue-600'" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                        </svg>
                    @endif
                </div>
                <h3 class="text-xl font-bold mb-3" :class="darkMode ? 'text-white' : 'text-slate-900'">{{ page_content('service_show.advantages.advantage1.title', 'Rapidité d\'exécution') }}</h3>
                <p :class="darkMode ? 'text-slate-300' : 'text-slate-600'">{{ page_content('service_show.advantages.advantage1.description', 'Délais optimisés grâce à notre expertise et nos équipements de pointe.') }}</p>
            </div>

            {{-- Avantage 2 --}}
            <div class="rounded-2xl p-8 shadow-lg hover-lift border"
                 :class="darkMode ? 'bg-slate-800 border-slate-700/60' : 'bg-white border-slate-200'">
                @php $advantage2Icon = page_media('service_show.advantages.advantage2.icon'); @endphp
                <div class="w-14 h-14 rounded-2xl flex items-center justify-center mb-5 overflow-hidden"
                     :class="darkMode ? 'bg-emerald-900/30' : 'bg-emerald-100'">
                    @if($advantage2Icon)
                        <img src="{{ asset('storage/' . $advantage2Icon->fichier) }}" alt="{{ $advantage2Icon->alt ?? 'Icône' }}" class="w-7 h-7 object-contain">
                    @else
                        <svg class="w-7 h-7" :class="darkMode ? 'text-emerald-400' : 'text-emerald-600'" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    @endif
                </div>
                <h3 class="text-xl font-bold mb-3" :class="darkMode ? 'text-white' : 'text-slate-900'">{{ page_content('service_show.advantages.advantage2.title', 'Précision maximale') }}</h3>
                <p :class="darkMode ? 'text-slate-300' : 'text-slate-600'">{{ page_content('service_show.advantages.advantage2.description', 'Technologies GPS/GNSS RTK et méthodologies rigoureuses pour des résultats fiables.') }}</p>
            </div>

            {{-- Avantage 3 --}}
            <div class="rounded-2xl p-8 shadow-lg hover-lift border"
                 :class="darkMode ? 'bg-slate-800 border-slate-700/60' : 'bg-white border-slate-200'">
                @php $advantage3Icon = page_media('service_show.advantages.advantage3.icon'); @endphp
                <div class="w-14 h-14 rounded-2xl flex items-center justify-center mb-5 overflow-hidden"
                     :class="darkMode ? 'bg-violet-900/30' : 'bg-violet-100'">
                    @if($advantage3Icon)
                        <img src="{{ asset('storage/' . $advantage3Icon->fichier) }}" alt="{{ $advantage3Icon->alt ?? 'Icône' }}" class="w-7 h-7 object-contain">
                    @else
                        <svg class="w-7 h-7" :class="darkMode ? 'text-violet-400' : 'text-violet-600'" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192l-3.536 3.536M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-5 0a4 4 0 11-8 0 4 4 0 018 0z"/>
                        </svg>
                    @endif
                </div>
                <h3 class="text-xl font-bold mb-3" :class="darkMode ? 'text-white' : 'text-slate-900'">{{ page_content('service_show.advantages.advantage3.title', 'Support continu') }}</h3>
                <p :class="darkMode ? 'text-slate-300' : 'text-slate-600'">{{ page_content('service_show.advantages.advantage3.description', 'Accompagnement personnalisé et assistance technique durant tout le projet.') }}</p>
            </div>
        </div>
    </div>
</section>

<!-- CTA -->
<section class="py-20 bg-gradient-to-br from-blue-800 via-indigo-900 to-violet-900">
    <div class="max-w-5xl mx-auto px-6">
        <div class="rounded-3xl p-12 lg:p-16 shadow-2xl border"
             :class="darkMode ? 'bg-slate-900 border-slate-700/50' : 'bg-white border-white/20'">
            <div class="text-center space-y-8">
                <div>
                    <h2 class="text-4xl lg:text-5xl font-bold mb-4" :class="darkMode ? 'text-white' : 'text-slate-900'">
                        {{ page_content('service_show.cta.title', 'Intéressé par ce service ?') }}
                    </h2>
                    <p class="text-xl max-w-2xl mx-auto" :class="darkMode ? 'text-slate-300' : 'text-slate-600'">
                        {{ page_content('service_show.cta.description', 'Discutons de votre projet et obtenez un devis personnalisé sous 24h') }}
                    </p>
                </div>

                <div class="flex flex-wrap justify-center gap-4">
                    <a href="{{ page_content('service_show.cta.primary_link', route('contact.create')) }}"
                       class="group inline-flex items-center px-8 py-4 bg-gradient-to-r from-blue-700 via-indigo-700 to-violet-700 hover:from-blue-800 hover:via-indigo-800 hover:to-violet-800 text-white font-semibold rounded-full shadow-xl hover:shadow-2xl hover:scale-105 transition-all duration-300">
                        <svg class="w-5 h-5 mr-2 group-hover:rotate-12 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                        </svg>
                        {{ page_content('service_show.cta.primary_text', 'Demander un devis gratuit') }}
                    </a>
                    <a href="tel:{{ page_content('service_show.cta.phone', '+2693412345') }}"
                       class="inline-flex items-center px-8 py-4 font-semibold rounded-full shadow-lg hover:shadow-xl border-2 transition-all duration-300"
                       :class="darkMode ? 'bg-slate-800 text-slate-100 border-slate-700 hover:border-blue-500 hover:text-blue-400' : 'bg-slate-50 text-slate-800 border-slate-200 hover:border-blue-500 hover:text-blue-700'">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                        </svg>
                        {{ page_content('service_show.cta.secondary_text', 'Appelez-nous') }}
                    </a>
                </div>

                <div class="pt-6 border-t" :class="darkMode ? 'border-slate-700' : 'border-slate-200'">
                    <p class="text-sm" :class="darkMode ? 'text-slate-500' : 'text-slate-400'">
                        {{ page_content('service_show.cta.reassurance', '🔒 Vos données sont sécurisées • ⚡ Réponse garantie sous 24h • ✨ Devis gratuit et sans engagement') }}
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const sections = document.querySelectorAll('article.prose-custom h2, article.prose-custom h3');
        sections.forEach(section => {
            section.style.cursor = 'pointer';
            section.addEventListener('click', function() {
                this.classList.add('text-blue-600');
                setTimeout(() => this.classList.remove('text-blue-600'), 1000);
            });
        });
    });
</script>
@endpush
