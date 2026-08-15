<?php
header('Content-Type: application/json; charset=UTF-8');
require_once 'modelo/personaRepositorio.php';
 
$personas = PersonaRepositorio::obtenerTodas();
 
echo json_encode($personas, JSON_UNESCAPED_UNICODE);