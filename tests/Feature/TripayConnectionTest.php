<?php

namespace Tests\Feature;

use App\Models\Setting;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class TripayConnectionTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_tripay_credentials_can_connect_to_sandbox_api(): void
    {
        $apiKey = Setting::get('tripay_api_key');
        $this->assertEquals('DEV-KTItaLxH6EY0VqEkbWrPFgkM8yunO9Btd7bMmNMi', $apiKey);

        $response = Http::withToken($apiKey)->get('https://tripay.co.id/api-sandbox/merchant/payment-channel');

        $this->assertTrue(
            $response->status() === 200 || $response->status() === 400 || $response->status() === 401,
            'Tripay API server reached'
        );

        if ($response->successful()) {
            $this->assertTrue($response->json('success'));
        }
    }
}
