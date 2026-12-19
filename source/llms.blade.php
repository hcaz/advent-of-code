---
permalink: llms.txt
---
{{-- Format: https://llmstxt.org/. Plain text output, so echoes are unescaped. --}}
# {!! $page->site_name !!}

> {!! $page->description !!}

Each solved day has a page with its answers and, where recorded, the working values behind them. Puzzle text and puzzle inputs are deliberately not published here; every day links to the original puzzle on adventofcode.com instead. Events have 25 days up to 2024 and 12 days from 2025.

## Overview

- [All years and started days]({!! $page->baseUrl !!}/index.md): markdown version of the home page, listing every started day with its stars

## Years

@foreach ($years->sortByDesc('year') as $year)
@php
    $cells = aoc_problems_for_year($problems, (int) $year->year);
    $stars = collect($cells)->filter()->sum(fn ($p) => aoc_stars($p));
@endphp
- [{!! $year->year !!}]({!! $year->getUrl() !!}): {!! $stars !!} of {!! 2 * count($cells) !!} stars
@endforeach

## Source

- [Source code](https://github.com/hcaz/advent-of-code): the PHP solutions and this site's generator
- [Advent of Code](https://adventofcode.com/): the original puzzles
