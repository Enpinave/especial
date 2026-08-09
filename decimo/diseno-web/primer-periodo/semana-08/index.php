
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

            <h2>Semana 8</h2>

            <p>
                Diseño Web - Décimo
            </p>

            <p class="horas">
                <strong>Primer Periodo</strong>
            </p>

            <p>
                📐 Flexbox y distribución de elementos
            </p>

        </section>


        <!-- ==========================================
             CONTENIDO
        =========================================== -->

        <section class="informacion">

            <h2>📚 Contenido</h2>

            <h3>¿Qué es Flexbox?</h3>

            <p>
                Flexbox es un sistema de distribución
                de elementos de CSS que permite organizar
                fácilmente los elementos dentro de un
                contenedor.
            </p>

            <p>
                Con Flexbox podemos controlar la posición,
                separación y alineación de los elementos.
            </p>


            <h3>Contenedor y elementos</h3>

            <p>
                Para utilizar Flexbox necesitamos un
                elemento contenedor y elementos hijos.
            </p>

            <pre>
.contenedor {

    display: flex;

}
            </pre>

            <p>
                Los elementos que se encuentran dentro
                del contenedor pasan a comportarse como
                elementos flexibles.
            </p>


            <h3>📏 Eje principal y eje transversal</h3>

            <p>
                Flexbox trabaja principalmente con dos ejes:
            </p>

            <ul>

                <li>
                    <strong>Eje principal:</strong>
                    normalmente horizontal.
                </li>

                <li>
                    <strong>Eje transversal:</strong>
                    normalmente vertical.
                </li>

            </ul>


            <h3>Dirección de los elementos</h3>

            <pre>
.contenedor {

    display: flex;

    flex-direction: row;

}
            </pre>

            <p>
                También podemos utilizar:
            </p>

            <pre>
flex-direction: column;
            </pre>


            <h3>Distribución horizontal</h3>

            <p>
                La propiedad
                <strong>justify-content</strong>
                permite distribuir los elementos
                sobre el eje principal.
            </p>

            <pre>
.contenedor {

    display: flex;

    justify-content: center;

}
            </pre>

            <p>
                Algunos valores importantes son:
            </p>

            <ul>

                <li>flex-start</li>
                <li>center</li>
                <li>flex-end</li>
                <li>space-between</li>
                <li>space-around</li>
                <li>space-evenly</li>

            </ul>


            <h3>📍 Alineación vertical</h3>

            <p>
                La propiedad
                <strong>align-items</strong>
                permite controlar la alineación
                sobre el eje transversal.
            </p>

            <pre>
.contenedor {

    display: flex;

    align-items: center;

}
            </pre>


            <h3>↔️ Separación con gap</h3>

            <p>
                La propiedad
                <strong>gap</strong>
                permite establecer una separación
                uniforme entre los elementos.
            </p>

            <pre>
.contenedor {

    display: flex;

    gap: 20px;

}
            </pre>

        </section>


        <!-- ==========================================
             MATERIAL DE APOYO
        =========================================== -->

        <section class="informacion">

            <h2>📖 Material de apoyo</h2>

            <h3>Ejemplo básico</h3>

            <pre>
&lt;div class="contenedor"&gt;

    &lt;div class="tarjeta"&gt;
        Tarjeta 1
    &lt;/div&gt;

    &lt;div class="tarjeta"&gt;
        Tarjeta 2
    &lt;/div&gt;

    &lt;div class="tarjeta"&gt;
        Tarjeta 3
    &lt;/div&gt;

&lt;/div&gt;
            </pre>


            <h3>CSS</h3>

            <pre>
.contenedor {

    display: flex;

    justify-content: center;

    align-items: center;

    gap: 20px;

}
            </pre>


            <h3>Permitir que los elementos bajen</h3>

            <p>
                Cuando no existe suficiente espacio
                horizontal podemos utilizar
                <strong>flex-wrap</strong>.
            </p>

            <pre>
.contenedor {

    display: flex;

    flex-wrap: wrap;

    gap: 20px;

}
            </pre>


            <h3>Ejemplo de tarjetas</h3>

            <pre>
.tarjeta {

    width: 250px;

    padding: 20px;

    border: 1px solid #333;

    border-radius: 10px;

}
            </pre>


            <h3>Combinando Flexbox y el modelo de caja</h3>

            <pre>
.contenedor {

    display: flex;

    flex-wrap: wrap;

    justify-content: center;

    gap: 20px;

}

.tarjeta {

    width: 250px;

    padding: 20px;

    border: 1px solid #333;

    margin: 10px;

}
            </pre>


            <h3>💡 Recuerde</h3>

            <p>
                <strong>display: flex;</strong>
                convierte un elemento en contenedor
                flexible.
            </p>

            <p>
                <strong>justify-content</strong>
                controla la distribución sobre el
                eje principal.
            </p>

            <p>
                <strong>align-items</strong>
                controla la alineación sobre el
                eje transversal.
            </p>

            <p>
                <strong>gap</strong>
                controla la separación entre elementos.
            </p>

        </section>


        <!-- ==========================================
             ACTIVIDAD
        =========================================== -->

        <section class="informacion">

            <h2>🛠️ Actividad</h2>

            <h3>
                Reto: Galería de tarjetas con Flexbox
            </h3>

            <p>
                Construya una página web que presente
                información mediante tarjetas organizadas
                utilizando Flexbox.
            </p>


            <h3>Parte 1 — HTML</h3>

            <p>
                Cree un contenedor llamado
                <strong>.contenedor-tarjetas</strong>.
            </p>

            <p>
                Dentro coloque mínimo cuatro elementos
                <strong>article</strong>.
            </p>

            <pre>
