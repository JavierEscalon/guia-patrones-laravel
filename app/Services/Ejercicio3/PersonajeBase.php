<?php

namespace App\Services\Ejercicio3;

use App\Interfaces\Ejercicio3\PersonajeJuego;

// este es nuestro objeto base, el personaje simple
// implementa la interfaz
class PersonajeBase implements PersonajeJuego {

    protected $nombre;

    public function __construct(string $nombre) {
        $this->nombre = $nombre;
    }

    public function getAtaque(): int {
        // un personaje base tiene un ataque simple de puñetazo
        return 5;
    }

    public function getDescripcion(): string {
        // solo se describe a si mismo
        return $this->nombre . " (base)";
    }
}