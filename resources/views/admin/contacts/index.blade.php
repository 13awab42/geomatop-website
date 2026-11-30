@extends('layouts.admin')

@section('title', 'Messages de contact')
@section('page-title', 'Messages de contact')
@section('page-description', 'Consultez et gérez les messages reçus via le formulaire de contact')

@section('content')

<div class="space-y-6">
    
    {{-- En-tête --}}
    <div class="flex items-center space-x-3">
        <div class="p-3 bg-gradient-to-br from-green-500 to-emerald-600 rounded-xl shadow-lg">
            <i class="fas fa-envelope text-white text-2xl"></i>
        </div>
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Messages de contact</h1>
            <p class="text-sm text-gray-600 mt-0.5">
                <i class="fas fa-info-circle mr-1"></i>
                {{ $contacts->total() }} message(s) au total
            </p>
        </div>
    </div>

    {{-- Statistiques --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white rounded-xl shadow-md hover:shadow-lg transition-shadow duration-200 overflow-hidden">
            <div class="p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-600 mb-1">Total</p>
                        <p class="text-3xl font-bold text-gray-900">{{ $contacts->total() }}</p>
                    </div>
                    <div class="p-4 bg-gradient-to-br from-green-100 to-green-50 rounded-xl">
                        <i class="fas fa-envelope text-green-600 text-2xl"></i>
                    </div>
                </div>
                <div class="mt-3 flex items-center text-xs text-gray-500">
                    <i class="fas fa-inbox mr-1"></i>
                    Messages reçus
                </div>
            </div>
            <div class="h-1 bg-gradient-to-r from-green-400 to-green-600"></div>
        </div>

        <div class="bg-white rounded-xl shadow-md hover:shadow-lg transition-shadow duration-200 overflow-hidden">
            <div class="p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-600 mb-1">Non lus</p>
                        <p class="text-3xl font-bold text-orange-600">{{ $contacts->where('lu', false)->count() }}</p>
                    </div>
                    <div class="p-4 bg-gradient-to-br from-orange-100 to-orange-50 rounded-xl">
                        <i class="fas fa-envelope text-orange-600 text-2xl"></i>
                    </div>
                </div>
                <div class="mt-3 flex items-center text-xs text-orange-600">
                    <i class="fas fa-exclamation-circle mr-1"></i>
                    À traiter
                </div>
            </div>
            <div class="h-1 bg-gradient-to-r from-orange-400 to-orange-600"></div>
        </div>

        <div class="bg-white rounded-xl shadow-md hover:shadow-lg transition-shadow duration-200 overflow-hidden">
            <div class="p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-600 mb-1">Lus</p>
                        <p class="text-3xl font-bold text-blue-600">{{ $contacts->where('lu', true)->count() }}</p>
                    </div>
                    <div class="p-4 bg-gradient-to-br from-blue-100 to-blue-50 rounded-xl">
                        <i class="fas fa-envelope-open text-blue-600 text-2xl"></i>
                    </div>
                </div>
                <div class="mt-3 flex items-center text-xs text-blue-600">
                    <i class="fas fa-check mr-1"></i>
                    Traités
                </div>
            </div>
            <div class="h-1 bg-gradient-to-r from-blue-400 to-blue-600"></div>
        </div>

        <div class="bg-white rounded-xl shadow-md hover:shadow-lg transition-shadow duration-200 overflow-hidden">
            <div class="p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-600 mb-1">Avec PJ</p>
                        <p class="text-3xl font-bold text-purple-600">{{ $contacts->whereNotNull('piece_jointe')->count() }}</p>
                    </div>
                    <div class="p-4 bg-gradient-to-br from-purple-100 to-purple-50 rounded-xl">
                        <i class="fas fa-paperclip text-purple-600 text-2xl"></i>
                    </div>
                </div>
                <div class="mt-3 flex items-center text-xs text-purple-600">
                    <i class="fas fa-file mr-1"></i>
                    Fichiers joints
                </div>
            </div>
            <div class="h-1 bg-gradient-to-r from-purple-400 to-purple-600"></div>
        </div>
    </div>

    {{-- Tableau des contacts --}}
    <div class="bg-white rounded-xl shadow-md border border-gray-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gradient-to-r from-gray-50 to-gray-100">
                    <tr>
                        <th class="px-6 py-4 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">
                            <i class="fas fa-user mr-1"></i> Contact
                        </th>
                        <th class="px-6 py-4 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">
                            <i class="fas fa-envelope mr-1"></i> Email
                        </th>
                        <th class="px-6 py-4 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">
                            <i class="fas fa-comment-alt mr-1"></i> Sujet
                        </th>
                        <th class="px-6 py-4 text-center text-xs font-bold text-gray-700 uppercase tracking-wider">
                            <i class="fas fa-paperclip mr-1"></i> PJ
                        </th>
                        <th class="px-6 py-4 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">
                            <i class="fas fa-calendar mr-1"></i> Date
                        </th>
                        <th class="px-6 py-4 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">
                            <i class="fas fa-info-circle mr-1"></i> Statut
                        </th>
                        <th class="px-6 py-4 text-right text-xs font-bold text-gray-700 uppercase tracking-wider">
                            <i class="fas fa-cog mr-1"></i> Actions
                        </th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($contacts as $contact)
                        <tr class="hover:bg-gradient-to-r hover:from-green-50 hover:to-transparent transition-all duration-200 {{ !$contact->lu ? 'bg-blue-50/30' : '' }}">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center">
                                    <div class="flex-shrink-0 h-10 w-10 bg-gradient-to-br from-green-500 to-emerald-600 rounded-full flex items-center justify-center text-white font-bold shadow-sm">
                                        {{ strtoupper(substr($contact->nom, 0, 1)) }}
                                    </div>
                                    <div class="ml-4">
                                        <div class="text-sm font-semibold text-gray-900 {{ !$contact->lu ? 'font-bold' : '' }}">
                                            {{ $contact->nom }}
                                        </div>
                                        @if($contact->telephone)
                                            <div class="text-xs text-gray-500">
                                                <i class="fas fa-phone mr-1"></i>
                                                {{ $contact->telephone }}
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <a href="mailto:{{ $contact->email }}" 
                                   class="text-sm text-blue-600 hover:text-blue-800 hover:underline">
                                    {{ $contact->email }}
                                </a>
                            </td>
                            <td class="px-6 py-4">
                                <div class="text-sm text-gray-900 max-w-xs truncate {{ !$contact->lu ? 'font-semibold' : '' }}">
                                    {{ $contact->sujet }}
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-center">
                                @if($contact->piece_jointe)
                                    <span class="inline-flex items-center justify-center w-8 h-8 bg-purple-100 text-purple-600 rounded-full" title="Pièce jointe">
                                        <i class="fas fa-paperclip"></i>
                                    </span>
                                @else
                                    <span class="text-gray-300">—</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm text-gray-900">
                                    {{ $contact->created_at->format('d/m/Y') }}
                                </div>
                                <div class="text-xs text-gray-500">
                                    {{ $contact->created_at->format('H:i') }}
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                @if($contact->lu)
                                    <span class="inline-flex items-center px-3 py-1 text-xs font-semibold rounded-full bg-blue-100 text-blue-700">
                                        <i class="fas fa-check-circle mr-1"></i>
                                        Lu
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-3 py-1 text-xs font-semibold rounded-full bg-orange-100 text-orange-700 animate-pulse">
                                        <i class="fas fa-exclamation-circle mr-1"></i>
                                        Non lu
                                    </span>
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-right">
                                <div class="flex items-center justify-end space-x-2">
                                    <a href="{{ route('admin.contacts.show', $contact) }}"
                                       class="inline-flex items-center justify-center w-9 h-9 bg-blue-100 hover:bg-blue-200 text-blue-600 rounded-lg transition-all duration-200 transform hover:scale-110"
                                       title="Voir le message">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <form action="{{ route('admin.contacts.destroy', $contact) }}"
                                          method="POST"
                                          onsubmit="return confirm('⚠️ Êtes-vous sûr de vouloir supprimer ce message ?\n\nCette action est irréversible.');"
                                          class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="inline-flex items-center justify-center w-9 h-9 bg-red-100 hover:bg-red-200 text-red-600 rounded-lg transition-all duration-200 transform hover:scale-110"
                                                title="Supprimer">
                                            <i class="fas fa-trash-alt"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-16 text-center">
                                <div class="flex flex-col items-center justify-center">
                                    <div class="w-20 h-20 bg-gradient-to-br from-gray-200 to-gray-300 rounded-full flex items-center justify-center mb-4">
                                        <i class="fas fa-inbox text-4xl text-gray-400"></i>
                                    </div>
                                    <h3 class="text-xl font-semibold text-gray-900 mb-2">Aucun message reçu</h3>
                                    <p class="text-gray-500">Vous n'avez pas encore reçu de messages via le formulaire de contact.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Pagination --}}
    @if($contacts->hasPages())
        <div class="flex items-center justify-between">
            <div class="text-sm text-gray-600">
                Affichage de <span class="font-semibold">{{ $contacts->firstItem() }}</span> 
                à <span class="font-semibold">{{ $contacts->lastItem() }}</span> 
                sur <span class="font-semibold">{{ $contacts->total() }}</span> résultats
            </div>
            <div>
                {{ $contacts->links() }}
            </div>
        </div>
    @endif

</div>

@endsection
