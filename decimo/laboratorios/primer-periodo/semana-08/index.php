
<?php

require_once __DIR__ . "/../../../../includes/header.php";
require_once __DIR__ . "/../../../../includes/nav.php";

?>

<main>

    <div class="contenedor">

        <!-- ==========================================
             ENCABEZADO
        =========================================== -->

        <section class="pagina-grado">

            <h2>Semana 08</h2>

            <p>
                Laboratorios de Informática — Grado Décimo
            </p>

            <p>
                🔁 Scratch: ciclos, repetición y proyectos
            </p>

        </section>


        <!-- ==========================================
             PRESENTACIÓN
        =========================================== -->

        <section class="informacion">

            <h2>🔁 Cuando necesitamos repetir</h2>

            <p>
                En la Semana 06 aprendimos a construir
                secuencias.
            </p>

            <p>
                En la Semana 07 aprendimos a utilizar
                decisiones y variables.
            </p>

            <p>
                Ahora aparece una nueva necesidad:
                <strong>repetir instrucciones.</strong>
            </p>

            <p>
                Imaginemos que queremos que un personaje
                avance 100 veces.
            </p>

            <p>
                ¿Es necesario escribir 100 instrucciones?
            </p>

            <p>
                No.
                Podemos utilizar una estructura de
                <strong>repetición o ciclo</strong>.
            </p>

        </section>


        <!-- ==========================================
             CONCEPTO
        =========================================== -->

        <section class="informacion">

            <h2>🧠 ¿Qué es un ciclo?</h2>

            <p>
                Un ciclo permite ejecutar una o varias
                instrucciones repetidamente.
            </p>

            <div class="tarjeta">

                <h3>
                    Instrucción
                    ↓
                    Repetir
                    ↓
                    Instrucción
                    ↓
                    Instrucción
                    ↓
                    Repetir
                </h3>

            </div>

            <p>
                Los ciclos permiten construir programas
                más pequeños, organizados y eficientes.
            </p>

        </section>


        <!-- ==========================================
             CICLOS EN SCRATCH
        =========================================== -->

        <section class="informacion">

            <h2>🧩 Ciclos en Scratch</h2>

            <p>
                Scratch dispone de diferentes bloques
                de control para repetir instrucciones.
            </p>

            <ul>

                <li>
                    <strong>Repetir</strong>
                </li>

                <li>
                    <strong>Por siempre</strong>
                </li>

                <li>
                    <strong>Repetir hasta que</strong>
                </li>

            </ul>

            <p>
                Cada uno permite resolver diferentes
                tipos de problemas.
            </p>

        </section>


        <!-- ==========================================
             EJEMPLO 1
        =========================================== -->

        <section class="semanas">

            <h2>🔢 Ejemplo 1 — Repetir una acción</h2>

            <article class="tarjeta">

                <h3>Problema</h3>

                <p>
                    Queremos que un personaje avance
                    10 veces.
                </p>

                <h3>Sin ciclo</h3>

                <pre>
avanzar
avanzar
avanzar
avanzar
avanzar
avanzar
avanzar
avanzar
avanzar
avanzar
                </pre>

                <h3>Con ciclo</h3>

                <pre>
REPETIR 10 VECES

    avanzar

FIN REPETIR
                </pre>

                <p>
                    El segundo algoritmo es más corto
                    y más fácil de modificar.
                </p>

            </article>

        </section>


        <!-- ==========================================
             ACTIVIDAD 1
        =========================================== -->

        <section class="semanas">

            <h2>🧪 Actividad 1 — El cuadrado</h2>

            <article class="tarjeta">

                <p>
                    Programa un personaje para dibujar
                    un cuadrado.
                </p>

                <p>
                    El algoritmo debe utilizar:
                </p>

                <pre>
REPETIR 4 VECES

    avanzar
    girar 90 grados

FIN REPETIR
                </pre>

                <p>
                    Utiliza un ciclo en Scratch.
                </p>

                <p>
                    <strong>
                        No escribas cuatro veces las mismas
                        instrucciones.
                    </strong>
                </p>

            </article>

        </section>


        <!-- ==========================================
             ACTIVIDAD 2
        =========================================== -->

        <section class="semanas">

            <h2>🔁 Actividad 2 — Contador</h2>

            <article class="tarjeta">

                <p>
                    Crea una variable llamada:
                </p>

                <pre>
