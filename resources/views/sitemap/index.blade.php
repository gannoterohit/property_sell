{!! '<' . '?xml version="1.0" encoding="UTF-8"?' . '>' !!}
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9"
        xmlns:image="http://www.google.com/schemas/sitemap-image/1.1">
@foreach($urls as $u)
  <url>
    <loc>{{ $u['loc'] }}</loc>
    <lastmod>{{ $u['lastmod'] }}</lastmod>
    <changefreq>{{ $u['changefreq'] }}</changefreq>
    <priority>{{ $u['priority'] }}</priority>
@if(!empty($u['image']))
    <image:image>
      <image:loc>{{ $u['image'] }}</image:loc>
@if(!empty($u['title']))
      <image:title>{{ $u['title'] }}</image:title>
@endif
    </image:image>
@endif
  </url>
@endforeach
</urlset>
