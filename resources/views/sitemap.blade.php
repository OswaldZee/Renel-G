<?xml version="1.0" encoding="UTF-8"?>
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
    <url><loc>{{ route('home') }}</loc><changefreq>weekly</changefreq><priority>1.0</priority></url>
    @foreach(['about','team','focus-areas.index','work.index','work.health','work.education','work.gender','work.environment','annual-reports','news.index','newsletters','events','gallery','donations.page','projects.index','impact','involved','contact','donate'] as $routeName)
        <url><loc>{{ route($routeName) }}</loc><changefreq>monthly</changefreq><priority>0.7</priority></url>
    @endforeach
    @foreach($pages as $page)<url><loc>{{ route('pages.show',$page) }}</loc><lastmod>{{ $page->updated_at->toAtomString() }}</lastmod><changefreq>monthly</changefreq><priority>0.5</priority></url>@endforeach
    @foreach($focusAreas as $area)<url><loc>{{ route('focus-areas.show',$area) }}</loc><lastmod>{{ $area->updated_at->toAtomString() }}</lastmod><changefreq>monthly</changefreq><priority>0.6</priority></url>@endforeach
    @foreach($projects as $project)<url><loc>{{ route('projects.show',$project) }}</loc><lastmod>{{ $project->updated_at->toAtomString() }}</lastmod><changefreq>monthly</changefreq><priority>0.7</priority></url>@endforeach
    @foreach($stories as $story)<url><loc>{{ route('news.show',$story) }}</loc><lastmod>{{ $story->updated_at->toAtomString() }}</lastmod><changefreq>yearly</changefreq><priority>0.5</priority></url>@endforeach
</urlset>