contador
                </pre>

                <p>
                    Haz que el programa cuente desde
                    1 hasta 10.
                </p>

                <p>
                    Debe utilizar:
                </p>

                <ul>

                    <li>
                        Una variable.
                    </li>

                    <li>
                        Un ciclo.
                    </li>

                    <li>
                        Un cambio de valor.
                    </li>

                </ul>

                <p>
                    El personaje debe mostrar cada número.
                </p>

            </article>

        </section>


        <!-- ==========================================
             ACTIVIDAD 3
        =========================================== -->

        <section class="semanas">

            <h2>🎮 Actividad 3 — Juego sencillo</h2>

            <article class="tarjeta">

                <p>
                    Construye un pequeño juego en el que
                    el personaje pueda conseguir puntos.
                </p>

                <p>
                    El juego debe utilizar:
                </p>

                <ul>

                    <li>
                        Una variable llamada
                        <strong>puntos</strong>.
                    </li>

                    <li>
                        Un ciclo.
                    </li>

                    <li>
                        Una condición.
                    </li>

                    <li>
                        Un evento.
                    </li>

                </ul>

                <p>
                    Cuando el jugador alcance una cantidad
                    determinada de puntos, el juego debe
                    mostrar un mensaje.
                </p>

            </article>

        </section>


        <!-- ==========================================
             CICLO + CONDICIÓN
        =========================================== -->

        <section class="informacion">

            <h2>🧠 Ciclos y decisiones juntos</h2>

            <p>
                Una de las grandes ventajas de la programación
                es que podemos combinar estructuras.
            </p>

            <p>
                Por ejemplo:
            </p>

            <pre>
REPETIR

    SI ocurre una condición

        realizar una acción

    FIN SI

