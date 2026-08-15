<?php
 
require_once __DIR__ . '/universidad.php';
 
class UniversidadRepositorio {
 
    public static function obtenerTodas() {
 
        
        $rector1 = new Rector();
        $rector1->nombre = "Roberto";
        $rector1->apellido = "Sánchez";
 
        $carrera1 = new Carrera();
        $carrera1->id = 1;
        $carrera1->nombre = "Sistemas";
        $carrera1->duracion = 5;
 
        $carrera2 = new Carrera();
        $carrera2->id = 2;
        $carrera2->nombre = "Electrónica";
        $carrera2->duracion = 5;
 
        $facultad1 = new Facultad();
        $facultad1->id = 1;
        $facultad1->nombre = "Ingeniería";
        $facultad1->carreras = [$carrera1, $carrera2];
 
        $carrera3 = new Carrera();
        $carrera3->id = 3;
        $carrera3->nombre = "Contador";
        $carrera3->duracion = 5;
 
        $facultad2 = new Facultad();
        $facultad2->id = 2;
        $facultad2->nombre = "Ciencias Económicas";
        $facultad2->carreras = [$carrera3];
 
        $universidad1 = new Universidad();
        $universidad1->id = 1;
        $universidad1->nombre = "Universidad Nacional";
        $universidad1->rector = $rector1;
        $universidad1->facultades = [$facultad1, $facultad2];
 
       
        $rector2 = new Rector();
        $rector2->nombre = "Juan";
        $rector2->apellido = "Perez";
 
        $carrera8 = new Carrera();
        $carrera8->id = 8;
        $carrera8->nombre = "QUIMICA";
        $carrera8->duracion = 5;
 
        $carrera9 = new Carrera();
        $carrera9->id = 9;
        $carrera9->nombre = "MECANICA";
        $carrera9->duracion = 4;
 
        $facultad6 = new Facultad();
        $facultad6->id = 6;
        $facultad6->nombre = "UTN-FRRO";
        $facultad6->carreras = [$carrera8, $carrera9];
 
        $carrera3b = new Carrera();
        $carrera3b->id = 3;
        $carrera3b->nombre = "Electronica";
        $carrera3b->duracion = 6;
 
        $facultad7 = new Facultad();
        $facultad7->id = 7;
        $facultad7->nombre = "UTN-FRRA";
        $facultad7->carreras = [$carrera3b];
 
        $universidad2 = new Universidad();
        $universidad2->id = 2;
        $universidad2->nombre = "Universidad Tecnologica Nacional";
        $universidad2->rector = $rector2;
        $universidad2->facultades = [$facultad6, $facultad7];
 
        return [$universidad1, $universidad2];
    }
 
    public static function obtenerPorId($id) {
        foreach (self::obtenerTodas() as $universidad) {
            if ((int)$universidad->id === (int)$id) {
                return $universidad;
            }
        }
        return null;
    }
}