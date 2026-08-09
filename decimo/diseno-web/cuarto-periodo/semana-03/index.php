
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

            <h2>Cuarto Periodo - Semana 3</h2>

            <p>
                Diseño Web - Décimo
            </p>

            <p>
                ⚙️ JavaScript aplicado a nuestro proyecto
            </p>

        </section>


        <!-- ==========================================
             INTRODUCCIÓN
        =========================================== -->

        <section class="informacion">

            <h2>📚 Introducción</h2>

            <p>
                Durante las dos primeras semanas
                planificamos nuestro proyecto y construimos
                su interfaz utilizando HTML y CSS.
            </p>

            <p>
                Ahora comenzaremos a utilizar JavaScript
                para agregar comportamiento e interacción.
            </p>

            <p>
                El objetivo es que nuestra página deje de
                ser solamente visual y pueda responder a
                las acciones del usuario.
            </p>

        </section>


        <!-- ==========================================
             OBJETIVOS
        =========================================== -->

        <section class="informacion">

            <h2>🎯 Objetivos</h2>

            <ul>

                <li>
                    Comprender el papel de JavaScript.
                </li>

                <li>
                    Declarar y utilizar variables.
                </li>

                <li>
                    Utilizar operadores.
                </li>

                <li>
                    Obtener información ingresada por
                    el usuario.
                </li>

                <li>
                    Utilizar condicionales.
                </li>

                <li>
                    Crear funciones.
                </li>

                <li>
                    Responder a eventos.
                </li>

                <li>
                    Modificar elementos HTML mediante
                    JavaScript.
                </li>

            </ul>

        </section>


        <!-- ==========================================
             JAVASCRIPT
        =========================================== -->

        <section class="informacion">

            <h2>⚙️ ¿Qué es JavaScript?</h2>

            <p>
                JavaScript es un lenguaje de programación
                utilizado para agregar comportamiento e
                interactividad a las páginas web.
            </p>

            <p>
                Mientras HTML define la estructura y CSS
                controla la apariencia, JavaScript permite
                tomar decisiones y responder a las acciones
                del usuario.
            </p>

        </section>


        <!-- ==========================================
             VARIABLES
        =========================================== -->

        <section class="informacion">

            <h2>📦 Variables</h2>

            <p>
                Una variable permite almacenar información
                que podremos utilizar posteriormente.
            </p>

<pre>
let nombre = "Carlos";

let edad = 15;

let nota = 4.2;
</pre>

            <p>
                También podemos modificar el valor de una
                variable:
            </p>

<pre>
let contador = 0;

contador = contador + 1;
</pre>

        </section>


        <!-- ==========================================
             CONSTANTES
        =========================================== -->

        <section class="informacion">

            <h2>🔒 Constantes</h2>

            <p>
                Una constante almacena un valor que no debe
                cambiar durante la ejecución del programa.
            </p>

<pre>
const colegio = "Nuestra Señora del Rosario";
</pre>

        </section>


        <!-- ==========================================
             OPERADORES
        =========================================== -->

        <section class="informacion">

            <h2>➕ Operadores</h2>

            <p>
                JavaScript permite realizar operaciones
                matemáticas:
            </p>

<pre>
let a = 10;

let b = 5;

let suma = a + b;

let resta = a - b;

let multiplicacion = a * b;

let division = a / b;
</pre>

            <p>
                También podemos comparar valores:
            </p>

<pre>
a > b

a < b

a >= b

a <= b

a === b
</pre>

        </section>


        <!-- ==========================================
             CONDICIONALES
        =========================================== -->

        <section class="informacion">

            <h2>🔀 Condicionales</h2>

            <p>
                Los condicionales permiten que el programa
                tome decisiones.
            </p>

<pre>
let nota = 4;

