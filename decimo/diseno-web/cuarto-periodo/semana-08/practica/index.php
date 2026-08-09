
<?php

require_once __DIR__ . "/../../../../../includes/header.php";
require_once __DIR__ . "/../../../../../includes/nav.php";

?>

<main>

    <div class="contenedor">

        <!-- ==========================================
             ENCABEZADO
        =========================================== -->

        <section class="pagina-grado">

            <h2>Cuarto Periodo - Semana 8</h2>

            <p>
                Diseño Web - Décimo
            </p>

            <p>
                💻 Evaluación Acumulativa Práctica
            </p>

        </section>


        <!-- ==========================================
             PRESENTACIÓN
        =========================================== -->

        <section class="informacion">

            <h2>🏆 Evaluación práctica</h2>

            <p>
                En esta actividad demostrarás los
                conocimientos adquiridos durante el cuarto
                periodo.
            </p>

            <p>
                Deberás desarrollar una pequeña aplicación
                web utilizando:
            </p>

            <ul>

                <li>
                    <strong>HTML</strong>
                </li>

                <li>
                    <strong>CSS</strong>
                </li>

                <li>
                    <strong>JavaScript</strong>
                </li>

            </ul>

        </section>


        <!-- ==========================================
             SITUACIÓN
        =========================================== -->

        <section class="informacion">

            <h2>📋 Situación problema</h2>

            <p>
                Una institución educativa necesita una
                pequeña aplicación web para registrar
                información de sus estudiantes.
            </p>

            <p>
                Tu misión será desarrollar una interfaz
                que permita ingresar los datos de un
                estudiante y mostrarlos dinámicamente
                en la página.
            </p>

        </section>


        <!-- ==========================================
             PRODUCTO
        =========================================== -->

        <section class="informacion">

            <h2>💻 Producto esperado</h2>

            <p>
                Debes construir una aplicación llamada:
            </p>

            <h3>
                📚 Registro de estudiantes
            </h3>

            <p>
                La aplicación deberá permitir agregar
                estudiantes a una lista.
            </p>

        </section>


        <!-- ==========================================
             PARTE 1 — HTML
        =========================================== -->

        <section class="informacion">

            <h2>🌐 Parte 1 — HTML</h2>

            <p>
                Crea una página utilizando HTML semántico.
            </p>

            <p>
                Debes utilizar como mínimo:
            </p>

            <ul>

                <li>
                    header
                </li>

                <li>
                    nav
                </li>

                <li>
                    main
                </li>

                <li>
                    section
                </li>

                <li>
                    footer
                </li>

            </ul>

            <p>
                Incluye un título para la aplicación y una
                descripción.
            </p>

        </section>


        <!-- ==========================================
             PARTE 2 — FORMULARIO
        =========================================== -->

        <section class="informacion">

            <h2>📝 Parte 2 — Formulario</h2>

            <p>
                Crea un formulario que permita ingresar:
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
                Cada campo debe tener su correspondiente
                etiqueta <strong>label</strong>.
            </p>

        </section>


        <!-- ==========================================
             PARTE 3 — CSS
        =========================================== -->

        <section class="informacion">

            <h2>🎨 Parte 3 — CSS</h2>

            <p>
                Crea un archivo externo:
            </p>

<pre>
css/estilos.css
</pre>

            <p>
                Aplica estilos para que la aplicación
                tenga una apariencia organizada.
            </p>

            <p>
                Debes utilizar como mínimo:
            </p>

            <ul>

                <li>
                    Colores.
                </li>

                <li>
                    Tipografía.
                </li>

                <li>
                    Márgenes.
                </li>

                <li>
                    Espaciado interno.
                </li>

                <li>
                    Bordes.
                </li>

                <li>
                    Estilos para botones.
                </li>

            </ul>

        </section>


        <!-- ==========================================
             PARTE 4 — JAVASCRIPT
        =========================================== -->

        <section class="informacion">

            <h2>⚙️ Parte 4 — JavaScript</h2>

            <p>
                Crea:
            </p>

<pre>
js/script.js
</pre>

            <p>
                Utiliza JavaScript para procesar la
                información del formulario.
            </p>

        </section>


        <!-- ==========================================
             PARTE 5 — VARIABLES
        =========================================== -->

        <section class="informacion">

            <h2>📦 Parte 5 — Variables</h2>

            <p>
                Debes obtener y almacenar los datos
                introducidos por el usuario utilizando
                variables.
            </p>

            <p>
                Por ejemplo:
            </p>

<pre>
let nombre;

let edad;

let curso;

let nota;
</pre>

        </section>


        <!-- ==========================================
             PARTE 6 — VALIDACIÓN
        =========================================== -->

        <section class="informacion">

            <h2>✅ Parte 6 — Validación</h2>

            <p>
                Antes de agregar un estudiante debes
                comprobar que los datos sean correctos.
            </p>

            <p>
                Como mínimo:
            </p>

            <ul>

                <li>
                    El nombre no puede estar vacío.
                </li>

                <li>
                    La edad debe ser válida.
                </li>

                <li>
                    La nota debe estar entre 0 y 5.
                </li>

            </ul>

        </section>


        <!-- ==========================================
             PARTE 7 — FUNCIÓN
        =========================================== -->

        <section class="informacion">

            <h2>🧩 Parte 7 — Función</h2>

            <p>
                Crea al menos una función para procesar
                la información.
            </p>

            <p>
                Por ejemplo:
            </p>

<pre>
function agregarEstudiante() {

    // Código

}
</pre>

        </section>


        <!-- ==========================================
             PARTE 8 — DOM
        =========================================== -->

        <section class="informacion">

            <h2>🌳 Parte 8 — Manipulación del DOM</h2>

            <p>
                Cuando el usuario registre un estudiante,
                la información debe aparecer dinámicamente
                en la página.
            </p>

            <p>
                Puedes utilizar:
            </p>

