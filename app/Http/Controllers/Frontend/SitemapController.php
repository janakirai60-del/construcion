<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\BlogPost;
use App\Models\Project;
use App\Models\Service;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Cache;

class SitemapController extends Controller
{
    public function __invoke(): Response
    {
        $xml = Cache::remember('sitemap_xml', 3600, fn () => $this->build());

        return response($xml, 200, [
            'Content-Type' => 'application/xml',
            'Cache-Control' => 'public, max-age=3600',
        ]);
    }

    public function robots(): Response
    {
        $body = "User-agent: *\n"
            .'Disallow: /admin/'."\n"
            .'Allow: /'."\n"
            .'Sitemap: '.url('/sitemap.xml')."\n";

        return response($body, 200, [
            'Content-Type' => 'text/plain',
            'Cache-Control' => 'public, max-age=3600',
        ]);
    }

    private function build(): string
    {
        $urls = [];

        $static = [
            ['/', '1.0', 'weekly'],
            ['/about', '0.8', 'monthly'],
            ['/services', '0.9', 'weekly'],
            ['/projects', '0.9', 'weekly'],
            ['/gallery', '0.7', 'weekly'],
            ['/team', '0.7', 'monthly'],
            ['/blog', '0.8', 'weekly'],
            ['/contact', '0.6', 'monthly'],
            ['/quote', '0.8', 'monthly'],
        ];

        foreach ($static as [$path, $priority, $changefreq]) {
            $urls[] = [$path, $priority, $changefreq, null];
        }

        foreach (Service::active()->get() as $service) {
            $urls[] = [route('services.show', $service, false), '0.8', 'monthly', $service->updated_at];
        }

        foreach (Project::published()->get() as $project) {
            $urls[] = [route('projects.show', $project, false), '0.8', 'monthly', $project->updated_at];
        }

        foreach (BlogPost::published()->get() as $post) {
            $urls[] = [route('blog.show', $post, false), '0.7', 'monthly', $post->updated_at ?? $post->published_at];
        }

        $items = collect($urls)->map(function ($urlData) {
            [$path, $priority, $changefreq, $lastmod] = $urlData;
            $loc = str_starts_with($path, 'http') ? $path : url($path);
            $lastmodTag = $lastmod ? '<lastmod>'.date('Y-m-d', strtotime((string) $lastmod)).'</lastmod>' : '';

            return '<url><loc>'.htmlspecialchars($loc, ENT_XML1).'</loc>'.$lastmodTag
                .'<changefreq>'.$changefreq.'</changefreq><priority>'.$priority.'</priority></url>';
        })->implode("\n");

        return '<?xml version="1.0" encoding="UTF-8"?>'."\n"
            .'<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">'."\n"
            .$items."\n"
            .'</urlset>';
    }
}
