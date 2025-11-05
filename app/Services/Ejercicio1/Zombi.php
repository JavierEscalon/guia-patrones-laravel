<?php

namespace App\Services\Ejercicio1;

// importamos la interfaz
use App\Interfaces\Personaje;

// la clase concreta para el zombi
class Zombi implements Personaje {
    
    public function atacar() {
        // logica de ataque diferente, especifica del zombi
        return "el zombi intenta morderte. ¡grrr!";
    }

    public function getVelocidad() {
        // el zombi es mas lento
        return 5;
    }
}