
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

            <h2>Semana 4</h2>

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

            <h3>¿Qué es CSS?</h3>

            <p>
                CSS significa
                <strong>Cascading Style Sheets</strong>,
                o Hojas de Estilo en Cascada.
            </p>

            <p>
                CSS es el lenguaje utilizado para definir
                la presentación visual de los documentos
                HTML.
            </p>

            <p>
                Mientras HTML organiza el contenido,
                CSS permite modificar su apariencia.
            </p>


            <h3>HTML y CSS</h3>

            <table>

                <thead>

                    <tr>
                        <th>Tecnología</th>
                        <th>Función</th>
                    </tr>

                </thead>

                <tbody>

                    <tr>
                        <td>HTML</td>
                        <td>
                            Estructura y contenido.
                        </td>
                    </tr>

                    <tr>
                        <td>CSS</td>
                        <td>
                            Presentación y diseño.
                        </td>
                    </tr>

                </tbody>

            </table>


            <h3>Formas de aplicar CSS</h3>

            <ol>

                <li>
                    <strong>CSS en línea (inline)</strong>
                </li>

                <li>
                    <strong>CSS interno</strong>
                </li>

                <li>
                    <strong>CSS externo</strong>
                </li>

            </ol>


            <h3>CSS en línea</h3>

            <p>
                El estilo se escribe directamente
                dentro del elemento HTML mediante
                el atributo <strong>style</strong>.
            </p>

            <pre>
&lt;p style="color: blue;"&gt;
    Hola mundo
&lt;/p&gt;
            </pre>


            <h3>CSS interno</h3>

            <p>
                El código CSS se escribe dentro de
                una etiqueta <strong>&lt;style&gt;</strong>
                ubicada normalmente en el
                <strong>&lt;head&gt;</strong>.
            </p>

            <pre>
&lt;style&gt;

    p {
        color: blue;
    }

&lt;/style&gt;
            </pre>


            <h3>CSS externo ⭐</h3>

            <p>
                El CSS se escribe en un archivo
                independiente, normalmente con extensión
                <strong>.css</strong>.
            </p>

            <p>
                Esta será la forma que utilizaremos
                principalmente durante el curso.
            </p>

            <pre>
&lt;link rel="stylesheet" href="style.css"&gt;
            </pre>

        </section>


        <!-- ==========================================
             MATERIAL DE APOYO
        =========================================== -->

        <section class="informacion">

            <h2>📖 Material de apoyo</h2>

            <h3>Primera regla CSS</h3>

            <p>
                Una regla CSS está formada por un
                selector y un conjunto de declaraciones.
            </p>

            <pre>
p {
    color: blue;
}
            </pre>


            <p>
                En este ejemplo:
            </p>

            <ul>

                <li>
                    <strong>p</strong> es el selector.
                </li>

                <li>
                    <strong>color</strong> es la propiedad.
                </li>

                <li>
                    <strong>blue</strong> es el valor.
                </li>

            </ul>


            <h3>Crear el archivo CSS</h3>

            <p>
                Dentro de la misma carpeta donde se
                encuentra <strong>index.html</strong>,
                cree un archivo llamado:
            </p>

            <pre>
style.css
            </pre>


            <h3>Conectar HTML con CSS</h3>

            <p>
                Dentro de la sección
                <strong>&lt;head&gt;</strong> de
                <strong>index.html</strong> escriba:
            </p>

            <pre>
&lt;link rel="stylesheet" href="style.css"&gt;
            </pre>


            <h3>Ejemplo completo</h3>

            <pre>
&lt;!DOCTYPE html&gt;

&lt;html lang="es"&gt;

&lt;head&gt;

    &lt;meta charset="UTF-8"&gt;

    &lt;title&gt;Mi primera página con CSS&lt;/title&gt;

    &lt;link rel="stylesheet" href="style.css"&gt;

&lt;/head&gt;

&lt;body&gt;

    &lt;h1&gt;
        Mi primera página con CSS
    &lt;/h1&gt;

    &lt;p&gt;
        Estoy aprendiendo a utilizar CSS.
    &lt;/p&gt;

&lt;/body&gt;

&lt;/html&gt;
            </pre>


            <h3>Archivo style.css</h3>

            <pre>
body {
    background-color: lightgray;
}

h1 {
    color: blue;
}

p {
    color: darkgreen;
}
            </pre>


            <h3>💡 Recuerde</h3>

            <p>
                Es recomendable utilizar CSS externo
                porque permite mantener separado el
                contenido HTML de la presentación visual.
            </p>

        </section>


        <!-- ==========================================
             ACTIVIDAD
        =========================================== -->

        <section class="informacion">

            <h2>🛠️ Actividad</h2>

            <h3>
                Reto: Mi primera página con CSS
            </h3>

            <p>
                Tome la página creada en la Semana 3
                y aplíquele estilos utilizando un archivo
                CSS externo.
            </p>


            <h3>Archivos del proyecto</h3>

            <pre>
mi-pagina/
│
├── index.html
└── style.css
            </pre>


            <h3>El archivo HTML debe contener</h3>

            <ul>

                <li>
                    <strong>header</strong>
                </li>

                <li>
                    <strong>nav</strong>
                </li>

                <li>
                    <strong>main</strong>
                </li>

                <li>
                    <strong>section</strong>
                </li>

                <li>
                    <strong>article</strong>
                </li>

                <li>
                    <strong>aside</strong>
                </li>

                <li>
                    <strong>footer</strong>
                </li>

            </ul>


            <h3>El archivo CSS debe modificar</h3>

            <ul>

                <li>
                    Color de fondo de la página.
                </li>

                <li>
                    Color de los títulos.
                </li>

                <li>
                    Color del texto.
                </li>

                <li>
                    Tipo de letra.
                </li>

                <li>
                    Tamaño de los títulos.
                </li>

                <li>
                    Tamaño del texto.
                </li>

                <li>
                    Color de fondo del header.
                </li>

                <li>
                    Color de fondo del footer.
                </li>

            </ul>


            <h3>Condiciones</h3>

            <ol>

                <li>
                    Utilizar un archivo
                    <strong>style.css</strong> externo.
                </li>

                <li>
                    No utilizar estilos
                    <strong>inline</strong>.
                </li>

                <li>
                    No utilizar una etiqueta
                    <strong>&lt;style&gt;</strong> interna.
                </li>

                <li>
                    Mantener HTML y CSS en archivos
                    separados.
                </li>

                <li>
                    Comprobar el resultado en el navegador.
                </li>

            </ol>


            <h3>⭐ Reto adicional</h3>

            <p>
                Cree una clase CSS llamada
                <strong>.destacado</strong> y utilícela
                para resaltar una parte importante
                de la página.
            </p>

            <pre>
.destacado {
    background-color: yellow;
    padding: 10px;
}
            </pre>

        </section>


        <!-- ==========================================
             ENTREGA
        =========================================== -->

        <section class="informacion">

            <h2>📤 Entrega</h2>

            <p>
                Compruebe que la página funciona
                correctamente antes de realizar
                la entrega.
            </p>

            <p>
                Debe entregar los siguientes archivos:
            </p>

            <ul>

                <li>
                    <strong>index.html</strong>
                </li>

                <li>
                    <strong>style.css</strong>
                </li>

            </ul>


            <p>
                Puede comprimir ambos archivos en un
                archivo <strong>.zip</strong> para realizar
                una sola entrega.
            </p>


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
                    accept=".html,.css,.zip"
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
                    value="semana-04"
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