&lt;section class="contenedor-tarjetas"&gt;

    &lt;article class="tarjeta"&gt;
        &lt;h2&gt;HTML&lt;/h2&gt;
        &lt;p&gt;Estructura web.&lt;/p&gt;
    &lt;/article&gt;

    &lt;article class="tarjeta"&gt;
        &lt;h2&gt;CSS&lt;/h2&gt;
        &lt;p&gt;Diseño web.&lt;/p&gt;
    &lt;/article&gt;

    &lt;article class="tarjeta"&gt;
        &lt;h2&gt;JavaScript&lt;/h2&gt;
        &lt;p&gt;Interactividad.&lt;/p&gt;
    &lt;/article&gt;

    &lt;article class="tarjeta"&gt;
        &lt;h2&gt;PHP&lt;/h2&gt;
        &lt;p&gt;Programación del servidor.&lt;/p&gt;
    &lt;/article&gt;

&lt;/section&gt;
            </pre>


            <h3>Parte 2 — Flexbox</h3>

            <p>
                Utilice CSS para convertir el contenedor
                en un contenedor Flexbox.
            </p>

            <pre>
.contenedor-tarjetas {

    display: flex;

    flex-wrap: wrap;

    justify-content: center;

    gap: 20px;

}
            </pre>


            <h3>Parte 3 — Diseñar las tarjetas</h3>

            <p>
                Cada tarjeta debe tener:
            </p>

            <ul>

                <li>
                    width
                </li>

                <li>
                    padding
                </li>

                <li>
                    border
                </li>

                <li>
                    border-radius
                </li>

                <li>
                    margin
                </li>

            </ul>


            <h3>Parte 4 — Experimentar</h3>

            <p>
                Cambie los valores de:
            </p>

            <pre>
justify-content
            </pre>

            <p>
                Pruebe:
            </p>

            <pre>
flex-start
center
flex-end
space-between
space-around
space-evenly
            </pre>

            <p>
                Observe cómo cambia la distribución
                de las tarjetas.
            </p>


            <h3>⭐ Reto adicional</h3>

            <p>
                Agregue dos tarjetas más relacionadas
                con el desarrollo web.
            </p>

            <p>
                Utilice <strong>flex-wrap: wrap;</strong>
                y reduzca el tamaño de la ventana
                del navegador para observar cómo
                las tarjetas se reorganizan.
            </p>


            <h3>🧪 Desafío</h3>

            <p>
                Cree una segunda sección utilizando
                <strong>flex-direction: column;</strong>
                y observe la diferencia con
                <strong>row</strong>.
            </p>


            <h3>Condiciones</h3>

            <ul>

                <li>
                    Utilizar HTML semántico.
                </li>

                <li>
                    Utilizar CSS externo.
                </li>

                <li>
                    Utilizar display: flex.
                </li>

                <li>
                    Utilizar justify-content.
                </li>

                <li>
                    Utilizar align-items.
                </li>

                <li>
                    Utilizar gap.
                </li>

                <li>
                    Utilizar flex-wrap.
                </li>

                <li>
                    Crear mínimo cuatro tarjetas.
                </li>

            </ul>

        </section>


        <!-- ==========================================
             MATERIAL DE EXPERIMENTACIÓN
        =========================================== -->

        <section class="informacion">

            <h2>🧪 Laboratorio de Flexbox</h2>

            <p>
                Realice las siguientes pruebas en su
                archivo CSS.
            </p>

            <h3>Prueba 1</h3>

            <pre>
justify-content: flex-start;
            </pre>

            <h3>Prueba 2</h3>

            <pre>
justify-content: center;
            </pre>

            <h3>Prueba 3</h3>

            <pre>
justify-content: space-between;
            </pre>

            <h3>Prueba 4</h3>

            <pre>
flex-direction: column;
            </pre>

            <h3>Prueba 5</h3>

            <pre>
flex-wrap: wrap;
            </pre>

            <p>
                Escriba en un comentario de su archivo
                CSS cuál de las configuraciones le
                pareció más útil y explique por qué.
            </p>

        </section>


        <!-- ==========================================
             ENTREGA
        =========================================== -->

        <section class="informacion">

            <h2>📤 Entrega</h2>

            <p>
                Organice el proyecto de la siguiente manera:
            </p>

            <pre>
flexbox/
│
├── index.html
└── style.css
            </pre>

            <p>
                Comprima los archivos en un archivo
                <strong>.zip</strong>.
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
                    value="primer-periodo"
                >

                <input
                    type="hidden"
                    name="semana"
                    value="semana-08"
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
