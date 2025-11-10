<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE');
header('Access-Control-Allow-Headers: Content-Type');

include 'db.php';

$method = $_SERVER['REQUEST_METHOD'];

switch ($method) {
  case 'GET':
    include 'read.php';
    break;
  case 'POST':
    include 'create.php';
    break;
  case 'PUT':
    include 'update.php';
    break;
  case 'DELETE':
    include 'delete.php';
    break;
  default:
    echo json_encode(['message' => 'Metode tidak diizinkan']);
    break;
}
?>
