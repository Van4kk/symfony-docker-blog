<?php

namespace App\Service\NationalBank;

interface NationalBankInterface
{
    public function fetchRates(): array;
}
