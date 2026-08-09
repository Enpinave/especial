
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

            <h2>Cuarto Periodo - Semana 1</h2>

            <p>
                Diseño Web - Décimo
            </p>

            <p>
                🚀 Planeación y estructura de un proyecto web
            </p>

        </section>


        <!-- ==========================================
             INTRODUCCIÓN
        =========================================== -->

        <section class="informacion">

            <h2>📚 Introducción</h2>

            <p>
                En este cuarto periodo vamos a trabajar en
                la construcción de un proyecto web completo.
            </p>

            <p>
                Antes de comenzar a programar debemos
                aprender a organizar nuestras ideas,
                definir qué queremos construir y establecer
                la estructura de nuestro proyecto.
            </p>

            <p>
                Un buen proyecto comienza con una buena
                planificación.
            </p>

        </section>


        <!-- ==========================================
             OBJETIVOS
        =========================================== -->

        <section class="informacion">

            <h2>🎯 Objetivos</h2>

            <ul>

                <li>
                    Comprender las etapas básicas de un
                    proyecto web.
                </li>

                <li>
                    Identificar las necesidades del usuario.
                </li>

                <li>
                    Definir el propósito de una aplicación
                    web.
                </li>

                <li>
                    Organizar correctamente los archivos
                    del proyecto.
                </li>

                <li>
                    Diseñar una estructura inicial antes
                    de comenzar a programar.
                </li>

            </ul>

        </section>


        <!-- ==========================================
             ¿QUÉ ES UN PROYECTO WEB?
        =========================================== -->

        <section class="informacion">

            <h2>🌐 ¿Qué es un proyecto web?</h2>

            <p>
                Un proyecto web es un conjunto de archivos,
                recursos y código que trabajan juntos para
                construir una página o aplicación que puede
                ejecutarse en un navegador.
            </p>

            <p>
                En nuestro caso trabajaremos principalmente
                con:
            </p>

            <ul>

                <li>
                    <strong>HTML:</strong>
                    estructura y contenido.
                </li>

                <li>
                    <strong>CSS:</strong>
                    diseño y presentación.
                </li>

                <li>
                    <strong>JavaScript:</strong>
                    comportamiento e interacción.
                </li>

            </ul>

        </section>


        <!-- ==========================================
             PLANIFICACIÓN
        =========================================== -->

        <section class="informacion">

            <h2>🧠 Antes de programar</h2>

            <p>
                Antes de escribir código debemos responder
                algunas preguntas:
            </p>

            <ol>

                <li>
                    ¿Qué problema queremos solucionar?
                </li>

                <li>
                    ¿Quién utilizará nuestra aplicación?
                </li>

                <li>
                    ¿Qué información necesita ingresar
                    el usuario?
                </li>

                <li>
                    ¿Qué resultado debe mostrar la
                    aplicación?
                </li>

                <li>
                    ¿Qué elementos debe tener la interfaz?
                </li>

            </ol>

        </section>


        <!-- ==========================================
             EJEMPLO
        =========================================== -->

        <section class="informacion">

            <h2>💡 Ejemplo de proyecto</h2>

            <p>
                Supongamos que queremos crear una aplicación
                para calcular el promedio de un estudiante.
            </p>

            <h3>Problema</h3>

            <p>
                Un estudiante necesita calcular rápidamente
                su promedio.
            </p>

            <h3>Usuario</h3>

            <p>
                Estudiantes de décimo grado.
            </p>

            <h3>Datos de entrada</h3>

            <ul>

                <li>
                    Nota 1
                </li>

                <li>
                    Nota 2
                </li>

                <li>
                    Nota 3
                </li>

            </ul>

            <h3>Resultado</h3>

            <p>
                El promedio de las tres notas.
            </p>

        </section>


        <!-- ==========================================
             ESTRUCTURA DEL PROYECTO
        =========================================== -->

        <section class="informacion">

            <h2>📁 Organización de archivos</h2>

            <p>
                Una buena organización facilita el desarrollo
                y mantenimiento del proyecto.
            </p>

<pre>
mi-proyecto/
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
    └── imagenes
