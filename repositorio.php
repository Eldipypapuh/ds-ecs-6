<?php
 
require_once __DIR__ . '/persona.php';
 
class PersonaRepositorio {
 
    public static function obtenerTodas() {
        $p1 = new Persona();
        $p1->id = 1;
        $p1->nombre = "Juan";
        $p1->apellido = "Pérez";
        $p1->edad = 25;
 
        $p2 = new Persona();
        $p2->id = 2;
        $p2->nombre = "Ana";
        $p2->apellido = "Gómez";
        $p2->edad = 31;
 
        $p3 = new Persona();
        $p3->id = 3;
        $p3->nombre = "Pedro";
        $p3->apellido = "López";
        $p3->edad = 19;
 
        return [$p1, $p2, $p3];
    }
 
    public static function obtenerPorId($id) {
        foreach (self::obtenerTodas() as $persona) {
            if ((int)$persona->id === (int)$id) {
                return $persona;
            }
        }
        return null;
    }
}