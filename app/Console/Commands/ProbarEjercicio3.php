<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

use App\Services\Ejercicio3\PersonajeBase;
use App\Services\Ejercicio3\DecoradorEspada;
use App\Services\Ejercicio3\DecoradorEscudo;

class ProbarEjercicio3 extends Command
{
    /**
     *
     * @var string
     */
    protected $signature = 'app:probar-ejercicio3';

    /**
     *
     * @var string
     */
    protected $description = 'Prueba el patron Decorator del ejercicio 3';

    /**
     * la logica de nuestra prueba
     */
    public function handle()
    {
        $this->info("probando el patron decorador...");
        $this->info("----------------------------------");

        // 1 creamos nuestro primer personaje, un guerrero base
        $guerrero = new PersonajeBase("guerrero");

        $this->line("personaje base:");
        $this->line("-> descripcion: " . $guerrero->getDescripcion());
        $this->line("-> ataque: " . $guerrero->getAtaque()); // deberia ser 5

        $this->line("\n"); // salto de linea

        // 2. ahora decoramos al guerrero con una espada
        // lo envolvemos: new DecoradorEspada(objeto_original)
        $guerreroConEspada = new DecoradorEspada($guerrero);

        $this->info("personaje decorado con espada:");
        $this->line("-> descripcion: " . $guerreroConEspada->getDescripcion());
        $this->line("-> ataque: " . $guerreroConEspada->getAtaque()); // deberia ser 5 + 15 = 20

        $this->line("\n");

        // 3 ahora apilamos otro decorador
        // decoramos al personaje que ya tenia una espada
        // lo envolvemos: new DecoradorEscudo(objeto_ya_envuelto)
        $guerreroFull = new DecoradorEscudo($guerreroConEspada);
        
        $this->info("personaje decorado con espada y escudo:");
        $this->line("-> descripcion: " . $guerreroFull->getDescripcion());
        $this->line("-> ataque: " . $guerreroFull->getAtaque()); // deberia ser 20, el escudo no suma ataque


        $this->line("\n");
        $this->info("----------------------------------");
        $this->info("probando otro personaje...");

        // 4 podemos hacer otra combinacion
        // creamos un arquero y le ponemos solo un escudo
        $arquero = new PersonajeBase("arquero");
        $arqueroConEscudo = new DecoradorEscudo($arquero);

        $this->line("-> descripcion: " . $arqueroConEscudo->getDescripcion());
        $this->line("-> ataque: " . $arqueroConEscudo->getAtaque()); // deberia ser 5 (base)

        return Command::SUCCESS;
    }
}