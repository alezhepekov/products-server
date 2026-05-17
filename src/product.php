<?php
use Doctrine\ORM\Mapping as ORM;
use Symfony\Bridge\Doctrine\IdGenerator\UuidGenerator;
use Symfony\Component\Uid\Uuid;

#[ORM\Entity]
#[ORM\Table(name: 'products')]
class Product
{
    #[ORM\Id]
    #[ORM\Column(type: 'uuid', unique: true)]
    #[ORM\GeneratedValue(strategy: 'CUSTOM')]
    #[ORM\CustomIdGenerator(class: UuidGenerator::class)]
    private ?Uuid $id = null;

    #[ORM\Column(type: 'string')]
    private ?string $name = null;

    #[ORM\Column(type: 'string')]
    private ?string $external_code = null;

    #[ORM\Column(type: 'string')]
    private ?string $description = null;

    #[ORM\Column(type: 'float')]
    private ?float $price = null;

    #[ORM\Column(type: 'float')]
    private ?float $discount = null;

    public function __construct(string $name, string $external_code, string $description, float $price, float $discount)
    {
      $this->name = $name;
      $this->external_code = $external_code;
      $this->description = $description;
      $this->price = $price;
      $this->discount = $discount;
    }

    public function getId(): ?Uuid { return $this->id; }

    public function getName(): string { return $this->name; }

    public function getExternalCode(): string { return $this->external_code; }

    public function getDescription(): string { return $this->description; }

    public function getPrice(): string { return $this->price; }

    public function getDiscount(): string { return $this->discount; }
}
