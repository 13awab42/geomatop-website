@extends('layouts.admin')

@section('title', 'Gestion des Articles')
@section('page-title', 'Articles')
@section('page-description', 'Gérez les articles de votre blog')

@section('content')

<div class="space-y-6">
    
    {{-- En-tête avec actions --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div class="flex items-center space-x-3">
            <div class="p-3 bg-gradient-to-br from-orange-500 to-red-600 rounded-xl shadow-lg">
                <i class="fas fa-newspaper text-white text-2xl"></i>
            </div>
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Gestion des articles</h1>
                <p class="text-sm text-gray-600 mt-0.5">
                    <i class="fas fa-info-circle mr-1"></i>
                    {{ $articles->count() }} article(s) au total
                </p>
            </div>
        </div>
        <a href="{{ route('admin.articles.create') }}"
           class="inline-flex items-center justify-center px-6 py-3 bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-white font-semibold rounded-xl shadow-lg hover:shadow-xl transform hover:scale-105 transition-all duration-200">
            <i class="fas fa-plus mr-2"></i>
            Nouvel article
        </a>
    </div>

    {{-- Statistiques --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white rounded-xl shadow-md hover:shadow-lg transition-shadow duration-200 overflow-hidden">
            <div class="p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-600 mb-1">Total</p>
                        <p class="text-3xl font-bold text-gray-900">{{ $articles->count() }}</p>
                    </div>
                    <div class="p-4 bg-gradient-to-br from-orange-100 to-orange-50 rounded-xl">
                        <i class="fas fa-newspaper text-orange-600 text-2xl"></i>
                    </div>
                </div>
                <div class="mt-3 flex items-center text-xs text-gray-500">
                    <i class="fas fa-list mr-1"></i>
                    Articles disponibles
                </div>
            </div>
            <div class="h-1 bg-gradient-to-r from-orange-400 to-orange-600"></div>
        </div>

        <div class="bg-white rounded-xl shadow-md hover:shadow-lg transition-shadow duration-200 overflow-hidden">
            <div class="p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-600 mb-1">Publiés</p>
                        <p class="text-3xl font-bold text-green-600">{{ $articles->where('actif', true)->count() }}</p>
                    </div>
                    <div class="p-4 bg-gradient-to-br from-green-100 to-green-50 rounded-xl">
                        <i class="fas fa-check-circle text-green-600 text-2xl"></i>
                    </div>
                </div>
                <div class="mt-3 flex items-center text-xs text-green-600">
                    <i class="fas fa-globe mr-1"></i>
                    En ligne
                </div>
            </div>
            <div class="h-1 bg-gradient-to-r from-green-400 to-green-600"></div>
        </div>

        <div class="bg-white rounded-xl shadow-md hover:shadow-lg transition-shadow duration-200 overflow-hidden">
            <div class="p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-600 mb-1">Brouillons</p>
                        <p class="text-3xl font-bold text-gray-600">{{ $articles->where('actif', false)->count() }}</p>
                    </div>
                    <div class="p-4 bg-gradient-to-br from-gray-100 to-gray-50 rounded-xl">
                        <i class="fas fa-file-alt text-gray-600 text-2xl"></i>
                    </div>
                </div>
                <div class="mt-3 flex items-center text-xs text-gray-600">
                    <i class="fas fa-edit mr-1"></i>
                    En cours
                </div>
            </div>
            <div class="h-1 bg-gradient-to-r from-gray-400 to-gray-600"></div>
        </div>

        <div class="bg-white rounded-xl shadow-md hover:shadow-lg transition-shadow duration-200 overflow-hidden">
            <div class="p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-600 mb-1">Avec médias</p>
                        <p class="text-3xl font-bold text-blue-600">{{ $articles->filter(fn($a) => $a->media->count() > 0)->count() }}</p>
                    </div>
                    <div class="p-4 bg-gradient-to-br from-blue-100 to-blue-50 rounded-xl">
                        <i class="fas fa-images text-blue-600 text-2xl"></i>
                    </div>
                </div>
                <div class="mt-3 flex items-center text-xs text-blue-600">
                    <i class="fas fa-photo-video mr-1"></i>
                    Illustrés
                </div>
            </div>
            <div class="h-1 bg-gradient-to-r from-blue-400 to-blue-600"></div>
        </div>
    </div>

    {{-- Tableau des articles --}}
    <div class="bg-white rounded-xl shadow-md border border-gray-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gradient-to-r from-gray-50 to-gray-100">
                    <tr>
                        <th class="px-6 py-4 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">
                            <i class="fas fa-image mr-1"></i> Média
                        </th>
                        <th class="px-6 py-4 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">
                            <i class="fas fa-heading mr-1"></i> Titre
                        </th>
                        <th class="px-6 py-4 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">
                            <i class="fas fa-calendar mr-1"></i> Date
                        </th>
                        <th class="px-6 py-4 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">
                            <i class="fas fa-toggle-on mr-1"></i> Statut
                        </th>
                        <th class="px-6 py-4 text-right text-xs font-bold text-gray-700 uppercase tracking-wider">
                            <i class="fas fa-cog mr-1"></i> Actions
                        </th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($articles as $article)
                        <tr class="hover:bg-gradient-to-r hover:from-orange-50 hover:to-transparent transition-all duration-200">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center">
                                    @if($article->media->count() > 0)
                                        @php $mainMedia = $article->media->where('principal', true)->first() ?? $article->media->first(); @endphp
                                        <div class="relative group">
                                            <img src="{{ Storage::url($mainMedia->fichier) }}" 
                                                 alt="{{ $mainMedia->alt }}"
                                                 class="h-16 w-16 object-cover rounded-lg border-2 border-gray-300 shadow-sm group-hover:scale-110 transition-transform duration-200">
                                            <div class="absolute inset-0 bg-black bg-opacity-0 group-hover:bg-opacity-10 rounded-lg transition-all duration-200"></div>
                                        </div>
                                    @else
                                        <div class="h-16 w-16 bg-gray-200 rounded-lg flex items-center justify-center">
                                            <i class="fas fa-image text-gray-400 text-xl"></i>
                                        </div>
                                    @endif
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex items-center">
                                    <div class="max-w-md">
                                        <div class="text-sm font-semibold text-gray-900 truncate">
                                            {{ $article->titre }}
                                        </div>
                                        @if($article->resume)
                                            <div class="text-xs text-gray-500 mt-1 line-clamp-2">
                                                {{ Str::limit($article->resume, 80) }}
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm text-gray-900">
                                    {{ $article->created_at->format('d/m/Y') }}
                                </div>
                                <div class="text-xs text-gray-500">
                                    {{ $article->created_at->diffForHumans() }}
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <form action="{{ route('admin.articles.toggle', $article) }}" method="POST" class="inline">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" 
                                            class="relative inline-flex items-center h-7 rounded-full w-14 transition-all duration-300 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 {{ $article->actif ? 'bg-gradient-to-r from-green-400 to-green-600' : 'bg-gray-300' }} shadow-inner"
                                            title="{{ $article->actif ? 'Publié - Cliquer pour désactiver' : 'Brouillon - Cliquer pour publier' }}">
                                        <span class="sr-only">Toggle status</span>
                                        <span class="inline-block w-5 h-5 transform bg-white rounded-full shadow-lg transition-transform duration-300 {{ $article->actif ? 'translate-x-8' : 'translate-x-1' }}">
                                            <i class="fas fa-{{ $article->actif ? 'check' : 'times' }} text-xs {{ $article->actif ? 'text-green-600' : 'text-gray-400' }} flex items-center justify-center h-full"></i>
                                        </span>
                                    </button>
                                </form>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-right">
                                <div class="flex items-center justify-end space-x-2">
                                    <a href="{{ route('admin.articles.edit', $article) }}"
                                       class="inline-flex items-center justify-center w-9 h-9 bg-blue-100 hover:bg-blue-200 text-blue-600 rounded-lg transition-all duration-200 transform hover:scale-110"
                                       title="Éditer">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form action="{{ route('admin.articles.destroy', $article) }}"
                                          method="POST"
                                          onsubmit="return confirm('⚠️ Êtes-vous sûr de vouloir supprimer cet article ?\n\nCette action est irréversible.');"
                                          class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="inline-flex items-center justify-center w-9 h-9 bg-red-100 hover:bg-red-200 text-red-600 rounded-lg transition-all duration-200 transform hover:scale-110"
                                                title="Supprimer">
                                            <i class="fas fa-trash-alt"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-16 text-center">
                                <div class="flex flex-col items-center justify-center">
                                    <div class="w-20 h-20 bg-gradient-to-br from-gray-200 to-gray-300 rounded-full flex items-center justify-center mb-4">
                                        <i class="fas fa-newspaper text-4xl text-gray-400"></i>
                                    </div>
                                    <h3 class="text-xl font-semibold text-gray-900 mb-2">Aucun article trouvé</h3>
                                    <p class="text-gray-500 mb-6">Commencez par créer votre premier article.</p>
                                    <a href="{{ route('admin.articles.create') }}"
                                       class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-white font-semibold rounded-xl shadow-lg hover:shadow-xl transform hover:scale-105 transition-all duration-200">
                                        <i class="fas fa-plus mr-2"></i>
                                        Créer un article
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>

@endsection
