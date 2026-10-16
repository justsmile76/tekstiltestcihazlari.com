<?php echo '<?xml version="1.0" encoding="UTF-8"?>'; ?>
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
@foreach ([route('home'), route('products.index'), route('about'), route('quote.create'), route('contact')] as $url)
    <url><loc>{{ $url }}</loc></url>
@endforeach
@foreach ($categories as $category)
    <url><loc>{{ route('products.category', $category->slug) }}</loc><lastmod>{{ $category->updated_at->toDateString() }}</lastmod></url>
@endforeach
@foreach ($products as $product)
    <url><loc>{{ route('products.show', $product->slug) }}</loc><lastmod>{{ $product->updated_at->toDateString() }}</lastmod></url>
@endforeach
</urlset>
