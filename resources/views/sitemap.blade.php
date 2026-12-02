{!! '<?xml version="1.0" encoding="UTF-8"?>' !!}
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9" xmlns:xhtml="http://www.w3.org/1999/xhtml">
@foreach($paths as $path)
@foreach(['de', 'en'] as $language)
    <url>
        <loc>https://xpa.htki.de{{ $path }}?lang={{ $language }}</loc>
        <xhtml:link rel="alternate" hreflang="de" href="https://xpa.htki.de{{ $path }}?lang=de" />
        <xhtml:link rel="alternate" hreflang="en" href="https://xpa.htki.de{{ $path }}?lang=en" />
        <xhtml:link rel="alternate" hreflang="x-default" href="https://xpa.htki.de{{ $path }}?lang=de" />
    </url>
@endforeach
@endforeach
</urlset>
