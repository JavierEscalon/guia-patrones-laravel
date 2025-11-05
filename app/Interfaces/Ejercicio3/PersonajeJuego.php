<?php

namespace App\Interfaces\Ejercicio3;

// esta es la interfaz principal
// la implementaran tanto el personaje base como los decoradores
interface PersonajeJuego {
    
    // devuelve el valor de ataque del personaje
    public function getAtaque(): int; 
    
    // devuelve la descripcion del personaje y su equipo
    public function getDescripcion(): string;
}