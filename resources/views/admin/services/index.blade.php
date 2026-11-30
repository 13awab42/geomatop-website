@extends('layouts.admin')

@section('title', 'Gestion des Services')
@section('page-title', 'Services')
@section('page-description', 'Gérez les services proposés par votre entreprise')

@section('content')

<div class="space-y-6">
    
    {{-- En-tête avec actions --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div class="flex items-center space-x-3">
            <div class="p-3 bg-gradient-to-br from-purple-500 to-indigo-600 rounded-xl shadow-lg">
                <i class="fas fa-briefcase text-white text-2xl"></i>
            </div>
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Gestion des services</h1>
                <p class="text-sm text-gray-600 mt-0.5">
                    <i class="fas fa-info-circle mr-1"></i>
                    {{ $services->count() }} service(s) au total
                </p>
            </div>
        </div>
        <a href="{{ route('admin.services.create') }}"
           class="inline-flex items-center justify-center px-6 py-3 bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-white font-semibold rounded-xl shadow-lg hover:shadow-xl transform hover:scale-105 transition-all duration-200">
            <i class="fas fa-plus mr-2"></i>
            Nouveau service
        </a>
    </div>

    {{-- Statistiques --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white rounded-xl shadow-md hover:shadow-lg transition-shadow duration-200 overflow-hidden">
            <div class="p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-600 mb-1">Total</p>
                        <p class="text-3xl font-bold text-gray-900">{{ $services->count() }}</p>
                    </div>
                    <div class="p-4 bg-gradient-to-br from-purple-100 to-purple-50 rounded-xl">
                        <i class="fas fa-briefcase text-purple-600 text-2xl"></i>
                    </div>
                </div>
                <div class="mt-3 flex items-center text-xs text-gray-500">
                    <i class="fas fa-list mr-1"></i>
                    Services disponibles
                </div>
            </div>
            <div class="h-1 bg-gradient-to-r from-purple-400 to-purple-600"></div>
        </div>

        <div class="bg-white rounded-xl shadow-md hover:shadow-lg transition-shadow duration-200 overflow-hidden">
            <div class="p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-600 mb-1">Actifs</p>
                        <p class="text-3xl font-bold text-green-600">{{ $services->where('actif', true)->count() }}</p>
                    </div>
                    <div class="p-4 bg-gradient-to-br from-green-100 to-green-50 rounded-xl">
                        <i class="fas fa-check-circle text-green-600 text-2xl"></i>
                    </div>
                </div>
                <div class="mt-3 flex items-center text-xs text-green-600">
                    <i class="fas fa-eye mr-1"></i>
                    Visibles sur le site
                </div>
            </div>
            <div class="h-1 bg-gradient-to-r from-green-400 to-green-600"></div>
        </div>

        <div class="bg-white rounded-xl shadow-md hover:shadow-lg transition-shadow duration-200 overflow-hidden">
            <div class="p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-600 mb-1">Inactifs</p>
                        <p class="text-3xl font-bold text-orange-600">{{ $services->where('actif', false)->count() }}</p>
                    </div>
                    <div class="p-4 bg-gradient-to-br from-orange-100 to-orange-50 rounded-xl">
                        <i class="fas fa-pause-circle text-orange-600 text-2xl"></i>
                    </div>
                </div>
                <div class="mt-3 flex items-center text-xs text-orange-600">
                    <i class="fas fa-eye-slash mr-1"></i>
                    Masqués
                </div>
            </div>
            <div class="h-1 bg-gradient-to-r from-orange-400 to-orange-600"></div>
        </div>

        <div class="bg-white rounded-xl shadow-md hover:shadow-lg transition-shadow duration-200 overflow-hidden">
            <div class="p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-600 mb-1">Avec médias</p>
                        <p class="text-3xl font-bold text-blue-600">{{ $services->filter(fn($s) => $s->media->count() > 0)->count() }}</p>
                    </div>
                    <div class="p-4 bg-gradient-to-br from-blue-100 to-blue-50 rounded-xl">
                        <i class="fas fa-images text-blue-600 text-2xl"></i>
                    </div>
                </div>
                <div class="mt-3 flex items-center text-xs text-blue-600">
                    <i class="fas fa-photo-video mr-1"></i>
                    Illustrés
                </div>
            </div>
            <div class="h-1 bg-gradient-to-r from-blue-400 to-blue-600"></div>
        </div>
    </div>

    {{-- Tableau des services --}}
    <div class="bg-white rounded-xl shadow-md border border-gray-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gradient-to-r from-gray-50 to-gray-100">
                    <tr>
                        <th class="px-6 py-4 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">
                            <i class="fas fa-image mr-1"></i> Média
                        </th>
                        <th class="px-6 py-4 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">
                            <i class="fas fa-heading mr-1"></i> Titre
                        </th>
                        <th class="px-6 py-4 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">
                            <i class="fas fa-sort-numeric-down mr-1"></i> Ordre
                        </th>
                        <th class="px-6 py-4 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">
                            <i class="fas fa-toggle-on mr-1"></i> Statut
                        </th>
                        <th class="px-6 py-4 text-right text-xs font-bold text-gray-700 uppercase tracking-wider">
                            <i class="fas fa-cog mr-1"></i> Actions
                        </th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($services as $service)
                        <tr class="hover:bg-gradient-to-r hover:from-blue-50 hover:to-transparent transition-all duration-200">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center">
                                    @if($service->media->count() > 0)
                                        @php $mainMedia = $service->media->where('principal', true)->first() ?? $service->media->first(); @endphp
                                        <div class="relative group">
                                            <img src="{{ Storage::url($mainMedia->fichier) }}" 
                                                 alt="{{ $mainMedia->alt }}"
                                                 class="h-16 w-16 object-cover rounded-lg border-2 border-gray-300 shadow-sm group-hover:scale-110 transition-transform duration-200">
                                            <div class="absolute inset-0 bg-black bg-opacity-0 group-hover:bg-opacity-10 rounded-lg transition-all duration-200"></div>
                                        </div>
                                    @else
                                        <div class="h-16 w-16 bg-gray-200 rounded-lg flex items-center justify-center">
                                            <i class="fas fa-image text-gray-400 text-xl"></i>
                                        </div>
                                    @endif
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex items-center">
                                    <div>
                                        <div class="text-sm font-semibold text-gray-900">
                                            {{ $service->titre }}
                                        </div>
                                        @if($service->slug)
                                            <div class="text-xs text-gray-500 mt-1">
                                                <i class="fas fa-link mr-1"></i>
                                                {{ $service->slug }}
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="inline-flex items-center px-3 py-1 bg-gray-100 text-gray-700 text-sm font-medium rounded-lg">
                                    <i class="fas fa-hashtag mr-1 text-gray-400"></i>
                                    {{ $service->ordre }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <form action="{{ route('admin.services.toggle', $service) }}" method="POST" class="inline">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" 
                                            class="relative inline-flex items-center h-7 rounded-full w-14 transition-all duration-300 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 {{ $service->actif ? 'bg-gradient-to-r from-green-400 to-green-600' : 'bg-gray-300' }} shadow-inner"
                                            title="{{ $service->actif ? 'Actif - Cliquer pour désactiver' : 'Inactif - Cliquer pour activer' }}">
                                        <span class="sr-only">Toggle status</span>
                                        <span class="inline-block w-5 h-5 transform bg-white rounded-full shadow-lg transition-transform duration-300 {{ $service->actif ? 'translate-x-8' : 'translate-x-1' }}">
                                            <i class="fas fa-{{ $service->actif ? 'check' : 'times' }} text-xs {{ $service->actif ? 'text-green-600' : 'text-gray-400' }} flex items-center justify-center h-full"></i>
                                        </span>
                                    </button>
                                </form>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-right">
                                <div class="flex items-center justify-end space-x-2">
                                    <a href="{{ route('admin.services.edit', $service) }}"
                                       class="inline-flex items-center justify-center w-9 h-9 bg-blue-100 hover:bg-blue-200 text-blue-600 rounded-lg transition-all duration-200 transform hover:scale-110"
                                       title="Éditer">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form action="{{ route('admin.services.destroy', $service) }}"
                                          method="POST"
                                          onsubmit="return confirm('⚠️ Êtes-vous sûr de vouloir supprimer ce service ?\n\nCette action est irréversible.');"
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
                            <td colspan="5" class="px-6 py-16 text-center">
                                <div class="flex flex-col items-center justify-center">
                                    <div class="w-20 h-20 bg-gradient-to-br from-gray-200 to-gray-300 rounded-full flex items-center justify-center mb-4">
                                        <i class="fas fa-briefcase text-4xl text-gray-400"></i>
                                    </div>
                                    <h3 class="text-xl font-semibold text-gray-900 mb-2">Aucun service trouvé</h3>
                                    <p class="text-gray-500 mb-6">Commencez par créer votre premier service.</p>
                                    <a href="{{ route('admin.services.create') }}"
                                       class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-white font-semibold rounded-xl shadow-lg hover:shadow-xl transform hover:scale-105 transition-all duration-200">
                                        <i class="fas fa-plus mr-2"></i>
                                        Créer un service
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>

@endsection