<pre>
document.createElement()

appendChild()

textContent
</pre>

        </section>


        <!-- ==========================================
             PARTE 9 — ELIMINAR
        =========================================== -->

        <section class="informacion">

            <h2>🗑️ Parte 9 — Eliminar registros</h2>

            <p>
                Cada estudiante registrado debe tener un
                botón que permita eliminarlo de la lista.
            </p>

            <p>
                Al pulsar el botón, el registro debe
                desaparecer de la página.
            </p>

        </section>


        <!-- ==========================================
             PARTE 10 — CONDICIONAL
        =========================================== -->

        <section class="informacion">

            <h2>🔀 Parte 10 — Condicional</h2>

            <p>
                Utiliza un condicional para determinar
                si el estudiante aprobó.
            </p>

            <p>
                La condición será:
            </p>

<pre>
nota >= 3
</pre>

            <p>
                Si cumple la condición, muestra:
            </p>

<pre>
Aprobado
</pre>

            <p>
                De lo contrario:
            </p>

<pre>
No aprobado
</pre>

        </section>


        <!-- ==========================================
             ESTRUCTURA
        =========================================== -->

        <section class="informacion">

            <h2>📁 Estructura obligatoria</h2>

<pre>
registro-estudiantes/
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
             REQUISITOS MÍNIMOS
        =========================================== -->

        <section class="informacion">

            <h2>📋 Requisitos mínimos</h2>

            <ul>

                <li>
                    ☐ HTML semántico.
                </li>

                <li>
                    ☐ Formulario funcional.
                </li>

                <li>
                    ☐ CSS externo.
                </li>

                <li>
                    ☐ JavaScript externo.
                </li>

                <li>
                    ☐ Variables.
                </li>

                <li>
                    ☐ Función.
                </li>

                <li>
                    ☐ Condicional.
                </li>

                <li>
                    ☐ Evento.
                </li>

                <li>
                    ☐ Validación.
                </li>

                <li>
                    ☐ Manipulación del DOM.
                </li>

                <li>
                    ☐ Creación dinámica de elementos.
                </li>

                <li>
                    ☐ Eliminación de registros.
                </li>

                <li>
                    ☐ Aplicación funcionando.
                </li>

            </ul>

        </section>


        <!-- ==========================================
             RÚBRICA
        =========================================== -->

        <section class="informacion">

            <h2>📊 Rúbrica de evaluación</h2>

            <ul>

                <li>
                    <strong>HTML — 20%</strong><br>
                    Estructura y semántica.
                </li>

                <li>
                    <strong>CSS — 20%</strong><br>
                    Diseño y presentación.
                </li>

                <li>
                    <strong>JavaScript — 30%</strong><br>
                    Variables, funciones, eventos y
                    condicionales.
                </li>

                <li>
                    <strong>DOM y funcionalidad — 20%</strong><br>
                    Registro, visualización y eliminación.
                </li>

                <li>
                    <strong>Organización — 10%</strong><br>
                    Archivos, carpetas y funcionamiento.
                </li>

            </ul>

        </section>


        <!-- ==========================================
             PRUEBAS
        =========================================== -->

        <section class="informacion">

            <h2>🧪 Pruebas antes de entregar</h2>

            <p>
                Comprueba lo siguiente:
            </p>

            <ul>

                <li>
                    ☐ ¿Puedo registrar un estudiante?
                </li>

                <li>
                    ☐ ¿Los datos aparecen correctamente?
                </li>

                <li>
                    ☐ ¿La validación funciona?
                </li>

                <li>
                    ☐ ¿La nota determina correctamente
                    si aprobó?
                </li>

                <li>
                    ☐ ¿Puedo eliminar un registro?
                </li>

                <li>
                    ☐ ¿La página funciona sin errores?
                </li>

            </ul>

        </section>


        <!-- ==========================================
             ENTREGA
        =========================================== -->

        <section class="informacion">

            <h2>📤 Entrega</h2>

            <p>
                Entrega la carpeta completa del proyecto.
            </p>

            <p>
                Verifica que las carpetas
                <strong>css</strong> y <strong>js</strong>
                contengan sus respectivos archivos.
            </p>

            <p>
                El proyecto debe funcionar correctamente
                al abrir <strong>index.html</strong>.
            </p>

        </section>


        <!-- ==========================================
             VALORACIÓN
        =========================================== -->

        <section class="informacion">

            <h2>📈 Escala de valoración</h2>

            <ul>

                <li>
                    <strong>Superior:</strong>
                    4.6 – 5.0
                </li>

                <li>
                    <strong>Alto:</strong>
                    4.0 – 4.59
                </li>

                <li>
                    <strong>Básico:</strong>
                    3.3 – 3.9
                </li>

                <li>
                    <strong>Bajo:</strong>
                    0 – 3.29
                </li>

            </ul>

        </section>


        <!-- ==========================================
             CIERRE
        =========================================== -->

        <section class="informacion">

            <h2>🎓 Final de Diseño Web - Décimo</h2>

            <p>
                Esta evaluación integra los principales
                conocimientos trabajados durante el año:
                HTML, CSS y JavaScript.
            </p>

            <p>
                El objetivo no es solamente que la página
                se vea bien, sino demostrar que puedes
                construir una aplicación que reciba,
                procese y muestre información.
            </p>

            <p>
                🚀 ¡Felicitaciones por llegar hasta aquí!
            </p>

        </section>

    </div>

</main>


<?php

require_once __DIR__ . "/../../../../../includes/footer.php";

?>
