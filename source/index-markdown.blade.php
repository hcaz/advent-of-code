---
permalink: index.md
---
{{-- Markdown version of index.blade.php, linked from its head. Echoes are unescaped: this is not HTML. --}}
# {!! $page->site_name !!}

{!! $page->description !!}

★ {!! $problems->sum(fn ($p) => aoc_stars($p)) !!} collected so far.
@foreach ($years->sortByDesc('year') as $year)
@php
    $cells = aoc_problems_for_year($problems, (int) $year->year);
    $started = collect($cells)->filter()->filter(fn ($p) => aoc_is_attempted($p));
    $stars = $started->sum(fn ($p) => aoc_stars($p));
@endphp

## [{!! $year->year !!}]({!! $year->getUrl() !!})

★ {!! $stars !!} / {!! 2 * count($cells) !!}, {!! $started->count() !!} / {!! count($cells) !!} days started
@if ($started->isNotEmpty())

@foreach ($started as $day => $problem)
- [Day {!! $day !!}{!! aoc_title($problem) === 'Day '.$day ? '' : ': '.aoc_title($problem) !!}]({!! $problem->getUrl() !!}): {!! aoc_stars($problem) !!} of 2 stars
@endforeach
@endif
@endforeach
