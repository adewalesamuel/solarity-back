<?php

namespace App\Brevo;

use GuzzleHttp\Client;

class Brevo
{
    const HOST_URL = "https://api.brevo.com/v3";
    public static array $listNameIdMap = [
        'newsletter' => BrevoList::NEWSLETTER,
        'ebook-autoconsomation-solaire' => BrevoList::EBOOK_AUTOCONSOMATION_SOLAIRE,
        'contact' => BrevoList::CONTACT,
        'simulateur' => BrevoList::SIMULATEUR,
        'client' => BrevoList::CLIENT,
    ];

    private array $headers;

    private Client $client;
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        $this->headers = [
            'content-type' => 'application/json',
            'accept' => 'application/json',
            'api-key' => config('app.brevo_key')
        ];;
        $this->client = new Client();
    }

    public function createContact(
        string $email,
        array $attributes = [],
        string $type = 'client'): bool {

        $reponse = $this->client->post(self::HOST_URL .  '/contacts', [
            'headers' => $this->headers,
            'body' => json_encode([
                'email' => $email,
                'listIds' => [self::$listNameIdMap[$type]],
                'attributes' => $attributes
            ])
        ]);

        if ($reponse->getStatusCode() >= 399)
            throw new \Exception($reponse->getReasonPhrase());

        return true;
    }

    public function getContacts(): mixed {
        $reponse = $this->client->get(self::HOST_URL .  '/contacts', [
            'headers' => $this->headers
        ]);

        if ($reponse->getStatusCode() >= 399)
            throw new \Exception($reponse->getReasonPhrase());

        return $reponse->getBody();
    }
}
