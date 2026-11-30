{{-- resources/views/admin/page-contents/edit.blade.php --}}
@extends('layouts.admin')

@section('title', 'Éditer le contenu')
@section('page-title', 'Éditer le contenu')
@section('page-description', $pageContent->label)

@section('content')

<div class="space-y-6">
    
    {{-- En-tête avec retour --}}
    <div class="flex items-center space-x-3">
        <a href="{{ route('admin.page-contents.index') }}" 
           class="inline-flex items-center justify-center w-10 h-10 bg-white hover:bg-gray-100 text-gray-600 rounded-xl shadow-sm transition-all duration-200 transform hover:scale-110"
           title="Retour à la liste">
            <i class="fas fa-arrow-left"></i>
        </a>
        <div class="p-3 bg-gradient-to-br from-blue-500 to-indigo-600 rounded-xl shadow-lg">
            <i class="fas fa-edit text-white text-2xl"></i>
        </div>
        <div>
            <h1 class="text-2xl font-bold text-gray-900">{{ $pageContent->label }}</h1>
            <div class="flex items-center space-x-2 mt-1">
                <code class="text-xs bg-gray-100 text-gray-700 px-2 py-1 rounded">
                    {{ $pageContent->page_key }}
                </code>
                @if($pageContent->section)
                    <span class="text-xs bg-blue-100 text-blue-700 px-2 py-1 rounded-full">
                        {{ ucfirst(str_replace('_', ' ', $pageContent->section)) }}
                    </span>
                @endif
                @php
                    $typeConfig = [
                        'text' => ['color' => 'gray', 'icon' => 'font', 'label' => 'Texte'],
                        'textarea' => ['color' => 'purple', 'icon' => 'align-left', 'label' => 'Texte long'],
                        'html' => ['color' => 'orange', 'icon' => 'code', 'label' => 'HTML'],
                        'image' => ['color' => 'green', 'icon' => 'image', 'label' => 'Image'],
                        'media' => ['color' => 'blue', 'icon' => 'photo-video', 'label' => 'Média'],
                    ];
                    $config = $typeConfig[$pageContent->type] ?? ['color' => 'gray', 'icon' => 'question', 'label' => 'Inconnu'];
                @endphp
                <span class="text-xs bg-{{ $config['color'] }}-100 text-{{ $config['color'] }}-700 px-2 py-1 rounded-full font-medium">
                    <i class="fas fa-{{ $config['icon'] }} mr-1"></i>
                    {{ $config['label'] }}
                </span>
            </div>
        </div>
    </div>

    {{-- Informations en lecture seule --}}
    <div class="bg-gradient-to-r from-blue-50 to-indigo-50 border border-blue-200 rounded-xl p-5">
        <div class="flex items-start">
            <div class="flex-shrink-0">
                <div class="w-10 h-10 bg-blue-500 rounded-lg flex items-center justify-center">
                    <i class="fas fa-info-circle text-white"></i>
                </div>
            </div>
            <div class="ml-4">
                <h3 class="text-sm font-semibold text-blue-900 mb-1">
                    <i class="fas fa-lock mr-1"></i>
                    Informations du contenu (non modifiables)
                </h3>
                <p class="text-sm text-blue-800 mb-3">
                    Vous pouvez uniquement modifier la valeur/contenu de cet élément. Les autres informations sont verrouillées pour préserver l'intégrité du code.
                </p>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                    <div class="bg-white px-4 py-2 rounded-lg border border-blue-200">
                        <span class="text-xs font-medium text-gray-600">Clé unique :</span>
                        <code class="ml-2 text-sm font-mono text-gray-900">{{ $pageContent->page_key }}</code>
                    </div>
                    <div class="bg-white px-4 py-2 rounded-lg border border-blue-200">
                        <span class="text-xs font-medium text-gray-600">Section :</span>
                        <span class="ml-2 text-sm text-gray-900">{{ $pageContent->section ? ucfirst(str_replace('_', ' ', $pageContent->section)) : 'Aucune' }}</span>
                    </div>
                    <div class="bg-white px-4 py-2 rounded-lg border border-blue-200">
                        <span class="text-xs font-medium text-gray-600">Créé le :</span>
                        <span class="ml-2 text-sm text-gray-900">{{ $pageContent->created_at->format('d/m/Y à H:i') }}</span>
                    </div>
                    <div class="bg-white px-4 py-2 rounded-lg border border-blue-200">
                        <span class="text-xs font-medium text-gray-600">Modifié le :</span>
                        <span class="ml-2 text-sm text-gray-900">{{ $pageContent->updated_at->format('d/m/Y à H:i') }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Formulaire de modification --}}
    <div class="bg-white rounded-xl shadow-md border border-gray-200 overflow-hidden">
        <form action="{{ route('admin.page-contents.update', $pageContent) }}" method="POST" enctype="multipart/form-data" id="editForm">
            @csrf
            @method('PUT')

            <div class="p-8">
                <div class="flex items-center mb-6">
                    <div class="p-2 bg-purple-100 rounded-lg mr-3">
                        <i class="fas fa-edit text-purple-600"></i>
                    </div>
                    <h3 class="text-lg font-semibold text-gray-900">Modifier le contenu</h3>
                </div>

                {{-- Champ de valeur selon le type --}}
                @if($pageContent->type === 'text')
                    <div>
                        <label for="value" class="block text-sm font-medium text-gray-700 mb-2">
                            <i class="fas fa-font mr-1 text-blue-600"></i>
                            Contenu <span class="text-red-500">*</span>
                        </label>
                        <input type="text" 
                               name="value" 
                               id="value"
                               value="{{ old('value', $pageContent->value) }}"
                               required
                               class="block w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent bg-white text-gray-900 transition-all duration-200 @error('value') border-red-500 ring-2 ring-red-200 @enderror"
                               placeholder="Entrez le texte">
                        @error('value')
                            <p class="mt-2 text-sm text-red-600 flex items-center">
                                <i class="fas fa-exclamation-circle mr-1"></i>
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                @elseif($pageContent->type === 'textarea')
                    <div>
                        <label for="value" class="block text-sm font-medium text-gray-700 mb-2">
                            <i class="fas fa-align-left mr-1 text-purple-600"></i>
                            Contenu <span class="text-red-500">*</span>
                        </label>
                        <textarea name="value" 
                                  id="value"
                                  rows="8"
                                  required
                                  class="block w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-purple-500 focus:border-transparent bg-white text-gray-900 transition-all duration-200 @error('value') border-red-500 ring-2 ring-red-200 @enderror"
                                  placeholder="Entrez le texte long">{{ old('value', $pageContent->value) }}</textarea>
                        @error('value')
                            <p class="mt-2 text-sm text-red-600 flex items-center">
                                <i class="fas fa-exclamation-circle mr-1"></i>
                                {{ $message }}
                            </p>
                        @enderror
                        <p class="mt-2 text-xs text-gray-500" id="char-count">
                            <i class="fas fa-info-circle mr-1"></i>
                            <span id="count-number">{{ strlen($pageContent->value) }}</span> caractères
                        </p>
                    </div>

                @elseif($pageContent->type === 'html')
                    <div>
                        <label for="value" class="block text-sm font-medium text-gray-700 mb-2">
                            <i class="fas fa-code mr-1 text-orange-600"></i>
                            Code HTML <span class="text-red-500">*</span>
                        </label>
                        <textarea name="value" 
                                  id="value"
                                  rows="12"
                                  required
                                  class="block w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-orange-500 focus:border-transparent bg-gray-50 text-gray-900 font-mono text-sm transition-all duration-200 @error('value') border-red-500 ring-2 ring-red-200 @enderror"
                                  placeholder="<div>Votre code HTML ici...</div>">{{ old('value', $pageContent->value) }}</textarea>
                        @error('value')
                            <p class="mt-2 text-sm text-red-600 flex items-center">
                                <i class="fas fa-exclamation-circle mr-1"></i>
                                {{ $message }}
                            </p>
                        @enderror
                        <p class="mt-2 text-xs text-gray-500 flex items-center">
                            <i class="fas fa-lightbulb mr-1 text-yellow-500"></i>
                            Entrez du code HTML valide
                        </p>
                        
                        {{-- Prévisualisation HTML --}}
                        <div class="mt-4 bg-gradient-to-r from-orange-50 to-yellow-50 border border-orange-200 rounded-xl p-4">
                            <div class="flex items-center justify-between mb-3">
                                <div class="flex items-center">
                                    <i class="fas fa-eye text-orange-600 mr-2"></i>
                                    <p class="text-sm font-semibold text-orange-900">Prévisualisation actuelle</p>
                                </div>
                                <button type="button" onclick="refreshPreview()" class="text-xs bg-orange-500 hover:bg-orange-600 text-white px-3 py-1 rounded-lg transition-colors">
                                    <i class="fas fa-sync-alt mr-1"></i>
                                    Rafraîchir
                                </button>
                            </div>
                            <div class="bg-white p-4 rounded-lg border border-orange-200" id="html-preview">
                                <div class="prose max-w-none">
                                    {!! $pageContent->value !!}
                                </div>
                            </div>
                        </div>
                    </div>

                @elseif($pageContent->type === 'image')
                    <div>
                        <label for="value" class="block text-sm font-medium text-gray-700 mb-2">
                            <i class="fas fa-image mr-1 text-green-600"></i>
                            URL de l'image <span class="text-red-500">*</span>
                        </label>
                        <div class="relative">
                            <input type="url" 
                                   name="value" 
                                   id="value"
                                   value="{{ old('value', $pageContent->value) }}"
                                   required
                                   class="block w-full pl-10 pr-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-green-500 focus:border-transparent bg-white text-gray-900 transition-all duration-200 @error('value') border-red-500 ring-2 ring-red-200 @enderror"
                                   placeholder="https://exemple.com/image.jpg"
                                   onchange="updateImagePreview(this.value)">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <i class="fas fa-link text-gray-400"></i>
                            </div>
                        </div>
                        @error('value')
                            <p class="mt-2 text-sm text-red-600 flex items-center">
                                <i class="fas fa-exclamation-circle mr-1"></i>
                                {{ $message }}
                            </p>
                        @enderror
                        <p class="mt-2 text-xs text-gray-500 flex items-center">
                            <i class="fas fa-info-circle mr-1 text-blue-500"></i>
                            URL complète de l'image (http:// ou https://)
                        </p>
                        
                        {{-- Prévisualisation image --}}
                        <div class="mt-4 bg-gradient-to-r from-green-50 to-blue-50 border border-green-200 rounded-xl p-4">
                            <div class="flex items-center mb-3">
                                <i class="fas fa-eye text-green-600 mr-2"></i>
                                <p class="text-sm font-semibold text-green-900">Prévisualisation</p>
                            </div>
                            <div class="bg-white p-4 rounded-lg border border-green-200 inline-block" id="image-preview-container">
                                <img src="{{ $pageContent->value }}" 
                                     alt="Preview" 
                                     id="image-preview"
                                     class="max-w-md h-auto rounded-lg shadow-sm"
                                     onerror="this.parentElement.innerHTML = '<div class=\'p-8 text-center text-gray-500\'><i class=\'fas fa-exclamation-triangle text-3xl mb-2\'></i><p>Image non disponible</p></div>';">
                            </div>
                        </div>
                    </div>

                @elseif($pageContent->type === 'media')
                    <div>
                        <div class="bg-blue-50 border border-blue-200 rounded-xl p-4 mb-4">
                            <div class="flex items-start">
                                <i class="fas fa-info-circle text-blue-600 mr-3 mt-1"></i>
                                <div>
                                    <p class="text-sm font-medium text-blue-900 mb-1">Média actuel</p>
                                    @if($pageContent->mainMedia)
                                        <div class="flex items-center space-x-3 mt-2">
                                            @if($pageContent->mainMedia->is_image)
                                                <img src="{{ $pageContent->mainMedia->url }}" 
                                                     alt="{{ $pageContent->mainMedia->alt }}" 
                                                     class="h-20 w-20 object-cover rounded-lg border-2 border-blue-300">
                                            @else
                                                <div class="h-20 w-20 bg-gray-200 rounded-lg flex items-center justify-center">
                                                    <i class="fas fa-file text-gray-400 text-2xl"></i>
                                                </div>
                                            @endif
                                            <div>
                                                <p class="text-sm font-medium text-gray-900">{{ $pageContent->mainMedia->nom_original }}</p>
                                                <p class="text-xs text-gray-600">{{ strtoupper($pageContent->mainMedia->extension) }} - {{ number_format($pageContent->mainMedia->taille / 1024, 2) }} KB</p>
                                            </div>
                                        </div>
                                    @else
                                        <p class="text-sm text-blue-700">Aucun média associé</p>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            <i class="fas fa-exchange-alt mr-1 text-blue-600"></i>
                            Changer le média
                        </label>

                        <div class="space-y-4">
                            {{-- Sélection média existant --}}
                            @if($availableMedia->count() > 0)
                                <div class="border border-gray-300 rounded-xl p-4">
                                    <p class="text-sm font-medium text-gray-700 mb-3">Choisir un média de la bibliothèque</p>
                                    <div class="grid grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-3 max-h-64 overflow-y-auto">
                                        @foreach($availableMedia as $media)
                                            <label class="relative cursor-pointer group">
                                                <input type="radio" 
                                                       name="existing_media_id" 
                                                       value="{{ $media->id }}"
                                                       {{ $pageContent->media_id == $media->id ? 'checked' : '' }}
                                                       class="sr-only peer">
                                                <div class="relative aspect-square overflow-hidden rounded-lg border-2 border-gray-300 peer-checked:border-blue-500 peer-checked:ring-2 peer-checked:ring-blue-500 transition-all hover:border-blue-400">
                                                    @if($media->type === 'image')
                                                        <img src="{{ Storage::url($media->fichier) }}" 
                                                             alt="{{ $media->alt }}"
                                                             class="w-full h-full object-cover">
                                                    @else
                                                        <div class="w-full h-full flex items-center justify-center bg-gray-200">
                                                            <i class="fas fa-file text-gray-400 text-2xl"></i>
                                                        </div>
                                                    @endif
                                                    <div class="absolute inset-0 bg-black bg-opacity-0 peer-checked:bg-opacity-20 transition-all"></div>
                                                    <div class="absolute top-1 right-1 hidden peer-checked:block">
                                                        <div class="bg-blue-500 text-white rounded-full p-1">
                                                            <i class="fas fa-check text-xs"></i>
                                                        </div>
                                                    </div>
                                                </div>
                                            </label>
                                        @endforeach
                                    </div>
                                </div>
                            @endif

                            {{-- Upload nouveau --}}
                            <div class="border border-dashed border-gray-300 rounded-xl p-6 hover:border-blue-400 transition-colors">
                                <label for="media" class="cursor-pointer">
                                    <div class="text-center">
                                        <i class="fas fa-cloud-upload-alt text-4xl text-gray-400 mb-2"></i>
                                        <p class="text-sm font-medium text-gray-700 mb-1">Ou uploader un nouveau fichier</p>
                                        <p class="text-xs text-gray-500">PNG, JPG, GIF, WEBP, PDF, SVG jusqu'à 10MB</p>
                                    </div>
                                    <input type="file" 
                                           id="media" 
                                           name="media" 
                                           class="hidden"
                                           accept="image/*,.pdf,.svg"
                                           onchange="previewNewMedia(this)">
                                </label>
                                <div id="new-media-preview" class="hidden mt-4 text-center">
                                    <img id="new-preview-image" src="" class="max-h-32 mx-auto rounded-lg border border-gray-300">
                                    <p id="new-preview-name" class="text-sm text-gray-600 mt-2"></p>
                                </div>
                            </div>
                        </div>
                    </div>
                @endif

            </div>

            {{-- Actions --}}
            <div class="bg-gray-50 px-8 py-6 flex items-center justify-end space-x-4 border-t border-gray-200">
                <a href="{{ route('admin.page-contents.index') }}"
                   class="inline-flex items-center px-6 py-3 bg-white border border-gray-300 text-gray-700 font-medium rounded-xl hover:bg-gray-50 shadow-sm hover:shadow transition-all duration-200">
                    <i class="fas fa-times mr-2"></i>
                    Annuler
                </a>
                <button type="submit"
                        class="inline-flex items-center px-8 py-3 bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-white font-semibold rounded-xl shadow-lg hover:shadow-xl transform hover:scale-105 transition-all duration-200">
                    <i class="fas fa-save mr-2"></i>
                    Enregistrer
                </button>
            </div>
        </form>
    </div>

