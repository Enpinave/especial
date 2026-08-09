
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

            <h2>Cuarto Periodo - Semana 2</h2>

            <p>
                Diseño Web - Décimo
            </p>

            <p>
                🎨 Construcción de la interfaz web
            </p>

        </section>


        <!-- ==========================================
             INTRODUCCIÓN
        =========================================== -->

        <section class="informacion">

            <h2>📚 Introducción</h2>

            <p>
                En la semana anterior planificamos nuestro
                proyecto web. Ahora comenzaremos a convertir
                esa idea en una interfaz real utilizando
                HTML y CSS.
            </p>

            <p>
                Primero construiremos la estructura de la
                página y posteriormente aplicaremos estilos
                para mejorar su presentación.
            </p>

        </section>


        <!-- ==========================================
             OBJETIVOS
        =========================================== -->

        <section class="informacion">

            <h2>🎯 Objetivos</h2>

            <ul>

                <li>
                    Construir una estructura HTML organizada.
                </li>

                <li>
                    Utilizar HTML semántico.
                </li>

                <li>
                    Crear encabezados, secciones y contenido.
                </li>

                <li>
                    Conectar correctamente un archivo CSS.
                </li>

                <li>
                    Aplicar estilos básicos a la interfaz.
                </li>

                <li>
                    Utilizar clases e identificadores.
                </li>

            </ul>

        </section>


        <!-- ==========================================
             ESTRUCTURA HTML
        =========================================== -->

        <section class="informacion">

            <h2>🌐 Estructura HTML</h2>

            <p>
                Una página web debe tener una estructura
                clara y organizada.
            </p>

<pre>
&lt;header&gt;

    Encabezado

&lt;/header&gt;

&lt;nav&gt;

    Menú

&lt;/nav&gt;

&lt;main&gt;

    Contenido principal

    &lt;section&gt;

        Sección

    &lt;/section&gt;

&lt;/main&gt;

&lt;footer&gt;

    Pie de página

&lt;/footer&gt;
</pre>

            <p>
                El uso de elementos semánticos facilita la
                comprensión y mantenimiento del código.
            </p>

        </section>


        <!-- ==========================================
             HTML SEMÁNTICO
        =========================================== -->

        <section class="informacion">

            <h2>🧩 HTML semántico</h2>

            <p>
                Algunos elementos importantes son:
            </p>

            <ul>

                <li>
                    <strong>header:</strong>
                    encabezado.
                </li>

                <li>
                    <strong>nav:</strong>
                    navegación.
                </li>

                <li>
                    <strong>main:</strong>
                    contenido principal.
                </li>

                <li>
                    <strong>section:</strong>
                    sección temática.
                </li>

                <li>
                    <strong>article:</strong>
                    contenido independiente.
                </li>

                <li>
                    <strong>footer:</strong>
                    pie de página.
                </li>

            </ul>

        </section>


        <!-- ==========================================
             EJEMPLO HTML
        =========================================== -->

        <section class="informacion">

            <h2>💻 Ejemplo</h2>

<pre>
&lt;header&gt;

    &lt;h1&gt;Mi proyecto web&lt;/h1&gt;

&lt;/header&gt;

&lt;nav&gt;

    &lt;a href="#"&gt;Inicio&lt;/a&gt;
    &lt;a href="#"&gt;Información&lt;/a&gt;
    &lt;a href="#"&gt;Contacto&lt;/a&gt;

&lt;/nav&gt;

&lt;main&gt;

    &lt;section&gt;

        &lt;h2&gt;Bienvenido&lt;/h2&gt;

        &lt;p&gt;
            Esta es mi aplicación web.
        &lt;/p&gt;

    &lt;/section&gt;

&lt;/main&gt;

&lt;footer&gt;

    &lt;p&gt;
        Mi proyecto web
    &lt;/p&gt;

&lt;/footer&gt;
</pre>

        </section>


        <!-- ==========================================
             CSS
        =========================================== -->

        <section class="informacion">

            <h2>🎨 CSS</h2>

            <p>
                CSS permite modificar la apariencia de los
                elementos HTML.
            </p>

            <p>
                Algunas propiedades que utilizaremos:
            </p>

            <ul>

                <li>
                    <strong>color</strong>
                </li>

                <li>
                    <strong>background-color</strong>
                </li>

                <li>
                    <strong>font-size</strong>
                </li>

                <li>
                    <strong>padding</strong>
                </li>

                <li>
                    <strong>margin</strong>
                </li>

                <li>
                    <strong>border</strong>
                </li>

                <li>
                    <strong>width</strong>
                </li>

                <li>
                    <strong>max-width</strong>
                </li>

            </ul>

        </section>


        <!-- ==========================================
             CONEXIÓN CSS
        =========================================== -->

        <section class="informacion">

            <h2>🔗 Conectar CSS</h2>

            <p>
                El archivo CSS se conecta dentro de
                <strong>&lt;head&gt;</strong>:
            </p>

