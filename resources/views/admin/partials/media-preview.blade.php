@php $media = $model->mediaAffiche(); @endphp

<div class="w-20 h-14 rounded-xl bg-gray-100 overflow-hidden flex items-center justify-center">
    @if($media)
        @if($media->type === 'image')
            <img src="{{ asset('storage/'.$media->fichier) }}"
                 alt="{{ $media->alt ?? $model->titre }}"
                 class="w-full h-full object-cover">
        @else
            <div class="flex flex-col items-center text-gray-400 text-xs">
                📄
                <span class="uppercase">{{ $media->extension }}</span>
            </div>
        @endif
    @else
        <span class="text-xs text-gray-400">Aucun</span>
    @endif
</div>