</div>

@push('scripts')
<script>
// Compteur de caractères pour textarea
const textarea = document.getElementById('value');
if (textarea && textarea.tagName === 'TEXTAREA') {
    textarea.addEventListener('input', function() {
        const count = this.value.length;
        const countElement = document.getElementById('count-number');
        if (countElement) {
            countElement.textContent = count;
        }
    });
}

// Rafraîchir la prévisualisation HTML
function refreshPreview() {
    const value = document.getElementById('value').value;
    const preview = document.getElementById('html-preview');
    if (preview) {
        preview.innerHTML = '<div class="prose max-w-none">' + value + '</div>';
    }
}

// Mise à jour de la prévisualisation d'image
function updateImagePreview(url) {
    const preview = document.getElementById('image-preview');
    if (preview && url) {
        preview.src = url;
        preview.onerror = function() {
            this.parentElement.innerHTML = '<div class="p-8 text-center text-gray-500"><i class="fas fa-exclamation-triangle text-3xl mb-2"></i><p>Image non disponible</p></div>';
        };
    }
}

// Prévisualisation d'un nouveau média
function previewNewMedia(input) {
    const preview = document.getElementById('new-media-preview');
    const previewImage = document.getElementById('new-preview-image');
    const previewName = document.getElementById('new-preview-name');
    
    if (input.files && input.files[0]) {
        const file = input.files[0];
        const reader = new FileReader();
        
        reader.onload = function(e) {
            if (file.type.startsWith('image/')) {
                previewImage.src = e.target.result;
                preview.classList.remove('hidden');
            }
        };
        
        reader.readAsDataURL(file);
        previewName.textContent = file.name;
        preview.classList.remove('hidden');
    }
}
</script>
@endpush

@endsection
