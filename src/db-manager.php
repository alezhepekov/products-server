<?php
use Doctrine\DBAL\DriverManager;
use Doctrine\ORM\EntityManager;
use Doctrine\ORM\ORMSetup;

require './config.php';
require './product.php';
require './product-attributes.php';
require './product-images.php';

class DBManager
{
  private $config = null;
  private $connectionParams = null;
  private $connection = null;
  private $entityManager = null;

  public function __construct()
  {
    $this->$config = ORMSetup::createAttributeMetadataConfiguration(
      paths: [__DIR__ . '/src'],
      isDevMode: true,
    );
    $this->$connectionParams = [
      'host'     => $config['host'],
      'driver'   => $config['driver'],
      'user'     => $config['user'],
      'password' => $config['password'],
      'dbname'   => $config['dbname'],
    ];
    $this->$connection = DriverManager::getConnection($this->$connectionParams);
    $this->$entityManager = new EntityManager($this->$connection, $this->$config);
  }

  public function addProduct(string $name, string $external_code, string $description, float $price, float $discount): void {
    $product = new Product($name, $external_code, $description, $price, $discount);
    $this->$entityManager->persist($product);
    $this->$entityManager->flush();
  }

  public function getProductList(int $pageIndex = 1, int $pageSize = 10): array {
    $offset = ($pageIndex - 1) * $pageSize;
    $query = $this->$entityManager->createQuery("SELECT * FROM products OFFSET $offset LIMIT $pageSize");
    return $query->getResult();
  }

  public function addProductAttributes(string $external_code, string $key, string $value): void {
    $productAttributes = new ProductAttributes($external_code, $key, $value);
    $this->$entityManager->persist($productAttributes);
    $this->$entityManager->flush();
  }

   public function addProductImages(string $external_code, string $url, string $path): void {
    $productImages = new ProductImages($external_code, $url, $path);
    $this->$entityManager->persist($productImages);
    $this->$entityManager->flush();
  }
}
