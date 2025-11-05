<?php

namespace App\Factories;

// importamos la interfaz, el tipo de dato que vamos a devolver
use App\Interfaces\Personaje;

// importamos las clases concretas que vamos a crear
use App\Services\Ejercicio1\Esqueleto;
use App\Services\Ejercicio1\Zombi;

// esta es la fabrica
// su unica responsabilidad es crear personajes
class PersonajeFactory {
    
    // este metodo estatico es el corazon de la fabrica
    // recibe el nivel y decide que objeto crear
    // la '?' antes de personaje significa que puede devolver un personaje o null
    public static function crearPersonaje(string $nivel): ?Personaje {
        
        // aqui esta la logica de decision
        if ($nivel == 'facil') {
            return new Esqueleto();
        } elseif ($nivel == 'dificil') {
            return new Zombi();
        }

        // devolvemos null si el nivel no es valido
        return null;
    }
}