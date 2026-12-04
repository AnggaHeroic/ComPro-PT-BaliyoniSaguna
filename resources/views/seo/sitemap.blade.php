{!! '<'.'?xml version="1.0" encoding="UTF-8"?'.'>' !!}
{{-- Variabel: $services (kategori terbit beserta aktivitas terbitnya). Daftar halaman publik untuk mesin pencari. --}}
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
@foreach (['home', 'about', 'services', 'gallery', 'contact'] as $name)
    <url><loc>{{ route($name) }}</loc></url>
@endforeach
@foreach ($services as $service)
@foreach ($service['activities'] as $activity)
    <url><loc>{{ route('services.show', [$service['slug'], $activity['slug']]) }}</loc></url>
@endforeach
@endforeach
</urlset>
