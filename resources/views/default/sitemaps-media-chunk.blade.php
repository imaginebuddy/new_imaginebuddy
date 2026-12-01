{!! '<'.'?xml version="1.0" encoding="UTF-8"?>' !!}
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9"
        xmlns:image="http://www.google.com/schemas/sitemap-image/1.1">
@foreach ($items as $item)
  <url>
    <loc>{{ $item['loc'] }}</loc>
@if (!empty($item['image_loc']))
    <image:image>
      <image:loc>{{ $item['image_loc'] }}</image:loc>
    </image:image>
@endif
@if (!empty($item['lastmod']))
    <lastmod>{{ $item['lastmod'] }}</lastmod>
@endif
  </url>
@endforeach
</urlset>
