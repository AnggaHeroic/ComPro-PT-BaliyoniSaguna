<?php

namespace Tests\Feature;

use App\Models\ServiceCategory;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SeoTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_pages_declare_language_canonical_and_share_tags(): void
    {
        foreach (['home', 'about', 'services', 'gallery', 'contact'] as $name) {
            $url = $name === 'home' ? url('/') : route($name);

            $this->get(route($name))
                ->assertOk()
                ->assertSee('<html lang="id">', false)
                ->assertSee('<link rel="canonical" href="'.$url.'">', false)
                ->assertSee('<meta property="og:url" content="'.$url.'">', false)
                ->assertSee('<meta property="og:image" content="http', false);
        }
    }

    public function test_canonical_url_ignores_query_string(): void
    {
        $this->get(route('contact', ['perihal' => 'Penawaran']))
            ->assertSee('<link rel="canonical" href="'.route('contact').'">', false);
    }

    public function test_sitemap_lists_public_pages_and_only_published_activities(): void
    {
        $category = ServiceCategory::create(['name' => 'Kategori Uji', 'slug' => 'kategori-uji', 'icon' => 'tools', 'sort_order' => 1, 'is_published' => true]);
        $hidden = ServiceCategory::create(['name' => 'Kategori Draft', 'slug' => 'kategori-draft', 'icon' => 'tools', 'sort_order' => 2, 'is_published' => false]);

        $response = $this->get('/sitemap.xml')
            ->assertOk()
            ->assertHeader('Content-Type', 'application/xml; charset=UTF-8')
            ->assertSee('<loc>'.route('about').'</loc>', false)
            ->assertDontSee($hidden->slug)
            ->assertDontSee('/admin')
            ->assertDontSee('/login');

        $this->assertStringStartsWith('<?xml', $response->getContent());
        $this->assertNotFalse(simplexml_load_string($response->getContent()));
    }

    public function test_robots_blocks_admin_area_and_points_to_sitemap(): void
    {
        $this->get('/robots.txt')
            ->assertOk()
            ->assertSee("Disallow: /admin\nDisallow: /login\n", false)
            ->assertSee('Sitemap: '.route('sitemap'), false);
    }

    public function test_home_page_has_valid_organization_schema(): void
    {
        $html = $this->get(route('home'))->assertOk()->getContent();

        $this->assertSame(1, preg_match('#<script type="application/ld\+json">(.*?)</script>#s', $html, $match));
        $schema = json_decode($match[1], true, flags: JSON_THROW_ON_ERROR);

        $this->assertSame('Organization', $schema['@type']);
        $this->assertSame(url('/'), $schema['url']);
        $this->assertNotEmpty($schema['name']);
        $this->assertStringStartsWith('http', $schema['logo']);
    }
}
