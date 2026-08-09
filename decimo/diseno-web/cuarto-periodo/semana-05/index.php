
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

            <h2>Cuarto Periodo - Semana 5</h2>

            <p>
                Diseño Web - Décimo
            </p>

            <p>
                📝 Formularios e interacción con JavaScript
            </p>

        </section>


        <!-- ==========================================
             INTRODUCCIÓN
        =========================================== -->

        <section class="informacion">

            <h2>📚 Introducción</h2>

            <p>
                Después de realizar el parcial, retomaremos
                nuestro proyecto web para agregar nuevas
                funcionalidades.
            </p>

            <p>
                En esta semana aprenderemos a utilizar
                formularios HTML y a obtener los datos
                ingresados por el usuario mediante
                JavaScript.
            </p>

            <p>
                Esto permitirá que nuestras páginas comiencen
                a comportarse como aplicaciones interactivas.
            </p>

        </section>


        <!-- ==========================================
             OBJETIVOS
        =========================================== -->

        <section class="informacion">

            <h2>🎯 Objetivos</h2>

            <ul>

                <li>
                    Crear formularios HTML.
                </li>

                <li>
                    Utilizar diferentes tipos de input.
                </li>

                <li>
                    Utilizar etiquetas label.
                </li>

                <li>
                    Obtener valores mediante JavaScript.
                </li>

                <li>
                    Responder al evento submit.
                </li>

                <li>
                    Validar información básica.
                </li>

                <li>
                    Mostrar resultados dentro de la página.
                </li>

            </ul>

        </section>


        <!-- ==========================================
             FORMULARIOS
        =========================================== -->

        <section class="informacion">

            <h2>📋 ¿Qué es un formulario?</h2>

            <p>
                Un formulario permite recopilar información
                introducida por el usuario.
            </p>

            <p>
                Algunos elementos habituales son:
            </p>

            <ul>

                <li>
                    input
                </li>

                <li>
                    label
                </li>

                <li>
                    select
                </li>

                <li>
                    textarea
                </li>

                <li>
                    button
                </li>

            </ul>

        </section>


        <!-- ==========================================
             TIPOS DE INPUT
        =========================================== -->

        <section class="informacion">

            <h2>⌨️ Tipos de input</h2>

<pre>
&lt;input type="text"&gt;

&lt;input type="number"&gt;

&lt;input type="email"&gt;

&lt;input type="password"&gt;

&lt;input type="date"&gt;
</pre>

            <p>
                Cada tipo permite recoger diferentes clases
                de información.
            </p>

        </section>


        <!-- ==========================================
             LABEL
        =========================================== -->

        <section class="informacion">

            <h2>🏷️ Label</h2>

            <p>
                La etiqueta <strong>label</strong> identifica
                el campo que debe completar el usuario.
            </p>

<pre>
&lt;label for="nombre"&gt;
    Nombre:
&lt;/label&gt;

&lt;input
    type="text"
    id="nombre"
&gt;
</pre>

            <p>
                El atributo <strong>for</strong> debe
                coincidir con el <strong>id</strong> del
                campo.
            </p>

        </section>


        <!-- ==========================================
             EJEMPLO FORMULARIO
        =========================================== -->

        <section class="informacion">

            <h2>💻 Ejemplo</h2>

<pre>
&lt;form id="formulario"&gt;

    &lt;label for="nombre"&gt;
        Nombre:
    &lt;/label&gt;

    &lt;input
        type="text"
        id="nombre"
    &gt;

    &lt;label for="edad"&gt;
        Edad:
    &lt;/label&gt;

    &lt;input
        type="number"
        id="edad"
    &gt;

    &lt;button type="submit"&gt;
        Enviar
    &lt;/button&gt;

&lt;/form&gt;

&lt;p id="resultado"&gt;&lt;/p&gt;
</pre>

        </section>


        <!-- ==========================================
             JAVASCRIPT
        =========================================== -->

        <section class="informacion">

            <h2>⚙️ Obtener datos con JavaScript</h2>

            <p>
                Podemos obtener el valor de un campo
                utilizando:
            </p>

<pre>
const nombre =
    document.getElementById("nombre").value;
</pre>

            <p>
                La propiedad <strong>value</strong> contiene
                la información escrita por el usuario.
            </p>

        </section>


        <!-- ==========================================
             EVENTO SUBMIT
        =========================================== -->

        <section class="informacion">

            <h2>📨 Evento submit</h2>

            <p>
                Cuando el usuario envía un formulario se
                produce el evento <strong>submit</strong>.
            </p>

<pre>
const formulario =
    document.getElementById("formulario");

formulario.addEventListener(
    "submit",
    function(event) {

        event.preventDefault();

        console.log("Formulario enviado");

    }
);
</pre>

            <p>
                <strong>preventDefault()</strong> evita que
                el navegador recargue la página
                automáticamente.
            </p>

        </section>


        <!-- ==========================================
             MOSTRAR RESULTADO
        =========================================== -->

        <section class="informacion">

            <h2>📢 Mostrar información</h2>

            <p>
                Podemos utilizar el DOM para mostrar
                información al usuario.
            </p>

<pre>
const resultado =
    document.getElementById("resultado");

resultado.textContent =
    "Hola " + nombre;
