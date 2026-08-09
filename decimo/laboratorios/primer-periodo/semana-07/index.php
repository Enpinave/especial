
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

            <h2>Semana 07</h2>

            <p>
                Laboratorios de Informática — Grado Décimo
            </p>

            <p>
                🔷 Scratch: decisiones y variables
            </p>

        </section>


        <!-- ==========================================
             PRESENTACIÓN
        =========================================== -->

        <section class="informacion">

            <h2>🧠 De la secuencia a la decisión</h2>

            <p>
                En la Semana 06 aprendimos a construir
                programas mediante secuencias de instrucciones.
            </p>

            <p>
                Pero los problemas reales son diferentes:
                muchas veces necesitamos que un programa
                <strong>tome decisiones</strong>.
            </p>

            <p>
                Por ejemplo:
            </p>

            <div class="tarjeta">

                <h3>
                    ¿La nota es mayor o igual a 3.0?
                </h3>

                <p>
                    ✅ Sí → Aprobado
                </p>

                <p>
                    ❌ No → No aprobado
                </p>

            </div>

            <p>
                Hoy aprenderemos a representar este tipo
                de situaciones en Scratch.
            </p>

        </section>


        <!-- ==========================================
             ESTRUCTURA CONDICIONAL
        =========================================== -->

        <section class="informacion">

            <h2>🔷 ¿Qué es una decisión?</h2>

            <p>
                Una decisión permite que un programa elija
                qué instrucciones ejecutar dependiendo de
                una condición.
            </p>

            <div class="tarjeta">

                <h3>Si ocurre una condición...</h3>

                <p>
                    <strong>SI</strong> condición
                    → realizar una acción.
                </p>

                <p>
                    <strong>SI NO</strong>
                    → realizar otra acción.
                </p>

            </div>

            <p>
                Esta estructura se conoce como
                <strong>condicional</strong>.
            </p>

        </section>


        <!-- ==========================================
             SCRATCH
        =========================================== -->

        <section class="informacion">

            <h2>🧩 Condiciones en Scratch</h2>

            <p>
                En Scratch utilizaremos los bloques:
            </p>

            <ul>

                <li>
                    <strong>si ... entonces</strong>
                </li>

                <li>
                    <strong>si ... entonces / si no</strong>
                </li>

            </ul>

            <p>
                Estos bloques permiten construir programas
                que reaccionan de diferentes maneras.
            </p>

        </section>


        <!-- ==========================================
             EJEMPLO
        =========================================== -->

        <section class="semanas">

            <h2>🎓 Ejemplo: aprobar o no aprobar</h2>

            <article class="tarjeta">

                <h3>Problema</h3>

                <p>
                    Un estudiante ingresa su nota.
                    El programa debe indicar si aprobó.
                </p>

                <h3>Algoritmo</h3>

                <pre>
INICIO

    Leer nota

    SI nota >= 3.0 ENTONCES

        Mostrar "Aprobado"

    SI NO

        Mostrar "No aprobado"

    FIN SI

