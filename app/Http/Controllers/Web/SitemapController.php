<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Services\CompanyService;
use Illuminate\Http\Response;

class SitemapController extends Controller
{
    public function __construct(private CompanyService $companyService) {}

    public function index(): Response
    {
        return response()
            ->view('seo.sitemap', ['services' => $this->companyService->services()])
            ->header('Content-Type', 'application/xml; charset=UTF-8');
    }

    // Dibuat lewat route (bukan file statis) agar alamat sitemap mengikuti domain server.
    public function robots(): Response
    {
        return response("User-agent: *\nDisallow: /admin\nDisallow: /login\n\nSitemap: ".route('sitemap')."\n")
            ->header('Content-Type', 'text/plain; charset=UTF-8');
    }
}
