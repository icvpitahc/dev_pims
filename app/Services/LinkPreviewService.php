<?php

namespace App\Services;

use GuzzleHttp\Client;
use Illuminate\Support\Facades\Log;

class LinkPreviewService
{
    protected $client;

    public function __construct()
    {
        $this->client = new Client([
            'timeout' => 5,
            'verify' => false, // Disable SSL verification for development if needed, generally keep true in prod
        ]);
    }

    public function getPreview($url)
    {
        try {
            $response = $this->client->get($url);
            $html = (string) $response->getBody();

            $meta = [
                'url' => $url,
                'title' => null,
                'description' => null,
                'image' => null,
            ];

            // Suppress warnings for malformed HTML
            libxml_use_internal_errors(true);
            $doc = new \DOMDocument();
            $doc->loadHTML($html);
            libxml_clear_errors();

            $xpath = new \DOMXPath($doc);

            // Helper to get meta content
            $getMetaContent = function ($property) use ($xpath) {
                $nodes = $xpath->query("//meta[@property='{$property}']/@content");
                if ($nodes->length > 0) {
                    return $nodes->item(0)->nodeValue;
                }
                // Fallback to name attribute
                $nodes = $xpath->query("//meta[@name='{$property}']/@content");
                if ($nodes->length > 0) {
                    return $nodes->item(0)->nodeValue;
                }
                return null;
            };

            // Title
            $meta['title'] = $getMetaContent('og:title');
            if (!$meta['title']) {
                $nodes = $doc->getElementsByTagName('title');
                if ($nodes->length > 0) {
                    $meta['title'] = $nodes->item(0)->nodeValue;
                }
            }

            // Description
            $meta['description'] = $getMetaContent('og:description');
            if (!$meta['description']) {
                $meta['description'] = $getMetaContent('description');
            }

            // Image
            $meta['image'] = $getMetaContent('og:image');

            return $meta;

        } catch (\Exception $e) {
            Log::error("LinkPreviewService Error: " . $e->getMessage());
            return null;
        }
    }
}