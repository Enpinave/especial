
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

            <h2>Semana 7</h2>

            <p>
                Diseño Web - Décimo
            </p>

            <p>
                <strong>Segundo Periodo</strong>
            </p>

            <p>
                🖼️ Imágenes, fondos y efectos CSS
            </p>

        </section>


        <!-- ==========================================
             CONTENIDO
        =========================================== -->

        <section class="informacion">

            <h2>📚 Contenido</h2>

            <p>
                En esta semana aprenderemos a mejorar
                la apariencia visual de nuestras páginas
                utilizando imágenes, fondos, bordes,
                sombras, transparencias y diferentes
                efectos de CSS.
            </p>

            <p>
                También aplicaremos los conocimientos
                adquiridos sobre Flexbox, Grid y diseño
                responsive.
            </p>

        </section>


        <!-- ==========================================
             IMÁGENES
        =========================================== -->

        <section class="informacion">

            <h2>🖼️ Imágenes en HTML</h2>

            <p>
                Las imágenes se incorporan a una página
                utilizando la etiqueta
                <strong>&lt;img&gt;</strong>.
            </p>

            <pre>
&lt;img
    src="imagenes/colegio.jpg"
    alt="Fotografía del colegio"
&gt;
            </pre>

            <p>
                El atributo <strong>src</strong> indica
                dónde está ubicada la imagen.
            </p>

            <p>
                El atributo <strong>alt</strong> proporciona
                un texto alternativo que describe la
                imagen.
            </p>

        </section>


        <!-- ==========================================
             RUTAS DE IMÁGENES
        =========================================== -->

        <section class="informacion">

            <h2>📁 Rutas de imágenes</h2>

            <p>
                Las imágenes pueden encontrarse en la
                misma carpeta o en una subcarpeta.
            </p>

            <pre>
src="foto.jpg"

src="imagenes/foto.jpg"

src="recursos/imagenes/logo.png"
            </pre>

            <p>
                Es importante utilizar correctamente
                las rutas relativas.
            </p>

        </section>


        <!-- ==========================================
             TAMAÑO DE IMÁGENES
        =========================================== -->

        <section class="informacion">

            <h2>📐 Tamaño de las imágenes</h2>

            <p>
                Podemos controlar el tamaño mediante CSS.
            </p>

            <pre>
img {

    width: 300px;

    height: auto;

}
            </pre>

            <p>
                Para imágenes responsive podemos utilizar:
            </p>

            <pre>
img {

    max-width: 100%;

    height: auto;

}
            </pre>

        </section>


        <!-- ==========================================
             OBJECT-FIT
        =========================================== -->

        <section class="informacion">

            <h2>🖼️ object-fit</h2>

            <p>
                La propiedad
                <strong>object-fit</strong>
                permite controlar cómo se ajusta una
                imagen dentro de un espacio determinado.
            </p>

            <pre>
img {

    width: 300px;

    height: 200px;

    object-fit: cover;

}
            </pre>

            <p>
                Algunos valores importantes son:
            </p>

            <ul>

                <li>cover</li>

                <li>contain</li>

                <li>fill</li>

                <li>none</li>

            </ul>

        </section>


        <!-- ==========================================
             BACKGROUND
        =========================================== -->

        <section class="informacion">

            <h2>🎨 Fondos con CSS</h2>

            <p>
                CSS permite utilizar imágenes como
                fondo de un elemento.
            </p>

            <pre>
.hero {

    background-image:
        url("imagenes/fondo.jpg");

}
            </pre>

        </section>


        <!-- ==========================================
             BACKGROUND-SIZE
        =========================================== -->

        <section class="informacion">

            <h2>📏 background-size</h2>

            <p>
                Podemos controlar el tamaño de la
                imagen de fondo.
            </p>

            <pre>
.hero {

    background-size: cover;

}
            </pre>

            <p>
                También podemos utilizar:
            </p>

            <pre>
background-size: contain;
            </pre>

        </section>


        <!-- ==========================================
             BACKGROUND-POSITION
        =========================================== -->

        <section class="informacion">

            <h2>🎯 background-position</h2>

            <p>
                Permite controlar la posición de la
                imagen de fondo.
            </p>

            <pre>
.hero {

    background-position: center;

}
            </pre>

            <p>
                Algunos valores comunes:
            </p>

            <pre>
center

top

bottom

left

right
            </pre>

        </section>


        <!-- ==========================================
             BACKGROUND-REPEAT
        =========================================== -->

        <section class="informacion">

            <h2>🔁 background-repeat</h2>

            <p>
                Controla si la imagen de fondo se repite.
            </p>

            <pre>
background-repeat: no-repeat;
            </pre>

        </section>


        <!-- ==========================================
             OVERLAY
        =========================================== -->

        <section class="informacion">

            <h2>🌫️ Transparencias y overlay</h2>

            <p>
                Podemos utilizar transparencias para
                mejorar la lectura del texto colocado
                sobre una imagen.
            </p>

            <pre>
.overlay {

    background-color:
        rgba(0, 0, 0, 0.5);

}
            </pre>

            <p>
                El último valor representa el nivel
                de transparencia.
            </p>

        </section>


        <!-- ==========================================
             OPACITY
        =========================================== -->

        <section class="informacion">

            <h2>🌫️ opacity</h2>

            <p>
                La propiedad
                <strong>opacity</strong>
                permite controlar la transparencia
                de un elemento.
            </p>

            <pre>