if (nota >= 3) {

    console.log("Aprobado");

} else {

    console.log("No aprobado");

}
</pre>

            <p>
                En nuestro proyecto utilizaremos
                condicionales para controlar diferentes
                situaciones.
            </p>

        </section>


        <!-- ==========================================
             FUNCIONES
        =========================================== -->

        <section class="informacion">

            <h2>🧩 Funciones</h2>

            <p>
                Una función agrupa instrucciones que pueden
                ejecutarse cuando sean necesarias.
            </p>

<pre>
function saludar() {

    console.log("Hola estudiante");

}

saludar();
</pre>

            <p>
                Las funciones también pueden recibir datos.
            </p>

<pre>
function sumar(a, b) {

    return a + b;

}

let resultado = sumar(5, 3);

console.log(resultado);
</pre>

        </section>


        <!-- ==========================================
             DOM
        =========================================== -->

        <section class="informacion">

            <h2>🌳 JavaScript y el DOM</h2>

            <p>
                El DOM permite que JavaScript pueda acceder
                a los elementos HTML de nuestra página.
            </p>

            <p>
                Por ejemplo:
            </p>

<pre>
const titulo =
    document.getElementById("titulo");
</pre>

            <p>
                Después podemos modificar su contenido:
            </p>

<pre>
titulo.textContent = "Nuevo título";
</pre>

        </section>


        <!-- ==========================================
             EVENTOS
        =========================================== -->

        <section class="informacion">

            <h2>🖱️ Eventos</h2>

            <p>
                Un evento ocurre cuando el usuario realiza
                una acción, como hacer clic en un botón.
            </p>

<pre>
const boton =
    document.getElementById("boton");

boton.addEventListener(
    "click",
    function() {

        alert("Has presionado el botón");

    }
);
</pre>

        </section>


        <!-- ==========================================
             EJEMPLO COMPLETO
        =========================================== -->

        <section class="informacion">

            <h2>💻 Ejemplo completo</h2>

            <p>
                HTML:
            </p>

<pre>
&lt;h2 id="mensaje"&gt;
    Bienvenido
&lt;/h2&gt;

&lt;button id="boton"&gt;
    Cambiar mensaje
&lt;/button&gt;
</pre>

            <p>
                JavaScript:
            </p>

<pre>
const boton =
    document.getElementById("boton");

const mensaje =
    document.getElementById("mensaje");

boton.addEventListener(
    "click",
    function() {

        mensaje.textContent =
            "¡Hola estudiante!";

    }
);
</pre>

            <p>
                Al hacer clic, JavaScript modifica el
                contenido del elemento HTML.
            </p>

        </section>


        <!-- ==========================================
             ACTIVIDAD 1
        =========================================== -->

        <section class="informacion">

            <h2>🛠️ Actividad 1 — Variables</h2>

            <p>
                Crea un programa que almacene:
            </p>

            <ul>

                <li>
                    Nombre del estudiante.
                </li>

                <li>
                    Edad.
                </li>

                <li>
                    Curso.
                </li>

                <li>
                    Nota.
                </li>

            </ul>

            <p>
                Después muestra la información utilizando
                <strong>console.log()</strong>.
            </p>

        </section>


        <!-- ==========================================
             ACTIVIDAD 2
        =========================================== -->

        <section class="informacion">

            <h2>🛠️ Actividad 2 — Condicional</h2>

            <p>
                Crea una condición que determine si una
                nota permite aprobar.
            </p>

            <p>
                Utiliza:
            </p>

<pre>
if

else
</pre>

            <p>
                Considera que una nota de
                <strong>3.0</strong> o superior es
                aprobatoria.
            </p>

        </section>


        <!-- ==========================================
             ACTIVIDAD 3
        =========================================== -->

        <section class="informacion">

            <h2>🛠️ Actividad 3 — Función</h2>

            <p>
                Crea una función llamada:
            </p>

<pre>
calcularPromedio()
</pre>

            <p>
                La función debe recibir tres notas y
                devolver el promedio.
            </p>

        </section>


        <!-- ==========================================
             ACTIVIDAD 4 -->
        =========================================== -->

        <section class="informacion">

            <h2>🛠️ Actividad 4 — DOM</h2>

            <p>
                Agrega a tu proyecto:
            </p>

