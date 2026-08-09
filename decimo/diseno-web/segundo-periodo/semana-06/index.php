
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

            <h2>Semana 6</h2>

            <p>
                Diseño Web - Décimo
            </p>

            <p>
                <strong>Segundo Periodo</strong>
            </p>

            <p>
                📱 Diseño Responsive y recursos externos
            </p>

        </section>


        <!-- ==========================================
             CONTENIDO
        =========================================== -->

        <section class="informacion">

            <h2>📚 Contenido</h2>

            <p>
                En esta semana aprenderemos a crear
                páginas web que se adapten correctamente
                a diferentes tamaños de pantalla.
            </p>

            <p>
                También aprenderemos cómo relacionar
                nuestro documento HTML con archivos
                externos utilizando la etiqueta
                <strong>&lt;link&gt;</strong> y los
                atributos <strong>rel</strong> y
                <strong>href</strong>.
            </p>

            <p>
                Finalmente trabajaremos el concepto de
                diseño responsive y utilizaremos
                <strong>Media Queries</strong>.
            </p>

        </section>


        <!-- ==========================================
             LINK
        =========================================== -->

        <section class="informacion">

            <h2>🔗 &lt;link&gt;, rel y href</h2>

            <p>
                La etiqueta
                <strong>&lt;link&gt;</strong>
                permite establecer una relación entre
                el documento HTML y un recurso externo.
            </p>

            <p>
                La forma más común es utilizarla para
                conectar una hoja de estilos CSS.
            </p>

            <pre>
&lt;link
    rel="stylesheet"
    href="style.css"
&gt;
            </pre>

            <h3>¿Qué significa cada parte?</h3>

            <p>
                <strong>&lt;link&gt;</strong>
                es la etiqueta que establece el vínculo.
            </p>

            <p>
                <strong>rel</strong> indica qué relación
                existe entre el documento HTML y el
                recurso enlazado.
            </p>

            <p>
                <strong>href</strong> indica la ubicación
                del recurso.
            </p>

        </section>


        <!-- ==========================================
             REL
        =========================================== -->

        <section class="informacion">

            <h2>🏷️ El atributo rel</h2>

            <p>
                El atributo
                <strong>rel</strong>
                describe la relación entre el documento
                actual y el recurso externo.
            </p>

            <p>
                Para una hoja de estilos utilizamos:
            </p>

            <pre>
rel="stylesheet"
            </pre>

            <p>
                Esto le indica al navegador que el
                recurso enlazado es una hoja de estilos.
            </p>

        </section>


        <!-- ==========================================
             HREF
        =========================================== -->

        <section class="informacion">

            <h2>📍 El atributo href</h2>

            <p>
                El atributo
                <strong>href</strong>
                indica dónde se encuentra el recurso
                que queremos enlazar.
            </p>

            <pre>
href="style.css"
            </pre>

            <p>
                Si el archivo se encuentra dentro de
                una carpeta podemos utilizar una ruta
                relativa.
            </p>

            <pre>
href="css/style.css"
            </pre>

        </section>


        <!-- ==========================================
             OTROS USOS DE LINK
        =========================================== -->

        <section class="informacion">

            <h2>🔗 Otros usos de &lt;link&gt;</h2>

            <p>
                La etiqueta
                <strong>&lt;link&gt;</strong>
                no solamente sirve para enlazar CSS.
            </p>

            <h3>Favicon</h3>

            <pre>
&lt;link
    rel="icon"
    href="favicon.ico"
&gt;
            </pre>

            <p>
                También podemos utilizar
                <strong>rel</strong> para indicar
                diferentes relaciones con recursos
                externos.
            </p>

        </section>


        <!-- ==========================================
             ESTRUCTURA DEL HEAD
        =========================================== -->

        <section class="informacion">

            <h2>🧠 El elemento &lt;head&gt;</h2>

            <p>
                Los enlaces a hojas de estilos y
                diferentes recursos se colocan
                normalmente dentro del elemento
                <strong>&lt;head&gt;</strong>.
            </p>

            <pre>
&lt;head&gt;

    &lt;meta charset="UTF-8"&gt;

    &lt;title&gt;Mi página web&lt;/title&gt;

    &lt;link
        rel="stylesheet"
        href="style.css"
    &gt;

