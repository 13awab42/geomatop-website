@extends('layouts.admin')

@section('title', 'Dashboard Geomatop')

@section('content')

{{-- En-tête Premium --}}
<div class="mb-10">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-4xl font-bold text-blue-500 dark:text-blue-600 mb-2">

                Bienvenue sur Geomatop 🗺️
            </h1>
            <p class="text-lg text-gray-600 dark:text-gray-400">
                <i class="fas fa-chart-line mr-2"></i>
                Tableau de bord • {{ now()->translatedFormat('l d F Y') }}
            </p>
        </div>
        <div class="hidden lg:block">
            <div class="flex items-center space-x-3 bg-gradient-to-r from-blue-600 to-indigo-600 text-white px-6 py-3 rounded-xl shadow-lg">
                <i class="fas fa-map-marked-alt text-2xl"></i>
                <div>
                    <p class="text-xs opacity-90">Expertise en</p>
                    <p class="font-bold">Topographie & Géomatique</p>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Statistiques principales --}}
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    
    {{-- Services --}}
    <a href="{{ route('admin.services.index') }}" class="group">
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg hover:shadow-2xl transition-all duration-300 overflow-hidden transform hover:-translate-y-2">
            <div class="p-6">
                <div class="flex items-center justify-between mb-4">
                    <div class="p-3 bg-gradient-to-br from-purple-500 to-indigo-600 rounded-xl shadow-lg group-hover:scale-110 transition-transform">
                        <i class="fas fa-briefcase text-white text-2xl"></i>
                    </div>
                    <div class="text-right">
                        <p class="text-3xl font-bold text-gray-900 dark:text-white">{{ \App\Models\Service::count() }}</p>
                        <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">{{ \App\Models\Service::where('actif', true)->count() }} actifs</p>
                    </div>
                </div>
                <h3 class="text-sm font-semibold text-gray-700 dark:text-gray-300 mb-1">Services</h3>
                <p class="text-xs text-gray-500 dark:text-gray-400">Prestations géomatiques</p>
            </div>
            <div class="h-1 bg-gradient-to-r from-purple-400 to-indigo-600"></div>
        </div>
    </a>

    {{-- Projets --}}
    <a href="{{ route('admin.projets.index') }}" class="group">
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg hover:shadow-2xl transition-all duration-300 overflow-hidden transform hover:-translate-y-2">
            <div class="p-6">
                <div class="flex items-center justify-between mb-4">
                    <div class="p-3 bg-gradient-to-br from-green-500 to-emerald-600 rounded-xl shadow-lg group-hover:scale-110 transition-transform">
                        <i class="fas fa-project-diagram text-white text-2xl"></i>
                    </div>
                    <div class="text-right">
                        <p class="text-3xl font-bold text-gray-900 dark:text-white">{{ \App\Models\Projet::count() }}</p>
                        <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">{{ \App\Models\Projet::where('actif', true)->count() }} actifs</p>
                    </div>
                </div>
                <h3 class="text-sm font-semibold text-gray-700 dark:text-gray-300 mb-1">Projets</h3>
                <p class="text-xs text-gray-500 dark:text-gray-400">Réalisations terrain</p>
            </div>
            <div class="h-1 bg-gradient-to-r from-green-400 to-emerald-600"></div>
        </div>
    </a>

    {{-- Articles --}}
    <a href="{{ route('admin.articles.index') }}" class="group">
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg hover:shadow-2xl transition-all duration-300 overflow-hidden transform hover:-translate-y-2">
            <div class="p-6">
                <div class="flex items-center justify-between mb-4">
                    <div class="p-3 bg-gradient-to-br from-blue-500 to-cyan-600 rounded-xl shadow-lg group-hover:scale-110 transition-transform">
                        <i class="fas fa-newspaper text-white text-2xl"></i>
                    </div>
                    <div class="text-right">
                        <p class="text-3xl font-bold text-gray-900 dark:text-white">{{ \App\Models\Article::count() }}</p>
                        <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">{{ \App\Models\Article::where('actif', true)->count() }} publiés</p>
                    </div>
                </div>
                <h3 class="text-sm font-semibold text-gray-700 dark:text-gray-300 mb-1">Articles</h3>
                <p class="text-xs text-gray-500 dark:text-gray-400">Blog & actualités</p>
            </div>
            <div class="h-1 bg-gradient-to-r from-blue-400 to-cyan-600"></div>
        </div>
    </a>

    {{-- Contacts --}}
    <a href="{{ route('admin.contacts.index') }}" class="group">
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg hover:shadow-2xl transition-all duration-300 overflow-hidden transform hover:-translate-y-2">
            <div class="p-6">
                <div class="flex items-center justify-between mb-4">
                    <div class="p-3 bg-gradient-to-br from-orange-500 to-red-600 rounded-xl shadow-lg group-hover:scale-110 transition-transform">
                        <i class="fas fa-envelope text-white text-2xl"></i>
                    </div>
                    <div class="text-right">
                        <p class="text-3xl font-bold text-gray-900 dark:text-white">{{ \App\Models\Contact::count() }}</p>
                        <p class="text-xs text-red-500 dark:text-red-400 mt-1 font-semibold">{{ \App\Models\Contact::where('lu', false)->count() }} non lus</p>
                    </div>
                </div>
                <h3 class="text-sm font-semibold text-gray-700 dark:text-gray-300 mb-1">Messages</h3>
                <p class="text-xs text-gray-500 dark:text-gray-400">Demandes de contact</p>
            </div>
            <div class="h-1 bg-gradient-to-r from-orange-400 to-red-600"></div>
        </div>
    </a>

