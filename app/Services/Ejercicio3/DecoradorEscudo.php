<?php

namespace App\Services\Ejercicio3;

// este es otro decorador, tambien extiende de la base
class DecoradorEscudo extends PersonajeDecorador {
    
    // este decorador no anadira ataque, pero podria anadir defensa
    // como nuestra interfaz solo pide getAtaque, no lo modificaremos
    // pero si modificaremos la descripcion

    // no modificamos el ataque, asi que no sobreescribimos getAtaque()
    // se usara el del padre, que llama al objeto envuelto
    
    public function getDescripcion(): string {
        // anadimos el escudo a la descripcion
        return $this->personaje->getDescripcion() . ", con escudo";
    }

    // podriamos anadir un metodo getDefensa si quisieramos,
    // pero para este ejercicio nos centraremos en getAtaque y getDescripcion
}