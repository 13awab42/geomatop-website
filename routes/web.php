<?php

use Illuminate\Support\Facades\Route;
use App\Models\Service;
use App\Models\Projet;
use App\Models\Article;

use App\Http\Controllers\SitemapController;
use App\Http\Controllers\Admin\ContactController;
use App\Http\Controllers\Admin\ServiceController;
use App\Http\Controllers\Admin\ProjetController;
use App\Http\Controllers\Admin\MediaController;
use App\Http\Controllers\Admin\TemoignageController;
use App\Http\Controllers\NewsletterController;
use App\Http\Controllers\Admin\ArticleController;
use App\Http\Controllers\Admin\EditorUploadController;
use App\Http\Controllers\Admin\PageContentController;
use App\Http\Controllers\ProfileController;

/*
|--------------------------------------------------------------------------
| FRONTEND (Site public)
|--------------------------------------------------------------------------
*/

// Accueil
Route::get('/', function () {
    return view('public.home', [
        'services' => Service::where('actif', true)->orderBy('ordre')->get(),
        'projets'  => Projet::where('actif', true)->with('media')->get(),
        'articles' => Article::where('actif', true)->latest()->limit(3)->get(),
    ]);
})->name('home');


/*
|--------------------------------------------------------------------------
| SERVICES
|--------------------------------------------------------------------------
*/

Route::get('/services', function () {
    $services = Service::where('actif', true)
        ->orderBy('ordre')
        ->with('media')
        ->get();

    return view('public.services', compact('services'));
})->name('services');

Route::get('/services/{slug}', function ($slug) {
    $service = Service::where('slug', $slug)
        ->where('actif', true)
        ->with('media')
        ->firstOrFail();

    return view('public.service-show', compact('service'));
})->name('services.show');


/*
|--------------------------------------------------------------------------
| PROJETS / RÉALISATIONS
|--------------------------------------------------------------------------
*/

Route::get('/realisations', function () {
    $projets = Projet::where('actif', true)
        ->with('media')
        ->get();

    return view('public.realisations', compact('projets'));
})->name('realisations');

Route::get('/realisations/{slug}', function ($slug) {
    $projet = Projet::where('slug', $slug)
        ->where('actif', true)
        ->with('media')
        ->firstOrFail();

    return view('public.realisation-show', compact('projet'));
})->name('realisations.show');


/*
|--------------------------------------------------------------------------
| ARTICLES (PUBLIC)
|--------------------------------------------------------------------------
*/

Route::get('/articles', function () {
    $articles = Article::where('actif', true)
        ->latest()
        ->paginate(9);

    return view('public.articles', compact('articles'));
})->name('articles.index');

Route::get('/articles/{slug}', function ($slug) {
    $article = Article::where('slug', $slug)
        ->where('actif', true)
        ->with('media', 'projets')
        ->firstOrFail();

    return view('public.article-show', compact('article'));
})->name('articles.show');


/*
|--------------------------------------------------------------------------
| NEWSLETTER (PUBLIC)
|--------------------------------------------------------------------------
*/

Route::post('/newsletter', [NewsletterController::class, 'store'])
    ->name('newsletter.store');


/*
|--------------------------------------------------------------------------
| CONTACT (PUBLIC → Admin\ContactController)
|--------------------------------------------------------------------------
*/

Route::get('/contact', [ContactController::class, 'create'])
    ->name('contact.create');

Route::post('/contact', [ContactController::class, 'store'])
    ->name('contact.store');


/*
|--------------------------------------------------------------------------
| SITEMAP
|--------------------------------------------------------------------------
*/

Route::get('/sitemap.xml', [SitemapController::class, 'index'])
    ->name('sitemap');


/*
|--------------------------------------------------------------------------
| ADMIN
|--------------------------------------------------------------------------
*/

Route::prefix('admin')
    ->name('admin.')
    ->middleware('auth')
    ->group(function () {

        Route::get('/', fn () => view('admin.dashboard'))
            ->name('dashboard');


        // Services
        Route::resource('services', ServiceController::class);
        Route::patch('services/{service}/toggle', [ServiceController::class, 'toggle'])
            ->name('services.toggle');


        // Projets
        Route::resource('projets', ProjetController::class);
        Route::patch('projets/{projet}/toggle', [ProjetController::class, 'toggle'])
            ->name('projets.toggle');


        // Médias
        Route::get('medias', [MediaController::class, 'index'])->name('medias.index');
        Route::post('media', [MediaController::class, 'store'])->name('media.store');
        Route::delete('media/{media}', [MediaController::class, 'destroy'])->name('media.destroy');
        Route::patch('media/{media}/principal', [MediaController::class, 'principal'])
            ->name('media.principal');


        // Témoignages
        Route::resource('temoignages', TemoignageController::class);
        Route::patch('temoignages/{temoignage}/toggle', [TemoignageController::class, 'toggle'])
            ->name('temoignages.toggle');


        // Contacts
        Route::get('contacts', [ContactController::class, 'index'])
            ->name('contacts.index');
        Route::get('contacts/{contact}', [ContactController::class, 'show'])
            ->name('contacts.show');
        Route::delete('contacts/{contact}', [ContactController::class, 'destroy'])
            ->name('contacts.destroy');


        // Articles
        Route::resource('articles', ArticleController::class);
        Route::patch('articles/{article}/toggle', [ArticleController::class, 'toggle'])
            ->name('articles.toggle');


        // CMS
        Route::resource('page-contents', PageContentController::class);

        Route::post('page-contents/{pageContent}/toggle-status', [PageContentController::class, 'toggleStatus'])
            ->name('page-contents.toggle-status');

        Route::get('page-contents/section/{section}/edit', [PageContentController::class, 'editSection'])
            ->name('page-contents.edit-section');

        Route::put('page-contents/section/{section}', [PageContentController::class, 'updateSection'])
            ->name('page-contents.update-section');


        // CKEditor
        Route::post('editor/upload', [EditorUploadController::class, 'store'])
            ->name('editor.upload');
        // Newsletter (Admin)
Route::get('newsletters', [NewsletterController::class, 'index'])
    ->name('newsletters.index');

Route::delete('newsletters/{newsletter}', [NewsletterController::class, 'destroy'])
    ->name('newsletters.destroy');

Route::get('newsletters/export', [NewsletterController::class, 'export'])
    ->name('newsletters.export');


    });


/*
|--------------------------------------------------------------------------
| PROFIL
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');

});

require __DIR__.'/auth.php';
