<!DOCTYPE html>
<html lang="{{ $page->language ?? 'en' }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        @if ($page->noindex ?? false)
            <meta name="robots" content="noindex">
        @else
            <link rel="canonical" href="{{ $page->getUrl() }}">
        @endif
        <link rel="describedby" type="text/markdown" href="/llms.txt">
        @stack('head')
        <meta name="description" content="{{ $page->description }}">
        <title>@hasSection('title')@yield('title') · {{ $page->site_name }}@else{{ $page->site_name }}@endif</title>
        <link rel="stylesheet" href="/assets/css/main.css">
    </head>
    <body>
        <div class="wrap">
            @yield('body')

            <footer class="site-footer">
                @php
                    // CI builds in UTC, so pin the zone or the time shown is an hour out in summer.
                    $builtAt = (new DateTimeImmutable('@'.$page->built_at))->setTimezone(new DateTimeZone('Europe/London'));
                @endphp
                <p>&copy; {{ $builtAt->format('Y') }} <a href="https://hcaz.uk">Zachary Claret-Scott</a> <span role="img" aria-label="United Kingdom">🇬🇧</span></p>
                <p>This is a static site last updated <time datetime="{{ $builtAt->format(DATE_ATOM) }}">{{ $builtAt->format('l jS \o\f F Y h:i:s A') }}</time></p>
            </footer>
        </div>
    </body>
</html>
