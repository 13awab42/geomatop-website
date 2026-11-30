@props([
    'title' => 'Titre',
    'value' => '0',
    'subtitle' => null,
    'icon' => null,
    'color' => 'blue'
])

<div class="p-4 bg-white rounded-xl shadow hover:shadow-lg transition flex flex-col justify-between h-full">
    {{-- Icone --}}
    @if($icon)
        <div class="mb-2 w-10 h-10 flex items-center justify-center bg-{{ $color }}-100 text-{{ $color }}-600 rounded-full">
            {!! $icon !!}
        </div>
    @endif

    {{-- Texte --}}
    <div>
        <div class="text-sm font-medium text-gray-500">{{ $title }}</div>
        <div class="mt-1 text-2xl font-bold text-gray-900">{{ $value }}</div>
        @if($subtitle)
            <div class="mt-1 text-xs text-gray-400">{{ $subtitle }}</div>
        @endif
    </div>
</div>
