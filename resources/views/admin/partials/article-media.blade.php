<div class="bg-white rounded-xl shadow border">

    {{-- HEADER --}}
    <div class="flex items-center justify-between px-6 py-4 border-b">
        <div>
            <h3 class="text-lg font-bold">📎 Médias de l’article</h3>
            <p class="text-sm text-gray-500">
                Images, PDF ou fichiers liés à cet article
            </p>
        </div>
    </div>

    {{-- IMAGE PRINCIPALE --}}
    <div class="px-6 py-6 border-b">
        <h4 class="font-semibold mb-3">🖼️ Image principale</h4>

        @if($mediable->imagePrincipale)
            <div class="flex items-center gap-6">
                <img src="{{ $mediable->imagePrincipale->url }}"
                     class="w-40 h-40 object-cover rounded-xl shadow">

                <div class="space-y-2 text-sm">
                    <div>
                        <span class="font-medium">Fichier :</span>
                        {{ $mediable->imagePrincipale->nom_original }}
                    </div>

                    <div class="text-gray-500">
                        Cette image est utilisée comme visuel principal
                        sur le site public.
                    </div>

                    <a href="{{ $mediable->imagePrincipale->url }}"
                       target="_blank"
                       class="inline-flex items-center gap-2 px-3 py-1 bg-blue-100 text-blue-700 rounded">
                        👁️ Voir le fichier
                    </a>
                </div>
            </div>
        @else
            <div class="p-6 bg-gray-50 rounded-lg text-gray-500 text-sm">
                Aucune image principale définie pour cet article.
            </div>
        @endif
    </div>

    {{-- MEDIA MANAGER --}}
    <div class="px-6 py-6">
        <h4 class="font-semibold mb-4">📚 Bibliothèque de médias</h4>

        <livewire:admin.media-manager
            :mediable-type="get_class($mediable)"
            :mediable-id="$mediable->id"
        />

        <p class="text-xs text-gray-500 mt-4">
            💡 Astuce : définissez une image comme “principale” pour qu’elle
            apparaisse automatiquement sur la liste des articles et le site public.
        </p>
    </div>

</div>
