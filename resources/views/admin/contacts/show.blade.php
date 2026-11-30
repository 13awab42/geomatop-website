@extends('layouts.admin')

@section('title', 'Message de contact')

@section('content')

{{-- HEADER --}}
<div class="flex items-center justify-between mb-8">
    <h1 class="text-3xl font-bold">
        📩 Message de {{ $contact->nom }}
    </h1>

    <a href="{{ route('admin.contacts.index') }}"
       class="text-sm text-gray-500 hover:text-gray-800 transition">
        ← Retour aux messages
    </a>
</div>

<div class="grid lg:grid-cols-3 gap-8">

    {{-- COL GAUCHE : INFOS --}}
    <div class="lg:col-span-1 space-y-6">

        <div class="bg-white rounded-xl shadow p-6 hover-lift">
            <h3 class="text-sm uppercase text-gray-400 mb-4">Informations</h3>

            <div class="space-y-4 text-sm">
                <div>
                    <p class="font-medium">Email</p>
                    <a href="mailto:{{ $contact->email }}"
                       class="text-blue-600 hover:underline">
                        {{ $contact->email }}
                    </a>
                </div>

                <div>
                    <p class="font-medium">Téléphone</p>
                    <p class="text-gray-600">
                        {{ $contact->telephone ?? '—' }}
                    </p>
                </div>

                <div>
                    <p class="font-medium">Sujet</p>
                    <p class="text-gray-600">
                        {{ $contact->sujet }}
                    </p>
                </div>

                <div>
                    <p class="font-medium">Adresse IP</p>
                    <p class="text-xs text-gray-400">
                        {{ $contact->ip }}
                    </p>
                </div>

                <div>
                    <p class="font-medium">Statut</p>
                    @if($contact->lu)
                        <span class="badge-success">Lu</span>
                    @else
                        <span class="badge-warning">Non lu</span>
                    @endif
                </div>
            </div>
        </div>

        {{-- PIECE JOINTE --}}
        @if($contact->piece_jointe)
            <div class="bg-white rounded-xl shadow p-6 hover-lift">
                <h3 class="text-sm uppercase text-gray-400 mb-4">Pièce jointe</h3>

                <a href="{{ asset('storage/'.$contact->piece_jointe) }}"
                   target="_blank"
                   class="inline-flex items-center gap-2 text-blue-600 font-medium hover:underline">
                    📎 Télécharger / Ouvrir
                </a>

                @if(Str::endsWith($contact->piece_jointe, ['jpg','jpeg','png']))
                    <div class="mt-4">
                        <img
                            src="{{ asset('storage/'.$contact->piece_jointe) }}"
                            class="rounded-lg shadow max-h-72">
                    </div>
                @endif
            </div>
        @endif
    </div>

    {{-- COL DROITE : MESSAGE --}}
    <div class="lg:col-span-2">

        <div class="bg-white rounded-xl shadow p-8 hover-lift">

            <h2 class="text-xl font-semibold mb-6">
                Contenu du message
            </h2>

            <div class="prose max-w-none text-gray-700 leading-relaxed">
                {!! nl2br(e($contact->message)) !!}
            </div>

            {{-- ACTIONS --}}
            <div class="mt-10 flex flex-wrap gap-4 justify-between items-center">

                <form action="{{ route('admin.contacts.destroy', $contact) }}"
                      method="POST"
                      onsubmit="return confirm('Supprimer définitivement ce message ?')">
                    @csrf
                    @method('DELETE')

                    <button
                        class="px-5 py-2 rounded-lg
                               bg-red-50 text-red-700
                               hover:bg-red-100 transition">
                        Supprimer
                    </button>
                </form>

                <a href="https://wa.me/?text={{ urlencode(
                    'Bonjour '.$contact->nom.', nous avons bien reçu votre message concernant : '.$contact->sujet
                ) }}"
                   target="_blank"
                   class="px-6 py-3 rounded-lg
                          bg-green-600 text-white font-medium
                          hover:bg-green-700 transition hover:-translate-y-0.5 hover:shadow-lg">
                    Répondre via WhatsApp
                </a>

            </div>

        </div>
    </div>

</div>

@endsection
