<?php
header('Content-Type: application/json; charset=UTF-8');
require_once 'modelo/universidadRepositorio.php';
 
$universidades = UniversidadRepositorio::obtenerTodas();
 
echo json_encode($universidades, JSON_UNESCAPED_UNICODE);
 