<?php
header('Content-Type: application/json; charset=UTF-8');
require_once 'modelo/personaRepositorio.php';
 
if (!isset($_GET['id'])) {
    http_response_code(400);
    echo json_encode(["error" => "Falta el parámetro id"], JSON_UNESCAPED_UNICODE);
    exit;
}
 
$id = $_GET['id'];
$persona = PersonaRepositorio::obtenerPorId($id);
 
if ($persona === null) {
    http_response_code(404);
    echo json_encode(["error" => "Persona no encontrada", "id" => (int)$id], JSON_UNESCAPED_UNICODE);
    exit;
}
 
echo json_encode($persona, JSON_UNESCAPED_UNICODE);
 