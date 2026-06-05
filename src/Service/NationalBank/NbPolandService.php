<?php

namespace App\Service\NationalBank;

use Symfony\Contracts\HttpClient\HttpClientInterface;

class NbPolandService implements NationalBankInterface
{
    public function __construct(
        private HttpClientInterface $http,
        private string $ratesUrl,
    ) {}

    public function fetchRates(): array
    {
        $response = $this->http->request('GET', $this->ratesUrl);
        $data = $response->toArray();

        $rates = [];
        foreach ($data[0]['rates'] as $rate) {
            $rates[$rate['code']] = $rate['mid'];
        }

        return $rates;
    }
}
