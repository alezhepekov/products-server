<?php
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
#[ORM\Table(name: 'product_attributes')]
class ProductAttributes
{
    #[ORM\Column(type: 'string')]
    private ?string $external_code = null;

    #[ORM\Column(type: 'string')]
    private ?string $key = null;

    #[ORM\Column(type: 'string')]
    private ?float $value = null;

    public function __construct(string $external_code, string $key, string $value)
    {
      $this->external_code = $external_code;
      $this->key = $key;
      $this->value = $value;
    }

    public function getExternalCode(): string { return $this->external_code; }

    public function getKey(): string { return $this->key; }

    public function getValue(): string { return $this->value; }
}
