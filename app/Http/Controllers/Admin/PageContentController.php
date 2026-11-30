<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PageContent;
use App\Models\Media;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;

class PageContentController extends Controller
{
    /**
     * Affiche la liste des contenus de page avec filtres
     */
    public function index(Request $request)
    {
        $query = PageContent::query();

        // Filtres
        if ($request->filled('section')) {
            $query->where('section', $request->section);
        }
        
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('label', 'like', "%{$search}%")
                  ->orWhere('page_key', 'like', "%{$search}%")
                  ->orWhere('value', 'like', "%{$search}%");
            });
        }
        
        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        $contents = $query->with('mainMedia')
            ->orderBy('section')
            ->orderBy('order')
            ->paginate(20)
            ->withQueryString();

        $sections = Cache::remember('page_content_sections', 3600, function () {
            return PageContent::distinct()->pluck('section')->filter()->sort();
        });

        // Statistiques simplifiées (sans actif/inactif)
        $stats = [
            'total' => PageContent::count(),
            'by_type' => PageContent::select('type', DB::raw('count(*) as count'))
                ->groupBy('type')->pluck('count', 'type'),
        ];

        return view('admin.page-contents.index', compact('contents', 'sections', 'stats'));
    }

    /**
     * Affiche le formulaire d'édition d'un contenu
     * Permet uniquement la modification de la valeur/contenu
     */
    public function edit(PageContent $pageContent)
    {
        $pageContent->load('mainMedia');
        
        $sections = Cache::remember('page_content_sections', 3600, function () {
            return PageContent::distinct()->pluck('section')->filter()->sort();
        });
        
        // Récupérer tous les médias disponibles (pour le type media uniquement)
        $availableMedia = Media::where(function($query) use ($pageContent) {
            $query->whereNull('mediable_type')
                  ->whereNull('mediable_id');
        })
        ->orWhere(function($query) use ($pageContent) {
            $query->where('mediable_type', PageContent::class)
                  ->where('mediable_id', $pageContent->id);
        })
        ->orderBy('created_at', 'desc')
        ->get();
        
        return view('admin.page-contents.edit', compact('pageContent', 'sections', 'availableMedia'));
    }

    /**
     * Met à jour uniquement la valeur/contenu d'un PageContent
     * Les autres champs (label, page_key, section, type) ne sont pas modifiables
     */
    public function update(Request $request, PageContent $pageContent)
    {
        try {
            $rules = [];

            // Validation conditionnelle selon le type (le type ne change pas)
            if ($pageContent->type === 'media') {
                // Pour les médias, on peut changer le média
                if ($request->hasFile('media')) {
                    $rules['media'] = 'nullable|file|mimes:jpeg,png,jpg,gif,webp,pdf,svg|max:10240';
                }
                
                if ($request->filled('existing_media_id')) {
                    $rules['existing_media_id'] = 'required|exists:media,id';
                }
                
                $rules['alt'] = 'nullable|string|max:255';
            } else {
                // Pour les autres types, seule la valeur est modifiable
                $rules['value'] = 'required|string';
            }

            $validated = $request->validate($rules);

            // Mise à jour selon le type
            if ($pageContent->type === 'media') {
                // Gérer le média
                if ($request->hasFile('media')) {
                    // Supprimer l'ancien média
                    $oldMedia = $pageContent->mainMedia;
                    if ($oldMedia) {
                        Storage::disk('public')->delete($oldMedia->fichier);
                        $oldMedia->delete();
                    }

                    // Uploader le nouveau
                    $file = $request->file('media');
                    $path = $file->store('page-contents', 'public');
                    
                    $pageContent->media()->create([
                        'fichier' => $path,
                        'nom_original' => $file->getClientOriginalName(),
                        'mime_type' => $file->getMimeType(),
                        'extension' => $file->getClientOriginalExtension(),
                        'taille' => $file->getSize(),
                        'type' => str_starts_with($file->getMimeType(), 'image/') ? 'image' : 'document',
                        'alt' => $request->input('alt', $pageContent->label),
                        'ordre' => 0,
                        'principal' => true,
                    ]);
                } elseif ($request->filled('existing_media_id')) {
                    // Détacher l'ancien média
                    $oldMedia = $pageContent->mainMedia;
                    if ($oldMedia) {
                        $oldMedia->update([
                            'mediable_type' => null,
                            'mediable_id' => null,
                        ]);
                    }
                    
                    // Attacher le média existant
                    $media = Media::findOrFail($request->existing_media_id);
                    $media->update([
                        'mediable_type' => PageContent::class,
                        'mediable_id' => $pageContent->id,
                        'principal' => true,
                        'ordre' => 0,
                    ]);
                    
                    // Mettre à jour l'alt si fourni
                    if ($request->filled('alt')) {
                        $media->update(['alt' => $request->alt]);
                    }
                }
            } else {
                // Pour les autres types, mettre à jour uniquement la valeur
                $pageContent->update([
                    'value' => $validated['value']
                ]);
            }

            return redirect()->route('admin.page-contents.index')
                ->with('success', 'Contenu mis à jour avec succès !');
                
        } catch (\Exception $e) {
            Log::error('Erreur lors de la mise à jour du contenu de page', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'request' => $request->all()
            ]);
            
            return redirect()->back()
                ->withInput()
                ->withErrors(['error' => 'Une erreur est survenue lors de la mise à jour : ' . $e->getMessage()]);
        }
    }

    /**
     * Supprime un contenu de page
     * Garde la possibilité de supprimer au cas où
     */
    public function destroy(PageContent $pageContent)
    {
        try {
            // La suppression des médias est gérée par le boot() du model
            $pageContent->delete();
            Cache::forget('page_content_sections');

            return redirect()->route('admin.page-contents.index')
                ->with('success', 'Contenu supprimé avec succès !');
        } catch (\Exception $e) {
            Log::error('Erreur lors de la suppression du contenu de page', [
                'error' => $e->getMessage(),
                'id' => $pageContent->id
            ]);
            
            return redirect()->back()
                ->withErrors(['error' => 'Une erreur est survenue lors de la suppression.']);
        }
    }

    /**
     * Affiche le formulaire d'édition en masse d'une section
     * Permet la modification des valeurs de tous les contenus d'une section
     */
    public function editSection($section)
    {
        $contents = PageContent::where('section', $section)
            ->with('mainMedia')
            ->orderBy('order')
            ->get();
            
        return view('admin.page-contents.edit-section', compact('contents', 'section'));
    }

    /**
     * Met à jour en masse les contenus d'une section
     * Modifie uniquement les valeurs, pas les autres champs
     */
    public function updateSection(Request $request, $section)
    {
        try {
            $contents = $request->input('contents', []);

            DB::transaction(function () use ($contents) {
                foreach ($contents as $id => $data) {
                    // Mettre à jour uniquement la valeur
                    // Les types media ne sont pas modifiables en édition groupée
                    PageContent::where('id', $id)->update([
                        'value' => $data['value'] ?? '',
                    ]);
                }
            });

            return redirect()->route('admin.page-contents.index')
                ->with('success', 'Section mise à jour avec succès !');
                
        } catch (\Exception $e) {
            Log::error('Erreur lors de la mise à jour de la section', [
                'error' => $e->getMessage(),
                'section' => $section
            ]);
            
            return redirect()->back()
                ->withErrors(['error' => 'Une erreur est survenue lors de la mise à jour de la section.']);
        }
    }

    // MÉTHODES SUPPRIMÉES :
    // - create() : Le client ne peut plus créer de contenus
    // - store() : Le client ne peut plus créer de contenus  
    // - toggleStatus() : Plus de gestion de statut
}
