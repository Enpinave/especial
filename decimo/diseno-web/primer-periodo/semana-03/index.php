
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

            <h2>Semana 3</h2>

            <p>
                Diseño Web - Décimo
            </p>

            <p class="horas">
                <strong>Primer Periodo</strong>
            </p>

        </section>


        <!-- ==========================================
             CONTENIDO
        =========================================== -->

        <section class="informacion">

            <h2>📚 Contenido</h2>

            <h3>¿Qué es el desarrollo web?</h3>

            <p>
                El desarrollo web comprende las tecnologías
                utilizadas para crear sitios y aplicaciones
                que funcionan mediante un navegador.
            </p>

            <p>
                Para comprender el desarrollo web debemos
                diferenciar dos grandes áreas:
                <strong>frontend</strong> y
                <strong>backend</strong>.
            </p>


            <h3>🌐 Frontend</h3>

            <p>
                El frontend corresponde a la parte de una
                página web que el usuario puede observar
                e interactuar directamente.
            </p>

            <p>
                Las principales tecnologías que estudiaremos
                en frontend son:
            </p>

            <ul>

                <li>
                    <strong>HTML:</strong>
                    estructura y contenido.
                </li>

                <li>
                    <strong>CSS:</strong>
                    apariencia y presentación.
                </li>

                <li>
                    <strong>JavaScript:</strong>
                    comportamiento e interacción.
                </li>

            </ul>


            <h3>🖥️ Backend</h3>

            <p>
                El backend corresponde a los procesos que
                se ejecutan en el servidor y que permiten
                manejar información, usuarios, archivos
                y datos.
            </p>

            <p>
                En nuestro curso utilizaremos posteriormente:
            </p>

            <ul>

                <li>
                    PHP
                </li>

                <li>
                    MySQL
                </li>

                <li>
                    XAMPP
                </li>

            </ul>


            <h3>Frontend y Backend trabajan juntos</h3>

            <p>
                Una aplicación web completa normalmente
                utiliza tanto tecnologías frontend como
                tecnologías backend.
            </p>

            <pre>
             USUARIO
                │
                ▼
           NAVEGADOR
                │
                │
          ┌─────┴─────┐
          │ FRONTEND  │
          │ HTML      │
          │ CSS       │
          │ JavaScript│
          └─────┬─────┘
                │
             INTERNET
                │
                ▼
          ┌───────────┐
          │  BACKEND  │
          │   PHP     │
          │  MySQL    │
          │  XAMPP    │
          └───────────┘
            </pre>

        </section>


        <!-- ==========================================
             MATERIAL DE APOYO
        =========================================== -->

        <section class="informacion">

            <h2>📖 Material de apoyo</h2>

            <h3>Comparación Frontend y Backend</h3>

            <table>

                <thead>

                    <tr>
                        <th>Frontend</th>
                        <th>Backend</th>
                    </tr>

                </thead>

                <tbody>

                    <tr>
                        <td>
                            Parte visible para el usuario.
                        </td>

                        <td>
                            Procesos que se ejecutan
                            en el servidor.
                        </td>
                    </tr>

                    <tr>
                        <td>
                            HTML
                        </td>

                        <td>
                            PHP
                        </td>
                    </tr>

                    <tr>
                        <td>
                            CSS
                        </td>

                        <td>
                            MySQL
                        </td>
                    </tr>

                    <tr>
                        <td>
                            JavaScript
                        </td>

                        <td>
                            XAMPP / servidor
                        </td>
                    </tr>

                </tbody>

            </table>


            <h3>HTML, CSS y JavaScript</h3>

            <p>
                Podemos comparar una página web con
                una casa:
            </p>

            <ul>

                <li>
                    <strong>HTML:</strong>
                    representa la estructura.
                </li>

                <li>
                    <strong>CSS:</strong>
                    representa la apariencia.
                </li>

                <li>
                    <strong>JavaScript:</strong>
                    permite agregar comportamiento.
                </li>

            </ul>


            <h3>Ejemplo sencillo</h3>

            <p>
                Una página que muestra un botón utiliza
                HTML para crear el botón.
            </p>

            <p>
                CSS puede modificar su apariencia.
            </p>

            <p>
                JavaScript puede hacer que el botón
                responda a una acción del usuario.
            </p>


            <h3>💡 Recuerde</h3>

            <p>
                <strong>
                    HTML no es un lenguaje de programación.
                </strong>
            </p>

            <p>
                HTML es un lenguaje de marcado utilizado
                para estructurar el contenido de una
                página web.
            </p>

            <p>
                CSS se utiliza para definir su presentación
                y JavaScript permite agregar comportamiento.
            </p>

        </section>


        <!-- ==========================================
             ACTIVIDAD
        =========================================== -->

        <section class="informacion">

            <h2>🛠️ Actividad</h2>

            <h3>
                Reto: Mi primera página frontend
            </h3>

            <p>
                Construya una página web personal utilizando
                HTML5 y elementos semánticos.
            </p>


            <h3>La página debe contener</h3>

            <ul>

                <li>
                    Un <strong>header</strong>.
                </li>

                <li>
                    Un <strong>nav</strong>.
                </li>

                <li>
                    Un <strong>main</strong>.
                </li>

                <li>
                    Una <strong>section</strong>.
                </li>

                <li>
                    Mínimo un <strong>article</strong>.
                </li>

                <li>
                    Un <strong>aside</strong>.
                </li>

                <li>
                    Un <strong>footer</strong>.
                </li>

            </ul>


            <h3>Contenido de la página</h3>

            <p>
                Incluya información como:
            </p>

            <ul>

                <li>
                    Nombre del estudiante.
                </li>

                <li>
                    Curso.
                </li>

                <li>
                    Hobbies o intereses.
                </li>

                <li>
                    Una descripción personal.
                </li>

                <li>
                    Qué espera aprender en Diseño Web.
                </li>

            </ul>


            <h3>Actividad de análisis</h3>

            <p>
                Después de construir la página,
                identifique qué elementos pertenecen
                al frontend.
            </p>

            <p>
                Escriba en un comentario HTML:
            </p>

            <pre>
&lt;!--
HTML:
____________________________

CSS:
____________________________

JavaScript:
____________________________

Backend:
____________________________
--&gt;
            </pre>


            <h3>⭐ Reto adicional</h3>

            <p>
                Agregue una segunda sección con tres
                artículos relacionados con actividades,
                gustos o proyectos del estudiante.
            </p>


            <h3>Condiciones</h3>

            <ul>

                <li>
                    Utilizar HTML5.
                </li>

                <li>
                    Utilizar etiquetas semánticas.
                </li>

                <li>
                    No utilizar CSS todavía.
                </li>

                <li>
                    No utilizar JavaScript.
                </li>

                <li>
                    Guardar el archivo como
                    <strong>index.html</strong>.
                </li>

            </ul>

        </section>


        <!-- ==========================================
             ENTREGA
        =========================================== -->

        <section class="informacion">

            <h2>📤 Entrega</h2>

            <p>
                Antes de realizar la entrega, abra
                el archivo en un navegador y compruebe
                que funciona correctamente.
            </p>

            <p>
                Debe entregar:
            </p>

            <ul>

                <li>
                    <strong>index.html</strong>
                </li>

            </ul>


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
                    Seleccione el archivo
                </label>

                <input
                    type="file"
                    id="archivo"
                    name="archivo"
                    required
                    accept=".html"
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
                    value="primer-periodo"
                >

                <input
                    type="hidden"
                    name="semana"
                    value="semana-03"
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
