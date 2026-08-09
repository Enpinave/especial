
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

            <h2>Tercer Periodo</h2>

            <p>
                Diseño Web - Décimo
            </p>

            <p>
                🔀 Semana 4 — Condicionales en JavaScript
            </p>

        </section>


        <!-- ==========================================
             INTRODUCCIÓN
        =========================================== -->

        <section class="informacion">

            <h2>📚 Introducción</h2>

            <p>
                En las semanas anteriores aprendimos a
                trabajar con variables, tipos de datos y
                operadores.
            </p>

            <p>
                Ahora vamos a utilizar esos conocimientos
                para que nuestros programas puedan
                <strong>tomar decisiones</strong>.
            </p>

            <p>
                Para ello aprenderemos a utilizar las
                estructuras condicionales de JavaScript.
            </p>

        </section>


        <!-- ==========================================
             OBJETIVO
        =========================================== -->

        <section class="informacion">

            <h2>🎯 Objetivo</h2>

            <p>
                Utilizar estructuras condicionales para
                ejecutar diferentes instrucciones según
                se cumplan o no determinadas condiciones.
            </p>

        </section>


        <!-- ==========================================
             IF
        =========================================== -->

        <section class="informacion">

            <h2>🔵 1. La estructura if</h2>

            <p>
                La palabra <code>if</code> significa
                "si".
            </p>

            <p>
                Permite ejecutar un bloque de código
                solamente cuando una condición es
                verdadera.
            </p>

<pre>
let edad = 18;

if (edad >= 18) {

    console.log("Es mayor de edad");

}
</pre>

            <p>
                Si la condición:
            </p>

<pre>
edad >= 18
</pre>

            <p>
                es verdadera, JavaScript ejecutará el
                código dentro de las llaves.
            </p>

        </section>


        <!-- ==========================================
             IF CON COMPARACIÓN
        =========================================== -->

        <section class="informacion">

            <h2>⚖️ if y operadores de comparación</h2>

            <p>
                Podemos combinar <code>if</code> con los
                operadores que estudiamos en la Semana 3.
            </p>

<pre>
let nota = 4.2;

if (nota >= 3) {

    console.log("El estudiante aprobó");

}
</pre>

            <p>
                También podemos utilizar:
            </p>

<pre>
if (nota < 3) {

    console.log("El estudiante debe mejorar");

}
</pre>

        </section>


        <!-- ==========================================
             ELSE
        =========================================== -->

        <section class="informacion">

            <h2>🟢 2. if ... else</h2>

            <p>
                <code>else</code> significa "de lo
                contrario".
            </p>

            <p>
                Permite ejecutar una segunda opción
                cuando la condición del <code>if</code>
                es falsa.
            </p>

<pre>
let edad = 16;

if (edad >= 18) {

    console.log("Puede ingresar");

} else {

    console.log("No puede ingresar");

}
</pre>

            <p>
                El programa siempre ejecutará una de las
                dos opciones.
            </p>

        </section>


        <!-- ==========================================
             EJEMPLO NOTA
        =========================================== -->

        <section class="informacion">

            <h2>📝 Ejemplo: calificación</h2>

<pre>
let nota = 2.8;

if (nota >= 3) {

    console.log("Aprobado");

} else {

    console.log("No aprobado");

}
</pre>

            <p>
                Si cambiamos la nota a:
            </p>

<pre>
let nota = 4.5;
</pre>

            <p>
                el resultado será:
            </p>

<pre>
Aprobado
</pre>

        </section>


        <!-- ==========================================
             ELSE IF
        =========================================== -->

        <section class="informacion">

            <h2>🟡 3. if ... else if ... else</h2>

            <p>
                Cuando tenemos más de dos posibilidades
                podemos utilizar <code>else if</code>.
            </p>

<pre>
let nota = 4.2;

if (nota >= 4.6) {

    console.log("Superior");

} else if (nota >= 4.0) {

    console.log("Alto");

} else if (nota >= 3.0) {

    console.log("Básico");

} else {

    console.log("Bajo");

}
</pre>

            <p>
                JavaScript revisará las condiciones en
                orden hasta encontrar una que sea
                verdadera.
            </p>

        </section>


        <!-- ==========================================
             VARIAS CONDICIONES
        =========================================== -->

        <section class="informacion">

            <h2>🧠 Condiciones múltiples</h2>

            <p>
                También podemos combinar condiciones
                utilizando los operadores lógicos.
            </p>

