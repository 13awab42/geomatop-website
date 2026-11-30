@extends('layouts.public')

@php
use Illuminate\Support\Str;
@endphp

@section('title', page_content('articles.meta_title', 'Articles & Actualités – Geomatop | Blog Géomatique aux Comores'))
@section('meta_description', page_content('articles.meta_description', 'Découvrez nos articles, analyses et actualités autour de la géomatique, du SIG et des solutions spatiales aux Comores.'))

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
    
    .article-card {
        transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    }
    
    .article-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.2);
    }
    
    .article-image {
        transition: transform 0.6s cubic-bezier(0.4, 0, 0.2, 1);
    }
    
    .article-card:hover .article-image {
        transform: scale(1.08);
    }
    
    .line-clamp-3 {
        display: -webkit-box;
        -webkit-line-clamp: 3;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }
</style>
@endpush

@section('content')

<!-- HERO SECTION -->
<section class="relative py-20 lg:py-32 overflow-hidden bg-gradient-to-br from-slate-900 via-blue-950 to-indigo-950">
    <div class="absolute inset-0 overflow-hidden pointer-events-none">
        <div class="absolute -top-40 -right-40 w-96 h-96 rounded-full bg-gradient-to-r from-blue-400/15 to-violet-400/15 animate-float"></div>
        <div class="absolute -bottom-40 -left-40 w-96 h-96 rounded-full bg-gradient-to-r from-indigo-400/10 to-blue-400/10 animate-float" style="animation-delay: 2s;"></div>
        <div class="absolute top-1/3 right-1/3 w-72 h-72 rounded-full bg-gradient-to-r from-violet-400/8 to-indigo-400/8 animate-float" style="animation-delay: 1s;"></div>
    </div>
    
    <div class="relative max-w-7xl mx-auto px-6">
        <div class="text-center space-y-8 animate-fadeInUp">
            
            <nav class="text-sm">
                <ul class="flex items-center justify-center space-x-2 text-blue-300">
                    <li><a href="{{ route('home') }}" class="hover:text-white transition">{{ page_content('articles.breadcrumb.home', 'Accueil') }}</a></li>
                    <li class="before:content-['/'] before:mx-2 text-white font-medium">{{ page_content('articles.breadcrumb.current', 'Articles') }}</li>
                </ul>
            </nav>
            
            <div class="inline-flex items-center px-4 py-2 rounded-full bg-blue-500/15 backdrop-blur-sm border border-blue-400/25 text-blue-200 text-sm font-semibold">
                <span class="w-2 h-2 bg-blue-400 rounded-full mr-2 animate-pulse"></span>
                {{ page_content('articles.hero.badge', 'Blog & Actualités') }}
            </div>
            
            <div class="space-y-5">
                <h1 class="text-5xl lg:text-6xl font-bold leading-tight text-white">
                    {!! page_content('articles.hero.title', 'Articles & <span class="text-transparent bg-clip-text bg-gradient-to-r from-blue-400 to-violet-400">Analyses</span>') !!}
                </h1>
                <p class="text-xl text-blue-200 leading-relaxed max-w-3xl mx-auto">
                    {!! page_content('articles.hero.description', 'Veille technologique, expertise et retours d\'expérience autour du <strong>SIG</strong>, de la <strong>cartographie</strong> et des solutions géospatiales aux <strong>Comores</strong>.') !!}
                </p>
            </div>
            
            <div class="grid grid-cols-3 gap-6 max-w-2xl mx-auto pt-6">
                <div class="text-center">
                    <div class="text-3xl font-bold text-white mb-1">{{ page_content('articles.hero.stat1_number', $articles->count()) }}</div>
                    <div class="text-sm text-blue-300">{{ page_content('articles.hero.stat1_label', 'Articles') }}</div>
                </div>
                <div class="text-center">
                    <div class="text-3xl font-bold text-white mb-1">{{ page_content('articles.hero.stat2_number', '100%') }}</div>
                    <div class="text-sm text-blue-300">{{ page_content('articles.hero.stat2_label', 'Expertise') }}</div>
                </div>
                <div class="text-center">
                    <div class="text-3xl font-bold text-white mb-1">{{ page_content('articles.hero.stat3_number', 'Gratuit') }}</div>
                    <div class="text-sm text-blue-300">{{ page_content('articles.hero.stat3_label', 'Accès libre') }}</div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="absolute bottom-0 left-0 right-0">
        <svg class="w-full h-14" :class="darkMode ? 'text-slate-900' : 'text-slate-50'" preserveAspectRatio="none" viewBox="0 0 1200 120" fill="currentColor">
            <path d="M321.39,56.44c58-10.79,114.16-30.13,172-41.86,82.39-16.72,168.19-17.73,250.45-.39C823.78,31,906.67,72,985.66,92.83c70.05,18.48,146.53,26.09,214.34,3V0H0V27.35A600.21,600.21,0,0,0,321.39,56.44Z"></path>
        </svg>
    </div>
