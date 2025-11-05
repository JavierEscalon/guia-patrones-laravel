<?php

namespace App\Services\Ejercicio3;

// extendemos del decorador abstracto
class DecoradorEspada extends PersonajeDecorador {

    // no necesitamos un constructor nuevo, usamos el del padre
    
    // sobreescribimos el metodo getAtaque
    public function getAtaque(): int {
        // el nuevo ataque es el ataque del personaje envuelto + 15
        return $this->personaje->getAtaque() + 15;
    }

    // tambien sobreescribimos la descripcion
    public function getDescripcion(): string {
        // la nueva descripcion es la del envuelto + nuestra adicion
        return $this->personaje->getDescripcion() . ", con espada";
    }
}