FIN
                </pre>

                <h3>En Scratch</h3>

                <p>
                    Utiliza una variable para almacenar
                    la nota y un bloque condicional para
                    decidir qué mensaje mostrar.
                </p>

            </article>

        </section>


        <!-- ==========================================
             VARIABLES
        =========================================== -->

        <section class="informacion">

            <h2>📦 ¿Qué es una variable?</h2>

            <p>
                Una variable es un espacio donde un programa
                puede almacenar información.
            </p>

            <p>
                Podemos imaginarla como una
                <strong>caja con nombre</strong>.
            </p>

            <div class="contenedor-tarjetas">

                <article class="tarjeta">

                    <h3>📦 Caja</h3>

                    <p>
                        Variable
                    </p>

                </article>

                <article class="tarjeta">

                    <h3>🏷️ Nombre</h3>

                    <p>
                        Identifica la información almacenada.
                    </p>

                </article>

                <article class="tarjeta">

                    <h3>🔢 Valor</h3>

                    <p>
                        Es el dato que contiene la variable.
                    </p>

                </article>

            </div>

        </section>


        <!-- ==========================================
             VARIABLES EN SCRATCH
        =========================================== -->

        <section class="informacion">

            <h2>📦 Crear variables en Scratch</h2>

            <p>
                Para crear una variable debemos:
            </p>

            <ol>

                <li>
                    Ir a la categoría <strong>Variables</strong>.
                </li>

                <li>
                    Seleccionar <strong>Crear una variable</strong>.
                </li>

                <li>
                    Asignarle un nombre.
                </li>

                <li>
                    Utilizar los bloques para modificar
                    y consultar su valor.
                </li>

            </ol>

            <p>
                Algunos ejemplos de variables:
            </p>

            <ul>

                <li>
                    edad
                </li>

                <li>
                    nota
                </li>

                <li>
                    puntos
                </li>

                <li>
                    vidas
                </li>

                <li>
                    nombre
                </li>

            </ul>

        </section>


        <!-- ==========================================
             ACTIVIDAD 1
        =========================================== -->

        <section class="semanas">

            <h2>🧪 Actividad 1 — ¿Mayor o menor?</h2>

            <article class="tarjeta">

                <p>
                    Construye un programa que pregunte
                    la edad de una persona.
                </p>

                <p>
                    El programa debe mostrar:
                </p>

                <ul>

                    <li>
                        "Eres menor de edad"
                    </li>

                    <li>
                        "Eres mayor de edad"
                    </li>

                </ul>

                <p>
                    Debes utilizar:
                </p>

                <ul>

                    <li>
                        Una variable.
                    </li>

                    <li>
                        Una condición.
                    </li>

                    <li>
                        Un bloque si / si no.
                    </li>

                </ul>

                <p>
                    <strong>
                        Primero escribe el algoritmo.
                    </strong>
                </p>

            </article>

        </section>


        <!-- ==========================================
             ACTIVIDAD 2
        =========================================== -->

        <section class="semanas">

            <h2>🎓 Actividad 2 — Calificación</h2>

            <article class="tarjeta">

                <p>
                    Crea un programa que solicite una nota.
                </p>

                <p>
                    Si la nota es mayor o igual a 3.0,
                    debe mostrar:
                </p>

                <p>
                    <strong>✅ "Aprobado"</strong>
                </p>

                <p>
                    En caso contrario:
                </p>

                <p>
                    <strong>❌ "No aprobado"</strong>
                </p>

                <p>
                    Utiliza una variable llamada:
                </p>

                <pre>
nota
                </pre>

            </article>

        </section>


        <!-- ==========================================
             ACTIVIDAD 3
        =========================================== -->

        <section class="semanas">

            <h2>🎮 Actividad 3 — Sistema de puntos</h2>

            <article class="tarjeta">

                <p>
                    Crea un pequeño juego.
                </p>

                <p>
                    El jugador comienza con:
                </p>

                <pre>
