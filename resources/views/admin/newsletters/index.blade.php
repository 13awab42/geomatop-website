@extends('layouts.admin')

@section('title', 'Gestion Newsletter')
@section('page-title', 'Newsletter')
@section('page-description', 'Gérez les abonnés à votre newsletter')

@section('content')

<div class="space-y-6">
    
    {{-- En-tête avec actions --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div class="flex items-center space-x-3">
            <div class="p-3 bg-gradient-to-br from-blue-500 to-indigo-600 rounded-xl shadow-lg">
                <i class="fas fa-envelope text-white text-2xl"></i>
            </div>
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Gestion de la newsletter</h1>
                <p class="text-sm text-gray-600 mt-0.5">
                    <i class="fas fa-info-circle mr-1"></i>
                    {{ $newsletters->total() }} abonné(s) au total
                </p>
            </div>
        </div>
        <a href="{{ route('admin.newsletters.export') }}"
           class="inline-flex items-center justify-center px-6 py-3 bg-gradient-to-r from-green-600 to-emerald-600 hover:from-green-700 hover:to-emerald-700 text-white font-semibold rounded-xl shadow-lg hover:shadow-xl transform hover:scale-105 transition-all duration-200">
            <i class="fas fa-download mr-2"></i>
            Exporter CSV
        </a>
    </div>

    {{-- Messages de succès --}}
    @if(session('success'))
        <div class="bg-green-50 border border-green-200 rounded-xl p-4 flex items-start">
            <i class="fas fa-check-circle text-green-600 text-xl mr-3 mt-0.5"></i>
            <div class="flex-1">
                <p class="text-green-800 font-medium">{{ session('success') }}</p>
            </div>
        </div>
    @endif

    {{-- Statistiques --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white rounded-xl shadow-md hover:shadow-lg transition-shadow duration-200 overflow-hidden">
            <div class="p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-600 mb-1">Total</p>
                        <p class="text-3xl font-bold text-gray-900">{{ $newsletters->total() }}</p>
                    </div>
                    <div class="p-4 bg-gradient-to-br from-blue-100 to-blue-50 rounded-xl">
                        <i class="fas fa-users text-blue-600 text-2xl"></i>
                    </div>
                </div>
                <div class="mt-3 flex items-center text-xs text-gray-500">
                    <i class="fas fa-envelope mr-1"></i>
                    Abonnés newsletter
                </div>
            </div>
            <div class="h-1 bg-gradient-to-r from-blue-400 to-blue-600"></div>
        </div>

        <div class="bg-white rounded-xl shadow-md hover:shadow-lg transition-shadow duration-200 overflow-hidden">
            <div class="p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-600 mb-1">Ce mois</p>
                        <p class="text-3xl font-bold text-green-600">{{ \App\Models\Newsletter::whereMonth('created_at', now()->month)->count() }}</p>
                    </div>
                    <div class="p-4 bg-gradient-to-br from-green-100 to-green-50 rounded-xl">
                        <i class="fas fa-calendar-check text-green-600 text-2xl"></i>
                    </div>
                </div>
                <div class="mt-3 flex items-center text-xs text-green-600">
                    <i class="fas fa-chart-line mr-1"></i>
                    Nouveaux abonnés
                </div>
            </div>
            <div class="h-1 bg-gradient-to-r from-green-400 to-green-600"></div>
        </div>

        <div class="bg-white rounded-xl shadow-md hover:shadow-lg transition-shadow duration-200 overflow-hidden">
            <div class="p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-600 mb-1">Cette semaine</p>
                        <p class="text-3xl font-bold text-purple-600">{{ \App\Models\Newsletter::where('created_at', '>=', now()->startOfWeek())->count() }}</p>
                    </div>
                    <div class="p-4 bg-gradient-to-br from-purple-100 to-purple-50 rounded-xl">
                        <i class="fas fa-clock text-purple-600 text-2xl"></i>
                    </div>
                </div>
                <div class="mt-3 flex items-center text-xs text-purple-600">
                    <i class="fas fa-chart-bar mr-1"></i>
                    Inscriptions récentes
                </div>
            </div>
            <div class="h-1 bg-gradient-to-r from-purple-400 to-purple-600"></div>
        </div>

        <div class="bg-white rounded-xl shadow-md hover:shadow-lg transition-shadow duration-200 overflow-hidden">
            <div class="p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-600 mb-1">Aujourd'hui</p>
                        <p class="text-3xl font-bold text-orange-600">{{ \App\Models\Newsletter::whereDate('created_at', today())->count() }}</p>
                    </div>
                    <div class="p-4 bg-gradient-to-br from-orange-100 to-orange-50 rounded-xl">
                        <i class="fas fa-star text-orange-600 text-2xl"></i>
                    </div>
                </div>
                <div class="mt-3 flex items-center text-xs text-orange-600">
                    <i class="fas fa-fire mr-1"></i>
                    Dernières 24h
                </div>
            </div>
            <div class="h-1 bg-gradient-to-r from-orange-400 to-orange-600"></div>
        </div>
    </div>

    {{-- Tableau des abonnés --}}
    <div class="bg-white rounded-xl shadow-md border border-gray-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gradient-to-r from-gray-50 to-gray-100">
                    <tr>
                        <th class="px-6 py-4 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">
                            <i class="fas fa-envelope mr-1"></i> Email
                        </th>
                        <th class="px-6 py-4 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">
                            <i class="fas fa-calendar mr-1"></i> Date d'inscription
                        </th>
                        <th class="px-6 py-4 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">
                            <i class="fas fa-clock mr-1"></i> Heure
                        </th>
                        <th class="px-6 py-4 text-right text-xs font-bold text-gray-700 uppercase tracking-wider">
                            <i class="fas fa-cog mr-1"></i> Actions
                        </th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($newsletters as $newsletter)
                        <tr class="hover:bg-gradient-to-r hover:from-blue-50 hover:to-transparent transition-all duration-200">
                            <td class="px-6 py-4">
                                <div class="flex items-center">
                                    <div class="flex-shrink-0 h-10 w-10 bg-gradient-to-br from-blue-100 to-blue-50 rounded-full flex items-center justify-center border-2 border-blue-200 shadow-sm">
                                        <i class="fas fa-envelope text-blue-600"></i>
                                    </div>
                                    <div class="ml-4">
                                        <div class="text-sm font-semibold text-gray-900">
                                            {{ $newsletter->email }}
                                        </div>
                                        <div class="text-xs text-gray-500 mt-1">
                                            <i class="fas fa-clock mr-1"></i>
                                            {{ $newsletter->created_at->diffForHumans() }}
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="inline-flex items-center px-3 py-1 bg-blue-100 text-blue-700 text-sm font-medium rounded-lg">
                                    <i class="fas fa-calendar-day mr-1"></i>
                                    {{ $newsletter->created_at->format('d/m/Y') }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="inline-flex items-center px-3 py-1 bg-gray-100 text-gray-700 text-sm font-medium rounded-lg">
                                    <i class="fas fa-clock mr-1"></i>
                                    {{ $newsletter->created_at->format('H:i') }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-right">
                                <div class="flex items-center justify-end space-x-2">
                                    <form action="{{ route('admin.newsletters.destroy', $newsletter) }}"
                                          method="POST"
                                          onsubmit="return confirm('⚠️ Êtes-vous sûr de vouloir supprimer cet abonné ?\n\nEmail: {{ $newsletter->email }}\n\nCette action est irréversible.');"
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
                            <td colspan="4" class="px-6 py-16 text-center">
                                <div class="flex flex-col items-center justify-center">
                                    <div class="w-20 h-20 bg-gradient-to-br from-gray-200 to-gray-300 rounded-full flex items-center justify-center mb-4">
                                        <i class="fas fa-envelope text-4xl text-gray-400"></i>
                                    </div>
                                    <h3 class="text-xl font-semibold text-gray-900 mb-2">Aucun abonné pour le moment</h3>
                                    <p class="text-gray-500 mb-6">Les nouvelles inscriptions apparaîtront ici.</p>
                                    <div class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-blue-100 to-indigo-100 text-blue-700 font-semibold rounded-xl">
                                        <i class="fas fa-info-circle mr-2"></i>
                                        Formulaire d'inscription disponible sur la page Articles
                                    </div>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Pagination --}}
    @if($newsletters->hasPages())
        <div class="bg-white rounded-xl shadow-md border border-gray-200 p-4">
            {{ $newsletters->links() }}
        </div>
    @endif

</div>

@endsection
