@extends('layouts.admin')

@section('content')
<div class="max-w-4xl mx-auto bg-white p-8 rounded-xl shadow">

    <h1 class="text-2xl font-bold mb-6">📝 Nouvel article</h1>

    <form method="POST" action="{{ route('admin.articles.store') }}">
        @csrf

        @include('admin.articles._form')

        <div class="mt-8 flex justify-end gap-3">
            <a href="{{ route('admin.articles.index') }}"
               class="px-4 py-2 border rounded">Annuler</a>

            <button class="px-6 py-2 bg-blue-600 text-white rounded">
                Créer
            </button>
        </div>
    </form>

</div>
@endsection
