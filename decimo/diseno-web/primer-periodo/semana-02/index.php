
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

            <h2>Semana 2</h2>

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

            <p>
                En esta semana aprenderemos a organizar
                correctamente una página web utilizando
                HTML semántico.
            </p>

            <h3>¿Qué es HTML semántico?</h3>

            <p>
                HTML semántico utiliza elementos que
                describen claramente el significado y
                la función del contenido de una página.
            </p>

            <h3>Principales elementos</h3>

            <ul>

                <li>
                    <strong>&lt;header&gt;</strong> —
                    encabezado de una página o sección.
                </li>

                <li>
                    <strong>&lt;nav&gt;</strong> —
                    navegación principal.
                </li>

                <li>
                    <strong>&lt;main&gt;</strong> —
                    contenido principal.
                </li>

                <li>
                    <strong>&lt;section&gt;</strong> —
                    sección temática.
                </li>

                <li>
                    <strong>&lt;article&gt;</strong> —
                    contenido independiente.
                </li>

                <li>
                    <strong>&lt;aside&gt;</strong> —
                    contenido complementario.
                </li>

                <li>
                    <strong>&lt;footer&gt;</strong> —
                    pie de página o sección.
                </li>

            </ul>


            <h3>¿Por qué utilizar HTML semántico?</h3>

            <ul>

                <li>
                    Permite organizar mejor el contenido.
                </li>

                <li>
                    Facilita la lectura del código.
                </li>

                <li>
                    Mejora la accesibilidad.
                </li>

                <li>
                    Ayuda a los motores de búsqueda
                    a comprender la página.
                </li>

                <li>
                    Facilita el mantenimiento
                    del proyecto.
                </li>

            </ul>

        </section>


        <!-- ==========================================
             ACTIVIDAD
        =========================================== -->

        <section class="informacion">

            <h2>🛠️ Actividad</h2>

            <h3>Reto: página web de un colegio</h3>

            <p>
                Construya una página web para un colegio
                utilizando correctamente los elementos
                semánticos de HTML.
            </p>

            <p>
                La página debe representar la estructura
                de un sitio web real.
            </p>


            <h3>La página debe contener</h3>

            <ul>

                <li>
                    Un <strong>header</strong> con el nombre
                    del colegio.
                </li>

                <li>
                    Un <strong>nav</strong> con mínimo
                    tres enlaces.
                </li>

                <li>
                    Un <strong>main</strong> con el
                    contenido principal.
                </li>

                <li>
                    Una <strong>section</strong> para
                    organizar el contenido.
                </li>

                <li>
                    Mínimo dos <strong>article</strong>.
                </li>

                <li>
                    Un <strong>aside</strong> con información
                    complementaria.
                </li>

                <li>
                    Un <strong>footer</strong> con información
                    del colegio.
                </li>

            </ul>


            <h3>Condiciones</h3>

            <ul>

                <li>
                    Utilizar HTML5.
                </li>

                <li>
                    No utilizar CSS todavía.
                </li>

                <li>
                    Utilizar una correcta indentación
                    del código.
                </li>

                <li>
                    El archivo principal debe llamarse
                    <strong>index.html</strong>.
                </li>

                <li>
                    La página debe abrir correctamente
                    en un navegador.
                </li>

            </ul>


            <h3>Estructura sugerida</h3>

            <pre>
&lt;header&gt;
    Nombre del colegio
&lt;/header&gt;

&lt;nav&gt;
    Inicio | Nosotros | Contacto
&lt;/nav&gt;

&lt;main&gt;

    &lt;section&gt;

        &lt;article&gt;
            Noticia 1
        &lt;/article&gt;

        &lt;article&gt;
            Noticia 2
        &lt;/article&gt;

    &lt;/section&gt;

    &lt;aside&gt;
        Información adicional
    &lt;/aside&gt;

&lt;/main&gt;

&lt;footer&gt;
    Información del colegio
&lt;/footer&gt;
            </pre>

        </section>


        <!-- ==========================================
             ENTREGA
        =========================================== -->

        <section class="informacion">

            <h2>📤 Entrega</h2>

            <p>
                Antes de realizar la entrega,
                abra el archivo en un navegador
                y compruebe que funciona correctamente.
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
