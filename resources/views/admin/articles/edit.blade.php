@extends('layouts.admin')

@section('content')

<div class="max-w-6xl mx-auto space-y-10">

    <div class="bg-white p-8 rounded-xl shadow">
        <h1 class="text-2xl font-bold mb-6">✏️ Modifier l’article</h1>

        <form method="POST" action="{{ route('admin.articles.update', $article) }}">
            @csrf
            @method('PUT')

            @include('admin.articles._form')

            <div class="mt-8 flex justify-end gap-3">
                <a href="{{ route('admin.articles.index') }}" class="px-4 py-2 border rounded">Retour</a>
                <button class="px-6 py-2 bg-blue-600 text-white rounded">Mettre à jour</button>
            </div>
        </form>
    </div>

    <div class="bg-white p-8 rounded-xl shadow">
        <h2 class="text-xl font-bold mb-4">📎 Médias</h2>

        <livewire:admin.media-manager
            :mediable-type="\App\Models\Article::class"
            :mediable-id="$article->id"
        />
    </div>

</div>

@endsection
