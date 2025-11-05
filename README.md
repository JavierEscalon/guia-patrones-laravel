# Guia de Ejercicios: Patrones de Diseno en PHP/Laravel

Este proyecto fue desarrollado como parte del Módulo 5: Programación Orientada a objetos y Gestión de Datos. 
Contiene la implementacion de cuatro patrones de diseno fundamentales (Factory, Adapter, Decorator, Strategy) 
utilizando el framework Laravel y comandos de Artisan para su demostracion.

## Como Probar los Ejercicios

Para ejecutar y verificar el funcionamiento de cada patron de diseno, por favor, ejecute los siguientes comandos de Artisan desde la raiz del proyecto:

---

### 1. Ejercicio 1: Patron Factory (Fabrica)

Este comando simula la creacion de personajes (`Esqueleto` y `Zombi`) basado en el nivel de dificultad ('facil' o 'dificil').

#### Comando:
php artisan app:probar-ejercicio1

---

### 2. Ejercicio 2: Patron Adapter (Adaptador)

Este comando demuestra como un sistema Windows10 (que espera archivos 'modernos') puede leer un Word7 (un archivo 'antiguo') usando un AdaptadorWord7a10.

#### Comando:
php artisan app:probar-ejercicio2

---

### 3. Ejercicio 3: Patron Decorator (Decorador)

Este comando muestra como un PersonajeBase puede ser "decorado" dinamicamente con equipo (DecoradorEspada, DecoradorEscudo) para modificar su comportamiento y atributos.

#### Comando:
php artisan app:probar-ejercicio3

---

### 4. Ejercicio 4: Patron Strategy (Estrategia)

Este comando prueba como un GestorMensajes puede cambiar su algoritmo de salida (Consola, JSON, TXT) en tiempo de ejecucion pasandole diferentes estrategias.

#### Comando:
php artisan app:probar-ejercicio4

---