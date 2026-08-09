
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

            <h2>Cuarto Periodo - Semana 6</h2>

            <p>
                Diseño Web - Décimo
            </p>

            <p>
                🔧 Validación y manipulación dinámica del DOM
            </p>

        </section>


        <!-- ==========================================
             INTRODUCCIÓN
        =========================================== -->

        <section class="informacion">

            <h2>📚 Introducción</h2>

            <p>
                En la Semana 5 aprendimos a crear formularios
                y obtener los datos introducidos por el usuario.
            </p>

            <p>
                Ahora aprenderemos a validar esos datos y a
                modificar dinámicamente el contenido de la
                página utilizando JavaScript.
            </p>

            <p>
                De esta manera nuestra aplicación podrá
                responder mejor a las acciones del usuario.
            </p>

        </section>


        <!-- ==========================================
             OBJETIVOS
        =========================================== -->

        <section class="informacion">

            <h2>🎯 Objetivos</h2>

            <ul>

                <li>
                    Comprender la importancia de validar
                    información.
                </li>

                <li>
                    Utilizar validaciones con JavaScript.
                </li>

                <li>
                    Utilizar condiciones para controlar
                    formularios.
                </li>

                <li>
                    Modificar elementos del DOM.
                </li>

                <li>
                    Crear elementos HTML desde JavaScript.
                </li>

                <li>
                    Agregar y eliminar elementos
                    dinámicamente.
                </li>

                <li>
                    Integrar estas técnicas al proyecto.
                </li>

            </ul>

        </section>


        <!-- ==========================================
             VALIDACIÓN
        =========================================== -->

        <section class="informacion">

            <h2>✅ ¿Qué es validar?</h2>

            <p>
                Validar significa comprobar que la información
                ingresada por el usuario cumple determinadas
                condiciones antes de utilizarla.
            </p>

            <p>
                Por ejemplo:
            </p>

            <ul>

                <li>
                    Que un nombre no esté vacío.
                </li>

                <li>
                    Que una edad sea un número válido.
                </li>

                <li>
                    Que una nota esté dentro del rango
                    permitido.
                </li>

                <li>
                    Que un correo tenga un formato válido.
                </li>

            </ul>

        </section>


        <!-- ==========================================
             VALIDACIÓN DE TEXTO
        =========================================== -->

        <section class="informacion">

            <h2>🔤 Validar texto</h2>

            <p>
                Podemos comprobar si un campo está vacío.
            </p>

<pre>
if (nombre.trim() === "") {

    mensaje.textContent =
        "Debe escribir su nombre";

} else {

    mensaje.textContent =
        "Nombre correcto";

}
</pre>

            <p>
                <strong>trim()</strong> permite eliminar
                espacios innecesarios al principio y al final
                del texto.
            </p>

        </section>


        <!-- ==========================================
             VALIDACIÓN NUMÉRICA
        =========================================== -->

        <section class="informacion">

            <h2>🔢 Validar números</h2>

            <p>
                Podemos comprobar que una nota se encuentre
                dentro de un rango.
            </p>

<pre>
let nota = Number(
    document.getElementById("nota").value
);

if (nota &lt; 0 || nota &gt; 5) {

    mensaje.textContent =
        "La nota debe estar entre 0 y 5";

}
</pre>

            <p>
                La función <strong>Number()</strong> permite
                convertir el valor obtenido del formulario
                en un número.
            </p>

        </section>


        <!-- ==========================================
             OPERADORES LÓGICOS
        =========================================== -->

        <section class="informacion">

            <h2>🧠 Operadores lógicos</h2>

            <p>
                Los operadores lógicos permiten combinar
                condiciones.
            </p>

<pre>
&&   AND

||   OR

!    NOT
</pre>

            <p>
                Ejemplo:
            </p>

<pre>
if (
    edad &gt;= 14 &&
    edad &lt;= 18
) {

    mensaje.textContent =
        "Edad válida";

}
</pre>

        </section>


        <!-- ==========================================
             CREAR ELEMENTOS
        =========================================== -->

        <section class="informacion">

            <h2>🏗️ Crear elementos con JavaScript</h2>

            <p>
                JavaScript puede crear nuevos elementos HTML
                utilizando:
            </p>

<pre>
document.createElement();
</pre>

            <p>
                Ejemplo:
            </p>

<pre>
const parrafo =
    document.createElement("p");

parrafo.textContent =
    "Nuevo contenido";

document.body.appendChild(parrafo);
</pre>

        </section>


        <!-- ==========================================
             AGREGAR CONTENIDO
        =========================================== -->

        <section class="informacion">

            <h2>➕ Agregar elementos</h2>

            <p>
                Podemos agregar elementos a un contenedor.
            </p>

<pre>
const lista =
    document.getElementById("lista");

const elemento =
    document.createElement("li");

elemento.textContent =
    "Nuevo elemento";

lista.appendChild(elemento);
</pre>

        </section>


        <!-- ==========================================
             ELIMINAR ELEMENTOS
        =========================================== -->

        <section class="informacion">

            <h2>🗑️ Eliminar elementos</h2>

            <p>
                También podemos eliminar elementos del DOM.
            </p>

