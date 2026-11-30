@props(['title', 'subtitle' => null, 'icon' => null])

<div class="flex items-center justify-between mb-6 border-b border-gray-200 pb-3">
    <div class="flex items-center space-x-3">
        @if($icon)
            <span class="text-blue-600 text-2xl">{!! $icon !!}</span>
        @endif
        <div>
            <h2 class="text-lg font-semibold text-gray-800 tracking-wide">
                {{ $title }}
            </h2>
            @if($subtitle)
                <p class="text-sm text-gray-500 mt-0.5">{{ $subtitle }}</p>
            @endif
        </div>
    </div>
</div>
