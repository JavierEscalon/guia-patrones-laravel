<?php

namespace App\Services\Ejercicio2;

use App\Interfaces\Ejercicio2\ArchivoWordAntiguo;

// esta es nuestra clase concreta que representa un archivo de w7
// implementa la interfaz antigua
class Word7 implements ArchivoWordAntiguo {

    private $contenido;

    public function __construct() {
        // simulamos que el archivo tiene contenido
        $this->contenido = "este es un documento escrito en word 7";
    }
    
    public function leerContenidoVersion7() {
        // devuelve el contenido usando el metodo antiguo
        return $this->contenido;
    }
}