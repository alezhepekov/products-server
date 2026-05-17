<?php
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
#[ORM\Table(name: 'product_images')]
class ProductImages
{
    #[ORM\Column(type: 'string')]
    private ?string $external_code = null;

    #[ORM\Column(type: 'string')]
    private ?string $url = null;

    #[ORM\Column(type: 'string')]
    private ?float $path = null;

    public function __construct(string $external_code, string $url, string $path)
    {
      $this->external_code = $external_code;
      $this->url = $url;
      $this->path = $path;
    }

    public function getExternalCode(): string { return $this->external_code; }

    public function getUrl(): string { return $this->url; }

    public function getPath(): string { return $this->path; }
}
