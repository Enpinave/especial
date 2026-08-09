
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

            <p>
                <strong>Segundo Periodo</strong>
            </p>

            <p>
                📐 Flexbox avanzado
            </p>

        </section>


        <!-- ==========================================
             CONTENIDO
        =========================================== -->

        <section class="informacion">

            <h2>📚 Contenido</h2>

            <p>
                En esta semana profundizaremos en
                Flexbox para construir estructuras
                más organizadas y flexibles.
            </p>

            <p>
                Aprenderemos a controlar el crecimiento,
                reducción, tamaño inicial y orden de
                los elementos dentro de un contenedor.
            </p>

        </section>


        <!-- ==========================================
             REPASO DE FLEXBOX
        =========================================== -->

        <section class="informacion">

            <h2>🔄 Repaso de Flexbox</h2>

            <p>
                Un contenedor Flexbox se crea utilizando:
            </p>

            <pre>
.contenedor {

    display: flex;

}
            </pre>

            <p>
                Algunas propiedades fundamentales son:
            </p>

            <pre>
justify-content
align-items
gap
flex-direction
flex-wrap
            </pre>

        </section>


        <!-- ==========================================
             FLEX-GROW
        =========================================== -->

        <section class="informacion">

            <h2>📈 flex-grow</h2>

            <p>
                La propiedad <strong>flex-grow</strong>
                determina cuánto puede crecer un elemento
                para ocupar el espacio disponible.
            </p>

            <pre>
.item {

    flex-grow: 1;

}
            </pre>

            <p>
                Si varios elementos tienen el mismo
                valor, pueden distribuir el espacio
                disponible proporcionalmente.
            </p>

        </section>


        <!-- ==========================================
             FLEX-SHRINK
        =========================================== -->

        <section class="informacion">

            <h2>📉 flex-shrink</h2>

            <p>
                Controla cuánto puede reducirse un
                elemento cuando el espacio disponible
                no es suficiente.
            </p>

            <pre>
.item {

    flex-shrink: 1;

}
            </pre>

        </section>


        <!-- ==========================================
             FLEX-BASIS
        =========================================== -->

        <section class="informacion">

            <h2>📏 flex-basis</h2>

            <p>
                Define el tamaño inicial de un elemento
                antes de distribuir el espacio restante.
            </p>

            <pre>
.item {

    flex-basis: 250px;

}
            </pre>

        </section>


        <!-- ==========================================
             FLEX
        =========================================== -->

        <section class="informacion">

            <h2>⚙️ La propiedad flex</h2>

            <p>
                Las propiedades anteriores pueden
                combinarse utilizando la propiedad
                <strong>flex</strong>.
            </p>

            <pre>
.item {

    flex: 1;

}
            </pre>

            <p>
                También podemos especificar los tres
                valores:
            </p>

            <pre>
.item {

    flex: 1 1 250px;

}
            </pre>

        </section>


        <!-- ==========================================
             ALIGN-SELF
        =========================================== -->

        <section class="informacion">

            <h2>🎯 align-self</h2>

            <p>
                Permite cambiar la alineación de un
                elemento individual dentro de un
                contenedor Flexbox.
            </p>

            <pre>
.item-especial {

    align-self: flex-end;

}
            </pre>

            <p>
                A diferencia de
                <strong>align-items</strong>,
                que afecta a todos los elementos,
                <strong>align-self</strong>
                permite modificar uno específicamente.
            </p>

        </section>


        <!-- ==========================================
             ORDER
        =========================================== -->

        <section class="informacion">

            <h2>🔢 order</h2>

            <p>
                La propiedad <strong>order</strong>
                permite modificar el orden visual
                de los elementos.
            </p>

            <pre>
.item {

    order: 2;

}
            </pre>

            <p>
                El valor predeterminado es:
            </p>

            <pre>
order: 0;
            </pre>

        </section>


        <!-- ==========================================
             FLEX-WRAP
        =========================================== -->

        <section class="informacion">

            <h2>↩️ flex-wrap</h2>

            <p>
                Permite que los elementos pasen a otra
                línea cuando no existe suficiente espacio.
            </p>

            <pre>