puntos = 0
                </pre>

                <p>
                    Cuando ocurre una acción determinada,
                    el jugador obtiene puntos.
                </p>

                <p>
                    Si consigue 10 puntos o más,
                    muestra:
                </p>

                <p>
                    <strong>🏆 "Ganaste"</strong>
                </p>

                <p>
                    De lo contrario:
                </p>

                <p>
                    <strong>🎮 "Sigue intentando"</strong>
                </p>

            </article>

        </section>


        <!-- ==========================================
             ACTIVIDAD 4
        =========================================== -->

        <section class="semanas">

            <h2>🔐 Actividad 4 — Contraseña sencilla</h2>

            <article class="tarjeta">

                <p>
                    Diseña un programa que solicite una
                    contraseña.
                </p>

                <p>
                    Si la contraseña coincide con la
                    contraseña establecida por el programa,
                    debe mostrar:
                </p>

                <p>
                    <strong>
                        🔓 "Acceso permitido"
                    </strong>
                </p>

                <p>
                    Si no coincide:
                </p>

                <p>
                    <strong>
                        🔒 "Acceso denegado"
                    </strong>
                </p>

                <p>
                    Utiliza una condición.
                </p>

            </article>

        </section>


        <!-- ==========================================
             RETO
        =========================================== -->

        <section class="semanas">

            <h2>🚀 Reto de la semana</h2>

            <article class="tarjeta">

                <h3>🏫 Sistema de ingreso al colegio</h3>

                <p>
                    Diseña un programa que solicite:
                </p>

                <ul>

                    <li>
                        Nombre.
                    </li>

                    <li>
                        Edad.
                    </li>

                </ul>

                <p>
                    Si la edad cumple la condición establecida
                    por el programa, debe mostrar un mensaje
                    de bienvenida.
                </p>

                <p>
                    De lo contrario debe mostrar un mensaje
                    diferente.
                </p>

                <p>
                    El proyecto debe utilizar:
                </p>

                <ul>

                    <li>
                        Variables.
                    </li>

                    <li>
                        Entrada de datos.
                    </li>

                    <li>
                        Condición.
                    </li>

                    <li>
                        Salida.
                    </li>

                </ul>

            </article>

        </section>


        <!-- ==========================================
             CONEXIÓN CON PYTHON
        =========================================== -->

        <section class="informacion">

            <h2>🐍 Una idea que encontraremos en Python</h2>

            <p>
                La estructura lógica que estamos aprendiendo
                en Scratch aparecerá posteriormente en Python.
            </p>

            <pre>
SI ocurre una condición
    hacer algo
SI NO
    hacer otra cosa
            </pre>

            <p>
                Lo importante ahora es comprender la lógica,
                no memorizar una sintaxis.
            </p>

        </section>


        <!-- ==========================================
             DEPURACIÓN
        =========================================== -->

        <section class="informacion">

            <h2>🐞 Depuramos nuestro programa</h2>

            <p>
                Prueba diferentes valores.
            </p>

            <ul>

                <li>
                    ¿Qué ocurre cuando la condición es verdadera?
                </li>

                <li>
                    ¿Qué ocurre cuando es falsa?
                </li>

                <li>
                    ¿La variable contiene el valor correcto?
                </li>

                <li>
                    ¿El programa muestra el resultado esperado?
                </li>

            </ul>

            <p>
                Recuerda:
                <strong>
                    probar también es programar.
                </strong>
            </p>

        </section>


        <!-- ==========================================
             REFLEXIÓN
        =========================================== -->

        <section class="informacion">

            <h2>🤔 Para pensar</h2>

            <p>
                ¿Qué diferencia existe entre un programa
                que siempre hace lo mismo y uno que puede
                tomar decisiones?
            </p>

            <p>
                Las decisiones permiten que los programas
                respondan de manera diferente dependiendo
                de los datos recibidos.
            </p>

            <h3>
                📥 Datos → 🔍 Condición → 🔀 Decisión → 📤 Resultado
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
                    — ejercicios de decisiones y variables.
                </li>

                <li>
                    <strong>archivos/</strong>
                    — proyectos de Scratch.
                </li>

            </ul>

        </section>


        <!-- ==========================================
             CIERRE
        =========================================== -->

        <section class="informacion">

            <h2>🎯 Lo que aprendimos</h2>

            <p>
                Aprendimos que un programa puede tomar
                decisiones dependiendo de una condición.
            </p>

            <p>
                También aprendimos que las variables permiten
                almacenar y utilizar información.
            </p>

            <h3>
                🧠 Pensar → representar → programar →
                decidir
            </h3>

        </section>

    </div>

</main>


<?php

require_once __DIR__ . "/../../../../includes/footer.php";

?>