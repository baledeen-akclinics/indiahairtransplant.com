<?php

namespace App\Controllers;

use Config\SitePages;

/**
 * Builds /sitemap.xml from Config\SitePages, so every routed content page is
 * listed without editing an XML file by hand. Blog URLs stay in
 * /blog-sitemap.xml (BlogController::sitemap).
 */
class SitemapController extends BaseController
{
    private const BASE = 'https://indiahairtransplant.com';

    public function index()
    {
        $entries = [
            ['loc' => self::BASE . '/', 'file' => APPPATH . 'Views/index.php'],
        ];

        foreach (SitePages::sitemapSlugs() as $slug) {
            $file = APPPATH . 'Views/pages/' . $slug . '.php';

            // Only list pages whose view exists, so the sitemap never points at a 404
            if (! is_file($file)) {
                continue;
            }

            $entries[] = ['loc' => self::BASE . '/' . $slug, 'file' => $file];
        }

        $xml  = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
        $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";

        foreach ($entries as $entry) {
            $xml .= "  <url>\n";
            $xml .= '    <loc>' . htmlspecialchars($entry['loc'], ENT_XML1) . "</loc>\n";

            if (is_file($entry['file'])) {
                $xml .= '    <lastmod>' . date('Y-m-d', filemtime($entry['file'])) . "</lastmod>\n";
            }

            $xml .= "    <changefreq>weekly</changefreq>\n";
            $xml .= "  </url>\n";
        }

        $xml .= "</urlset>\n";

        return $this->response
            ->setContentType('application/xml', 'UTF-8')
            ->setBody($xml);
    }
}