</section>

<!-- LISTING DES ARTICLES -->
<section class="py-20" :class="darkMode ? 'bg-slate-900' : 'bg-slate-50'">
    <div class="max-w-7xl mx-auto px-6">

        @if($articles->count())
            <div class="grid gap-8 md:grid-cols-2 lg:grid-cols-3">

                @foreach($articles as $index => $article)
                @php
                    $media = $article->mediaAffiche();
                    $file = $media->fichier ?? null;
                    $extension = $file ? strtolower(pathinfo($file, PATHINFO_EXTENSION)) : null;
                    $images = ['jpg','jpeg','png','gif','webp','svg'];
                @endphp

                <article class="article-card rounded-3xl shadow-lg overflow-hidden flex flex-col animate-scaleIn border"
                         style="animation-delay: {{ $index * 0.08 }}s;"
                         :class="darkMode ? 'bg-slate-800 border-slate-700/60' : 'bg-white border-slate-200'">

                    <div class="h-52 overflow-hidden relative group"
                         :class="darkMode ? 'bg-gradient-to-br from-blue-900/30 to-indigo-900/30' : 'bg-gradient-to-br from-blue-50 to-indigo-50'">

                        @if($file && in_array($extension, $images))
                            <a href="{{ route('articles.show', $article->slug) }}">
                                <img src="{{ asset('storage/'.$file) }}" alt="{{ $media->alt ?? $article->titre }}"
                                     loading="lazy" class="article-image w-full h-full object-cover">
                            </a>
                        @elseif($file)
                            <a href="{{ route('articles.show', $article->slug) }}"
                               class="w-full h-full flex flex-col items-center justify-center"
                               :class="darkMode ? 'bg-slate-700' : 'bg-slate-100'">
                                <svg class="w-16 h-16 mb-2" :class="darkMode ? 'text-slate-400' : 'text-slate-400'" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a2 2 0 00-.586-1.414l-5.414-5.414A2 2 0 0012.586 2H7a2 2 0 00-2 2v15a2 2 0 002 2z"/>
                                </svg>
                                <span class="text-sm font-semibold" :class="darkMode ? 'text-slate-300' : 'text-slate-600'">{{ strtoupper($extension) }}</span>
                            </a>
                        @else
                            <div class="w-full h-full flex items-center justify-center">
                                <svg class="w-16 h-16" :class="darkMode ? 'text-blue-800' : 'text-blue-200'" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                </svg>
                            </div>
                        @endif

                        <div class="absolute inset-0 bg-gradient-to-t from-black/40 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>

                        <div class="absolute top-3 left-3 px-3 py-1 rounded-full text-xs font-semibold shadow-lg backdrop-blur-sm"
                             :class="darkMode ? 'bg-slate-900/80 text-blue-300' : 'bg-white/90 text-blue-700'">
                            {{ page_content('articles.card.badge', 'Article') }}
                        </div>
                    </div>

                    <div class="p-7 flex flex-col flex-grow">
                        <div class="flex items-center space-x-4 text-xs mb-4" :class="darkMode ? 'text-slate-500' : 'text-slate-400'">
                            <div class="flex items-center">
                                <svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                </svg>
                                {{ $article->published_at?->translatedFormat('d M Y') }}
                            </div>
                            <div class="flex items-center">
                                <svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                {{ page_content('articles.card.reading_time', '5 min') }}
                            </div>
                        </div>

                        <h2 class="text-xl font-bold mb-3 transition-colors" :class="darkMode ? 'text-white hover:text-blue-400' : 'text-slate-900 hover:text-blue-700'">
                            <a href="{{ route('articles.show', $article->slug) }}">{{ $article->titre }}</a>
                        </h2>

                        <p class="text-sm leading-relaxed mb-5 line-clamp-3 flex-grow" :class="darkMode ? 'text-slate-400' : 'text-slate-500'">
                            {{ $article->resume }}
                        </p>

                        <div class="mt-auto pt-4 border-t" :class="darkMode ? 'border-slate-700' : 'border-slate-100'">
                            <a href="{{ route('articles.show', $article->slug) }}"
                               class="group inline-flex items-center font-semibold text-sm transition-colors"
                               :class="darkMode ? 'text-blue-400 hover:text-blue-300' : 'text-blue-700 hover:text-blue-800'">
                                {{ page_content('articles.card.cta_text', 'Lire l\'article') }}
                                <svg class="w-4 h-4 ml-2 group-hover:translate-x-1.5 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                                </svg>
                            </a>
                        </div>
                    </div>
                </article>
                @endforeach
            </div>
            
            @if(method_exists($articles, 'links'))
                <div class="mt-14">{{ $articles->links() }}</div>
            @endif
            
        @else
            <div class="text-center py-20">
                <div class="inline-flex items-center justify-center w-20 h-20 rounded-full mb-6"
                     :class="darkMode ? 'bg-blue-900/30' : 'bg-blue-100'">
                    <svg class="w-10 h-10" :class="darkMode ? 'text-blue-400' : 'text-blue-600'" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                </div>
                <h3 class="text-2xl font-bold mb-3" :class="darkMode ? 'text-white' : 'text-slate-900'">{{ page_content('articles.empty.title', 'Aucun article disponible') }}</h3>
                <p class="mb-8" :class="darkMode ? 'text-slate-400' : 'text-slate-500'">{{ page_content('articles.empty.description', 'Nos premiers articles seront bientôt publiés. Revenez nous voir !') }}</p>
                <a href="{{ route('home') }}"
                   class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-blue-700 to-indigo-700 hover:from-blue-800 hover:to-indigo-800 text-white font-semibold rounded-full shadow-lg hover:shadow-xl transition-all duration-300">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                    </svg>
                    {{ page_content('articles.empty.cta_text', 'Retour à l\'accueil') }}
                </a>
            </div>
        @endif
    </div>