&lt;/head&gt;
            </pre>

        </section>


        <!-- ==========================================
             VIEWPORT
        =========================================== -->

        <section class="informacion">

            <h2>📱 La etiqueta viewport</h2>

            <p>
                Para trabajar correctamente con
                dispositivos móviles debemos utilizar
                la etiqueta viewport dentro del
                elemento
                <strong>&lt;head&gt;</strong>.
            </p>

            <pre>
&lt;meta
    name="viewport"
    content="width=device-width, initial-scale=1.0"
&gt;
            </pre>

            <p>
                Esta etiqueta permite que el navegador
                utilice correctamente el ancho del
                dispositivo.
            </p>

        </section>


        <!-- ==========================================
             DISEÑO RESPONSIVE
        =========================================== -->

        <section class="informacion">

            <h2>📱 ¿Qué es el diseño responsive?</h2>

            <p>
                El diseño responsive permite que una
                página web se adapte automáticamente a
                diferentes tamaños de pantalla.
            </p>

            <p>
                Una misma página puede visualizarse
                correctamente en:
            </p>

            <ul>

                <li>
                    📱 Teléfonos celulares
                </li>

                <li>
                    📲 Tabletas
                </li>

                <li>
                    💻 Computadores portátiles
                </li>

                <li>
                    🖥️ Computadores de escritorio
                </li>

            </ul>

        </section>


        <!-- ==========================================
             MEDIA QUERIES
        =========================================== -->

        <section class="informacion">

            <h2>📐 Media Queries</h2>

            <p>
                Una Media Query permite aplicar reglas
                CSS dependiendo de las características
                de la pantalla.
            </p>

            <pre>
@media (max-width: 768px) {

    body {

        font-size: 16px;

    }

}
            </pre>

        </section>


        <!-- ==========================================
             MAX WIDTH
        =========================================== -->

        <section class="informacion">

            <h2>📏 max-width</h2>

            <p>
                Podemos utilizar
                <strong>max-width</strong>
                para aplicar estilos cuando la pantalla
                tenga un ancho máximo determinado.
            </p>

            <pre>
@media (max-width: 768px) {

    .contenedor {

        padding: 15px;

    }

}
            </pre>

        </section>


        <!-- ==========================================
             MIN WIDTH
        =========================================== -->

        <section class="informacion">

            <h2>📏 min-width</h2>

            <p>
                También podemos aplicar estilos cuando
                la pantalla tenga como mínimo un
                determinado ancho.
            </p>

            <pre>
@media (min-width: 900px) {

    .contenedor {

        max-width: 1200px;

    }

}
            </pre>

        </section>


        <!-- ==========================================
             BREAKPOINTS
        =========================================== -->

        <section class="informacion">

            <h2>📱 Breakpoints</h2>

            <p>
                Los breakpoints son puntos en los que
                modificamos el diseño para adaptarlo a
                diferentes tamaños de pantalla.
            </p>

            <pre>
/* Pantallas pequeñas */

@media (max-width: 600px) {

}


/* Tabletas */

@media (min-width: 601px)
and (max-width: 900px) {

}


/* Computadores */

@media (min-width: 901px) {

}
            </pre>

        </section>


        <!-- ==========================================
             GRID RESPONSIVE
        =========================================== -->

        <section class="informacion">

            <h2>🧱 Grid Responsive</h2>

            <p>
                Podemos modificar la cantidad de
                columnas de un Grid dependiendo del
                tamaño disponible.
            </p>

            <pre>
.tarjetas {

    display: grid;

    grid-template-columns:
        repeat(3, 1fr);

    gap: 20px;

}


@media (max-width: 768px) {

    .tarjetas {

        grid-template-columns:
            1fr 1fr;

    }

}


@media (max-width: 500px) {

    .tarjetas {

        grid-template-columns:
            1fr;

    }

}
            </pre>

        </section>


        <!-- ==========================================
             FLEXBOX RESPONSIVE
        =========================================== -->

        <section class="informacion">

            <h2>🔄 Flexbox Responsive</h2>

            <p>
                Flexbox también puede adaptarse mediante
                Media Queries.
            </p>

            <pre>
