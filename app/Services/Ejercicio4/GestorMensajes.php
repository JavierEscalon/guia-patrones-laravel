<?php

namespace App\Services\Ejercicio4;

// importamos la interfaz de la estrategia
use App\Interfaces\Ejercicio4\FormatoSalidaStrategy;

// esta es la clase contexto
// su trabajo es gestionar y ejecutar una estrategia
class GestorMensajes {

    // aqui guardamos la estrategia actual, el ayudante actual
    private $estrategia;

    // en el constructor, le decimos con que estrategia debe empezar
    public function __construct(FormatoSalidaStrategy $estrategiaInicial) {
        $this->estrategia = $estrategiaInicial;
    }

    // este metodo nos permite cambiar la estrategia en cualquier momento
    public function setEstrategia(FormatoSalidaStrategy $nuevaEstrategia) {
        $this->estrategia = $nuevaEstrategia;
    }

    // este es el metodo que el cliente llama
    // no sabe como se mostrara, solo delega el trabajo
    public function mostrarMensaje(string $mensaje): string {
        // llama al metodo mostrar de la estrategia que tenga guardada
        return $this->estrategia->mostrar($mensaje);
    }
}