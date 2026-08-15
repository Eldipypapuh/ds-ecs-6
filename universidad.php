<?php
header('Content-Type: application/json; charset=UTF-8');
require_once 'modelo/universidadRepositorio.php';
 
if (!isset($_GET['id'])) {
    http_response_code(400);
    echo json_encode(["error" => "Falta el parámetro id"], JSON_UNESCAPED_UNICODE);
    exit;
}
 
$id = $_GET['id'];
$universidad = UniversidadRepositorio::obtenerPorId($id);
 
if ($universidad === null) {
    http_response_code(404);
    echo json_encode(["error" => "Universidad no encontrada", "id" => (int)$id], JSON_UNESCAPED_UNICODE);
    exit;
}
 
echo json_encode($universidad, JSON_UNESCAPED_UNICODE);