</div>

{{-- Stats secondaires --}}
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    
    {{-- Médias --}}
    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-md p-6 border-l-4 border-pink-500">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-500 dark:text-gray-400 text-sm mb-1">Bibliothèque médias</p>
                <p class="text-2xl font-bold text-gray-900 dark:text-white">{{ \App\Models\Media::count() }}</p>
            </div>
            <i class="fas fa-images text-pink-500 text-3xl"></i>
        </div>
    </div>

    {{-- Newsletter --}}
    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-md p-6 border-l-4 border-yellow-500">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-500 dark:text-gray-400 text-sm mb-1">Abonnés newsletter</p>
                <p class="text-2xl font-bold text-gray-900 dark:text-white">{{ \App\Models\Newsletter::count() }}</p>
            </div>
            <i class="fas fa-users text-yellow-500 text-3xl"></i>
        </div>
    </div>

    {{-- Page Content --}}
    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-md p-6 border-l-4 border-teal-500">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-500 dark:text-gray-400 text-sm mb-1">Contenus de pages</p>
                <p class="text-2xl font-bold text-gray-900 dark:text-white">{{ \App\Models\PageContent::count() }}</p>
            </div>
            <i class="fas fa-file-alt text-teal-500 text-3xl"></i>
        </div>
    </div>

    {{-- Activité --}}
    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-md p-6 border-l-4 border-indigo-500">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-500 dark:text-gray-400 text-sm mb-1">Activité ce mois</p>
                <p class="text-2xl font-bold text-gray-900 dark:text-white">
                    {{ \App\Models\Contact::whereMonth('created_at', now()->month)->count() + \App\Models\Newsletter::whereMonth('created_at', now()->month)->count() }}
                </p>
            </div>
            <i class="fas fa-chart-line text-indigo-500 text-3xl"></i>
        </div>
    </div>

</div>