</pre>

            <p>
                Cada tipo de archivo tiene una función
                específica.
            </p>

        </section>


        <!-- ==========================================
             HTML
        =========================================== -->

        <section class="informacion">

            <h2>🌐 HTML</h2>

            <p>
                El archivo <strong>index.html</strong>
                contiene la estructura principal de la
                aplicación.
            </p>

<pre>
&lt;!DOCTYPE html&gt;

&lt;html lang="es"&gt;

&lt;head&gt;

    &lt;meta charset="UTF-8"&gt;

    &lt;title&gt;
        Mi proyecto
    &lt;/title&gt;

&lt;/head&gt;

&lt;body&gt;

    &lt;h1&gt;
        Mi proyecto web
    &lt;/h1&gt;

&lt;/body&gt;

&lt;/html&gt;
</pre>

        </section>


        <!-- ==========================================
             CSS
        =========================================== -->

        <section class="informacion">

            <h2>🎨 CSS</h2>

            <p>
                El archivo CSS se encargará de definir
                la apariencia de nuestra aplicación.
            </p>

<pre>
body {

    font-family: Arial;

}

h1 {

    text-align: center;

}
</pre>

        </section>


        <!-- ==========================================
             JAVASCRIPT
        =========================================== -->

        <section class="informacion">

            <h2>⚙️ JavaScript</h2>

            <p>
                JavaScript permitirá agregar comportamiento
                e interacción a nuestra aplicación.
            </p>

<pre>
const mensaje = "Hola estudiante";

console.log(mensaje);
</pre>

            <p>
                Durante las siguientes semanas iremos
                aumentando progresivamente la funcionalidad.
            </p>

        </section>


        <!-- ==========================================
             ACTIVIDAD
        =========================================== -->

        <section class="informacion">

            <h2>🛠️ Actividad práctica</h2>

            <p>
                Diseña la idea del proyecto web que
                desarrollarás durante este periodo.
            </p>

            <h3>Debes definir:</h3>

            <ol>

                <li>
                    Nombre del proyecto.
                </li>

                <li>
                    Problema que quieres solucionar.
                </li>

                <li>
                    Usuario al que está dirigido.
                </li>

                <li>
                    Datos que ingresará el usuario.
                </li>

                <li>
                    Resultado que mostrará.
                </li>

                <li>
                    Elementos que tendrá la interfaz.
                </li>

            </ol>

        </section>


        <!-- ==========================================
             RETO
        =========================================== -->

        <section class="informacion">

            <h2>🚀 Reto</h2>

            <p>
                Crea en tu computador una carpeta llamada:
            </p>

<pre>
proyecto-cuarto-periodo
</pre>

            <p>
                Dentro de ella crea la siguiente estructura:
            </p>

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

            <p>
                Por ahora no necesitas desarrollar toda
                la aplicación. Solamente prepara correctamente
                la estructura.
            </p>

        </section>


        <!-- ==========================================
             LISTA DE VERIFICACIÓN
        =========================================== -->

        <section class="informacion">

            <h2>✅ Lista de verificación</h2>

            <ul>

                <li>
                    ☐ Definí el nombre del proyecto.
                </li>

                <li>
                    ☐ Identifiqué el problema.
                </li>

                <li>
                    ☐ Definí el usuario.
                </li>

                <li>
                    ☐ Definí los datos de entrada.
                </li>

                <li>
                    ☐ Definí el resultado.
                </li>

                <li>
                    ☐ Creé la carpeta del proyecto.
                </li>

                <li>
                    ☐ Creé index.html.
                </li>

                <li>
                    ☐ Creé la carpeta css.
                </li>

                <li>
                    ☐ Creé la carpeta js.
                </li>

                <li>
                    ☐ Creé la carpeta img.
                </li>

            </ul>

        </section>


        <!-- ==========================================
             CIERRE
        =========================================== -->

        <section class="informacion">

            <h2>🏁 Conclusión</h2>

            <p>
                Un buen desarrollador no comienza escribiendo
                código sin planificación.
            </p>

            <p>
                Primero comprende el problema, organiza la
                solución y después comienza a programar.
            </p>

            <p>
                En la próxima semana comenzaremos a convertir
                nuestra idea en una aplicación web funcional.
            </p>

            <p>
                🚀 ¡Comenzamos nuestro proyecto!
            </p>

        </section>

    </div>

</main>


<?php

require_once __DIR__ . "/../../../../includes/footer.php";

?>