<pre>
let edad = 16;
let tienePermiso = true;

if (edad >= 15 && tienePermiso === true) {

    console.log("Puede participar");

} else {

    console.log("No puede participar");

}
</pre>

        </section>


        <!-- ==========================================
             OPERADOR OR
        =========================================== -->

        <section class="informacion">

            <h2>🔀 Utilizando ||</h2>

            <p>
                El operador <code>||</code> permite
                establecer diferentes posibilidades.
            </p>

<pre>
let dia = "sábado";

if (dia === "sábado" || dia === "domingo") {

    console.log("Es fin de semana");

} else {

    console.log("Es día de clase");

}
</pre>

        </section>


        <!-- ==========================================
             SWITCH
        =========================================== -->

        <section class="informacion">

            <h2>🟣 4. switch</h2>

            <p>
                <code>switch</code> resulta útil cuando
                necesitamos comparar una variable con
                diferentes valores posibles.
            </p>

<pre>
let dia = 3;

switch (dia) {

    case 1:
        console.log("Lunes");
        break;

    case 2:
        console.log("Martes");
        break;

    case 3:
        console.log("Miércoles");
        break;

    default:
        console.log("Día no válido");

}
</pre>

        </section>


        <!-- ==========================================
             BREAK
        =========================================== -->

        <section class="informacion">

            <h2>🛑 ¿Para qué sirve break?</h2>

            <p>
                La instrucción <code>break</code> hace que
                el programa salga del bloque
                <code>switch</code> cuando encuentra el
                caso correspondiente.
            </p>

            <p>
                Es importante utilizarla en los casos
                donde queremos detener la ejecución del
                <code>switch</code>.
            </p>

        </section>


        <!-- ==========================================
             DEFAULT
        =========================================== -->

        <section class="informacion">

            <h2>⚙️ default</h2>

            <p>
                <code>default</code> se ejecuta cuando
                ninguno de los casos anteriores coincide.
            </p>

<pre>
let opcion = 5;

switch (opcion) {

    case 1:
        console.log("Inicio");
        break;

    case 2:
        console.log("Configuración");
        break;

    case 3:
        console.log("Salir");
        break;

    default:
        console.log("Opción no válida");

}
</pre>

        </section>


        <!-- ==========================================
             ACTIVIDAD 1
        =========================================== -->

        <section class="informacion">

            <h2>🧪 Actividad 1 — Mayor de edad</h2>

            <p>
                Crea una variable:
            </p>

<pre>
let edad = 17;
</pre>

            <p>
                Utiliza <code>if</code> y
                <code>else</code> para determinar si la
                persona es mayor o menor de edad.
            </p>

            <p>
                Prueba diferentes valores.
            </p>

        </section>


        <!-- ==========================================
             ACTIVIDAD 2
        =========================================== -->

        <section class="informacion">

            <h2>🧪 Actividad 2 — Nota</h2>

            <p>
                Crea una variable llamada
                <code>nota</code>.
            </p>

            <p>
                Utiliza <code>if</code>,
                <code>else if</code> y
                <code>else</code> para mostrar:
            </p>

            <ul>

                <li>
                    Superior: 4.6 a 5.0
                </li>

                <li>
                    Alto: 4.0 a 4.59
                </li>

                <li>
                    Básico: 3.0 a 3.99
                </li>

                <li>
                    Bajo: menor de 3.0
                </li>

            </ul>

        </section>


        <!-- ==========================================
             ACTIVIDAD 3
        =========================================== -->

        <section class="informacion">

            <h2>🧪 Actividad 3 — Día de la semana</h2>

            <p>
                Crea una variable:
            </p>

<pre>
let dia = 1;
</pre>

            <p>
                Utiliza <code>switch</code> para mostrar:
            </p>

