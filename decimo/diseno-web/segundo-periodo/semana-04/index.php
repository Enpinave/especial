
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

            <p>
                <strong>Segundo Periodo</strong>
            </p>

            <p>
                🏗️ CSS Grid
            </p>

        </section>


        <!-- ==========================================
             CONTENIDO
        =========================================== -->

        <section class="informacion">

            <h2>📚 Contenido</h2>

            <p>
                En esta semana aprenderemos CSS Grid,
                una herramienta de CSS que permite
                organizar elementos en filas y columnas.
            </p>

            <p>
                Grid resulta especialmente útil para
                construir la estructura general de una
                página web.
            </p>

            <p>
                Ya conocemos Flexbox. Ahora aprenderemos
                cuándo utilizar Grid y cómo combinar
                ambas herramientas.
            </p>

        </section>


        <!-- ==========================================
             ¿QUÉ ES GRID?
        =========================================== -->

        <section class="informacion">

            <h2>🧩 ¿Qué es CSS Grid?</h2>

            <p>
                CSS Grid es un sistema de diseño que
                permite organizar elementos mediante
                filas y columnas.
            </p>

            <p>
                Para convertir un elemento en un
                contenedor Grid utilizamos:
            </p>

            <pre>
.contenedor {

    display: grid;

}
            </pre>

        </section>


        <!-- ==========================================
             COLUMNAS
        =========================================== -->

        <section class="informacion">

            <h2>📊 grid-template-columns</h2>

            <p>
                Esta propiedad permite definir las
                columnas de nuestra cuadrícula.
            </p>

            <pre>
.contenedor {

    display: grid;

    grid-template-columns: 1fr 1fr 1fr;

}
            </pre>

            <p>
                En este ejemplo tenemos tres columnas
                del mismo tamaño.
            </p>

        </section>


        <!-- ==========================================
             FR
        =========================================== -->

        <section class="informacion">

            <h2>📐 La unidad fr</h2>

            <p>
                La unidad <strong>fr</strong> representa
                una fracción del espacio disponible.
            </p>

            <pre>
grid-template-columns:
    1fr 2fr;
            </pre>

            <p>
                En este caso la segunda columna tendrá
                el doble del espacio de la primera.
            </p>

        </section>


        <!-- ==========================================
             FILAS
        =========================================== -->

        <section class="informacion">

            <h2>↕️ grid-template-rows</h2>

            <p>
                Permite establecer el tamaño de las
                filas.
            </p>

            <pre>
.contenedor {

    display: grid;

    grid-template-rows:
        100px
        200px;

}
            </pre>

        </section>


        <!-- ==========================================
             GAP
        =========================================== -->

        <section class="informacion">

            <h2>↔️ gap</h2>

            <p>
                La propiedad <strong>gap</strong>
                permite establecer espacios entre
                filas y columnas.
            </p>

            <pre>
.contenedor {

    display: grid;

    gap: 20px;

}
            </pre>

            <p>
                También podemos especificar valores
                diferentes:
            </p>

            <pre>
row-gap: 20px;

column-gap: 30px;
            </pre>

        </section>


        <!-- ==========================================
             GRID ITEMS
        =========================================== -->

        <section class="informacion">

            <h2>🧱 Elementos del Grid</h2>

            <p>
                Los elementos que se encuentran dentro
                del contenedor Grid se denominan
                elementos Grid.
            </p>

            <pre>
&lt;div class="grid"&gt;

    &lt;div&gt;Elemento 1&lt;/div&gt;

    &lt;div&gt;Elemento 2&lt;/div&gt;

    &lt;div&gt;Elemento 3&lt;/div&gt;

    &lt;div&gt;Elemento 4&lt;/div&gt;

&lt;/div&gt;
            </pre>

        </section>


        <!-- ==========================================
             GRID COLUMN
        =========================================== -->

        <section class="informacion">

            <h2>↔️ grid-column</h2>

            <p>
                Podemos indicar qué columnas debe
                ocupar un elemento.
            </p>

            <pre>
.item {

    grid-column: 1 / 3;

}
            </pre>

            <p>
                En este ejemplo el elemento ocupa
                desde la columna 1 hasta antes de
                la columna 3.
            </p>

        </section>


        <!-- ==========================================
             GRID ROW
        =========================================== -->

        <section class="informacion">

            <h2>↕️ grid-row</h2>

            <p>
                De manera similar podemos controlar
                las filas.
            </p>

            <pre>
