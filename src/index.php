<?php
use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;
use Slim\Factory\AppFactory;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

require './db-manager.php';

require __DIR__ . '/../vendor/autoload.php';

$app = AppFactory::create();

$app->get('/api/products', function (Request $request, Response $response, $args) {
  $params = $request->getQueryParams();
  $pageIndex = $params['pageIndex'] ?? '1';
  $pageSize = $params['pageSize'] ?? '10';
  $dbDataManager = new DBManager();
  $products = $dbDataManager->getProductList($pageIndex, $pageSize);
  return $response->withJson($products, 200);
});

$app->post('/api/upload-excel', function (Request $request, Response $response) {
  $uploadedFiles = $request->getUploadedFiles();
  $uploadedFile = $uploadedFiles['excel_file'];

  if ($uploadedFile->getError() === UPLOAD_ERR_OK) {
    $filename = $uploadedFile->getStream()->getMetadata('uri');
    $spreadsheet = IOFactory::load($filename);
    $sheet = $spreadsheet->getActiveSheet();
    $rowCount = $sheet->getHighestRow();
    $dbDataManager = new DBManager();

    for ($i = 2; $i < $rowCount; $i++) {
      $dbDataManager->addProduct(
        $sheet->getCell("E$i")->getValue(),
        $sheet->getCell("F$i")->getValue(),
        $sheet->getCell("K$i")->getValue(),
        $sheet->getCell("I$i")->getValue(),
        ($sheet->getCell("I$i")->getValue() - $sheet->getCell("L$i")->getValue()) / $sheet->getCell("I$i")->getValue() * 100,
      );
      $dbDataManager->addProductAttributes(
        $sheet->getCell("F$i")->getValue(),
        $sheet->getCell("AF1")->getValue(),
        $sheet->getCell("AF$i")->getValue()
      );
      $dbDataManager->addProductImages(
        $sheet->getCell("F$i")->getValue(),
        $sheet->getCell("AK1")->getValue(),
        $sheet->getCell("AK$i")->getValue()
      );
    }

    return $response->withStatus(201);
  }

  return $response->withStatus(400);
});

$app->run();
