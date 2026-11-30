<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Service;
use App\Models\Projet;

class SitemapController extends Controller
{
    public function index()
{
    return response()
        ->view('sitemap', [
            'services' => Service::where('actif', true)->get(),
            'projets'  => Projet::where('actif', true)->get(),
            'articles' => Article::where('actif', true)->get(),
        ])
        ->header('Content-Type', 'application/xml');
}

}
