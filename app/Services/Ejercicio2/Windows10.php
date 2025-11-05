<?php

namespace App\Services\Ejercicio2;

//! este sistema solo conoce la interfaz moderna
use App\Interfaces\Ejercicio2\ArchivoWordModerno;

// esta clase simula nuestro sistema operativo w10
// solo sabe trabajar con archivos modernos
class Windows10 {

    // este metodo es el enchufe
    // nota que el tipo de dato que espera es ArchivoWordModerno
    public function abrirArchivo(ArchivoWordModerno $archivo) {
        
        // llama al metodo de la interfaz moderna
        $contenido = $archivo->leerContenidoVersion10();
        
        // simula que lo muestra en pantalla
        return "windows 10 muestra: '" . $contenido . "'";
    }
}