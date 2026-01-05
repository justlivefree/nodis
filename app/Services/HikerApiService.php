<?php

namespace App\Services;

use App\Exceptions\ExternalServiceException;
use GuzzleHttp\Client as GuzzleClient;
use GuzzleHttp\Exception\GuzzleException;

class HikerApiService
{
    private GuzzleClient $client;

    public function __construct()
    {
        $this->client = new GuzzleClient([
            'base_uri' => 'https://api.hikerapi.com',
            'headers' => [
                'X-Access-Key' => config('app.hiker_api_token'),
                'Content-Type' => 'application/json',
                'Accept' => 'application/json'
            ],
            'http_errors' => false
        ]);
    }

    /**
     * @throws GuzzleException
     */
    public function getUserByUsername(string $username): array|null
    {
        $response = $this->client->get('/v1/user/by/username', [
            'query' => ['username' => $username]
        ]);
        $statusCode = $response->getStatusCode();
        if ($statusCode == 200) {
            return json_decode($response->getBody()->getContents(), true);
        }
        throw new ExternalServiceException("HikerAPI [status=$statusCode]");
    }

    /**
     * @throws GuzzleException
     */
    public function getUserById(int $userId): array|null
    {
        $response = $this->client->get('/v1/user/by/id', [
            'query' => ['id' => $userId]
        ]);
        $statusCode = $response->getStatusCode();
        if ($statusCode == 200) {
            return json_decode($response->getBody()->getContents(), true);
        }
        throw new ExternalServiceException("HikerAPI [status=$statusCode]");
    }

    /**
     * @throws GuzzleException
     */
    public function getUserMediaList(int $userId, ?string $query = null): array|null
    {
        $response = $this->client->get('/v1/user/medias/chunk', [
            'query' => [
                    'user_id' => $userId
                ] + (is_null($query) ? [] : ['end_cursor' => $query])
        ]);
        $statusCode = $response->getStatusCode();
        if ($statusCode == 200) {
            return json_decode($response->getBody()->getContents(), true);
        }
        throw new ExternalServiceException("HikerAPI [status=$statusCode]");
    }
}