{{-- Grille principale --}}
<div class="grid grid-cols-1 lg:grid-cols-3 gap-8 mb-8">
    
    {{-- Messages récents --}}
    <div class="lg:col-span-2 bg-white dark:bg-gray-800 rounded-xl shadow-lg border border-gray-200 dark:border-gray-700 overflow-hidden">
        <div class="bg-gradient-to-r from-orange-500 to-red-600 px-6 py-4">
            <h2 class="text-lg font-bold text-white flex items-center">
                <i class="fas fa-envelope-open-text mr-2"></i>
                Messages récents
            </h2>
        </div>
        <div class="p-6">
            @php
                $recentContacts = \App\Models\Contact::latest()->take(5)->get();
            @endphp

            @if($recentContacts->count())
                <div class="space-y-3">
                    @foreach($recentContacts as $contact)
                        <a href="{{ route('admin.contacts.show', $contact) }}" 
                           class="flex items-center justify-between p-4 hover:bg-gray-50 dark:hover:bg-gray-700 rounded-lg transition-colors border border-gray-100 dark:border-gray-600">
                            <div class="flex items-center space-x-4">
                                <div class="flex-shrink-0 w-10 h-10 bg-gradient-to-br {{ $contact->lu ? 'from-gray-300 to-gray-400' : 'from-orange-400 to-red-500' }} rounded-full flex items-center justify-center">
                                    <i class="fas fa-user text-white"></i>
                                </div>
                                <div>
                                    <p class="font-semibold text-gray-900 dark:text-white">{{ $contact->nom }}</p>
                                    <p class="text-sm text-gray-500 dark:text-gray-400 truncate max-w-md">{{ Str::limit($contact->message, 50) }}</p>
                                </div>
                            </div>
                            <div class="text-right">
                                <p class="text-xs text-gray-500 dark:text-gray-400">{{ $contact->created_at->diffForHumans() }}</p>
                                @if(!$contact->lu)
                                    <span class="inline-block mt-1 px-2 py-1 bg-red-100 text-red-700 text-xs font-semibold rounded">Nouveau</span>
                                @endif
                            </div>
                        </a>
                    @endforeach
                </div>
                <a href="{{ route('admin.contacts.index') }}" 
                   class="mt-4 block text-center text-blue-600 hover:text-blue-700 dark:text-blue-400 font-semibold">
                    Voir tous les messages →
                </a>
            @else
                <div class="text-center py-8 text-gray-500 dark:text-gray-400">
                    <i class="fas fa-inbox text-4xl mb-3"></i>
                    <p>Aucun message pour le moment</p>
                </div>
            @endif
        </div>
    </div>

    {{-- Actions rapides --}}
    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg border border-gray-200 dark:border-gray-700 overflow-hidden">
        <div class="bg-gradient-to-r from-blue-600 to-indigo-600 px-6 py-4">
            <h2 class="text-lg font-bold text-white flex items-center">
                <i class="fas fa-bolt mr-2"></i>
                Actions rapides
            </h2>
        </div>
        <div class="p-6">
            <div class="grid grid-cols-1 gap-3">
                <a href="{{ route('admin.services.create') }}" 
                   class="flex items-center p-4 bg-purple-50 dark:bg-purple-900/20 hover:bg-purple-100 dark:hover:bg-purple-900/30 rounded-lg transition-colors group">
                    <div class="flex-shrink-0 w-10 h-10 bg-gradient-to-br from-purple-500 to-indigo-600 rounded-lg flex items-center justify-center group-hover:scale-110 transition-transform">
                        <i class="fas fa-plus text-white"></i>
                    </div>
                    <span class="ml-4 font-semibold text-gray-900 dark:text-white">Nouveau service</span>
                </a>

                <a href="{{ route('admin.projets.create') }}" 
                   class="flex items-center p-4 bg-green-50 dark:bg-green-900/20 hover:bg-green-100 dark:hover:bg-green-900/30 rounded-lg transition-colors group">
                    <div class="flex-shrink-0 w-10 h-10 bg-gradient-to-br from-green-500 to-emerald-600 rounded-lg flex items-center justify-center group-hover:scale-110 transition-transform">
                        <i class="fas fa-folder-plus text-white"></i>
                    </div>
                    <span class="ml-4 font-semibold text-gray-900 dark:text-white">Nouveau projet</span>
                </a>

                <a href="{{ route('admin.articles.create') }}" 
                   class="flex items-center p-4 bg-blue-50 dark:bg-blue-900/20 hover:bg-blue-100 dark:hover:bg-blue-900/30 rounded-lg transition-colors group">
                    <div class="flex-shrink-0 w-10 h-10 bg-gradient-to-br from-blue-500 to-cyan-600 rounded-lg flex items-center justify-center group-hover:scale-110 transition-transform">
                        <i class="fas fa-pen text-white"></i>
                    </div>
                    <span class="ml-4 font-semibold text-gray-900 dark:text-white">Nouvel article</span>
                </a>

                <a href="{{ route('admin.page-contents.index') }}" 
                   class="flex items-center p-4 bg-teal-50 dark:bg-teal-900/20 hover:bg-teal-100 dark:hover:bg-teal-900/30 rounded-lg transition-colors group">
                    <div class="flex-shrink-0 w-10 h-10 bg-gradient-to-br from-teal-500 to-cyan-600 rounded-lg flex items-center justify-center group-hover:scale-110 transition-transform">
                        <i class="fas fa-cog text-white"></i>
                    </div>
                    <span class="ml-4 font-semibold text-gray-900 dark:text-white">Gérer contenus</span>
                </a>

                <a href="{{ route('admin.newsletters.index') }}" 
                   class="flex items-center p-4 bg-yellow-50 dark:bg-yellow-900/20 hover:bg-yellow-100 dark:hover:bg-yellow-900/30 rounded-lg transition-colors group">
                    <div class="flex-shrink-0 w-10 h-10 bg-gradient-to-br from-yellow-500 to-orange-600 rounded-lg flex items-center justify-center group-hover:scale-110 transition-transform">
                        <i class="fas fa-users text-white"></i>
                    </div>
                    <span class="ml-4 font-semibold text-gray-900 dark:text-white">Newsletter</span>
                </a>
            </div>
        </div>
    </div>

