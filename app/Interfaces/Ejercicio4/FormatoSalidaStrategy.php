<?php

namespace App\Interfaces\Ejercicio4;

// esta es la interfaz de la estrategia
// define el unico metodo que todas las estrategias concretas deberan implementar
interface FormatoSalidaStrategy {
    
    // recibe un mensaje y devuelve una cadena con el formato aplicado
    public function mostrar(string $mensaje): string;
}