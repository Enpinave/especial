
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

            <p>
                <strong>Segundo Periodo</strong>
            </p>

            <p>
                🎨 Introducción al CSS avanzado
            </p>

        </section>


        <!-- ==========================================
             INTRODUCCIÓN
        =========================================== -->

        <section class="informacion">

            <h2>📚 Introducción al Segundo Periodo</h2>

            <p>
                Durante el primer periodo aprendimos a
                construir la estructura de una página web
                utilizando HTML y a darle presentación
                mediante CSS.
            </p>

            <p>
                También trabajamos el modelo de caja y
                Flexbox.
            </p>

            <p>
                En este segundo periodo vamos a utilizar
                CSS de una manera más avanzada para crear
                páginas web mejor organizadas, atractivas
                y adaptables.
            </p>

        </section>


        <!-- ==========================================
             REPASO
        =========================================== -->

        <section class="informacion">

            <h2>🔄 Repaso del Primer Periodo</h2>

            <p>
                Antes de comenzar los nuevos contenidos,
                recuerde:
            </p>

            <ul>

                <li>
                    HTML construye la estructura.
                </li>

                <li>
                    CSS controla la presentación.
                </li>

                <li>
                    Las clases permiten aplicar estilos
                    a varios elementos.
                </li>

                <li>
                    El modelo de caja está formado por
                    contenido, padding, border y margin.
                </li>

                <li>
                    Flexbox permite organizar elementos.
                </li>

            </ul>


            <h3>Ejemplo</h3>

            <pre>
.tarjeta {

    width: 250px;

    padding: 20px;

    border: 1px solid #333;

    margin: 10px;

}
            </pre>

        </section>


        <!-- ==========================================
             NUEVO CONTENIDO
        =========================================== -->

        <section class="informacion">

            <h2>🚀 ¿Qué aprenderemos?</h2>

            <p>
                Durante este periodo trabajaremos
                diferentes herramientas de CSS.
            </p>

            <ul>

                <li>
                    Pseudoclases.
                </li>

                <li>
                    Pseudoelementos.
                </li>

                <li>
                    Estados de los elementos.
                </li>

                <li>
                    Flexbox avanzado.
                </li>

                <li>
                    CSS Grid.
                </li>

                <li>
                    Diseño responsive.
                </li>

                <li>
                    Media Queries.
                </li>

                <li>
                    Imágenes y fondos.
                </li>

                <li>
                    Formularios con CSS.
                </li>

                <li>
                    Proyecto web.
                </li>

            </ul>

        </section>


        <!-- ==========================================
             CASCADA
        =========================================== -->

        <section class="informacion">

            <h2>🌊 La cascada de CSS</h2>

            <p>
                CSS significa
                <strong>Cascading Style Sheets</strong>,
                es decir, hojas de estilo en cascada.
            </p>

            <p>
                Cuando varios estilos pueden afectar
                al mismo elemento, el navegador debe
                determinar cuál de ellos tiene prioridad.
            </p>

            <p>
                Por eso es importante comprender:
            </p>

            <ul>

                <li>
                    Orden de las reglas.
                </li>

                <li>
                    Especificidad.
                </li>

                <li>
                    Herencia.
                </li>

            </ul>


            <h3>Ejemplo</h3>

            <pre>
p {

    color: blue;

}

p {

    color: red;

}
            </pre>

            <p>
                En este caso ambas reglas afectan al
                mismo elemento. La regla que aparece
                posteriormente puede prevalecer cuando
                tienen la misma especificidad.
            </p>

        </section>


        <!-- ==========================================
             ESPECIFICIDAD
        =========================================== -->

        <section class="informacion">

            <h2>🎯 Especificidad</h2>

            <p>
                La especificidad ayuda al navegador
                a determinar qué regla CSS tiene
                prioridad.
            </p>

            <h3>Ejemplo</h3>

            <pre>
p {

    color: blue;

}

.texto {

    color: green;

}

#principal {

    color: red;

}
            </pre>

            <p>
                En términos generales:
            </p>

            <pre>
ID
↓
Clase
↓
Etiqueta
            </pre>

            <p>
                Durante este periodo aprenderemos a
                utilizar estas reglas de manera más
                consciente.
            </p>

        </section>


        <!-- ==========================================
             HERENCIA
        =========================================== -->

        <section class="informacion">

            <h2>🌱 Herencia</h2>

            <p>
                Algunas propiedades CSS pueden heredarse
                desde un elemento padre hacia sus elementos
                hijos.
            </p>

            <h3>Ejemplo</h3>

            <pre>
body {

    font-family: Arial;

}
            </pre>

            <p>
                Los elementos descendientes pueden
                recibir esta característica si la
                propiedad es heredable y no se sobrescribe.
            </p>

        </section>


        <!-- ==========================================
             ACTIVIDAD
        =========================================== -->

        <section class="informacion">

            <h2>🛠️ Actividad</h2>

            <h3>
                Laboratorio: ¿Qué estilo gana?
            </h3>

            <p>
                Cree una página HTML con varios
                párrafos y tarjetas.
            </p>

            <p>
                Después cree diferentes reglas CSS
                para observar qué sucede cuando
                varias reglas afectan al mismo elemento.
            </p>


            <h3>Ejercicio 1</h3>

            <pre>
p {

    color: blue;

}

p {

    color: red;

}
            </pre>

            <p>
                Observe el resultado.
            </p>


            <h3>Ejercicio 2</h3>

            <pre>
p {

    color: blue;

}

.texto {

    color: green;

}
            </pre>


            <h3>Ejercicio 3</h3>

            <pre>
p {

    color: blue;

}

#principal {

    color: red;

}
            </pre>


            <h3>Ejercicio 4</h3>

            <p>
                Combine etiqueta, clase e ID y observe
                cuál regla tiene prioridad.
            </p>

        </section>


        <!-- ==========================================
             RETO
        =========================================== -->

        <section class="informacion">

            <h2>⭐ Reto</h2>

            <p>
                Cree tres tarjetas utilizando HTML.
            </p>

            <p>
                Cada tarjeta debe tener:
            </p>

            <ul>

                <li>
                    Un título.
                </li>

                <li>
                    Un párrafo.
                </li>

                <li>
                    Una clase.
                </li>

            </ul>

            <p>
                Después cree diferentes reglas CSS
                para experimentar con la prioridad
                de los estilos.
            </p>

        </section>


        <!-- ==========================================
             MATERIAL DE APOYO
        =========================================== -->

        <section class="informacion">

            <h2>📖 Material de apoyo</h2>

            <p>
                Recuerde la estructura básica de un
                documento HTML:
            </p>

            <pre>
&lt;!DOCTYPE html&gt;

&lt;html lang="es"&gt;

&lt;head&gt;

    &lt;meta charset="UTF-8"&gt;

    &lt;title&gt;CSS avanzado&lt;/title&gt;

    &lt;link rel="stylesheet"
          href="style.css"&gt;

&lt;/head&gt;

&lt;body&gt;

    &lt;h1&gt;Mi página&lt;/h1&gt;

    &lt;p class="texto"&gt;
        Texto de ejemplo.
    &lt;/p&gt;

&lt;/body&gt;

&lt;/html&gt;
            </pre>

        </section>


        <!-- ==========================================
             ENTREGA
        =========================================== -->

        <section class="informacion">

            <h2>📤 Entrega</h2>

            <p>
                Cree una carpeta llamada:
            </p>

            <pre>
semana-01-css-avanzado/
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
apellido_nombre_css-avanzado.zip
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