</pre>

        </section>


        <!-- ==========================================
             VALIDACIÓN
        =========================================== -->

        <section class="informacion">

            <h2>✅ Validación básica</h2>

            <p>
                Podemos comprobar si el usuario escribió
                información antes de continuar.
            </p>

<pre>
if (nombre === "") {

    resultado.textContent =
        "Debe escribir su nombre";

} else {

    resultado.textContent =
        "Bienvenido " + nombre;

}
</pre>

        </section>


        <!-- ==========================================
             ACTIVIDAD 1
        =========================================== -->

        <section class="informacion">

            <h2>🛠️ Actividad 1 — Formulario básico</h2>

            <p>
                Crea un formulario que solicite:
            </p>

            <ul>

                <li>
                    Nombre.
                </li>

                <li>
                    Edad.
                </li>

                <li>
                    Curso.
                </li>

            </ul>

            <p>
                Agrega un botón para enviar la información.
            </p>

        </section>


        <!-- ==========================================
             ACTIVIDAD 2
        =========================================== -->

        <section class="informacion">

            <h2>🛠️ Actividad 2 — JavaScript</h2>

            <p>
                Utiliza JavaScript para obtener los datos
                del formulario.
            </p>

            <p>
                Cuando el usuario pulse el botón, muestra
                sus datos dentro de la página.
            </p>

        </section>


        <!-- ==========================================
             ACTIVIDAD 3
        =========================================== -->

        <section class="informacion">

            <h2>🛠️ Actividad 3 — Validación</h2>

            <p>
                Modifica el formulario para comprobar que
                el nombre no esté vacío.
            </p>

            <p>
                Si está vacío, muestra un mensaje indicando
                que debe completar el campo.
            </p>

        </section>


        <!-- ==========================================
             ACTIVIDAD 4
        =========================================== -->

        <section class="informacion">

            <h2>🛠️ Actividad 4 — Promedio</h2>

            <p>
                Agrega tres campos para ingresar notas:
            </p>

<pre>
nota1
nota2
nota3
</pre>

            <p>
                Al enviar el formulario, calcula el promedio
                y muestra el resultado.
            </p>

        </section>


        <!-- ==========================================
             RETO
        =========================================== -->

        <section class="informacion">

            <h2>🚀 Reto de la semana</h2>

            <p>
                Integra un formulario relacionado con tu
                proyecto del cuarto periodo.
            </p>

            <p>
                El formulario debe:
            </p>

            <ul>

                <li>
                    ☐ Tener mínimo tres campos.
                </li>

                <li>
                    ☐ Utilizar label.
                </li>

                <li>
                    ☐ Tener un botón.
                </li>

                <li>
                    ☐ Utilizar el evento submit.
                </li>

                <li>
                    ☐ Obtener los valores con JavaScript.
                </li>

                <li>
                    ☐ Validar al menos un campo.
                </li>

                <li>
                    ☐ Mostrar un resultado en pantalla.
                </li>

            </ul>

        </section>


        <!-- ==========================================
             INTEGRACIÓN
        =========================================== -->

        <section class="informacion">

            <h2>🔗 Integración con el proyecto</h2>

            <p>
                El formulario debe integrarse con la
                aplicación que comenzaste a construir
                antes del parcial.
            </p>

            <p>
                No crees un proyecto completamente separado.
                La idea es continuar mejorando el proyecto
                iniciado durante las semanas anteriores.
            </p>

        </section>


        <!-- ==========================================
             ESTRUCTURA
        =========================================== -->

        <section class="informacion">

            <h2>📁 Estructura del proyecto</h2>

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

        </section>


        <!-- ==========================================
             LISTA DE VERIFICACIÓN
        =========================================== -->

        <section class="informacion">

            <h2>✅ Lista de verificación</h2>

            <ul>

                <li>
                    ☐ Creé un formulario.
                </li>

                <li>
                    ☐ Utilicé label.
                </li>

                <li>
                    ☐ Utilicé diferentes tipos de input.
                </li>

                <li>
                    ☐ Utilicé un botón submit.
                </li>

                <li>
                    ☐ Utilicé addEventListener().
                </li>

                <li>
                    ☐ Utilicé preventDefault().
                </li>

                <li>
                    ☐ Obtuve los valores con value.
                </li>

                <li>
                    ☐ Utilicé una condición.
                </li>

                <li>
                    ☐ Mostré información utilizando el DOM.
                </li>

                <li>
                    ☐ Integré el formulario a mi proyecto.
                </li>

            </ul>

        </section>


        <!-- ==========================================
             CONCLUSIÓN
        =========================================== -->

        <section class="informacion">

            <h2>🏁 Conclusión</h2>

            <p>
                En esta semana aprendimos a recibir
                información del usuario mediante formularios
                y a procesarla utilizando JavaScript.
            </p>

            <p>
                Nuestra aplicación comienza a recibir datos
                reales y responder a ellos.
            </p>

            <p>
                En la siguiente semana continuaremos
                agregando funcionalidades para convertir
                nuestro proyecto en una aplicación más
                completa.
            </p>

            <p>
                🚀 ¡Seguimos construyendo!
            </p>

        </section>

    </div>

</main>


<?php

require_once __DIR__ . "/../../../../includes/footer.php";

?>
