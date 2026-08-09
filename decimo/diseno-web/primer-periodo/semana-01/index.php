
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

            <h2>Semana 1</h2>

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
                En esta primera semana conoceremos
                los conceptos fundamentales para
                comenzar a crear páginas web.
            </p>

            <h3>Temas</h3>

            <ul>

                <li>
                    ¿Qué es una página web?
                </li>

                <li>
                    ¿Qué es HTML?
                </li>

                <li>
                    ¿Qué es una etiqueta HTML?
                </li>

                <li>
                    ¿Qué es un documento HTML?
                </li>

                <li>
                    ¿Qué es un navegador web?
                </li>

                <li>
                    Diferencia entre editor de texto
                    y navegador.
                </li>

                <li>
                    Creación de un archivo
                    <strong>index.html</strong>.
                </li>

                <li>
                    Abrir un archivo HTML en el navegador.
                </li>

                <li>
                    Modificar el código y actualizar
                    el navegador.
                </li>

            </ul>

        </section>


        <!-- ==========================================
             MATERIAL DE APOYO
        =========================================== -->

        <section class="informacion">

            <h2>📖 Material de apoyo</h2>

            <p>
                Utilice estos recursos para comprender
                mejor los conceptos y desarrollar
                la actividad.
            </p>


            <h3>Conceptos fundamentales</h3>

            <ul>

                <li>
                    <strong>Página web:</strong>
                    documento que puede ser visualizado
                    mediante un navegador.
                </li>

                <li>
                    <strong>HTML:</strong>
                    lenguaje utilizado para estructurar
                    el contenido de una página web.
                </li>

                <li>
                    <strong>Navegador:</strong>
                    programa que interpreta y muestra
                    las páginas web.
                </li>

                <li>
                    <strong>Editor de texto:</strong>
                    programa que permite escribir y
                    modificar archivos de texto y código.
                </li>

            </ul>


            <h3>Primer documento HTML</h3>

            <p>
                Una estructura básica puede comenzar
                de la siguiente manera:
            </p>

            <pre>
&lt;!DOCTYPE html&gt;

&lt;html lang="es"&gt;

&lt;head&gt;

    &lt;meta charset="UTF-8"&gt;

    &lt;title&gt;
        Mi primera página
    &lt;/title&gt;

&lt;/head&gt;

&lt;body&gt;

    &lt;h1&gt;
        Mi primera página web
    &lt;/h1&gt;

    &lt;p&gt;
        Estoy aprendiendo HTML.
    &lt;/p&gt;

&lt;/body&gt;

&lt;/html&gt;
            </pre>


            <h3>Proceso de trabajo</h3>

            <ol>

                <li>
                    Abrir el Bloc de notas.
                </li>

                <li>
                    Escribir el código HTML.
                </li>

                <li>
                    Guardar el archivo con extensión
                    <strong>.html</strong>.
                </li>

                <li>
                    Abrir el archivo con un navegador.
                </li>

                <li>
                    Modificar el código.
                </li>

                <li>
                    Guardar los cambios.
                </li>

                <li>
                    Actualizar el navegador.
                </li>

            </ol>


            <h3>Recursos</h3>

            <p>
                En esta carpeta se podrán agregar
                posteriormente guías, ejemplos y
                otros recursos para la actividad.
            </p>

            <p>

                📁
                <strong>semana-01/archivos/</strong>

            </p>

        </section>


        <!-- ==========================================
             ACTIVIDAD
        =========================================== -->

        <section class="informacion">

            <h2>🛠️ Actividad</h2>

            <h3>Mi primera página web</h3>

            <p>
                Crear la primera página web utilizando
                el <strong>Bloc de notas</strong>.
            </p>


            <h3>Pasos</h3>

            <ol>

                <li>
                    Crear una carpeta llamada
                    <strong>mi-primera-web</strong>.
                </li>

                <li>
                    Abrir el Bloc de notas.
                </li>

                <li>
                    Escribir la estructura básica
                    de un documento HTML.
                </li>

                <li>
                    Guardar el archivo como
                    <strong>index.html</strong>.
                </li>

                <li>
                    Abrir <strong>index.html</strong>
                    utilizando un navegador.
                </li>

                <li>
                    Realizar una modificación en el
                    código y comprobar el resultado
                    en el navegador.
                </li>

            </ol>


            <h3>La página debe contener</h3>

            <ul>

                <li>
                    Un título principal.
                </li>

                <li>
                    El nombre del estudiante.
                </li>

                <li>
                    Un párrafo sobre el estudiante.
                </li>

                <li>
                    Un párrafo indicando qué espera
                    aprender en Diseño Web.
                </li>

            </ul>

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


            <h3>Datos del estudiante</h3>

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
                    value="semana-01"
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

