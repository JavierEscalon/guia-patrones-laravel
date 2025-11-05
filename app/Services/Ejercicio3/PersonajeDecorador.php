<?php

namespace App\Services\Ejercicio3;

use App\Interfaces\Ejercicio3\PersonajeJuego;

// esta es una clase abstracta que sirve como base para todos los decoradores
// tambien implementa la interfaz
abstract class PersonajeDecorador implements PersonajeJuego {

    // aqui guardamos el objeto que estamos decorando
    protected $personaje;

    // el constructor obliga a pasar el objeto que vamos a envolver
    public function __construct(PersonajeJuego $personaje) {
        $this->personaje = $personaje;
    }

    // por defecto, el decorador simplemente delega la llamada al objeto envuelto
    // las clases que hereden de esta (ejemplo Espada) sobreescribiran esto
    public function getAtaque(): int {
        return $this->personaje->getAtaque();
    }

    // lo mismo para la descripcion
    public function getDescripcion(): string {
        return $this->personaje->getDescripcion();
    }
}