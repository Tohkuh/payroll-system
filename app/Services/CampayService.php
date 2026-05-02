<?php
namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;

class CampayService {
    private string $baseUrl;
    private string $username;
    private string $password;

    public function __construct() {
        $this->baseUrl = config('services.campay.base_url');
        $this->username = config('services.campay.username');
        $this->password = config('services.campay.password');
    }

    public function getToken(): string {
        return Cache::remember('campay_token', 55 * 60, function () {
            $response = Http::post("{$this->baseUrl}/token/", [
                'username' => $this->username,
                'password' => $this->password,
            ]);
            return $response->json('token');
        });
    }

    public function collectPayment(string $number, float $amount, string $description, string $externalRef): array {
        $token = $this->getToken();
        $response = Http::withToken($token)->post("{$this->baseUrl}/collect/", [
            'amount'       => (string) $amount,
            'from'         => $number,
            'description'  => $description,
            'external_reference' => $externalRef,
            'currency'     => 'XAF',
        ]);
        return $response->json();
    }

    public function disbursePayout(string $number, float $amount, string $description, string $externalRef): array {
        $token = $this->getToken();
        $response = Http::withToken($token)->post("{$this->baseUrl}/transfer/", [
            'amount'       => (string) $amount,
            'to'           => $number,
            'description'  => $description,
            'external_reference' => $externalRef,
            'currency'     => 'XAF',
        ]);
        return $response->json();
    }

    public function checkStatus(string $reference): array {
        $token = $this->getToken();
        $response = Http::withToken($token)->get("{$this->baseUrl}/transaction/{$reference}/");
        return $response->json();
    }
}
