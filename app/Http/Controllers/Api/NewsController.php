<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;


class NewsController extends Controller
{
  public function getLatestNews(Request $request)
{
    $category = $request->get('category', 'logistics');
    $limit = $request->get('limit', 5);

    $cacheKey = "news_{$category}_{$limit}";

    $news = Cache::remember($cacheKey, 3600, function () use ($category, $limit) {
        $response = Http::get('https://gnews.io/api/v4/search', [
            'q' => $category . ' OR supply chain OR shipping',
            'lang' => 'en',
            'max' => $limit,
            'apikey' => env('GNEWS_API_KEY'),
        ]);

        if (!$response->successful()) {
            return [];
        }

        $articles = $response->json()['articles'] ?? [];

        return collect($articles)->map(function ($a) {
            return [
                'title' => $a['title'] ?? 'No Title',
                'description' => $a['description'] ?? '',
                'source' => $a['source']['name'] ?? 'Unknown',
                'url' => $a['url'] ?? '#',
                'published_at' => $a['publishedAt'] ?? now(),
                'image_url' => $a['image'] ?? null,
            ];
        })->toArray();
    });

    return response()->json([
        'status' => 'success',
        'data' => $news,
        'timestamp' => now()->toIso8601String(),
    ]);
}
}