.item {

    grid-row: 1 / 3;

}
            </pre>

        </section>


        <!-- ==========================================
             GRID AREAS
        =========================================== -->

        <section class="informacion">

            <h2>🗺️ grid-template-areas</h2>

            <p>
                Una de las herramientas más interesantes
                de CSS Grid es la posibilidad de nombrar
                áreas de la página.
            </p>

            <pre>
.contenedor {

    display: grid;

    grid-template-areas:

        "header header"

        "menu contenido"

        "footer footer";

}
            </pre>

            <p>
                Posteriormente asignamos cada área a
                los elementos correspondientes.
            </p>

            <pre>
.header {

    grid-area: header;

}

.menu {

    grid-area: menu;

}

.contenido {

    grid-area: contenido;

}

.footer {

    grid-area: footer;

}
            </pre>

        </section>


        <!-- ==========================================
             GRID VS FLEXBOX
        =========================================== -->

        <section class="informacion">

            <h2>⚖️ Grid vs Flexbox</h2>

            <table>

                <thead>

                    <tr>

                        <th>Flexbox</th>

                        <th>Grid</th>

                    </tr>

                </thead>

                <tbody>

                    <tr>

                        <td>
                            Una dimensión
                        </td>

                        <td>
                            Dos dimensiones
                        </td>

                    </tr>

                    <tr>

                        <td>
                            Filas o columnas
                        </td>

                        <td>
                            Filas y columnas
                        </td>

                    </tr>

                    <tr>

                        <td>
                            Ideal para componentes
                        </td>

                        <td>
                            Ideal para layouts
                        </td>

                    </tr>

                </tbody>

            </table>

            <p>
                No se trata de elegir uno y olvidar el
                otro. Flexbox y Grid pueden trabajar
                juntos.
            </p>

        </section>


        <!-- ==========================================
             ACTIVIDAD
        =========================================== -->

        <section class="informacion">

            <h2>🛠️ Actividad</h2>

            <h3>
                Laboratorio: Construyendo un layout
            </h3>

            <p>
                Cree una página web utilizando CSS Grid.
            </p>

            <p>
                La página debe contener:
            </p>

            <ul>

                <li>
                    Header.
                </li>

                <li>
                    Menú.
                </li>

                <li>
                    Área principal.
                </li>

                <li>
                    Barra lateral.
                </li>

                <li>
                    Tres tarjetas.
                </li>

                <li>
                    Footer.
                </li>

            </ul>


            <h3>Parte 1</h3>

            <p>
                Cree el contenedor principal utilizando:
            </p>

            <pre>
display: grid;
            </pre>


            <h3>Parte 2</h3>

            <p>
                Cree mínimo tres columnas.
            </p>


            <h3>Parte 3</h3>

            <p>
                Utilice:
            </p>

            <pre>
gap

grid-template-columns

grid-template-rows
            </pre>


            <h3>Parte 4</h3>

            <p>
                Utilice
                <strong>grid-template-areas</strong>
                para organizar la estructura general.
            </p>


            <h3>Parte 5</h3>

            <p>
                Cree una sección de tarjetas utilizando
                Grid.
            </p>

        </section>


        <!-- ==========================================
             RETO
        =========================================== -->

        <section class="informacion">

            <h2>⭐ Reto</h2>

            <p>
                Diseñe la página principal de un
                colegio utilizando CSS Grid.
            </p>

            <p>
                La estructura debe incluir:
            </p>

            <pre>
┌─────────────────────────────┐
│           HEADER            │
├────────────┬────────────────┤
│    MENU    │    CONTENIDO   │
│            │                │
│            │                │
├────────────┴────────────────┤
│           FOOTER            │
└─────────────────────────────┘
            </pre>

            <p>
                Utilice
                <strong>grid-template-areas</strong>
                para construir la estructura.
            </p>

        </section>


        <!-- ==========================================
             MATERIAL DE APOYO
        =========================================== -->

        <section class="informacion">

            <h2>📖 Material de apoyo</h2>

            <pre>
display: grid;

grid-template-columns;

grid-template-rows;

gap;

row-gap;

column-gap;

grid-column;

grid-row;

grid-template-areas;

grid-area;
            </pre>

            <p>
                Recuerde:
            </p>

            <ul>

                <li>
                    Flexbox trabaja principalmente
                    en una dimensión.
                </li>

                <li>
                    Grid trabaja en dos dimensiones.
                </li>

                <li>
                    Ambos pueden utilizarse juntos.
                </li>

            </ul>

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
semana-04-css-grid/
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
apellido_nombre_css-grid.zip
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
