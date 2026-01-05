<?php

namespace App\Services;

use GuzzleHttp\Client;
use GuzzleHttp\Exception\GuzzleException;
use Illuminate\Support\Facades\Storage;
use Ramsey\Uuid\Uuid;

class FileDownloadService
{
    private Client $client;

    public function __construct()
    {
        $this->client = new Client();
    }

    /**
     * @throws GuzzleException
     */
    public function download(string $url, string $parentPath, string $diskType = 'public'): string|null
    {
        $parseArr = explode('.', parse_url($url, PHP_URL_PATH));
        $fileExt = $parseArr[count($parseArr) - 1];
        $filePath = $parentPath . '/' . Uuid::uuid4() . '.' . $fileExt;
        $response = $this->client->get($url);
        $statusCode = $response->getStatusCode();
        if ($statusCode == 200) {
            Storage::disk($diskType)->put($filePath, $response->getBody());
            return $filePath;
        }
        return null;
    }
}

