<?php

namespace App\Services;

/** Alamat halaman publik untuk sitemap.xml. Hanya kategori dan aktivitas yang terbit yang ikut. */
class SitemapService
{
    public function __construct(private CompanyService $companyService) {}

    /** @return list<string> */
    public function urls(): array
    {
        $urls = [route('home'), route('about'), route('services'), route('gallery'), route('contact')];

        foreach ($this->companyService->services() as $service) {
            foreach ($service['activities'] as $activity) {
                $urls[] = route('services.show', [$service['slug'], $activity['slug']]);
            }
        }

        return $urls;
    }
}