<pre>
&lt;input id="nombre"&gt;

&lt;button id="boton"&gt;
    Saludar
&lt;/button&gt;

&lt;p id="mensaje"&gt;&lt;/p&gt;
</pre>

            <p>
                Después utiliza JavaScript para mostrar
                un saludo cuando el usuario presione el
                botón.
            </p>

        </section>


        <!-- ==========================================
             RETO
        =========================================== -->

        <section class="informacion">

            <h2>🚀 Reto de la semana</h2>

            <p>
                Integra JavaScript a tu proyecto del
                cuarto periodo.
            </p>

            <p>
                Tu proyecto debe:
            </p>

            <ul>

                <li>
                    Tener al menos una variable.
                </li>

                <li>
                    Utilizar una operación.
                </li>

                <li>
                    Tener una condición.
                </li>

                <li>
                    Utilizar una función.
                </li>

                <li>
                    Tener al menos un botón.
                </li>

                <li>
                    Utilizar un evento.
                </li>

                <li>
                    Modificar algún elemento del DOM.
                </li>

            </ul>

        </section>


        <!-- ==========================================
             ORGANIZACIÓN
        =========================================== -->

        <section class="informacion">

            <h2>📁 Organización del proyecto</h2>

<pre>
proyecto-cuarto-periodo/
│
├── index.html
│
├── css/
│   └── estilos.css
│
├── js/
│   └── script.js
│
└── img/
</pre>

            <p>
                El código JavaScript debe permanecer en:
            </p>

<pre>
js/script.js
</pre>

        </section>


        <!-- ==========================================
             LISTA DE VERIFICACIÓN
        =========================================== -->

        <section class="informacion">

            <h2>✅ Lista de verificación</h2>

            <ul>

                <li>
                    ☐ Creé variables.
                </li>

                <li>
                    ☐ Utilicé operadores.
                </li>

                <li>
                    ☐ Utilicé un condicional.
                </li>

                <li>
                    ☐ Creé una función.
                </li>

                <li>
                    ☐ Utilicé un botón.
                </li>

                <li>
                    ☐ Utilicé un evento.
                </li>

                <li>
                    ☐ Utilicé getElementById().
                </li>

                <li>
                    ☐ Modifiqué un elemento HTML.
                </li>

                <li>
                    ☐ Mi proyecto funciona correctamente.
                </li>

            </ul>

        </section>


        <!-- ==========================================
             PREPARACIÓN PARA EL PARCIAL
        =========================================== -->

        <section class="informacion">

            <h2>📝 Preparación para el parcial</h2>

            <p>
                La próxima semana tendremos el parcial
                del periodo.
            </p>

            <p>
                Debes repasar especialmente:
            </p>

            <ul>

                <li>
                    HTML semántico.
                </li>

                <li>
                    CSS y clases.
                </li>

                <li>
                    Variables JavaScript.
                </li>

                <li>
                    Operadores.
                </li>

                <li>
                    Condicionales.
                </li>

                <li>
                    Funciones.
                </li>

                <li>
                    DOM.
                </li>

                <li>
                    Eventos.
                </li>

            </ul>

        </section>


        <!-- ==========================================
             CONCLUSIÓN
        =========================================== -->

        <section class="informacion">

            <h2>🏁 Conclusión</h2>

            <p>
                En esta semana nuestra página comenzó a
                convertirse en una verdadera aplicación web.
            </p>

            <p>
                HTML proporciona la estructura, CSS controla
                la presentación y JavaScript aporta la lógica
                y la interacción.
            </p>

            <p>
                La próxima semana pondremos a prueba estos
                conocimientos en el parcial.
            </p>

            <p>
                🚀 ¡Estamos listos para el parcial!
            </p>

        </section>

    </div>

</main>


<?php

require_once __DIR__ . "/../../../../includes/footer.php";

?>