.menu {

    display: flex;

    gap: 20px;

}


@media (max-width: 600px) {

    .menu {

        flex-direction: column;

    }

}
            </pre>

        </section>


        <!-- ==========================================
             IMÁGENES RESPONSIVE
        =========================================== -->

        <section class="informacion">

            <h2>🖼️ Imágenes responsive</h2>

            <p>
                Una imagen no debería desbordar el
                contenedor cuando la pantalla sea
                pequeña.
            </p>

            <pre>
img {

    max-width: 100%;

    height: auto;

}
            </pre>

        </section>


        <!-- ==========================================
             MOBILE FIRST
        =========================================== -->

        <section class="informacion">

            <h2>📱 Mobile First</h2>

            <p>
                Mobile First consiste en diseñar
                primero para pantallas pequeñas y
                posteriormente adaptar el diseño
                para pantallas más grandes.
            </p>

            <pre>
.tarjetas {

    display: grid;

    grid-template-columns: 1fr;

}


@media (min-width: 768px) {

    .tarjetas {

        grid-template-columns:
            repeat(2, 1fr);

    }

}


@media (min-width: 1024px) {

    .tarjetas {

        grid-template-columns:
            repeat(3, 1fr);

    }

}
            </pre>

        </section>


        <!-- ==========================================
             ACTIVIDAD
        =========================================== -->

        <section class="informacion">

            <h2>🛠️ Actividad</h2>

            <h3>
                Laboratorio: Página responsive
            </h3>

            <p>
                Cree una página web institucional que
                pueda visualizarse correctamente en
                computador, tableta y celular.
            </p>

            <h3>Parte 1 — Estructura HTML</h3>

            <p>
                Cree un archivo
                <strong>index.html</strong>
                y conecte correctamente el archivo CSS.
            </p>

            <pre>
&lt;link
    rel="stylesheet"
    href="style.css"
&gt;
            </pre>

            <h3>Parte 2 — Viewport</h3>

            <p>
                Agregue correctamente la etiqueta
                viewport.
            </p>

            <h3>Parte 3 — Grid</h3>

            <p>
                Organice las tarjetas utilizando
                CSS Grid.
            </p>

            <h3>Parte 4 — Media Queries</h3>

            <p>
                Utilice Media Queries para modificar
                el número de columnas.
            </p>

            <h3>Parte 5 — Flexbox</h3>

            <p>
                Haga que el menú cambie de horizontal
                a vertical en pantallas pequeñas.
            </p>

            <h3>Parte 6 — Imágenes</h3>

            <p>
                Haga que las imágenes sean responsive.
            </p>

        </section>


        <!-- ==========================================
             RETO
        =========================================== -->

        <section class="informacion">

            <h2>⭐ Reto</h2>

            <p>
                Convierta una página creada durante
                las semanas anteriores en una página
                completamente responsive.
            </p>

            <p>
                Debe utilizar correctamente:
            </p>

            <ul>

                <li>
                    &lt;link&gt;
                </li>

                <li>
                    rel
                </li>

                <li>
                    href
                </li>

                <li>
                    viewport
                </li>

                <li>
                    Media Queries
                </li>

                <li>
                    Flexbox
                </li>

                <li>
                    CSS Grid
                </li>

            </ul>

        </section>


        <!-- ==========================================
             MATERIAL DE APOYO
        =========================================== -->

        <section class="informacion">

            <h2>📖 Material de apoyo</h2>

            <pre>
&lt;link&gt;

rel

href

viewport

@media

max-width

min-width

display: grid

display: flex

flex-direction

grid-template-columns

max-width: 100%

height: auto
            </pre>

            <p>
                Recuerde que una página responsive debe
                adaptarse al espacio disponible sin
                necesidad de crear una página diferente
                para cada dispositivo.
            </p>

        </section>


        <!-- ==========================================
             ENTREGA
        =========================================== -->

        <section class="informacion">

            <h2>📤 Entrega</h2>

            <p>
                Organice el proyecto de la siguiente
                manera:
            </p>

            <pre>
semana-06-responsive/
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
apellido_nombre_responsive.zip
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
                    value="semana-06"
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