</div>

{{-- Dernières activités --}}
<div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
    
    {{-- Derniers projets --}}
    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg border border-gray-200 dark:border-gray-700 overflow-hidden">
        <div class="bg-gradient-to-r from-green-500 to-emerald-600 px-6 py-4">
            <h2 class="text-lg font-bold text-white flex items-center">
                <i class="fas fa-map-marker-alt mr-2"></i>
                Derniers projets
            </h2>
        </div>
        <div class="p-6">
            @php
                $recentProjets = \App\Models\Projet::latest()->take(4)->get();
            @endphp

            @if($recentProjets->count())
                <div class="space-y-3">
                    @foreach($recentProjets as $projet)
                        <a href="{{ route('admin.projets.edit', $projet) }}" 
                           class="flex items-center justify-between p-3 hover:bg-gray-50 dark:hover:bg-gray-700 rounded-lg transition-colors">
                            <div class="flex items-center space-x-3">
                                <div class="flex-shrink-0 w-8 h-8 bg-gradient-to-br from-green-400 to-emerald-500 rounded-lg flex items-center justify-center">
                                    <i class="fas fa-folder text-white text-sm"></i>
                                </div>
                                <div>
                                    <p class="font-semibold text-gray-900 dark:text-white text-sm">{{ $projet->titre }}</p>
                                    <p class="text-xs text-gray-500 dark:text-gray-400">{{ $projet->date_realisation?->format('d/m/Y') ?? 'Date non définie' }}</p>
                                </div>
                            </div>
                            <span class="px-2 py-1 text-xs font-semibold rounded {{ $projet->actif ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-700' }}">
                                {{ $projet->actif ? 'Actif' : 'Inactif' }}
                            </span>
                        </a>
                    @endforeach
                </div>
            @else
                <p class="text-center text-gray-500 dark:text-gray-400 py-4">Aucun projet</p>
            @endif
        </div>
    </div>

    {{-- Derniers articles --}}
    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg border border-gray-200 dark:border-gray-700 overflow-hidden">
        <div class="bg-gradient-to-r from-blue-500 to-cyan-600 px-6 py-4">
            <h2 class="text-lg font-bold text-white flex items-center">
                <i class="fas fa-newspaper mr-2"></i>
                Derniers articles
            </h2>
        </div>
        <div class="p-6">
            @php
                $recentArticles = \App\Models\Article::latest()->take(4)->get();
            @endphp

            @if($recentArticles->count())
                <div class="space-y-3">
                    @foreach($recentArticles as $article)
                        <a href="{{ route('admin.articles.edit', $article) }}" 
                           class="flex items-center justify-between p-3 hover:bg-gray-50 dark:hover:bg-gray-700 rounded-lg transition-colors">
                            <div class="flex items-center space-x-3">
                                <div class="flex-shrink-0 w-8 h-8 bg-gradient-to-br from-blue-400 to-cyan-500 rounded-lg flex items-center justify-center">
                                    <i class="fas fa-file-alt text-white text-sm"></i>
                                </div>
                                <div>
                                    <p class="font-semibold text-gray-900 dark:text-white text-sm">{{ Str::limit($article->titre, 40) }}</p>
                                    <p class="text-xs text-gray-500 dark:text-gray-400">{{ $article->published_at?->format('d/m/Y') ?? 'Non publié' }}</p>
                                </div>
                            </div>
                            <span class="px-2 py-1 text-xs font-semibold rounded {{ $article->actif ? 'bg-blue-100 text-blue-700' : 'bg-gray-100 text-gray-700' }}">
                                {{ $article->actif ? 'Publié' : 'Brouillon' }}
                            </span>
                        </a>
                    @endforeach
                </div>
            @else
                <p class="text-center text-gray-500 dark:text-gray-400 py-4">Aucun article</p>
            @endif
        </div>
    </div>

</div>

@endsection
