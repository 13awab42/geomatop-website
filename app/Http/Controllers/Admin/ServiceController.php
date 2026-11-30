<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Service;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
    public function index()
    {
        $services = Service::with('media')->orderBy('ordre')->get();
        return view('admin.services.index', compact('services'));
    }

    public function create()
    {
        return view('admin.services.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'titre' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:services,slug',
            'description' => 'required|string',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string',
        ]);

        $service = Service::create([
            ...$validated,
            'actif' => $request->has('actif'),
            'ordre' => (Service::max('ordre') ?? 0) + 1,
        ]);

        return redirect()
            ->route('admin.services.edit', $service)
            ->with('success', 'Service créé avec succès');
    }

    public function edit(Service $service)
    {
        $service->load('media');
        return view('admin.services.edit', compact('service'));
    }

    public function update(Request $request, Service $service)
    {
        $validated = $request->validate([
            'titre' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:services,slug,' . $service->id,
            'description' => 'required|string',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string',
        ]);

        $service->update([
            ...$validated,
            'actif' => $request->has('actif'),
        ]);

        return back()->with('success', 'Service mis à jour avec succès');
    }

    /**
     * Toggle le statut actif/inactif d'un service
     */
    public function toggle(Service $service)
    {
        $service->update(['actif' => !$service->actif]);
        
        return back()->with('success', $service->actif ? 'Service activé' : 'Service désactivé');
    }

    public function destroy(Service $service)
    {
        $service->delete();
        return back()->with('success', 'Service supprimé avec succès');
    }
}
