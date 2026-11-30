{{-- resources/views/admin/page-contents/edit-section.blade.php --}}
@extends('layouts.admin')

@section('title', 'Édition en masse - ' . ucfirst(str_replace('_', ' ', $section)))
@section('page-title', 'Édition en masse')
@section('page-description', ucfirst(str_replace('_', ' ', $section)) . ' - ' . $contents->count() . ' contenu(s)')

@section('content')

<div class="space-y-6">
    
    {{-- En-tête --}}
    <div class="flex items-center space-x-3">
        <a href="{{ route('admin.page-contents.index') }}" 
           class="inline-flex items-center justify-center w-10 h-10 bg-white hover:bg-gray-100 text-gray-600 rounded-xl shadow-sm transition-all duration-200 transform hover:scale-110"
           title="Retour à la liste">
            <i class="fas fa-arrow-left"></i>
        </a>
        <div class="p-3 bg-gradient-to-br from-purple-500 to-indigo-600 rounded-xl shadow-lg">
            <i class="fas fa-edit text-white text-2xl"></i>
        </div>
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Édition en masse</h1>
            <div class="flex items-center space-x-2 mt-1">
                <span class="inline-flex items-center px-3 py-1 text-sm font-semibold rounded-full bg-gradient-to-r from-blue-500 to-indigo-600 text-white shadow-sm">
                    <i class="fas fa-folder mr-1"></i>
                    {{ ucfirst(str_replace('_', ' ', $section)) }}
                </span>
                <span class="text-sm text-gray-600">
                    <i class="fas fa-file-alt mr-1"></i>
                    {{ $contents->count() }} contenu(s)
                </span>
            </div>
        </div>
    </div>

    {{-- Informations --}}
    <div class="bg-gradient-to-r from-blue-50 to-indigo-50 border border-blue-200 rounded-xl p-5">
        <div class="flex items-start">
            <div class="flex-shrink-0">
                <div class="w-10 h-10 bg-blue-500 rounded-lg flex items-center justify-center">
                    <i class="fas fa-info-circle text-white"></i>
                </div>
            </div>
            <div class="ml-4">
                <h3 class="text-sm font-semibold text-blue-900 mb-1">
                    <i class="fas fa-lightbulb mr-1"></i>
                    Édition groupée des contenus
                </h3>
                <p class="text-sm text-blue-800">
                    Modifiez rapidement les valeurs de tous les contenus de cette section. Seuls les contenus peuvent être modifiés, les autres informations (clés, types) sont verrouillées pour préserver l'intégrité du code.
                </p>
            </div>
        </div>
    </div>

    {{-- Formulaire --}}
    <form action="{{ route('admin.page-contents.update-section', $section) }}" method="POST" id="bulk-edit-form">
        @csrf
        @method('PUT')

        <div class="space-y-4">
            @foreach($contents as $index => $content)
                <div class="bg-white rounded-xl shadow-md border border-gray-200 overflow-hidden transition-all duration-200 hover:shadow-lg">
                    <div class="p-6">
                        {{-- En-tête du contenu --}}
                        <div class="flex items-start justify-between mb-5 pb-4 border-b border-gray-200">
                            <div class="flex-1">
                                <div class="flex items-center space-x-3 mb-2">
                                    <div class="flex items-center justify-center w-8 h-8 bg-gradient-to-br from-blue-500 to-indigo-600 rounded-lg text-white font-bold text-sm shadow-sm">
                                        {{ $index + 1 }}
                                    </div>
                                    <h3 class="text-lg font-semibold text-gray-900">
                                        {{ $content->label }}
                                    </h3>
                                </div>
                                <div class="flex items-center space-x-3 text-sm ml-11">
                                    <code class="inline-flex items-center bg-gray-100 px-3 py-1 rounded-md font-mono text-xs text-gray-700 border border-gray-200">
                                        <i class="fas fa-hashtag mr-1 text-gray-400"></i>
                                        {{ $content->page_key }}
                                    </code>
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
                                    <span class="inline-flex items-center px-3 py-1 text-xs font-semibold rounded-lg bg-{{ $config['color'] }}-100 text-{{ $config['color'] }}-700 border border-{{ $config['color'] }}-200">
                                        <i class="fas fa-{{ $config['icon'] }} mr-1"></i>
                                        {{ ucfirst($content->type) }}
                                    </span>
                                    @if($content->section)
                                        <span class="inline-flex items-center px-2 py-1 text-xs text-blue-600 bg-blue-50 rounded">
                                            <i class="fas fa-folder mr-1"></i>
                                            {{ ucfirst(str_replace('_', ' ', $content->section)) }}
                                        </span>
                                    @endif
                                </div>
                            </div>

                            {{-- Lien édition avancée --}}
                            <a href="{{ route('admin.page-contents.edit', $content) }}" 
                               class="inline-flex items-center px-4 py-2 bg-blue-100 hover:bg-blue-200 text-blue-700 font-medium rounded-lg transition-all duration-200 transform hover:scale-105 text-sm"
                               title="Ouvrir l'éditeur détaillé">
                                <i class="fas fa-external-link-alt mr-2"></i>
                                Édition détaillée
                            </a>
                        </div>

                        {{-- Champ de valeur selon le type --}}
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-3 flex items-center">
                                <i class="fas fa-edit mr-2 text-purple-600"></i>
                                Contenu
                            </label>
                            
                            @if($content->type === 'text')
                                <div class="relative">
                                    <input type="text" 
                                           name="contents[{{ $content->id }}][value]" 
                                           value="{{ $content->value }}"
                                           class="block w-full pl-10 pr-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent bg-white text-gray-900 transition-all duration-200"
                                           placeholder="Entrez le texte">
                                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                        <i class="fas fa-font text-gray-400"></i>
                                    </div>
                                </div>
                            
                            @elseif($content->type === 'textarea')
                                <textarea name="contents[{{ $content->id }}][value]" 
                                          rows="5"
                                          class="block w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-purple-500 focus:border-transparent bg-white text-gray-900 transition-all duration-200"
                                          placeholder="Entrez le texte long">{{ $content->value }}</textarea>
                                <p class="mt-2 text-xs text-gray-500 flex items-center">
                                    <i class="fas fa-info-circle mr-1 text-blue-500"></i>
                                    {{ strlen($content->value) }} caractères
                                </p>
                            
                            @elseif($content->type === 'html')
                                <div class="space-y-3">
                                    <textarea name="contents[{{ $content->id }}][value]" 
                                              rows="8"
                                              class="block w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-orange-500 focus:border-transparent bg-gray-50 text-gray-900 font-mono text-sm transition-all duration-200"
                                              placeholder="<div>Votre code HTML...</div>">{{ $content->value }}</textarea>
                                    
                                    {{-- Prévisualisation HTML --}}
                                    <details class="group">
                                        <summary class="cursor-pointer text-sm font-medium text-orange-600 hover:text-orange-800 flex items-center transition-colors">
                                            <i class="fas fa-chevron-right mr-2 transform group-open:rotate-90 transition-transform"></i>
                                            <i class="fas fa-eye mr-1"></i>
                                            Voir la prévisualisation
                                        </summary>
                                        <div class="mt-3 p-4 bg-gradient-to-r from-orange-50 to-yellow-50 border border-orange-200 rounded-xl">
                                            <div class="bg-white p-4 rounded-lg border border-orange-200">
                                                <div class="prose max-w-none text-sm">
                                                    {!! $content->value !!}
                                                </div>
                                            </div>
                                        </div>
                                    </details>
                                </div>
                            
                            @elseif($content->type === 'image')
                                <div class="space-y-3">
                                    <div class="relative">
                                        <input type="url" 
                                               name="contents[{{ $content->id }}][value]" 
                                               value="{{ $content->value }}"
                                               class="block w-full pl-10 pr-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-green-500 focus:border-transparent bg-white text-gray-900 transition-all duration-200"
                                               placeholder="https://exemple.com/image.jpg">
                                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                            <i class="fas fa-link text-gray-400"></i>
                                        </div>
                                    </div>
                                    
                                    {{-- Prévisualisation image --}}
                                    @if($content->value)
                                        <div class="bg-gradient-to-r from-green-50 to-blue-50 border border-green-200 rounded-xl p-3 inline-block">
                                            <img src="{{ $content->value }}" 
                                                 alt="Preview" 
                                                 class="max-w-xs h-auto rounded-lg shadow-sm border border-green-300"
                                                 onerror="this.parentElement.innerHTML = '<div class=\'p-6 text-center text-gray-500 bg-white rounded-lg\'><i class=\'fas fa-exclamation-triangle text-2xl mb-2\'></i><p class=\'text-sm\'>Image non disponible</p></div>';">
                                        </div>
                                    @endif
                                </div>

                            @elseif($content->type === 'media')
                                <div class="bg-blue-50 border border-blue-200 rounded-xl p-4">
                                    <div class="flex items-start">
                                        <i class="fas fa-info-circle text-blue-600 mr-3 mt-1"></i>
                                        <div class="flex-1">
                                            <p class="text-sm font-medium text-blue-900 mb-2">Média actuel</p>
                                            @if($content->mainMedia)
                                                <div class="flex items-center space-x-3">
                                                    @if($content->mainMedia->is_image)
                                                        <img src="{{ $content->mainMedia->url }}" 
                                                             alt="{{ $content->mainMedia->alt }}" 
                                                             class="h-16 w-16 object-cover rounded-lg border-2 border-blue-300">
                                                    @else
                                                        <div class="h-16 w-16 bg-gray-200 rounded-lg flex items-center justify-center">
                                                            <i class="fas fa-file text-gray-400 text-xl"></i>
                                                        </div>
                                                    @endif
                                                    <div>
                                                        <p class="text-sm font-medium text-gray-900">{{ $content->mainMedia->nom_original }}</p>
                                                        <p class="text-xs text-gray-600">{{ strtoupper($content->mainMedia->extension) }}</p>
                                                    </div>
                                                </div>
                                                <p class="text-xs text-blue-700 mt-2">
                                                    <i class="fas fa-lock mr-1"></i>
                                                    Pour changer ce média, utilisez l'édition détaillée
                                                </p>
                                            @else
                                                <p class="text-sm text-blue-700">Aucun média associé</p>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        {{-- Actions --}}
        <div class="mt-8 bg-white rounded-xl shadow-md border border-gray-200 p-6">
            <div class="flex flex-col sm:flex-row items-center justify-between gap-4">
                <a href="{{ route('admin.page-contents.index') }}"
                   class="w-full sm:w-auto inline-flex items-center justify-center px-6 py-3 bg-white border border-gray-300 text-gray-700 font-medium rounded-xl hover:bg-gray-50 shadow-sm hover:shadow transition-all duration-200">
                    <i class="fas fa-times mr-2"></i>
                    Annuler
                </a>

                <div class="flex items-center space-x-3 w-full sm:w-auto">
                    <button type="button"
                            onclick="resetForm()"
                            class="inline-flex items-center px-5 py-3 bg-gray-100 hover:bg-gray-200 text-gray-700 font-medium rounded-xl transition-all duration-200 transform hover:scale-105">
                        <i class="fas fa-redo mr-2"></i>
                        Réinitialiser
                    </button>

                    <button type="submit"
                            class="flex-1 sm:flex-none inline-flex items-center justify-center px-8 py-3 bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-white font-semibold rounded-xl shadow-lg hover:shadow-xl transform hover:scale-105 transition-all duration-200">
                        <i class="fas fa-save mr-2"></i>
                        Enregistrer tout
                    </button>
                </div>
            </div>
        </div>
    </form>

    {{-- Indicateur de modifications non sauvegardées --}}
    <div id="unsaved-indicator" class="hidden fixed bottom-6 right-6 bg-gradient-to-r from-yellow-500 to-orange-500 text-white px-6 py-3 rounded-xl shadow-2xl flex items-center space-x-3 animate-slide-in z-50">
        <i class="fas fa-exclamation-triangle text-xl"></i>
        <span class="font-semibold">Modifications non sauvegardées</span>
    </div>

