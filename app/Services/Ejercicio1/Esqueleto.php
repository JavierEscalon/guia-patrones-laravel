<?php

namespace App\Services\Ejercicio1;

// importamos la interfaz
use App\Interfaces\Personaje;

// esta es nuestra clase concreta para el esqueleto
// implementa la interfaz personaje
// si no pusieramos los metodos de la interfaz, php nos daria un error
class Esqueleto implements Personaje {
    
    public function atacar() {
        // logica de ataque especifica del esqueleto
        return "el esqueleto golpea con sus huesos. ¡clac, clac!";
    }

    public function getVelocidad() {
        return 10;
    }
}