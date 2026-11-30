@extends('layouts.admin')

@section('content')

<div class="max-w-6xl mx-auto space-y-10">

    {{-- FORMULAIRE --}}
    <div class="bg-white p-8 rounded-xl shadow">
        <h1 class="text-2xl font-bold mb-6">✏️ Modifier le service</h1>

        <form method="POST" action="{{ route('admin.services.update', $service) }}">
            @csrf
            @method('PUT')

            @include('admin.services._form')

            <div class="mt-8 flex justify-end gap-3">
                <a href="{{ route('admin.services.index') }}"
                   class="px-4 py-2 border rounded">Retour</a>

                <button class="px-6 py-2 bg-blue-600 text-white rounded">
                    Mettre à jour
                </button>
            </div>
        </form>
    </div>

    {{-- MEDIA MANAGER --}}
    <div class="bg-white p-8 rounded-xl shadow">
        <h2 class="text-xl font-bold mb-4">🖼️ Médias du service</h2>

        <livewire:admin.media-manager
            :mediable-type="\App\Models\Service::class"
            :mediable-id="$service->id"
        />
    </div>

</div>

@endsection
