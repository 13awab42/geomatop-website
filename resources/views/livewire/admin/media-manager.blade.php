<div class="media-manager space-y-6">

    {{-- Notification --}}
    @if (session()->has('message'))
        <div class="fixed top-4 right-4 bg-green-600 text-white px-4 py-2 rounded-xl shadow z-50">
            {{ session('message') }}
        </div>
    @endif

    {{-- Header --}}
    <div class="flex justify-between items-center">
        <div>
            <h3 class="text-lg font-semibold">📁 Gestion des médias</h3>
            <p class="text-sm text-gray-500">{{ $medias->count() }} média(s)</p>
        </div>

        <button wire:click="$toggle('showUploader')"
                class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">
            ➕ Ajouter
        </button>
    </div>

    {{-- Upload --}}
    @if($showUploader)
        <div class="bg-white border rounded-xl p-6">
            <form wire:submit.prevent="uploadFiles">
                <input type="file"
                       wire:model="files"
                       multiple
                       accept="image/*,.pdf,.doc,.docx,.txt,.zip"
                       class="mb-4">

                @if($files)
                    <div class="grid grid-cols-4 gap-4 mb-4">
                        @foreach($files as $file)
                            <div class="border rounded p-2 text-xs text-center">
                                @if(str_starts_with($file->getMimeType(), 'image/'))
                                    <img src="{{ $file->temporaryUrl() }}" class="h-20 mx-auto rounded">
                                @else
                                    <div class="text-3xl text-gray-400">📄</div>
                                @endif
                                <p class="truncate mt-1">{{ $file->getClientOriginalName() }}</p>
                            </div>
                        @endforeach
                    </div>
                @endif

                <div class="flex justify-end gap-2">
                    <button type="button"
                            wire:click="$set('showUploader', false)"
                            class="px-4 py-2 border rounded">
                        Annuler
                    </button>

                    <button type="submit"
                            class="px-4 py-2 bg-green-600 text-white rounded">
                        Uploader
                    </button>
                </div>
            </form>
        </div>
    @endif

    {{-- Galerie draggable --}}
    <div wire:sortable="updateOrder"
         class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-6 gap-4">

        @foreach($medias as $media)
            <div wire:sortable.item="{{ $media->id }}"
                 wire:key="media-{{ $media->id }}"
                 class="relative bg-white border rounded-xl shadow group">

                {{-- Preview --}}
                <div class="aspect-square bg-gray-100 flex items-center justify-center">
                    @if($media->type === 'image')
                        <img src="{{ asset('storage/'.$media->fichier) }}"
                             class="object-cover w-full h-full rounded-t-xl">
                    @else
                        <div class="text-4xl text-gray-400">📄</div>
                    @endif
                </div>

                {{-- Principal (seulement si lié au contexte courant) --}}
                @if(
                    $media->mediable_id === $mediableId &&
                    $media->mediable_type === $mediableType
                )
                    <button wire:click="setPrincipal({{ $media->id }})"
                            class="absolute top-2 left-2 p-1 rounded-full
                            {{ $media->principal ? 'bg-yellow-400 text-white' : 'bg-white text-gray-400' }}">
                        ⭐
                    </button>
                @endif

                {{-- Drag handle --}}
                <div wire:sortable.handle
                     class="absolute bottom-2 right-2 text-gray-400 cursor-move">
                    ↕️
                </div>

                {{-- Overlay --}}
                <div class="absolute inset-0 bg-black/60 opacity-0 group-hover:opacity-100
                            flex items-center justify-center gap-2 transition">

                    <a href="{{ asset('storage/'.$media->fichier) }}"
                       target="_blank"
                       class="bg-blue-600 text-white p-2 rounded-full">
                        👁️
                    </a>

                    {{-- Attacher seulement si média libre --}}
                    @if(!$media->mediable_id && $mediableId)
                        <button wire:click="attachMedia({{ $media->id }})"
                                class="bg-green-600 text-white p-2 rounded-full">
                            ➕
                        </button>
                    @endif

                    <button wire:click="deleteMedia({{ $media->id }})"
                            class="bg-red-600 text-white p-2 rounded-full">
                        🗑️
                    </button>
                </div>

                {{-- Infos --}}
                <div class="p-2 text-xs">
                    <p class="truncate font-medium">{{ $media->nom_original }}</p>
                    <p class="text-gray-500">
                        {{ number_format($media->taille / 1024, 1) }} KB
                    </p>

                    @if($media->mediable_id)
                        <p class="mt-1 text-[10px] text-gray-400">
                            Lié à {{ class_basename($media->mediable_type) }}
                            #{{ $media->mediable_id }}
                        </p>
                    @else
                        <p class="mt-1 text-[10px] text-green-600">
                            Média global
                        </p>
                    @endif
                </div>

            </div>
        @endforeach
    </div>

</div>