<pre>
elemento.remove();
</pre>

            <p>
                Esto permite crear interfaces dinámicas en
                las que el contenido puede aparecer o
                desaparecer según las acciones del usuario.
            </p>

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
&lt;input
    type="text"
    id="nombre"
    placeholder="Nombre"
&gt;

&lt;button id="agregar"&gt;
    Agregar
&lt;/button&gt;

&lt;ul id="lista"&gt;&lt;/ul&gt;
</pre>

            <p>
                JavaScript:
            </p>

<pre>
const nombre =
    document.getElementById("nombre");

const boton =
    document.getElementById("agregar");

const lista =
    document.getElementById("lista");

boton.addEventListener(
    "click",
    function() {

        if (nombre.value.trim() === "") {

            alert("Escriba un nombre");

            return;

        }

        const elemento =
            document.createElement("li");

        elemento.textContent =
            nombre.value;

        lista.appendChild(elemento);

        nombre.value = "";

    }
);
</pre>

        </section>


        <!-- ==========================================
             ACTIVIDAD 1
        =========================================== -->

        <section class="informacion">

            <h2>🛠️ Actividad 1 — Validación</h2>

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
                    Nota.
                </li>

            </ul>

            <p>
                Valida que:
            </p>

            <ul>

                <li>
                    El nombre no esté vacío.
                </li>

                <li>
                    La edad sea válida.
                </li>

                <li>
                    La nota esté entre 0 y 5.
                </li>

            </ul>

        </section>


        <!-- ==========================================
             ACTIVIDAD 2
        =========================================== -->

        <section class="informacion">

            <h2>🛠️ Actividad 2 — Lista dinámica</h2>

            <p>
                Crea un campo de texto y un botón.
            </p>

            <p>
                Cada vez que el usuario escriba un dato y
                pulse el botón, debe aparecer un nuevo
                elemento dentro de una lista.
            </p>

        </section>


        <!-- ==========================================
             ACTIVIDAD 3
        =========================================== -->

        <section class="informacion">

            <h2>🛠️ Actividad 3 — Eliminar elementos</h2>

            <p>
                Modifica la actividad anterior para que cada
                elemento de la lista tenga un botón
                <strong>Eliminar</strong>.
            </p>

            <p>
                Al pulsar el botón, el elemento debe
                desaparecer de la lista.
            </p>

        </section>


        <!-- ==========================================
             ACTIVIDAD 4
        =========================================== -->

        <section class="informacion">

            <h2>🛠️ Actividad 4 — Proyecto</h2>

            <p>
                Integra una funcionalidad dinámica a tu
                proyecto del cuarto periodo.
            </p>

            <p>
                Por ejemplo:
            </p>

            <ul>

                <li>
                    Agregar estudiantes.
                </li>

                <li>
                    Agregar productos.
                </li>

                <li>
                    Agregar tareas.
                </li>

                <li>
                    Agregar actividades.
                </li>

                <li>
                    Agregar registros.
                </li>

            </ul>

        </section>


        <!-- ==========================================
             RETO
        =========================================== -->

        <section class="informacion">

            <h2>🚀 Reto de la semana</h2>

            <p>
                Convierte una parte de tu proyecto en una
                interfaz dinámica.
            </p>

            <p>
                El usuario debe poder:
            </p>

            <ol>

                <li>
                    Introducir información.
                </li>

                <li>
                    Validar la información.
                </li>

                <li>
                    Agregar información a la página.
                </li>

                <li>
                    Visualizar los registros.
                </li>

                <li>
                    Eliminar al menos un registro.
                </li>

            </ol>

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
                    ☐ Validé campos de formulario.
                </li>

                <li>
                    ☐ Utilicé trim().
                </li>

                <li>
                    ☐ Utilicé Number().
                </li>

                <li>
                    ☐ Utilicé operadores lógicos.
                </li>

                <li>
                    ☐ Utilicé createElement().
                </li>

                <li>
                    ☐ Utilicé appendChild().
                </li>

                <li>
                    ☐ Agregué elementos dinámicamente.
                </li>

                <li>
                    ☐ Eliminé elementos dinámicamente.
                </li>

                <li>
                    ☐ Integré la funcionalidad al proyecto.
                </li>

                <li>
                    ☐ Probé la aplicación.
                </li>

            </ul>

        </section>


        <!-- ==========================================
             CONCLUSIÓN
        =========================================== -->

        <section class="informacion">

            <h2>🏁 Conclusión</h2>

            <p>
                En esta semana aprendimos a validar la
                información proporcionada por el usuario y a
                modificar dinámicamente nuestra página.
            </p>

            <p>
                Con estas herramientas podemos comenzar a
                construir aplicaciones web mucho más
                interactivas.
            </p>

            <p>
                En la siguiente semana continuaremos
                mejorando nuestro proyecto y agregaremos
                nuevas funcionalidades.
            </p>

            <p>
                🚀 ¡Nuestra aplicación sigue creciendo!
            </p>

        </section>

    </div>

</main>


<?php

require_once __DIR__ . "/../../../../includes/footer.php";

?>
