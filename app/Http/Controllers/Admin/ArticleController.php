<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ArticleController extends Controller
{
    public function index()
    {
        $articles = Article::with('media')->latest()->get();
        return view('admin.articles.index', compact('articles'));
    }

    public function create()
    {
        return view('admin.articles.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'titre' => 'required|string|max:255',
            'resume' => 'nullable|string',
            'contenu' => 'required|string',
            'actif' => 'boolean',
        ]);

        $data['slug'] = Str::slug($data['titre']);

        $article = Article::create($data);

        return redirect()
            ->route('admin.articles.edit', $article)
            ->with('success', 'Article créé avec succès. Ajoutez maintenant les médias.');
    }

    public function edit(Article $article)
    {
        $article->load('media');
        return view('admin.articles.edit', compact('article'));
    }

    public function update(Request $request, Article $article)
    {
        $data = $request->validate([
            'titre' => 'required|string|max:255',
            'resume' => 'nullable|string',
            'contenu' => 'required|string',
            'actif' => 'boolean',
        ]);

        $data['slug'] = Str::slug($data['titre']);

        $article->update($data);

        return back()->with('success', 'Article mis à jour avec succès');
    }

    /**
     * Toggle le statut actif/inactif d'un article
     */
    public function toggle(Article $article)
    {
        $article->update(['actif' => !$article->actif]);
        
        return back()->with('success', $article->actif ? 'Article publié' : 'Article mis en brouillon');
    }

    public function destroy(Article $article)
    {
        $article->delete();
        return redirect()
            ->route('admin.articles.index')
            ->with('success', 'Article supprimé avec succès');
    }
}
