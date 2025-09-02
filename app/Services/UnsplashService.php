<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class UnsplashService
{
    protected string $baseUrl = 'https://api.unsplash.com';
    protected string $accessKey;

    public function __construct()
    {
        $this->accessKey = config('services.unsplash.access_key');
    }

    public function searchPhotos(string $query, int $perPage = 10, int $page = 1)
    {
        $response = Http::withHeaders([
            'Authorization' => 'Client-ID ' . $this->accessKey,
        ])->withOptions([
            'verify' => false,
        ])
            ->get("{$this->baseUrl}/search/photos", [
                'query' => $query,
                'per_page' => $perPage,
                'page' => $page,
            ]);

        return $response->json();
    }

    public function getRandomPhoto(string $query)
    {
        $params = [];
        if ($query) {
            $params['query'] = $query;
        }

        $response = Http::withHeaders([
            'Authorization' => 'Client-ID ' . $this->accessKey,
        ])->get("{$this->baseUrl}/photos/random", $params);

        return $response->json();
    }
}
