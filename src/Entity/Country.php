<?php

namespace App\Entity;

use App\Repository\CountryRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: CountryRepository::class)]
#[ORM\Table(name: 'countries')]
class Country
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
    private ?string $iso_code2 = null;

    #[ORM\Column]
    private ?string $iso_code3 = null;

    #[ORM\Column]
    private string $name;

    #[ORM\Column]
    private int $status = 0;

    #[ORM\Column]
    private bool $is_eu = false;

    #[ORM\Column]
    private float $default_tax_percentage = 0;

    #[ORM\Column]
    private ?string $phone_code = null;

    #[ORM\Column]
    private ?string $flag = null;

    #[ORM\Column]
    private ?string $created_at = null;

    #[ORM\Column]
    private ?string $updated_at = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function setId(int $id): static
    {
        $this->id = $id;

        return $this;
    }
}
