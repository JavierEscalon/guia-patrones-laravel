<?php

namespace App\Services\Ejercicio2;

//! importamos ambas interfaces
use App\Interfaces\Ejercicio2\ArchivoWordModerno;
use App\Interfaces\Ejercicio2\ArchivoWordAntiguo;

// esta clase es el adaptador
// nota que implementa la interfaz moderna, la que windows 10 entiende
class AdaptadorWord7a10 implements ArchivoWordModerno {

    // en su interior, guarda una referencia al objeto antiguo, el incompatible
    protected $archivoAntiguo;

    // cuando creamos el adaptador, le pasamos el objeto antiguo
    public function __construct(ArchivoWordAntiguo $archivo) {
        $this->archivoAntiguo = $archivo;
    }

    // este es el metodo que windows 10 va a llamar
    public function leerContenidoVersion10() {
        // aqui ocurre la traduccion
        // internamente, el adaptador llama al metodo antiguo
        // y devuelve el resultado
        return $this->archivoAntiguo->leerContenidoVersion7();
    }
}