
<?php

require_once __DIR__ . "/../../../../includes/header.php";
require_once __DIR__ . "/../../../../includes/nav.php";

?>

<main>

    <div class="contenedor">

        <!-- ENCABEZADO -->

        <section class="pagina-grado">

            <h2>Semana 2</h2>

            <p>
                Diseño Web - Décimo
            </p>

            <p>
                <strong>Segundo Periodo</strong>
            </p>

            <p>
                🎯 Pseudoclases y pseudoelementos
            </p>

        </section>


        <!-- CONTENIDO -->

        <section class="informacion">

            <h2>📚 Contenido</h2>

            <p>
                En esta semana aprenderemos a utilizar
                pseudoclases y pseudoelementos para
                mejorar la interacción y presentación
                visual de una página web.
            </p>

        </section>


        <!-- PSEUDOCLASES -->

        <section class="informacion">

            <h2>🎯 ¿Qué es una pseudoclase?</h2>

            <p>
                Una pseudoclase permite aplicar estilos
                a un elemento dependiendo de su estado
                o posición.
            </p>

            <pre>
selector:pseudoclase
            </pre>

            <p>
                Algunas pseudoclases muy utilizadas son:
            </p>

            <ul>

                <li>:hover</li>
                <li>:focus</li>
                <li>:active</li>
                <li>:visited</li>
                <li>:first-child</li>
                <li>:last-child</li>
                <li>:nth-child()</li>

            </ul>

        </section>


        <!-- HOVER -->

        <section class="informacion">

            <h2>🖱️ :hover</h2>

            <p>
                Permite modificar la apariencia de un
                elemento cuando el cursor pasa sobre él.
            </p>

            <pre>
button:hover {

    background-color: black;

    color: white;

}
            </pre>

        </section>


        <!-- FOCUS -->

        <section class="informacion">

            <h2>⌨️ :focus</h2>

            <p>
                Se utiliza principalmente en formularios
                cuando un elemento recibe el foco.
            </p>

            <pre>
input:focus {

    border: 2px solid blue;

}
            </pre>

        </section>


        <!-- NTH CHILD -->

        <section class="informacion">

            <h2>🔢 :nth-child()</h2>

            <p>
                Permite seleccionar elementos según
                su posición dentro de un contenedor.
            </p>

            <pre>
li:nth-child(2) {

    color: red;

}
            </pre>

            <p>
                También podemos utilizar:
            </p>

            <pre>
:nth-child(odd)

:nth-child(even)
            </pre>

        </section>


        <!-- PSEUDOELEMENTOS -->

        <section class="informacion">

            <h2>✨ Pseudoelementos</h2>

            <p>
                Los pseudoelementos permiten modificar
                una parte específica de un elemento.
            </p>

            <pre>
selector::pseudoelemento
            </pre>

        </section>


        <!-- BEFORE -->

        <section class="informacion">

            <h2>⬅️ ::before</h2>

            <p>
                Permite insertar contenido antes del
                contenido de un elemento.
            </p>

            <pre>
h2::before {

    content: "★ ";

}
            </pre>

        </section>


        <!-- AFTER -->

        <section class="informacion">

            <h2>➡️ ::after</h2>

            <p>
                Permite insertar contenido después del
                contenido de un elemento.
            </p>

            <pre>
h2::after {

    content: " ✓";

}
            </pre>

        </section>


        <!-- FIRST LETTER -->

        <section class="informacion">

            <h2>🔤 ::first-letter</h2>

            <p>
                Permite modificar la primera letra
                de un párrafo.
            </p>

            <pre>
p::first-letter {

    font-size: 200%;

}
            </pre>

        </section>


        <!-- ACTIVIDAD -->

        <section class="informacion">

            <h2>🛠️ Actividad</h2>

            <h3>
                Laboratorio de pseudoclases
            </h3>

            <p>
                Cree una página web que contenga:
            </p>

            <ul>

                <li>Un menú de navegación.</li>

                <li>Tres botones.</li>

                <li>Una lista de cinco elementos.</li>

                <li>Tres tarjetas.</li>

                <li>Un formulario.</li>

                <li>Tres párrafos.</li>

            </ul>

            <h3>Aplicación de :hover</h3>

            <p>
                Haga que los botones cambien de
                apariencia cuando el cursor pase
                sobre ellos.
            </p>

            <h3>Aplicación de :focus</h3>

            <p>
                Haga que los campos del formulario
                cambien de apariencia al recibir
                el foco.
            </p>

            <h3>Aplicación de :nth-child()</h3>

            <p>
                Cambie el estilo de la segunda tarjeta
                utilizando :nth-child().
            </p>

            <h3>Aplicación de ::before y ::after</h3>

            <p>
                Agregue elementos decorativos a los
                títulos utilizando pseudoelementos.
            </p>

        </section>


        <!-- RETO -->

        <section class="informacion">

            <h2>⭐ Reto</h2>

            <p>
                Cree una tarjeta interactiva utilizando
                únicamente HTML y CSS.
            </p>

            <p>
                Cuando el usuario coloque el cursor
                sobre ella debe cambiar:
            </p>

            <ul>

                <li>El borde.</li>

                <li>La sombra.</li>

                <li>El color del título.</li>

                <li>Su tamaño.</li>

            </ul>

            <p>
                <strong>
                    No utilizar JavaScript.
                </strong>
            </p>

        </section>


        <!-- MATERIAL DE APOYO -->

        <section class="informacion">

            <h2>📖 Material de apoyo</h2>

            <p>
                Recuerde:
            </p>

            <pre>
Pseudoclase:

selector:hover


Pseudoelemento:

selector::before
            </pre>

            <p>
                Una pseudoclase representa un estado
                o condición del elemento.
            </p>

            <p>
                Un pseudoelemento permite trabajar
                con una parte específica del elemento.
            </p>

        </section>


        <!-- ENTREGA -->

        <section class="informacion">

            <h2>📤 Entrega</h2>

            <p>
                Organice el proyecto de la siguiente
                manera:
            </p>

            <pre>
semana-02-pseudoclases/
│
├── index.html
└── style.css
            </pre>

            <p>
                Comprima la carpeta en formato
                <strong>.zip</strong>.
            </p>

            <p>
                Nombre sugerido:
            </p>

            <pre>
apellido_nombre_pseudoclases.zip
            </pre>

            <form
                action="/especial/upload.php"
                method="post"
                enctype="multipart/form-data"
            >

                <label for="nombre">
                    Nombre del estudiante
                </label>

                <input
                    type="text"
                    id="nombre"
                    name="nombre"
                    required
                    placeholder="Escriba su nombre completo"
                >

                <label for="archivo">
                    Archivo de entrega
                </label>

                <input
                    type="file"
                    id="archivo"
                    name="archivo"
                    required
                    accept=".zip"
                >

                <input
                    type="hidden"
                    name="grado"
                    value="decimo"
                >

                <input
                    type="hidden"
                    name="asignatura"
                    value="diseno-web"
                >

                <input
                    type="hidden"
                    name="periodo"
                    value="segundo-periodo"
                >

                <input
                    type="hidden"
                    name="semana"
                    value="semana-02"
                >

                <button type="submit">
                    📤 Subir actividad
                </button>

            </form>

        </section>

    </div>

</main>


<?php

require_once __DIR__ . "/../../../../includes/footer.php";

?>
