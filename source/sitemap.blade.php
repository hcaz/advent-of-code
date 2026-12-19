---
permalink: sitemap.xml
---
{{-- Days that were never started have near-empty pages that nothing links to, so they are left out.
    The XML declaration is split up because PHP would otherwise parse it as an opening tag. --}}
{!! '<'.'?xml version="1.0" encoding="UTF-8"?'.'>' !!}
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
    <url><loc>{{ $page->baseUrl }}/</loc></url>
@foreach ($years->sortByDesc('year') as $year)
    <url><loc>{{ $year->getUrl() }}</loc></url>
@endforeach
@foreach ($problems->filter(fn ($p) => aoc_is_attempted($p)) as $problem)
    <url><loc>{{ $problem->getUrl() }}</loc></url>
@endforeach
</urlset>
