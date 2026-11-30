<?xml version="1.0" encoding="UTF-8"?>
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">

    {{-- HOME --}}
    <url>
        <loc>{{ url('/') }}</loc>
        <priority>1.0</priority>
    </url>

    {{-- SERVICES --}}
    <url>
        <loc>{{ route('services') }}</loc>
        <priority>0.9</priority>
    </url>

    @foreach($services as $service)
        <url>
            <loc>{{ route('services.show', $service->slug) }}</loc>
            <lastmod>{{ $service->updated_at->toDateString() }}</lastmod>
            <priority>0.8</priority>
        </url>
    @endforeach

    {{-- PROJETS --}}
    <url>
        <loc>{{ route('realisations') }}</loc>
        <priority>0.9</priority>
    </url>

    @foreach($projets as $projet)
        <url>
            <loc>{{ route('projets.show', $projet->slug) }}</loc>
            <lastmod>{{ $projet->updated_at->toDateString() }}</lastmod>
            <priority>0.8</priority>
        </url>
    @endforeach

    {{-- ARTICLES --}}
    <url>
        <loc>{{ route('articles') }}</loc>
        <priority>0.9</priority>
    </url>

    @foreach($articles as $article)
        <url>
            <loc>{{ route('articles.show', $article->slug) }}</loc>
            <lastmod>{{ $article->updated_at->toDateString() }}</lastmod>
            <priority>0.7</priority>
        </url>
    @endforeach

</urlset>
