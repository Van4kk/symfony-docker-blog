<?php

namespace App\Service\NationalBank;

use Symfony\Contracts\HttpClient\HttpClientInterface;

class NbHungaryService implements NationalBankInterface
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
        // Hungary returns a WSDL/SOAP endpoint - parse accordingly
        foreach ($xml->xpath('//Day/Rate') as $rate) {
            $rates[(string) $rate['curr']] = (float) $rate;
        }

        return $rates;
    }
}
