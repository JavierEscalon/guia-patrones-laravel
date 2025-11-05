<?php

namespace App\Services\Ejercicio4;

use App\Interfaces\Ejercicio4\FormatoSalidaStrategy;

// primera estrategia concreta: mostrar en consola
class SalidaConsola implements FormatoSalidaStrategy {

    public function mostrar(string $mensaje): string {
        // simplemente devuelve el mensaje, simulando salida a consola
        return "salida en consola: " . $mensaje;
    }
}