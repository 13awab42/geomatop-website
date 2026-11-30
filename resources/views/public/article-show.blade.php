@extends('layouts.public')

@php
use Illuminate\Support\Str;
@endphp

@section('title', $article->meta_title ?? ($article->titre . ' – Geomatop'))
@section('meta_description', $article->meta_description ?? Str::limit(strip_tags($article->resume), 155))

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
    
    /* Contenu de l'article */
    .article-content {
        font-size: 1.125rem;
        line-height: 1.8;
    }
    
    .article-content h2 {
        font-size: 2rem;
        font-weight: 700;
        margin-top: 3rem;
        margin-bottom: 1.5rem;
    }
    
    .article-content h3 {
        font-size: 1.5rem;
        font-weight: 600;
        margin-top: 2.5rem;
        margin-bottom: 1rem;
    }
    
    .article-content h4 {
        font-size: 1.25rem;
        font-weight: 600;
        margin-top: 2rem;
        margin-bottom: 0.75rem;
    }
    
    .article-content p { margin-bottom: 1.5rem; }
    
    .article-content ul, .article-content ol {
        margin-bottom: 1.5rem;
        padding-left: 2rem;
    }
    
    .article-content li { margin-bottom: 0.75rem; }
    
    .article-content strong {
        font-weight: 600;
        color: #1D4ED8;
    }
    
    .dark .article-content strong { color: #60A5FA; }
    
    .article-content a { color: #2563EB; text-decoration: underline; text-decoration-color: rgba(37,99,235,0.3); transition: all 0.2s; }
    .article-content a:hover { color: #1E40AF; }
    .dark .article-content a { color: #60A5FA; }
    .dark .article-content a:hover { color: #93C5FD; }
    
    .article-content blockquote {
        border-left: 4px solid #4F46E5;
        padding-left: 1.5rem;
        margin: 2rem 0;
        font-style: italic;
        color: #4B5563;
    }
    
    .dark .article-content blockquote {
        border-left-color: #818CF8;
        color: #9CA3AF;
    }
    
    .article-content img { border-radius: 1rem; margin: 2rem 0; box-shadow: 0 10px 25px rgba(0,0,0,0.1); }
    
    .article-content code {
        background: #F1F5F9;
        padding: 0.2rem 0.4rem;
        border-radius: 0.25rem;
        font-size: 0.875em;
        font-family: 'Courier New', monospace;
    }
    
    .dark .article-content code { background: #1E293B; }
    
    .article-content pre {
        background: #0F172A;
        color: #F8FAFC;
        padding: 1.5rem;
        border-radius: 0.75rem;
        overflow-x: auto;
        margin: 2rem 0;
    }
    
    .article-content pre code { background: transparent; padding: 0; }
    
    .toc { position: sticky; top: 100px; }
    .toc a { display: block; padding: 0.4rem 0; transition: color 0.2s; }
    .toc a.active { font-weight: 600; }
</style>
@endpush

@section('content')

<!-- HERO SECTION -->
<section class="relative bg-gradient-to-br from-slate-900 via-blue-950 to-indigo-950 text-white overflow-hidden">

    @php
        $media = $article->mediaAffiche();
        $file = $media->fichier ?? null;
        $extension = $file ? strtolower(pathinfo($file, PATHINFO_EXTENSION)) : null;
        $images = ['jpg','jpeg','png','gif','webp','svg'];
    @endphp

    @if($file && in_array($extension, $images))
        <div class="absolute inset-0">
            <img src="{{ asset('storage/'.$file) }}" alt="{{ $media->alt ?? $article->titre }}"
                 class="w-full h-full object-cover opacity-30">
            <div class="absolute inset-0 bg-gradient-to-t from-slate-900 via-slate-900/75 to-slate-900/30"></div>
        </div>
    @elseif($file)
        <div class="absolute inset-0 flex items-center justify-center bg-slate-900">
            <div class="text-center">
                <svg class="w-20 h-20 mx-auto text-slate-600 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a2 2 0 00-.586-1.414l-5.414-5.414A2 2 0 0012.586 2H7a2 2 0 00-2 2v15a2 2 0 002 2z"/>
                </svg>
                <span class="text-sm font-semibold text-slate-400">{{ strtoupper($extension) }}</span>
            </div>
            <div class="absolute inset-0 bg-gradient-to-t from-slate-900 via-slate-900/80 to-slate-900/40"></div>
        </div>
    @else
        <div class="absolute inset-0 bg-gradient-to-br from-slate-900 via-blue-950 to-indigo-950"></div>
    @endif

    <div class="absolute inset-0 overflow-hidden pointer-events-none">
        <div class="absolute -top-40 -right-40 w-80 h-80 rounded-full bg-gradient-to-r from-blue-400/15 to-violet-400/15 animate-float"></div>
        <div class="absolute -bottom-40 -left-40 w-80 h-80 rounded-full bg-gradient-to-r from-indigo-400/10 to-blue-400/10 animate-float" style="animation-delay: 2s;"></div>
    </div>

    <div class="relative max-w-5xl mx-auto px-6 py-24 lg:py-32">
        <div class="text-center space-y-6 animate-fadeInUp">
            
            <nav class="text-sm">
                <ul class="flex items-center justify-center space-x-2 text-blue-300">
                    <li><a href="{{ route('home') }}" class="hover:text-white transition">{{ page_content('article_show.breadcrumb.home', 'Accueil') }}</a></li>
                    <li class="before:content-['/'] before:mx-2">
                        <a href="{{ route('articles.index') }}" class="hover:text-white transition">{{ page_content('article_show.breadcrumb.articles', 'Articles') }}</a>
                    </li>
                    <li class="before:content-['/'] before:mx-2 text-white font-medium">{{ Str::limit($article->titre, 40) }}</li>
                </ul>
            </nav>
            
            <div class="inline-flex items-center px-4 py-2 rounded-full bg-blue-500/15 backdrop-blur-sm border border-blue-400/25 text-blue-200 text-sm font-semibold">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                </svg>
                {{ page_content('article_show.hero.badge', 'Article') }}
            </div>

            <h1 class="text-4xl lg:text-5xl font-bold leading-tight max-w-4xl mx-auto text-white">
                {{ $article->titre }}
            </h1>
            
            <div class="flex flex-wrap items-center justify-center gap-5 text-blue-200 text-sm">
                <div class="flex items-center">
                    <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                    {{ $article->published_at?->translatedFormat('d F Y') }}
                </div>
                <div class="flex items-center">
                    <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    5 {{ page_content('article_show.hero.reading_time_label', 'min de lecture') }}
                </div>
                <div class="flex items-center">
                    <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                    </svg>
                    {{ rand(50, 500) }} {{ page_content('article_show.hero.views_label', 'vues') }}
                </div>
            </div>
        </div>
    </div>
    
    <div class="absolute bottom-0 left-0 right-0">
        <svg class="w-full h-14" :class="darkMode ? 'text-slate-900' : 'text-white'" preserveAspectRatio="none" viewBox="0 0 1200 120" fill="currentColor">
            <path d="M321.39,56.44c58-10.79,114.16-30.13,172-41.86,82.39-16.72,168.19-17.73,250.45-.39C823.78,31,906.67,72,985.66,92.83c70.05,18.48,146.53,26.09,214.34,3V0H0V27.35A600.21,600.21,0,0,0,321.39,56.44Z"></path>
        </svg>
    </div>
</section>

<!-- CONTENU DE L'ARTICLE -->
<section class="py-20" :class="darkMode ? 'bg-slate-900' : 'bg-white'">
    <div class="max-w-7xl mx-auto px-6">
        <div class="grid lg:grid-cols-12 gap-12">
            
            {{-- Sidebar --}}
            <aside class="hidden lg:block lg:col-span-3">
                <div class="toc">
                    <div class="rounded-2xl p-6 border"
                         :class="darkMode ? 'bg-slate-800 border-slate-700/60' : 'bg-slate-50 border-slate-200'">
                        <h3 class="text-base font-bold mb-4" :class="darkMode ? 'text-white' : 'text-slate-900'">
                            {{ page_content('article_show.toc.title', 'Dans cet article') }}
                        </h3>
                        <nav class="space-y-1">
                            <a href="#resume" class="text-sm transition" :class="darkMode ? 'text-slate-400 hover:text-blue-400' : 'text-slate-500 hover:text-blue-700'">
                                → {{ page_content('article_show.toc.summary_label', 'Résumé') }}
                            </a>
                            <a href="#contenu" class="text-sm transition" :class="darkMode ? 'text-slate-400 hover:text-blue-400' : 'text-slate-500 hover:text-blue-700'">
                                → {{ page_content('article_show.toc.content_label', 'Article complet') }}
                            </a>
                            @if($article->projets->count())
                                <a href="#projets" class="text-sm transition" :class="darkMode ? 'text-slate-400 hover:text-blue-400' : 'text-slate-500 hover:text-blue-700'">
                                    → {{ page_content('article_show.toc.projects_label', 'Réalisations') }}
                                </a>
                            @endif
                        </nav>
                        
                        {{-- Partage social --}}
                        <div class="mt-7 pt-6 border-t" :class="darkMode ? 'border-slate-700' : 'border-slate-200'">
                            <h4 class="text-xs font-semibold uppercase tracking-wider mb-3" :class="darkMode ? 'text-slate-400' : 'text-slate-500'">
                                {{ page_content('article_show.toc.share_title', 'Partager') }}
                            </h4>
                            <div class="flex space-x-2">
                                <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(url()->current()) }}"
                                   target="_blank" title="Facebook"
                                   class="w-9 h-9 bg-blue-600 hover:bg-blue-700 text-white rounded-full flex items-center justify-center transition hover:scale-110">
                                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/>
                                    </svg>
                                </a>
                                <a href="https://twitter.com/intent/tweet?url={{ urlencode(url()->current()) }}&text={{ urlencode($article->titre) }}"
                                   target="_blank" title="Twitter"
                                   class="w-9 h-9 bg-sky-500 hover:bg-sky-600 text-white rounded-full flex items-center justify-center transition hover:scale-110">
                                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M23.953 4.57a10 10 0 01-2.825.775 4.958 4.958 0 002.163-2.723c-.951.555-2.005.959-3.127 1.184a4.92 4.92 0 00-8.384 4.482C7.69 8.095 4.067 6.13 1.64 3.162a4.822 4.822 0 00-.666 2.475c0 1.71.87 3.213 2.188 4.096a4.904 4.904 0 01-2.228-.616v.06a4.923 4.923 0 003.946 4.827 4.996 4.996 0 01-2.212.085 4.936 4.936 0 004.604 3.417 9.867 9.867 0 01-6.102 2.105c-.39 0-.779-.023-1.17-.067a13.995 13.995 0 007.557 2.209c9.053 0 13.998-7.496 13.998-13.985 0-.21 0-.42-.015-.63A9.935 9.935 0 0024 4.59z"/>
                                    </svg>
                                </a>
                                <a href="https://www.linkedin.com/sharing/share-offsite/?url={{ urlencode(url()->current()) }}"
                                   target="_blank" title="LinkedIn"
                                   class="w-9 h-9 bg-blue-700 hover:bg-blue-800 text-white rounded-full flex items-center justify-center transition hover:scale-110">
                                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433c-1.144 0-2.063-.926-2.063-2.065 0-1.138.92-2.063 2.063-2.063 1.14 0 2.064.925 2.064 2.063 0 1.139-.925 2.065-2.064 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/>
                                    </svg>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </aside>

            {{-- Contenu principal --}}
            <main class="lg:col-span-9">
                
                @if($article->resume)
                    <div id="resume" class="border-l-4 border-indigo-500 rounded-r-2xl p-7 mb-10"
                         :class="darkMode ? 'bg-indigo-900/20 border-indigo-500' : 'bg-indigo-50 border-indigo-600'">
                        <h2 class="text-base font-bold mb-3 flex items-center" :class="darkMode ? 'text-indigo-300' : 'text-indigo-800'">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            {{ page_content('article_show.content.summary_title', 'En résumé') }}
                        </h2>
                        <p class="text-lg leading-relaxed" :class="darkMode ? 'text-slate-300' : 'text-slate-700'">
                            {{ $article->resume }}
                        </p>
                    </div>
                @endif

                <article id="contenu" class="article-content mb-16" :class="darkMode ? 'text-slate-300' : 'text-slate-700'">
                    {!! $article->contenu !!}
                </article>

                {{-- Projets liés --}}
                @if($article->projets->count())
                    <div id="projets" class="mt-16 pt-12 border-t" :class="darkMode ? 'border-slate-700' : 'border-slate-200'">
                        <h3 class="text-2xl font-bold mb-7 flex items-center" :class="darkMode ? 'text-white' : 'text-slate-900'">
                            <svg class="w-7 h-7 mr-3 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
                            </svg>
                            {{ page_content('article_show.content.projects_title', 'Réalisations associées') }}
                        </h3>
                        <div class="grid md:grid-cols-2 gap-5">
                            @foreach($article->projets as $projet)
                                <a href="{{ route('realisations.show', $projet->slug) }}"
                                   class="group p-5 rounded-2xl border hover:border-blue-500 dark:hover:border-blue-400 hover:shadow-lg transition-all duration-300"
                                   :class="darkMode ? 'bg-slate-800 border-slate-700' : 'bg-slate-50 border-slate-200'">
                                    <div class="flex items-start space-x-4">
                                        <div class="flex-shrink-0 w-11 h-11 bg-blue-100 dark:bg-blue-900/30 rounded-xl flex items-center justify-center group-hover:scale-110 transition-transform">
                                            <svg class="w-5 h-5 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                                            </svg>
                                        </div>
                                        <div class="flex-1 min-w-0">
                                            <h4 class="text-base font-semibold mb-1 group-hover:text-blue-600 dark:group-hover:text-blue-400 transition-colors"
                                                :class="darkMode ? 'text-white' : 'text-slate-900'">
                                                {{ $projet->titre }}
                                            </h4>
                                            <p class="text-sm line-clamp-2" :class="darkMode ? 'text-slate-400' : 'text-slate-500'">
                                                {{ Str::limit(strip_tags($projet->description ?? ''), 90) }}
                                            </p>
                                        </div>
                                        <svg class="w-4 h-4 flex-shrink-0 group-hover:translate-x-1 transition-transform" :class="darkMode ? 'text-slate-500 group-hover:text-blue-400' : 'text-slate-400 group-hover:text-blue-600'" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                        </svg>
                                    </div>
                                </a>
                            @endforeach
                        </div>
                    </div>
                @endif

                {{-- Navigation --}}
                <div class="mt-14 pt-10 border-t" :class="darkMode ? 'border-slate-700' : 'border-slate-200'">
                    <a href="{{ route('articles.index') }}"
                       class="group inline-flex items-center px-6 py-3 font-semibold rounded-full transition-all duration-300 border"
                       :class="darkMode ? 'bg-slate-800 border-slate-700 text-slate-100 hover:bg-slate-700 hover:border-slate-600' : 'bg-slate-100 border-slate-200 text-slate-800 hover:bg-slate-200 hover:border-slate-300'">
                        <svg class="w-4 h-4 mr-2 group-hover:-translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                        </svg>
                        {{ page_content('article_show.content.back_to_articles', 'Tous les articles') }}
                    </a>
                </div>
            </main>
        </div>
    </div>
</section>

<!-- CTA SECTION -->
<section class="py-20 bg-gradient-to-br from-blue-800 via-indigo-900 to-violet-900">
    <div class="max-w-4xl mx-auto px-6 text-center">
        <h2 class="text-4xl font-bold text-white mb-5">{{ page_content('article_show.cta.title', 'Un projet en géomatique ?') }}</h2>
        <p class="text-xl text-blue-200 mb-10 max-w-2xl mx-auto">{{ page_content('article_show.cta.description', 'Discutons de vos besoins et trouvons ensemble la solution idéale') }}</p>
        <a href="{{ page_content('article_show.cta.button_link', route('contact.create')) }}"
           class="inline-flex items-center px-8 py-4 bg-white text-blue-800 font-semibold rounded-full shadow-xl hover:shadow-2xl hover:scale-105 transition-all duration-300">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
            </svg>
            {{ page_content('article_show.cta.button_text', 'Contactez-nous') }}
        </a>
    </div>
</section>

<!-- SCHEMA.ORG -->
@php
    $jsonLd = [
        "@context" => "https://schema.org",
        "@type" => "Article",
        "headline" => $article->titre,
        "description" => $article->meta_description ?? $article->resume,
        "datePublished" => $article->published_at ? $article->published_at->toIso8601String() : null,
        "dateModified" => $article->updated_at ? $article->updated_at->toIso8601String() : null,
        "author" => ["@type" => "Organization", "name" => page_content('article_show.author.default_name', "Geomatop")],
        "publisher" => [
            "@type" => "Organization",
            "name" => "Geomatop",
            "logo" => ["@type" => "ImageObject", "url" => asset('images/geomatop-logo.png')]
        ],
        "mainEntityOfPage" => ["@type" => "WebPage", "@id" => url()->current()]
    ];
    if ($article->mediaAffiche()) {
        $jsonLd["image"] = asset('storage/' . $article->mediaAffiche()->fichier);
    }
@endphp
<script type="application/ld+json">
{!! json_encode($jsonLd, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}
</script>

@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const tocLinks = document.querySelectorAll('.toc a[href^="#"]');
        tocLinks.forEach(link => {
            link.addEventListener('click', function(e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) target.scrollIntoView({ behavior: 'smooth', block: 'start' });
            });
        });
        
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const id = entry.target.getAttribute('id');
                    tocLinks.forEach(link => {
                        link.classList.toggle('active', link.getAttribute('href') === `#${id}`);
                    });
                }
            });
        }, { threshold: 0.5 });
        
        document.querySelectorAll('[id]').forEach(section => observer.observe(section));
    });
</script>
@endpush
