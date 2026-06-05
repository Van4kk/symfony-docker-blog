<?php

namespace App\Service\NationalBank;

use Symfony\Contracts\HttpClient\HttpClientInterface;

class NbRomaniaService implements NationalBankInterface
{
    public function __construct(
        private HttpClientInterface $http,
        private string $ratesUrl,
    ) {}

    public function fetchRates(): array
    {
        $response = $this->http->request('GET', $this->ratesUrl);
        $xml = simplexml_load_string($response->getContent());

        $rates = [];
        foreach ($xml->Body->Cube->Rate as $rate) {
            $rates[(string) $rate['currency']] = (float) $rate;
        }

        return $rates;
    }
}
