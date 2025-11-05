<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

use App\Services\Ejercicio4\GestorMensajes;
use App\Services\Ejercicio4\SalidaConsola;
use App\Services\Ejercicio4\SalidaJson;
use App\Services\Ejercicio4\SalidaTxt;

class ProbarEjercicio4 extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:probar-ejercicio4';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Prueba el patron Strategy del ejercicio 4';

    /**
     * Execute the console command.
     *
     */

    public function handle()
    {
        $this->info("probando el patron strategy...");
        $this->info("---------------------------------");

        $mensaje = "este es el ejercicio 4";

        // 1 creamos las instancias de nuestras 3 estrategias
        $estrategiaConsola = new SalidaConsola();
        $estrategiaJson = new SalidaJson();
        $estrategiaTxt = new SalidaTxt();

        // 2 creamos nuestro gestor de mensajes
        // le decimos que empiece usando la estrategia de consola
        $gestor = new GestorMensajes($estrategiaConsola);
        
        $this->line("usando la estrategia inicial (consola):");
        $resultado1 = $gestor->mostrarMensaje($mensaje);
        $this->line("-> " . $resultado1);

        $this->line("\n"); // salto de linea

        // 3 cambiamos la estrategia en tiempo de ejecucion
        // ahora le decimos al gestor que use la estrategia json
        $this->info("cambiando a estrategia json...");
        $gestor->setEstrategia($estrategiaJson);
        
        $resultado2 = $gestor->mostrarMensaje($mensaje);
        $this->line("-> " . $resultado2);

        $this->line("\n");

        // 4 volvemos a cambiar
        // ahora le decimos que use la estrategia txt
        $this->info("cambiando a estrategia txt...");
        $gestor->setEstrategia($estrategiaTxt);

        $resultado3 = $gestor->mostrarMensaje($mensaje);
        $this->line("-> " . $resultado3);


        $this->info("\n¡exito! el gestor cambio su comportamiento sin modificar su codigo.");

        return Command::SUCCESS;
    }

}
