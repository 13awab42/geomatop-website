<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Projet;
use Illuminate\Http\Request;

class ProjetController extends Controller
{
    /**
     * Liste des projets
     */
    public function index()
    {
        $projets = Projet::with('media')->latest()->get();
        return view('admin.projets.index', compact('projets'));
    }

    /**
     * Formulaire de création
     */
    public function create()
    {
        return view('admin.projets.create');
    }

    /**
     * Enregistrement d'un projet
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'titre'            => 'required|string|max:255',
            'slug'             => 'nullable|string|max:255|unique:projets,slug',
            'description'      => 'required|string',
            'date_realisation' => 'nullable|date',
            'meta_title'       => 'nullable|string|max:255',
            'meta_description' => 'nullable|string|max:255',
            'actif'            => 'boolean',
        ]);

        $projet = Projet::create([
            ...$validated,
            'actif' => $request->has('actif'),
        ]);

        return redirect()
            ->route('admin.projets.edit', $projet)
            ->with('success', 'Projet créé avec succès. Ajoutez maintenant les médias.');
    }

    /**
     * Formulaire d'édition
     */
    public function edit(Projet $projet)
    {
        $projet->load('media');
        return view('admin.projets.edit', compact('projet'));
    }

    /**
     * Mise à jour d'un projet
     */
    public function update(Request $request, Projet $projet)
    {
        $validated = $request->validate([
            'titre'            => 'required|string|max:255',
            'slug'             => 'nullable|string|max:255|unique:projets,slug,' . $projet->id,
            'description'      => 'required|string',
            'date_realisation' => 'nullable|date',
            'meta_title'       => 'nullable|string|max:255',
            'meta_description' => 'nullable|string|max:255',
            'actif'            => 'boolean',
        ]);

        $projet->update([
            ...$validated,
            'actif' => $request->has('actif'),
        ]);

        return redirect()
            ->route('admin.projets.edit', $projet)
            ->with('success', 'Projet mis à jour avec succès');
    }

    /**
     * Toggle le statut actif/inactif d'un projet
     */
    public function toggle(Projet $projet)
    {
        $projet->update(['actif' => !$projet->actif]);
        
        return back()->with('success', $projet->actif ? 'Projet activé' : 'Projet désactivé');
    }

    /**
     * Suppression d'un projet
     */
    public function destroy(Projet $projet)
    {
        $projet->delete();
        return back()->with('success', 'Projet supprimé avec succès');
    }
}
