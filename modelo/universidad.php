<?php
 
require_once __DIR__ . '/rector.php';
require_once __DIR__ . '/facultad.php';
 
class Universidad {
    public $id;
    public $nombre;
    public $rector;        
    public $facultades = []; 
}
 