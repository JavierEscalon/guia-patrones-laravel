<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

// ¡importante! asegurate de que estas importando tu fabrica
use App\Factories\PersonajeFactory;

class ProbarEjercicio1 extends Command
{
    /**
     *
     * @var string
     */
    protected $signature = 'app:probar-ejercicio1'; 

    /**
     *
     * @var string
     */
    protected $description = 'Prueba el patron Factory del ejercicio 1';

    /**
     * aqui va toda la logica que antes teniamos en 'index.php'
     */
    public function handle()
    {
        // en lugar de 'echo', usamos '$this->info()' para mensajes en verde
        // o '$this->line()' para texto normal
        
        $this->info("iniciando juego en nivel facil...");
        $this->info("----------------------------------");

        // la logica es exactamente la misma
        $personajeFacil = PersonajeFactory::crearPersonaje('facil');

        if ($personajeFacil) {
            // usamos 'get_class()' para ver el nombre de la clase creada
            $this->line("personaje creado: " . get_class($personajeFacil));
            $this->line("ataque: " . $personajeFacil->atacar());
            $this->line("velocidad: " . $personajeFacil->getVelocidad());
        } else {
            // es buena idea manejar el caso nulo
            $this->error("no se pudo crear el personaje para nivel facil.");
        }

        $this->line("\n"); // un salto de linea

        $this->info("cambiando a nivel dificil...");
        $this->info("----------------------------------");

        $personajeDificil = PersonajeFactory::crearPersonaje('dificil');

        if ($personajeDificil) {
            $this->line("personaje creado: " . get_class($personajeDificil));
            $this->line("ataque: " . $personajeDificil->atacar());
            $this->line("velocidad: " . $personajeDificil->getVelocidad());
        } else {
            $this->error("no se pudo crear el personaje para nivel dificil.");
        }

        // le decimos a artisan que el comando termino bien
        return Command::SUCCESS;
    }
}