FIN REPETIR
            </pre>

            <p>
                Esta combinación permite construir
                programas mucho más interesantes.
            </p>

        </section>


        <!-- ==========================================
             ACTIVIDAD 4
        =========================================== -->

        <section class="semanas">

            <h2>🎯 Actividad 4 — Personaje inteligente</h2>

            <article class="tarjeta">

                <p>
                    Diseña un personaje que se mueva
                    continuamente por el escenario.
                </p>

                <p>
                    Mientras se mueve debe comprobar
                    una condición.
                </p>

                <p>
                    Cuando la condición se cumpla,
                    debe realizar una acción.
                </p>

                <p>
                    El programa debe combinar:
                </p>

                <ul>

                    <li>
                        Movimiento.
                    </li>

                    <li>
                        Ciclo.
                    </li>

                    <li>
                        Condición.
                    </li>

                    <li>
                        Variable.
                    </li>

                </ul>

            </article>

        </section>


        <!-- ==========================================
             PROYECTO INTEGRADOR
        =========================================== -->

        <section class="semanas">

            <h2>🚀 Proyecto integrador de Scratch</h2>

            <article class="tarjeta">

                <h3>🎮 Diseña tu propio proyecto</h3>

                <p>
                    Construye un pequeño programa o juego
                    utilizando los conceptos estudiados
                    durante las semanas 06, 07 y 08.
                </p>

                <h3>Debe incluir:</h3>

                <ul>

                    <li>
                        🐱 Al menos un personaje.
                    </li>

                    <li>
                        🎭 Un escenario.
                    </li>

                    <li>
                        🚩 Un evento de inicio.
                    </li>

                    <li>
                        📦 Al menos una variable.
                    </li>

                    <li>
                        🔷 Una decisión.
                    </li>

                    <li>
                        🔁 Un ciclo.
                    </li>

                    <li>
                        💬 Mensajes o interacción.
                    </li>

                </ul>

            </article>

        </section>


        <!-- ==========================================
             PROCESO DEL PROYECTO
        =========================================== -->

        <section class="informacion">

            <h2>📐 Antes de programar</h2>

            <p>
                El proyecto no comienza abriendo Scratch.
            </p>

            <p>
                Primero debemos diseñarlo.
            </p>

            <ol>

                <li>
                    Identificar el problema o idea.
                </li>

                <li>
                    Definir el objetivo.
                </li>

                <li>
                    Identificar las variables.
                </li>

                <li>
                    Escribir el algoritmo.
                </li>

                <li>
                    Representar la solución.
                </li>

                <li>
                    Construir el programa.
                </li>

                <li>
                    Probarlo.
                </li>

                <li>
                    Corregirlo.
                </li>

            </ol>

            <h3>
                🧠 Pensar antes de programar.
            </h3>

        </section>


        <!-- ==========================================
             DEPURACIÓN
        =========================================== -->

        <section class="informacion">

            <h2>🐞 Depuración del proyecto</h2>

            <p>
                Prueba tu programa varias veces.
            </p>

            <p>
                Pregúntate:
            </p>

            <ul>

                <li>
                    ¿El programa comienza correctamente?
                </li>

                <li>
                    ¿Las variables cambian correctamente?
                </li>

                <li>
                    ¿Las condiciones funcionan?
                </li>

                <li>
                    ¿Los ciclos terminan cuando deben?
                </li>

                <li>
                    ¿El resultado corresponde al algoritmo?
                </li>

            </ul>

        </section>


        <!-- ==========================================
             CONEXIÓN CON PYTHON
        =========================================== -->

        <section class="informacion">

            <h2>🐍 Lo que estamos preparando</h2>

            <p>
                Los conceptos que estamos aprendiendo en
                Scratch no desaparecen cuando pasemos a
                Python.
            </p>

            <p>
                Cambiará la forma de escribirlos, pero
                la lógica será la misma.
            </p>

            <div class="contenedor-tarjetas">

                <article class="tarjeta">

                    <h3>
                        🔷 Decisiones
                    </h3>

                    <p>
                        Permiten elegir entre diferentes
                        caminos.
                    </p>

                </article>


                <article class="tarjeta">

                    <h3>
                        📦 Variables
                    </h3>

                    <p>
                        Permiten almacenar información.
                    </p>

                </article>


                <article class="tarjeta">

                    <h3>
                        🔁 Ciclos
                    </h3>

                    <p>
                        Permiten repetir instrucciones.
                    </p>

                </article>

            </div>

        </section>


        <!-- ==========================================
             RETO
        =========================================== -->

        <section class="semanas">

            <h2>🏆 Reto final de la semana</h2>

            <article class="tarjeta">

                <p>
                    Crea un juego sencillo en Scratch.
                </p>

                <p>
                    El jugador debe tener un objetivo claro.
                </p>

                <p>
                    El programa debe utilizar obligatoriamente:
                </p>

                <ul>

                    <li>
                        Una variable de puntuación.
                    </li>

                    <li>
                        Un ciclo.
                    </li>

                    <li>
                        Una condición.
                    </li>

                    <li>
                        Al menos dos personajes u objetos.
                    </li>

                    <li>
                        Un mensaje de inicio.
                    </li>

                    <li>
                        Un mensaje de finalización.
                    </li>

                </ul>

                <p>
                    <strong>
                        Primero presenta el algoritmo.
                    </strong>
                </p>

                <p>
                    Después construye el programa.
                </p>

            </article>

        </section>


        <!-- ==========================================
             REFLEXIÓN
        =========================================== -->

        <section class="informacion">

            <h2>🤔 Para pensar</h2>

            <p>
                ¿Por qué utilizar un ciclo es mejor que
                repetir manualmente las mismas instrucciones?
            </p>

            <p>
                ¿Qué ocurre cuando combinamos variables,
                decisiones y ciclos?
            </p>

            <h3>
                Secuencia + decisión + repetición =
                programas más potentes.
            </h3>

        </section>


        <!-- ==========================================
             CIERRE
        =========================================== -->

        <section class="informacion">

            <h2>🎯 Lo que aprendimos</h2>

            <p>
                Aprendimos a utilizar ciclos para repetir
                instrucciones.
            </p>

            <p>
                También aprendimos que podemos combinar
                secuencias, variables, decisiones y ciclos.
            </p>

            <p>
                Con esto completamos nuestro primer recorrido
                por las estructuras fundamentales de la
                programación.
            </p>

            <h3>
                🧠 Pensar → representar → programar →
                comprender → abstraer
            </h3>

        </section>


        <!-- ==========================================
             MATERIAL
        =========================================== -->

        <section class="informacion">

            <h2>📂 Material de la semana</h2>

            <ul>

                <li>
                    <strong>actividades/</strong>
                    — ejercicios de ciclos y proyecto.
                </li>

                <li>
                    <strong>archivos/</strong>
                    — proyectos de Scratch.
                </li>

            </ul>

        </section>

    </div>

</main>


<?php

require_once __DIR__ . "/../../../../includes/footer.php";

?>
