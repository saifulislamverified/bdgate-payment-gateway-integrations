<?php

namespace BDGate\Laravel;

use Illuminate\Support\Facades\Http;

class BDGate
{
    protected string $apiKey;
    protected string $baseUrl = 'https://api.bdgate.net/api/v1';

    public function __construct(string $apiKey)
    {
        $this->apiKey = $apiKey;
    }

    public function createCheckout(array $data): array
    {
        $required = ['amount', 'order_id', 'callback_url'];
        foreach ($required as $field) {
            if (empty($data[$field])) {
                throw new \InvalidArgumentException("Missing required field: $field");
            }
        }

        $response = Http::withHeaders([
            'X-API-Key'    => $this->apiKey,
            'Accept'       => 'application/json',
        ])->post("{$this->baseUrl}/checkout", $data);

        if ($response->failed()) {
            throw new \RuntimeException($response->json('error') ?? 'BDGate API error: ' . $response->status());
        }

        return $response->json();
    }

    public function getCheckout(string $slug): array
    {
        $response = Http::withHeaders([
            'X-API-Key' => $this->apiKey,
            'Accept'    => 'application/json',
        ])->get("{$this->baseUrl}/checkout/{$slug}");

        if ($response->failed()) {
            throw new \RuntimeException($response->json('error') ?? 'BDGate API error: ' . $response->status());
        }

        return $response->json();
    }

    public function verify(): array
    {
        $response = Http::withHeaders([
            'X-API-Key' => $this->apiKey,
            'Accept'    => 'application/json',
        ])->get("{$this->baseUrl}/me");

        if ($response->failed()) {
            throw new \RuntimeException('Invalid API key.');
        }

        return $response->json();
    }
}
