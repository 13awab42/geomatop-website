<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Temoignage;
use Illuminate\Http\Request;

class TemoignageController extends Controller
{
    public function index()
    {
        $temoignages = Temoignage::latest()->get();
        return view('admin.temoignages.index', compact('temoignages'));
    }

    public function create()
    {
        return view('admin.temoignages.create');
    }

public function store(Request $request)
{
    $validated = $request->validate([
        'nom' => 'required|string|max:255',
        'fonction' => 'nullable|string|max:255',
        'entreprise' => 'nullable|string|max:255',
        'message' => 'required|string',
    ]);

    Temoignage::create([
        ...$validated,
        'actif' => $request->has('actif'),
    ]);

    return redirect()
        ->route('admin.temoignages.index')
        ->with('success', 'Témoignage ajouté');
}


    public function edit(Temoignage $temoignage)
    {
        return view('admin.temoignages.edit', compact('temoignage'));
    }

    public function update(Request $request, Temoignage $temoignage)
    {
        $request->validate([
            'nom' => 'required|string|max:255',
            'message' => 'required'
        ]);

        $temoignage->update($request->all());

        return redirect()->route('admin.temoignages.index')
            ->with('success', 'Témoignage modifié');
    }

    public function destroy(Temoignage $temoignage)
    {
        $temoignage->delete();

        return redirect()->route('admin.temoignages.index')
            ->with('success', 'Témoignage supprimé');
    }

    public function toggle(Temoignage $temoignage)
    {
        $temoignage->update([
            'actif' => !$temoignage->actif
        ]);

        return back()->with('success', 'Statut modifié');
    }
}