<pre>
1 → Lunes
2 → Martes
3 → Miércoles
4 → Jueves
5 → Viernes
6 → Sábado
7 → Domingo
</pre>

            <p>
                Utiliza <code>default</code> para indicar
                cuando el número no sea válido.
            </p>

        </section>


        <!-- ==========================================
             RETO
        =========================================== -->

        <section class="informacion">

            <h2>🚀 Reto — Sistema de acceso</h2>

            <p>
                Crea las siguientes variables:
            </p>

<pre>
let edad = 16;
let tienePermiso = true;
</pre>

            <p>
                El sistema debe permitir el acceso cuando:
            </p>

<pre>
edad >= 15
</pre>

            <p>
                y además:
            </p>

<pre>
tienePermiso === true
</pre>

            <p>
                Utiliza <code>&amp;&amp;</code> para combinar
                las condiciones.
            </p>

            <p>
                Muestra en la consola:
            </p>

<pre>
"Acceso permitido"
</pre>

            <p>
                o:
            </p>

<pre>
"Acceso denegado"
</pre>

        </section>


        <!-- ==========================================
             MINI PROYECTO
        =========================================== -->

        <section class="informacion">

            <h2>💡 Mini proyecto — Clasificador de notas</h2>

            <p>
                Crea un programa que reciba una nota y
                determine automáticamente el desempeño
                del estudiante.
            </p>

            <p>
                El programa debe utilizar:
            </p>

            <ul>

                <li>
                    Variables
                </li>

                <li>
                    Operadores de comparación
                </li>

                <li>
                    if
                </li>

                <li>
                    else if
                </li>

                <li>
                    else
                </li>

            </ul>

            <p>
                Prueba como mínimo las notas:
            </p>

<pre>
2.5
3.0
4.2
4.8
</pre>

        </section>


        <!-- ==========================================
             ENTREGA
        =========================================== -->

        <section class="informacion">

            <h2>📤 Entrega</h2>

            <p>
                Entrega la carpeta:
            </p>

<pre>
semana-04/
│
├── index.html
│
└── js/
    └── script.js
</pre>

            <p>
                Nombre sugerido:
            </p>

<pre>
apellido_nombre_semana04.zip
</pre>

        </section>


        <!-- ==========================================
             LISTA DE VERIFICACIÓN
        =========================================== -->

        <section class="informacion">

            <h2>✅ Antes de entregar</h2>

            <ul>

                <li>
                    ☐ Utilicé <code>if</code>.
                </li>

                <li>
                    ☐ Utilicé <code>else</code>.
                </li>

                <li>
                    ☐ Utilicé <code>else if</code>.
                </li>

                <li>
                    ☐ Utilicé operadores de comparación.
                </li>

                <li>
                    ☐ Utilicé <code>&amp;&amp;</code>.
                </li>

                <li>
                    ☐ Utilicé <code>||</code>.
                </li>

                <li>
                    ☐ Utilicé <code>switch</code>.
                </li>

                <li>
                    ☐ Utilicé <code>break</code>.
                </li>

                <li>
                    ☐ Utilicé <code>default</code>.
                </li>

                <li>
                    ☐ Probé diferentes valores.
                </li>

                <li>
                    ☐ No aparecen errores en la consola.
                </li>

            </ul>

        </section>


        <!-- ==========================================
             CIERRE
        =========================================== -->

        <section class="informacion">

            <h2>🏁 Para recordar</h2>

            <p>
                Los condicionales permiten que un programa
                pueda tomar decisiones.
            </p>

            <p>
                <strong>if</strong> → ejecuta código si una
                condición es verdadera.
            </p>

            <p>
                <strong>else</strong> → ejecuta una
                alternativa.
            </p>

            <p>
                <strong>else if</strong> → permite evaluar
                varias condiciones.
            </p>

            <p>
                <strong>switch</strong> → permite trabajar
                con diferentes casos.
            </p>

            <p>
                🚀 Ya tenemos variables, operadores y
                decisiones. En la siguiente etapa
                aprenderemos a <strong>repetir
                instrucciones</strong>.
            </p>

        </section>

    </div>

</main>


<?php

require_once __DIR__ . "/../../../../includes/footer.php";

?>