img {

    opacity: 0.7;

}
            </pre>

            <p>
                El valor puede estar entre
                <strong>0</strong> y <strong>1</strong>.
            </p>

        </section>


        <!-- ==========================================
             BORDER
        =========================================== -->

        <section class="informacion">

            <h2>🔲 Bordes</h2>

            <p>
                Podemos mejorar la apariencia de
                imágenes y tarjetas utilizando bordes.
            </p>

            <pre>
.tarjeta {

    border: 2px solid #333;

    border-radius: 10px;

}
            </pre>

        </section>


        <!-- ==========================================
             BOX-SHADOW
        =========================================== -->

        <section class="informacion">

            <h2>🌑 box-shadow</h2>

            <p>
                Permite agregar sombras a los elementos.
            </p>

            <pre>
.tarjeta {

    box-shadow:
        0 4px 10px
        rgba(0, 0, 0, 0.2);

}
            </pre>

            <p>
                Las sombras pueden ayudar a crear
                profundidad visual.
            </p>

        </section>


        <!-- ==========================================
             TEXT-SHADOW
        =========================================== -->

        <section class="informacion">

            <h2>✏️ text-shadow</h2>

            <p>
                También podemos aplicar sombras al texto.
            </p>

            <pre>
h1 {

    text-shadow:
        2px 2px 4px #777;

}
            </pre>

        </section>


        <!-- ==========================================
             TRANSFORM
        =========================================== -->

        <section class="informacion">

            <h2>🔄 transform</h2>

            <p>
                La propiedad
                <strong>transform</strong>
                permite modificar visualmente un elemento.
            </p>

            <pre>
.tarjeta:hover {

    transform:
        scale(1.05);

}
            </pre>

            <p>
                Algunas transformaciones son:
            </p>

            <ul>

                <li>scale()</li>

                <li>rotate()</li>

                <li>translate()</li>

                <li>skew()</li>

            </ul>

        </section>


        <!-- ==========================================
             TRANSITION
        =========================================== -->

        <section class="informacion">

            <h2>✨ transition</h2>

            <p>
                Podemos crear cambios suaves utilizando
                <strong>transition</strong>.
            </p>

            <pre>
.tarjeta {

    transition:
        transform 0.3s ease;

}


.tarjeta:hover {

    transform:
        scale(1.05);

}
            </pre>

        </section>


        <!-- ==========================================
             ACTIVIDAD
        =========================================== -->

        <section class="informacion">

            <h2>🛠️ Actividad</h2>

            <h3>
                Laboratorio: Galería institucional
            </h3>

            <p>
                Cree una página web que presente una
                galería de imágenes relacionada con una
                institución educativa.
            </p>

            <p>
                La página debe contener:
            </p>

            <ul>

                <li>
                    Header.
                </li>

                <li>
                    Menú de navegación.
                </li>

                <li>
                    Una sección principal con imagen
                    de fondo.
                </li>

                <li>
                    Mínimo seis imágenes.
                </li>

                <li>
                    Tarjetas informativas.
                </li>

                <li>
                    Footer.
                </li>

            </ul>


            <h3>Parte 1 — Imágenes</h3>

            <p>
                Cree una carpeta llamada
                <strong>imagenes</strong>
                y almacene allí las imágenes.
            </p>


            <h3>Parte 2 — Galería</h3>

            <p>
                Utilice CSS Grid para organizar las
                imágenes.
            </p>


            <h3>Parte 3 — Fondos</h3>

            <p>
                Utilice una imagen como fondo de una
                sección.
            </p>


            <h3>Parte 4 — Efectos</h3>

            <p>
                Al pasar el cursor sobre una imagen,
                aplique:
            </p>

            <pre>
transform: scale(1.05);

transition: 0.3s;
            </pre>


            <h3>Parte 5 — Sombras</h3>

            <p>
                Agregue sombras a las tarjetas.
            </p>

        </section>


        <!-- ==========================================
             RETO
        =========================================== -->

        <section class="informacion">

            <h2>⭐ Reto</h2>

            <p>
                Diseñe una sección tipo
                <strong>Hero</strong>
                para una página institucional.
            </p>

            <p>
                Debe contener:
            </p>

            <ul>

                <li>
                    Imagen de fondo.
                </li>

                <li>
                    Título.
                </li>

                <li>
                    Texto descriptivo.
                </li>

                <li>
                    Botón.
                </li>

                <li>
                    Overlay para mejorar la lectura.
                </li>

            </ul>

            <p>
                Además, haga que el botón tenga un
                efecto visual al pasar el cursor.
            </p>

        </section>


        <!-- ==========================================
             MATERIAL DE APOYO
        =========================================== -->

        <section class="informacion">

            <h2>📖 Material de apoyo</h2>

            <pre>
background-image

background-size

background-position

background-repeat

opacity

rgba()

border

border-radius

box-shadow

text-shadow

object-fit

transform

transition
            </pre>

            <p>
                Recuerde utilizar rutas relativas
                correctamente cuando trabaje con
                imágenes.
            </p>

            <pre>
imagenes/foto.jpg
            </pre>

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
semana-07-imagenes/
│
├── index.html
├── style.css
│
└── imagenes/
    ├── imagen-01.jpg
    ├── imagen-02.jpg
    ├── imagen-03.jpg
    ├── imagen-04.jpg
    ├── imagen-05.jpg
    └── imagen-06.jpg
            </pre>

            <p>
                Comprima la carpeta en formato
                <strong>.zip</strong>.
            </p>

            <p>
                Nombre sugerido:
            </p>

            <pre>
apellido_nombre_imagenes.zip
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
                    value="semana-07"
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