<pre>
&lt;link
    rel="stylesheet"
    href="css/estilos.css"
&gt;
</pre>

            <p>
                De esta manera el navegador cargará los
                estilos definidos en nuestro archivo CSS.
            </p>

        </section>


        <!-- ==========================================
             EJEMPLO CSS
        =========================================== -->

        <section class="informacion">

            <h2>🖌️ Ejemplo de estilos</h2>

<pre>
body {

    font-family: Arial, sans-serif;

    margin: 0;

    background-color: #f4f4f4;

}

header {

    padding: 30px;

    text-align: center;

}

section {

    max-width: 900px;

    margin: 20px auto;

    padding: 20px;

    background-color: white;

    border-radius: 10px;

}
</pre>

        </section>


        <!-- ==========================================
             CLASES
        =========================================== -->

        <section class="informacion">

            <h2>🏷️ Clases CSS</h2>

            <p>
                Las clases permiten aplicar los mismos
                estilos a diferentes elementos.
            </p>

<pre>
&lt;div class="tarjeta"&gt;

    &lt;h2&gt;Producto&lt;/h2&gt;

    &lt;p&gt;
        Información del producto.
    &lt;/p&gt;

&lt;/div&gt;
</pre>

            <p>
                En CSS una clase se selecciona utilizando
                un punto:
            </p>

<pre>
.tarjeta {

    padding: 20px;

    border: 1px solid #ccc;

}
</pre>

        </section>


        <!-- ==========================================
             ACTIVIDAD
        =========================================== -->

        <section class="informacion">

            <h2>🛠️ Actividad práctica</h2>

            <p>
                Retoma el proyecto que planificaste en la
                Semana 1.
            </p>

            <h3>Paso 1</h3>

            <p>
                Abre tu archivo:
            </p>

<pre>
index.html
</pre>

            <h3>Paso 2</h3>

            <p>
                Crea una estructura utilizando:
            </p>

<pre>
header
nav
main
section
footer
</pre>

            <h3>Paso 3</h3>

            <p>
                Conecta:
            </p>

<pre>
css/estilos.css
</pre>

            <h3>Paso 4</h3>

            <p>
                Aplica estilos a toda la interfaz.
            </p>

        </section>


        <!-- ==========================================
             RETO
        =========================================== -->

        <section class="informacion">

            <h2>🚀 Reto de la semana</h2>

            <p>
                Construye la primera versión visual de tu
                proyecto.
            </p>

            <p>
                Debe contener como mínimo:
            </p>

            <ul>

                <li>
                    Un encabezado.
                </li>

                <li>
                    Un menú de navegación.
                </li>

                <li>
                    Un contenido principal.
                </li>

                <li>
                    Una sección informativa.
                </li>

                <li>
                    Un pie de página.
                </li>

                <li>
                    Archivo CSS externo.
                </li>

            </ul>

        </section>


        <!-- ==========================================
             ESTRUCTURA ESPERADA
        =========================================== -->

        <section class="informacion">

            <h2>📁 Estructura del proyecto</h2>

<pre>
proyecto-cuarto-periodo/
│
├── index.html
│
├── css/
│   └── estilos.css
│
├── js/
│   └── script.js
│
└── img/
</pre>

        </section>


        <!-- ==========================================
             LISTA DE VERIFICACIÓN
        =========================================== -->

        <section class="informacion">

            <h2>✅ Lista de verificación</h2>

            <ul>

                <li>
                    ☐ Tengo un archivo index.html.
                </li>

                <li>
                    ☐ Utilicé HTML semántico.
                </li>

                <li>
                    ☐ Tengo header.
                </li>

                <li>
                    ☐ Tengo nav.
                </li>

                <li>
                    ☐ Tengo main.
                </li>

                <li>
                    ☐ Tengo section.
                </li>

                <li>
                    ☐ Tengo footer.
                </li>

                <li>
                    ☐ El CSS está en un archivo externo.
                </li>

                <li>
                    ☐ La página tiene estilos.
                </li>

                <li>
                    ☐ El proyecto abre correctamente
                    en el navegador.
                </li>

            </ul>

        </section>


        <!-- ==========================================
             CONCLUSIÓN
        =========================================== -->

        <section class="informacion">

            <h2>🏁 Conclusión</h2>

            <p>
                En esta semana convertimos la idea de nuestro
                proyecto en una primera interfaz web.
            </p>

            <p>
                En la siguiente semana comenzaremos a darle
                comportamiento utilizando JavaScript.
            </p>

            <p>
                🚀 ¡Nuestra aplicación empieza a tomar forma!
            </p>

        </section>

    </div>

</main>


<?php

require_once __DIR__ . "/../../../../includes/footer.php";

?>
