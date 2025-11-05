<?php

// definimos el espacio de nombres
namespace App\Interfaces;

// esta es la interfaz que define el 'contrato'
// cualquier personaje que creemos debe saber como atacar y cual es su velocidad
interface Personaje {
    public function atacar();
    public function getVelocidad();
}