</section>

<!-- SECTION NEWSLETTER -->
<section id="newsletter" class="py-20 bg-gradient-to-br from-blue-800 via-indigo-900 to-violet-900">
    <div class="max-w-4xl mx-auto px-6 text-center">
        <div class="space-y-6">
            <div class="inline-flex items-center justify-center w-14 h-14 bg-white/10 backdrop-blur-sm rounded-full mb-2">
                <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                </svg>
            </div>
            <h2 class="text-4xl font-bold text-white">{{ page_content('articles.newsletter.title', 'Restez informé') }}</h2>
            <p class="text-xl text-blue-200 max-w-2xl mx-auto">{{ page_content('articles.newsletter.description', 'Recevez nos derniers articles et actualités directement dans votre boîte mail') }}</p>

            @if(session('success_newsletter'))
                <div class="bg-emerald-500/20 text-emerald-100 p-4 rounded-xl max-w-md mx-auto border border-emerald-300/25">
                    {{ session('success_newsletter') }}
                </div>
            @endif

            <form class="max-w-md mx-auto mt-6" action="{{ route('newsletter.store') }}" method="POST">
                @csrf
                <div class="flex flex-col sm:flex-row gap-3">
                    <input type="email" name="email" value="{{ old('email') }}"
                        placeholder="{{ page_content('articles.newsletter.placeholder', 'votre@email.com') }}"
                        required
                        class="flex-1 px-6 py-4 rounded-full bg-white/10 backdrop-blur-sm border border-white/20 text-white placeholder-blue-300 focus:bg-white/15 focus:outline-none focus:ring-2 focus:ring-white/30 transition">
                    <button type="submit"
                        class="px-8 py-4 bg-white text-blue-800 font-semibold rounded-full shadow-xl hover:shadow-2xl hover:scale-105 transition-all duration-300">
                        {{ page_content('articles.newsletter.button_text', 'S\'abonner') }}
                    </button>
                </div>
                @error('email')<p class="text-red-300 text-sm mt-3">{{ $message }}</p>@enderror
                <p class="text-xs text-blue-300 mt-3">{{ page_content('articles.newsletter.reassurance', '🔒 Vos données sont sécurisées • Désabonnement facile') }}</p>
            </form>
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
