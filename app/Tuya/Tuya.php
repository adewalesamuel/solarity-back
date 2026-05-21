<?php

namespace App\Tuya;

use Carbon\Carbon;
use GuzzleHttp\Client;
use Illuminate\Support\Facades\Log;

class Tuya
{
    private cONST GRANT_TYPE = 1;
    private const HOST_URL = "https://openapi.tuyaeu.com";

    public string $client_id;
    public string $secret;
    public string $time;

    public string $access_token = '';
    public int $token_expired_time = -1;
    public string $refresh_token = '';
    public string $method = 'GET';
    public string $endpoint = '.';
    public mixed $body = '';

    private Client $client;

    public array $headers = [];

    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        $this->client = new Client();
        $this->client_id = config('services.tuya.client_id');
        $this->secret = config('services.tuya.secret');
        $this->time = Carbon::now()->getTimestampMs();

        $this->headers = [
            'client_id' => config('services.tuya.client_id'),
            'secret' => config('services.tuya.secret'),
            'grant_type' => 1,
            't' => $this->time,
            'sign_method' => 'HMAC-SHA256',
        ];
    }

    public function getDeviceList() {
        $path = "/v2.0/cloud/thing/device?page_size=20";

        $this->getAccessToken();
        $this->headers['sign'] = $this->getSignature($path);

        return $this->request("GET", $path);
    }

    public function getAccessToken($path="/v1.0/token?grant_type=" . self::GRANT_TYPE): string {
        $path = "/v1.0/token?grant_type=" . self::GRANT_TYPE;
        $signature = $this->getSignature($path);
        $this->headers['sign'] = $signature;

        try {
            $response = $this->request("GET", $path);

            $this->headers['access_token'] = $response->access_token;
            $this->access_token = $response->access_token;

            return $this->access_token;
        } catch (\Throwable $th) {
            throw $th;
        }
    }

    private function request(string $method = "GET", string $path) {
        $this->method = $method;

        $response = $this->client->request(
            'GET',
            self::HOST_URL . $path,
            ['headers' => $this->headers]
        );

        if ($response->getStatusCode() > 301)
            throw new \Exception($response->getReasonPhrase());

        $body = json_decode($response->getBody());

        if ($body->success == false) {
            throw new \Exception($body->msg);
            Log::error($body);
        };

        return $body->result;
    }

    public function getSignToString(string $path): string {
        $returnValue = $this->method . "\n";
        $returnValue .= hash('sha256', $this->body) . "\n";
        $returnValue .= "\n" . $path;

        return $returnValue;
    }

    public function getSignature($path, $nonce = ''): string {
        return strtoupper(
            hash_hmac(
                'sha256',
                $this->client_id . $this->access_token . $this->time . $nonce . $this->getSignToString($path),
                $this->secret
            )
        );
    }
}
