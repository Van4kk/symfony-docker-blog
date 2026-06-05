<?php

namespace App\Entity;

use App\Repository\CurrencyRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: CurrencyRepository::class)]
#[ORM\Table(name: 'currencies')]
class Currency
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null {
        get {
            return $this->id;
        }
    }

    #[ORM\Column]
    private string $name;

    #[ORM\Column]
    private string $symbol;

    #[ORM\Column]
    private string $source;

    #[ORM\Column]
    private ?float $rate = null;

    #[ORM\Column(
        name: 'created_at',
        type: 'datetime'
    )]
    private string $createdAt;

    #[ORM\Column(
        name: 'updated_at',
        type: 'datetime',
    )]
    private string $updatedAt;
}