.contenedor {

    display: flex;

    flex-wrap: wrap;

}
            </pre>

            <p>
                Es especialmente útil para organizar
                tarjetas.
            </p>

        </section>


        <!-- ==========================================
             MENÚ CON FLEXBOX
        =========================================== -->

        <section class="informacion">

            <h2>🧭 Menú de navegación</h2>

            <p>
                Flexbox puede utilizarse para organizar
                un menú horizontal.
            </p>

            <pre>
&lt;nav class="menu"&gt;

    &lt;a href="#"&gt;Inicio&lt;/a&gt;

    &lt;a href="#"&gt;Nosotros&lt;/a&gt;

    &lt;a href="#"&gt;Servicios&lt;/a&gt;

    &lt;a href="#"&gt;Contacto&lt;/a&gt;

&lt;/nav&gt;
            </pre>

            <h3>CSS</h3>

            <pre>
.menu {

    display: flex;

    justify-content: center;

    gap: 25px;

}
            </pre>

        </section>


        <!-- ==========================================
             TARJETAS
        =========================================== -->

        <section class="informacion">

            <h2>🃏 Organización de tarjetas</h2>

            <p>
                Podemos utilizar Flexbox para organizar
                varias tarjetas.
            </p>

            <pre>
.tarjetas {

    display: flex;

    flex-wrap: wrap;

    gap: 20px;

}

.tarjeta {

    flex: 1 1 250px;

}
            </pre>

            <p>
                Esta técnica permite crear diseños más
                flexibles.
            </p>

        </section>


        <!-- ==========================================
             ACTIVIDAD
        =========================================== -->

        <section class="informacion">

            <h2>🛠️ Actividad</h2>

            <h3>
                Laboratorio: Página institucional
            </h3>

            <p>
                Cree una página web institucional que
                contenga:
            </p>

            <ul>

                <li>
                    Header.
                </li>

                <li>
                    Menú de navegación.
                </li>

                <li>
                    Sección principal.
                </li>

                <li>
                    Tres columnas.
                </li>

                <li>
                    Mínimo cuatro tarjetas.
                </li>

                <li>
                    Footer.
                </li>

            </ul>

            <h3>Parte 1 — Menú</h3>

            <p>
                Organice los enlaces utilizando Flexbox.
            </p>

            <h3>Parte 2 — Tarjetas</h3>

            <p>
                Organice cuatro tarjetas utilizando:
            </p>

            <pre>
display: flex;

flex-wrap: wrap;

gap: 20px;
            </pre>

            <h3>Parte 3 — Flex avanzado</h3>

            <p>
                Utilice como mínimo tres de las
                siguientes propiedades:
            </p>

            <pre>
flex-grow

flex-shrink

flex-basis

flex

align-self

order
            </pre>

        </section>


        <!-- ==========================================
             RETO
        =========================================== -->

        <section class="informacion">

            <h2>⭐ Reto</h2>

            <p>
                Diseñe una página de inicio para una
                institución educativa.
            </p>

            <p>
                Debe incluir:
            </p>

            <ul>

                <li>
                    Nombre y logotipo.
                </li>

                <li>
                    Menú de navegación.
                </li>

                <li>
                    Una sección de bienvenida.
                </li>

                <li>
                    Tres tarjetas informativas.
                </li>

                <li>
                    Una sección de noticias.
                </li>

                <li>
                    Pie de página.
                </li>

            </ul>

            <p>
                Utilice Flexbox para organizar la
                estructura principal.
            </p>

        </section>


        <!-- ==========================================
             MATERIAL DE APOYO
        =========================================== -->

        <section class="informacion">

            <h2>📖 Material de apoyo</h2>

            <pre>
display: flex;

flex-direction;

justify-content;

align-items;

align-self;

gap;

flex-wrap;

flex-grow;

flex-shrink;

flex-basis;

flex;

order;
            </pre>

            <p>
                Recuerde que Flexbox organiza los
                elementos principalmente sobre un
                eje principal y un eje transversal.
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
semana-03-flexbox/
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
apellido_nombre_flexbox.zip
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