</div>

@push('scripts')
<script>
function resetForm() {
    if (confirm('⚠️ Êtes-vous sûr de vouloir annuler toutes les modifications ?')) {
        document.getElementById('bulk-edit-form').reset();
        hideUnsavedIndicator();
    }
}

// Indicateur de modifications non sauvegardées
let hasUnsavedChanges = false;
const form = document.getElementById('bulk-edit-form');
const inputs = form.querySelectorAll('input, textarea');
const unsavedIndicator = document.getElementById('unsaved-indicator');

function showUnsavedIndicator() {
    if (!hasUnsavedChanges) {
        hasUnsavedChanges = true;
        unsavedIndicator.classList.remove('hidden');
    }
}

function hideUnsavedIndicator() {
    hasUnsavedChanges = false;
    unsavedIndicator.classList.add('hidden');
}

inputs.forEach(input => {
    input.addEventListener('input', showUnsavedIndicator);
});

form.addEventListener('submit', function() {
    hideUnsavedIndicator();
});

// Avertissement avant de quitter la page
window.addEventListener('beforeunload', function(e) {
    if (hasUnsavedChanges) {
        e.preventDefault();
        e.returnValue = '';
        return '';
    }
});

// Compteur de caractères pour les textareas
document.querySelectorAll('textarea[name*="[value]"]').forEach(textarea => {
    const updateCounter = function() {
        const counter = this.parentElement.querySelector('.text-xs');
        if (counter && counter.textContent.includes('caractères')) {
            counter.innerHTML = `<i class="fas fa-info-circle mr-1 text-blue-500"></i>${this.value.length} caractères`;
        }
    };
    
    textarea.addEventListener('input', updateCounter);
});
</script>
@endpush

@endsection
