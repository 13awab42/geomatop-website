{{-- resources/views/admin/page-contents/index.blade.php --}}
@extends('layouts.admin')

@section('title', 'Gestion des contenus de page')
@section('page-title', 'Contenus de page')
@section('page-description', 'Gérez les textes et contenus affichés sur votre site')

@section('content')

<div class="space-y-6">
    
    {{-- En-tête avec bouton retour --}}
    <div class="flex items-center justify-between">
        <div class="flex items-center space-x-4">
            {{-- Bouton retour --}}
            <a href="{{ route('admin.dashboard') }}" 
               class="inline-flex items-center gap-2 px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-lg transition-all duration-200 shadow-sm hover:shadow">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
                <span class="font-medium">Retour</span>
            </a>

            <div class="flex items-center space-x-3">
                <div class="p-3 bg-gradient-to-br from-blue-500 to-indigo-600 rounded-xl shadow-lg">
                    <i class="fas fa-file-alt text-white text-2xl"></i>
                </div>
                <div>
                    <h1 class="text-2xl font-bold text-gray-900">Gestion des contenus</h1>
                    <p class="text-sm text-gray-600 mt-0.5">
                        <i class="fas fa-info-circle mr-1"></i>
                        {{ $contents->total() }} contenu(s) au total
                    </p>
                </div>
            </div>
        </div>
    </div>

    {{-- Statistiques --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
        <div class="bg-white rounded-xl shadow-md hover:shadow-lg transition-shadow duration-200 overflow-hidden">
            <div class="p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-600 mb-1">Total</p>
                        <p class="text-3xl font-bold text-gray-900">{{ $stats['total'] }}</p>
                    </div>
                    <div class="p-4 bg-gradient-to-br from-blue-100 to-blue-50 rounded-xl">
                        <i class="fas fa-file-alt text-blue-600 text-2xl"></i>
                    </div>
                </div>
                <div class="mt-3 flex items-center text-xs text-gray-500">
                    <i class="fas fa-info-circle mr-1"></i>
                    Contenus disponibles
                </div>
            </div>
            <div class="h-1 bg-gradient-to-r from-blue-400 to-blue-600"></div>
        </div>

        <div class="bg-white rounded-xl shadow-md hover:shadow-lg transition-shadow duration-200 overflow-hidden">
            <div class="p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-600 mb-1">Sections</p>
                        <p class="text-3xl font-bold text-purple-600">{{ $sections->count() }}</p>
                    </div>
                    <div class="p-4 bg-gradient-to-br from-purple-100 to-purple-50 rounded-xl">
                        <i class="fas fa-layer-group text-purple-600 text-2xl"></i>
                    </div>
                </div>
                <div class="mt-3 flex items-center text-xs text-purple-600">
                    <i class="fas fa-th-large mr-1"></i>
                    Catégories
                </div>
            </div>
            <div class="h-1 bg-gradient-to-r from-purple-400 to-purple-600"></div>
        </div>

        <div class="bg-white rounded-xl shadow-md hover:shadow-lg transition-shadow duration-200 overflow-hidden">
            <div class="p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-600 mb-1">Types</p>
                        <p class="text-3xl font-bold text-green-600">5</p>
                    </div>
                    <div class="p-4 bg-gradient-to-br from-green-100 to-green-50 rounded-xl">
                        <i class="fas fa-shapes text-green-600 text-2xl"></i>
                    </div>
                </div>
                <div class="mt-3 flex items-center text-xs text-green-600">
                    <i class="fas fa-tags mr-1"></i>
                    Formats disponibles
                </div>
            </div>
            <div class="h-1 bg-gradient-to-r from-green-400 to-green-600"></div>
        </div>
    </div>

    {{-- Recherche et filtres améliorés --}}
    <div class="bg-white rounded-xl shadow-md border border-gray-200">
        <div class="p-6">
            <div class="flex items-center mb-4">
                <div class="p-2 bg-blue-100 rounded-lg mr-3">
                    <i class="fas fa-search text-blue-600"></i>
                </div>
                <h3 class="text-lg font-semibold text-gray-900">Recherche et filtres</h3>
            </div>
            
            <form method="GET" action="{{ route('admin.page-contents.index') }}" id="filterForm" class="space-y-4">
                {{-- Recherche instantanée --}}
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                        <i class="fas fa-search text-gray-400"></i>
                    </div>
                    <input type="text" 
                           name="search" 
                           id="instantSearch"
                           value="{{ request('search') }}"
                           class="block w-full pl-11 pr-4 py-3.5 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent bg-gray-50 text-gray-900 placeholder-gray-500 transition-all duration-200"
                           placeholder="🔍 Recherchez par label, clé, valeur ou contenu...">
                    <div class="absolute inset-y-0 right-0 pr-4 flex items-center">
                        <span class="text-xs text-gray-400 bg-gray-200 px-2 py-1 rounded">
                            <i class="fas fa-keyboard mr-1"></i>Ctrl + K
                        </span>
                    </div>
                </div>

                {{-- Filtres avancés --}}
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                    {{-- Section --}}
                    <div>
                        <label for="section" class="block text-sm font-medium text-gray-700 mb-2">
                            <i class="fas fa-layer-group mr-1 text-blue-600"></i>
                            Section
                        </label>
                        <select name="section" 
                                id="section"
                                class="block w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent bg-white text-gray-900 transition-all duration-200 hover:border-blue-400">
                            <option value="">Toutes les sections</option>
                            @foreach($sections as $section)
                                <option value="{{ $section }}" {{ request('section') == $section ? 'selected' : '' }}>
                                    {{ ucfirst(str_replace('_', ' ', $section)) }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Type --}}
                    <div>
                        <label for="type" class="block text-sm font-medium text-gray-700 mb-2">
                            <i class="fas fa-tag mr-1 text-purple-600"></i>
                            Type
                        </label>
                        <select name="type" 
                                id="type"
                                class="block w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent bg-white text-gray-900 transition-all duration-200 hover:border-purple-400">
                            <option value="">Tous les types</option>
                            <option value="text" {{ request('type') == 'text' ? 'selected' : '' }}>Text</option>
                            <option value="textarea" {{ request('type') == 'textarea' ? 'selected' : '' }}>Textarea</option>
                            <option value="html" {{ request('type') == 'html' ? 'selected' : '' }}>HTML</option>
                            <option value="image" {{ request('type') == 'image' ? 'selected' : '' }}>Image</option>
                            <option value="media" {{ request('type') == 'media' ? 'selected' : '' }}>Media</option>
                        </select>
                    </div>

                    {{-- Boutons d'action --}}
                    <div class="md:col-span-2 flex items-end space-x-2">
                        <button type="submit"
                                class="flex-1 inline-flex items-center justify-center px-6 py-2.5 bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 text-white font-medium rounded-lg shadow-md hover:shadow-lg transition-all duration-200 transform hover:scale-105">
                            <i class="fas fa-filter mr-2"></i>
                            Filtrer
                        </button>
                        <a href="{{ route('admin.page-contents.index') }}"
                           class="inline-flex items-center justify-center px-4 py-2.5 bg-gray-200 hover:bg-gray-300 text-gray-700 font-medium rounded-lg shadow-sm transition-all duration-200"
                           title="Réinitialiser">
                            <i class="fas fa-redo"></i>
                        </a>
                    </div>
                </div>

                {{-- Filtres actifs --}}
                @if(request()->hasAny(['search', 'section', 'type']))
                    <div class="flex flex-wrap items-center gap-2 pt-2 border-t border-gray-200">
                        <span class="text-sm font-medium text-gray-600">
                            <i class="fas fa-filter mr-1"></i>Filtres actifs:
                        </span>
                        @if(request('search'))
                            <span class="inline-flex items-center px-3 py-1 bg-blue-100 text-blue-700 text-sm rounded-full">
                                <i class="fas fa-search mr-1"></i>
                                "{{ request('search') }}"
                                <a href="{{ request()->fullUrlWithQuery(['search' => null]) }}" class="ml-2 hover:text-blue-900">
                                    <i class="fas fa-times"></i>
                                </a>
                            </span>
                        @endif
                        @if(request('section'))
                            <span class="inline-flex items-center px-3 py-1 bg-purple-100 text-purple-700 text-sm rounded-full">
                                <i class="fas fa-layer-group mr-1"></i>
                                {{ ucfirst(str_replace('_', ' ', request('section'))) }}
                                <a href="{{ request()->fullUrlWithQuery(['section' => null]) }}" class="ml-2 hover:text-purple-900">
                                    <i class="fas fa-times"></i>
                                </a>
                            </span>
                        @endif
                        @if(request('type'))
                            <span class="inline-flex items-center px-3 py-1 bg-green-100 text-green-700 text-sm rounded-full">
                                <i class="fas fa-tag mr-1"></i>
                                {{ ucfirst(request('type')) }}
                                <a href="{{ request()->fullUrlWithQuery(['type' => null]) }}" class="ml-2 hover:text-green-900">
                                    <i class="fas fa-times"></i>
                                </a>
                            </span>
                        @endif
                    </div>
                @endif
            </form>
        </div>
    </div>

    {{-- Tableau des contenus --}}
    <div class="bg-white rounded-xl shadow-md border border-gray-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gradient-to-r from-gray-50 to-gray-100">
                    <tr>
                        <th class="px-6 py-4 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">
                            <i class="fas fa-tag mr-1"></i> Label
                        </th>
                        <th class="px-6 py-4 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">
                            <i class="fas fa-key mr-1"></i> Clé
                        </th>
                        <th class="px-6 py-4 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">
                            <i class="fas fa-layer-group mr-1"></i> Section
                        </th>
                        <th class="px-6 py-4 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">
                            <i class="fas fa-eye mr-1"></i> Aperçu
                        </th>
                        <th class="px-6 py-4 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">
                            <i class="fas fa-shapes mr-1"></i> Type
                        </th>
                        <th class="px-6 py-4 text-right text-xs font-bold text-gray-700 uppercase tracking-wider">
                            <i class="fas fa-cog mr-1"></i> Actions
                        </th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200" id="contentsTableBody">
                    @forelse($contents as $content)
                        <tr class="hover:bg-gradient-to-r hover:from-blue-50 hover:to-transparent transition-all duration-200 searchable-row"
                            data-search-content="{{ strtolower($content->label . ' ' . $content->page_key . ' ' . $content->section . ' ' . strip_tags($content->value)) }}">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center">
                                    <div class="flex-shrink-0 h-10 w-10 bg-gradient-to-br from-blue-500 to-indigo-600 rounded-lg flex items-center justify-center">
                                        <i class="fas fa-file-alt text-white"></i>
                                    </div>
                                    <div class="ml-4">
                                        <div class="text-sm font-semibold text-gray-900">
                                            {{ $content->label }}
                                        </div>
                                        @if($content->description)
                                            <div class="text-xs text-gray-500 mt-0.5">
                                                {{ Str::limit($content->description, 40) }}
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <code class="inline-flex items-center px-3 py-1 text-xs bg-gradient-to-r from-gray-100 to-gray-200 text-gray-800 rounded-md font-mono border border-gray-300">
                                    <i class="fas fa-hashtag mr-1 text-gray-500"></i>
                                    {{ $content->page_key }}
                                </code>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                @if($content->section)
                                    <span class="inline-flex items-center px-3 py-1.5 text-xs font-semibold rounded-lg bg-gradient-to-r from-blue-500 to-indigo-600 text-white shadow-sm">
                                        <i class="fas fa-folder mr-1"></i>
                                        {{ ucfirst(str_replace('_', ' ', $content->section)) }}
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-3 py-1 text-xs text-gray-400 bg-gray-100 rounded-lg">
                                        <i class="fas fa-ban mr-1"></i>
                                        Sans section
                                    </span>
                                @endif
                            </td>
                            <td class="px-6 py-4 max-w-md">
    @if($content->type === 'media')
        @php
            // Utiliser la relation Eloquent directement
            $media = $content->media->first();
        @endphp
        
        @if($media)
            @if($media->type === 'image')
                <div class="relative group">
                    <img src="{{ asset('storage/' . $media->fichier) }}" 
                         alt="{{ $media->alt ?? $media->nom_original }}" 
                         class="h-16 w-16 object-cover rounded-lg border-2 border-gray-300 shadow-sm group-hover:scale-110 group-hover:shadow-md transition-all duration-200 cursor-pointer">
                </div>
            @else
                <div class="flex items-center space-x-2 px-3 py-2 bg-gray-100 rounded-lg">
                    <i class="fas fa-file text-2xl text-gray-400"></i>
                    <div class="flex-1 min-w-0">
                        <p class="text-xs font-medium text-gray-700 truncate">{{ $media->nom_original }}</p>
                        <p class="text-xs text-gray-500">{{ strtoupper(pathinfo($media->fichier, PATHINFO_EXTENSION)) }}</p>
                    </div>
                </div>
            @endif
        @else
            <span class="text-xs text-gray-400">Aucun média</span>
        @endif
    @elseif($content->type === 'image')
        <div class="flex items-center space-x-2 text-gray-600">
            <i class="fas fa-image text-lg"></i>
            <span class="text-xs">{{ Str::limit($content->value, 40) }}</span>
        </div>
    @elseif($content->type === 'html')
        <div class="flex items-center space-x-2 text-gray-600">
            <i class="fas fa-code text-lg text-orange-500"></i>
            <span class="text-xs">{{ Str::limit(strip_tags($content->value), 40) }}</span>
        </div>
    @else
        <div class="text-sm text-gray-700 truncate max-w-xs">
            {{ Str::limit($content->value, 60) }}
        </div>
    @endif
</td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                @php
                                    $typeConfig = [
                                        'text' => ['color' => 'gray', 'icon' => 'font'],
                                        'textarea' => ['color' => 'purple', 'icon' => 'align-left'],
                                        'html' => ['color' => 'orange', 'icon' => 'code'],
                                        'image' => ['color' => 'green', 'icon' => 'image'],
                                        'media' => ['color' => 'blue', 'icon' => 'photo-video'],
                                    ];
                                    $config = $typeConfig[$content->type] ?? ['color' => 'gray', 'icon' => 'question'];
                                @endphp
                                <span class="inline-flex items-center px-3 py-1.5 text-xs font-semibold rounded-lg bg-{{ $config['color'] }}-100 text-{{ $config['color'] }}-700 border border-{{ $config['color'] }}-200">
                                    <i class="fas fa-{{ $config['icon'] }} mr-1.5"></i>
                                    {{ ucfirst($content->type) }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-right">
                                <div class="flex items-center justify-end space-x-2">
                                    <a href="{{ route('admin.page-contents.edit', $content) }}"
                                       class="inline-flex items-center justify-center w-9 h-9 bg-blue-100 hover:bg-blue-200 text-blue-600 rounded-lg transition-all duration-200 transform hover:scale-110"
                                       title="Éditer">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form action="{{ route('admin.page-contents.destroy', $content) }}"
                                          method="POST"
                                          onsubmit="return confirm('⚠️ Êtes-vous sûr de vouloir supprimer ce contenu ?\n\nCette action est irréversible.');"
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
                        <tr id="emptyState">
                            <td colspan="6" class="px-6 py-16 text-center">
                                <div class="flex flex-col items-center justify-center">
                                    <div class="w-20 h-20 bg-gradient-to-br from-gray-200 to-gray-300 rounded-full flex items-center justify-center mb-4">
                                        <i class="fas fa-inbox text-4xl text-gray-400"></i>
                                    </div>
                                    <h3 class="text-xl font-semibold text-gray-900 mb-2">Aucun contenu trouvé</h3>
                                    <p class="text-gray-500 mb-6 max-w-md">Il n'y a aucun contenu correspondant à vos critères. Commencez par créer votre premier contenu de page.</p>
                                    <a href="{{ route('admin.page-contents.create') }}"
                                       class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-white font-semibold rounded-xl shadow-lg hover:shadow-xl transform hover:scale-105 transition-all duration-200">
                                        <i class="fas fa-plus mr-2"></i>
                                        Créer un contenu
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Pagination --}}
    @if($contents->hasPages())
        <div class="flex items-center justify-between">
            <div class="text-sm text-gray-600">
                Affichage de <span class="font-semibold">{{ $contents->firstItem() }}</span> 
                à <span class="font-semibold">{{ $contents->lastItem() }}</span> 
                sur <span class="font-semibold">{{ $contents->total() }}</span> résultats
            </div>
            <div>
                {{ $contents->links() }}
            </div>
        </div>
    @endif

</div>

{{-- Scripts personnalisés --}}
@push('scripts')
<script>
// Recherche instantanée (locale)
document.getElementById('instantSearch').addEventListener('input', function(e) {
    const searchTerm = e.target.value.toLowerCase();
    const rows = document.querySelectorAll('.searchable-row');
    let visibleCount = 0;
    
    rows.forEach(row => {
        const searchContent = row.dataset.searchContent;
        if (searchContent.includes(searchTerm)) {
            row.style.display = '';
            visibleCount++;
        } else {
            row.style.display = 'none';
        }
    });
    
    // Gestion de l'état vide
    const emptyState = document.getElementById('emptyState');
    if (emptyState) {
        emptyState.style.display = visibleCount === 0 ? '' : 'none';
    }
});

// Raccourci clavier Ctrl+K pour focus sur la recherche
document.addEventListener('keydown', function(e) {
    if ((e.ctrlKey || e.metaKey) && e.key === 'k') {
        e.preventDefault();
        document.getElementById('instantSearch').focus();
    }
});

// Auto-submit sur changement de filtre
document.querySelectorAll('#section, #type').forEach(select => {
    select.addEventListener('change', function() {
        document.getElementById('filterForm').submit();
    });
});
</script>
@endpush

@endsection