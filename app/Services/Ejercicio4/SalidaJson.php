<?php

namespace App\Services\Ejercicio4;

use App\Interfaces\Ejercicio4\FormatoSalidaStrategy;

// segunda estrategia concreta: formatear como json
class SalidaJson implements FormatoSalidaStrategy {

    public function mostrar(string $mensaje): string {
        // convierte el mensaje en un array y luego a json
        $json = json_encode(['mensaje' => $mensaje]);
        return "salida en json: " . $json;
    }
}