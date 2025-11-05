<?php

namespace App\Services\Ejercicio4;

use App\Interfaces\Ejercicio4\FormatoSalidaStrategy;

// tercera estrategia concreta: formato de archivo de texto
class SalidaTxt implements FormatoSalidaStrategy {

    public function mostrar(string $mensaje): string {
        // simula un formato simple de archivo de texto
        $fecha = date('y-m-d');
        return "salida en txt: [" . $fecha . "] " . $mensaje;
    }
}