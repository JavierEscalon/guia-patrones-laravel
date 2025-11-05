<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

// importamos todo lo que vamos a usar
use App\Services\Ejercicio2\Windows10;
use App\Services\Ejercicio2\Word7;
use App\Services\Ejercicio2\AdaptadorWord7a10;

class ProbarEjercicio2 extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:probar-ejercicio2';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Prueba el patron Adapter del ejercicio 2';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $this->info("iniciando simulacion de windows 10...");
        $this->info("-------------------------------------");

        // 1 creamos nuestro sistema windows 10
        $miPC = new Windows10();

        // 2 creamos el archivo antiguo de word 7
        $archivoViejo = new Word7();
        
        $this->line("intentando abrir un archivo de word 7 directamente...");

        // 3 esto daria un error fatal si lo descomentamos
        // $miPC->abrirArchivo($archivoViejo); 
        // no podemos hacerlo porque Word7 no es un ArchivoWordModerno
        $this->error("-> error: 'Word7' no implementa 'ArchivoWordModerno'.");


        $this->line("\n"); // salto de linea
        $this->info("usando el adaptador...");
        $this->info("-------------------------------------");

        // 4 aqui esta la solucion:
        // creamos un adaptador y le pasamos el archivo viejo
        $adaptador = new AdaptadorWord7a10($archivoViejo);

        // 5 ahora pasamos el adaptador a windows 10
        // como el adaptador si implementa ArchivoWordModerno, w10 lo acepta
        $resultado = $miPC->abrirArchivo($adaptador);

        // 6 mostramos el resultado
        $this->line($resultado);
        $this->info("-> ¡exito! w10 pudo leer el archivo de w7 sin saberlo.");

        return Command::SUCCESS;
    }
}
