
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

            <h2>Semana 5</h2>

            <p>
                Diseño Web - Décimo
            </p>

            <p class="horas">
                <strong>Primer Periodo</strong>
            </p>

            <p>
                📝 Evaluación Parcial
            </p>

        </section>


        <!-- ==========================================
             INFORMACIÓN DE LA EVALUACIÓN
        =========================================== -->

        <section class="informacion">

            <h2>📝 Evaluación Parcial</h2>

            <p>
                Esta evaluación tiene como propósito
                comprobar los aprendizajes desarrollados
                durante las semanas 1 a 4.
            </p>

            <p>
                La evaluación será principalmente
                <strong>práctica</strong>.
            </p>

        </section>


        <!-- ==========================================
             CONTENIDOS A EVALUAR
        =========================================== -->

        <section class="informacion">

            <h2>📚 Contenidos evaluados</h2>

            <ul>

                <li>
                    Conceptos básicos de páginas web.
                </li>

                <li>
                    HTML.
                </li>

                <li>
                    Estructura básica de un documento HTML.
                </li>

                <li>
                    Uso de navegadores.
                </li>

                <li>
                    HTML semántico.
                </li>

                <li>
                    Diferencia entre frontend y backend.
                </li>

                <li>
                    Conceptos básicos de CSS.
                </li>

                <li>
                    Conexión entre HTML y un archivo CSS externo.
                </li>

            </ul>

        </section>


        <!-- ==========================================
             MATERIAL DE APOYO
        =========================================== -->

        <section class="informacion">

            <h2>📖 Material de apoyo</h2>

            <p>
                Antes de iniciar la evaluación puede
                revisar los contenidos trabajados durante
                las semanas anteriores.
            </p>

            <ul>

                <li>
                    Semana 1:
                    Primeros documentos HTML.
                </li>

                <li>
                    Semana 2:
                    HTML semántico.
                </li>

                <li>
                    Semana 3:
                    Frontend y Backend.
                </li>

                <li>
                    Semana 4:
                    Introducción a CSS.
                </li>

            </ul>

            <p>
                Durante la evaluación debe demostrar
                que comprende y puede aplicar estos
                conceptos.
            </p>

        </section>


        <!-- ==========================================
             PARTE 1 - CONCEPTUAL
        =========================================== -->

        <section class="informacion">

            <h2>🧠 Parte 1 — Conceptos</h2>

            <p>
                Responda las siguientes preguntas
                en un documento de texto.
            </p>

            <ol>

                <li>
                    ¿Qué es HTML?
                </li>

                <li>
                    ¿Cuál es la función de un navegador?
                </li>

                <li>
                    ¿Qué significa que una página sea semántica?
                </li>

                <li>
                    ¿Cuál es la función de
                    <strong>&lt;header&gt;</strong>?
                </li>

                <li>
                    ¿Cuál es la función de
                    <strong>&lt;main&gt;</strong>?
                </li>

                <li>
                    ¿Cuál es la diferencia entre frontend
                    y backend?
                </li>

                <li>
                    ¿Qué función cumple CSS?
                </li>

                <li>
                    ¿Cuál es la ventaja de utilizar
                    un archivo CSS externo?
                </li>

            </ol>

        </section>


        <!-- ==========================================
             PARTE 2 - PRÁCTICA
        =========================================== -->

        <section class="informacion">

            <h2>💻 Parte 2 — Desarrollo práctico</h2>

            <h3>
                Proyecto: Página web institucional
            </h3>

            <p>
                Cree una página web para una institución
                educativa.
            </p>


            <h3>La página debe contener</h3>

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
                    Mínimo dos
                    <strong>article</strong>
                </li>

                <li>
                    <strong>aside</strong>
                </li>

                <li>
                    <strong>footer</strong>
                </li>

            </ul>


            <h3>Contenido</h3>

            <p>
                La página debe presentar información
                relacionada con la institución.
            </p>

            <p>
                Puede incluir:
            </p>

            <ul>

                <li>
                    Nombre de la institución.
                </li>

                <li>
                    Información institucional.
                </li>

                <li>
                    Noticias.
                </li>

                <li>
                    Actividades.
                </li>

                <li>
                    Información de contacto.
                </li>

            </ul>

        </section>


        <!-- ==========================================
             PARTE 3 - CSS
        =========================================== -->

        <section class="informacion">

            <h2>🎨 Parte 3 — CSS</h2>

            <p>
                Cree un archivo externo llamado:
            </p>

            <pre>
style.css
            </pre>


            <p>
                Conecte el archivo CSS desde el
                <strong>&lt;head&gt;</strong>:
            </p>

            <pre>
&lt;link rel="stylesheet" href="style.css"&gt;
            </pre>


            <h3>Debe aplicar estilos a:</h3>

            <ul>

                <li>
                    Body.
                </li>

                <li>
                    Header.
                </li>

                <li>
                    Navegación.
                </li>

                <li>
                    Títulos.
                </li>

                <li>
                    Párrafos.
                </li>

                <li>
                    Articles.
                </li>

                <li>
                    Footer.
                </li>

            </ul>


            <h3>Condiciones</h3>

            <ul>

                <li>
                    Utilizar CSS externo.
                </li>

                <li>
                    No utilizar estilos inline.
                </li>

                <li>
                    Utilizar HTML semántico.
                </li>

                <li>
                    Mantener correctamente organizada
                    la estructura del código.
                </li>

            </ul>

        </section>


        <!-- ==========================================
             ESTRUCTURA DE ENTREGA
        =========================================== -->

        <section class="informacion">

            <h2>📁 Entrega</h2>

            <p>
                Organice el proyecto de la siguiente manera:
            </p>

            <pre>
evaluacion-parcial/
│
├── index.html
└── style.css
            </pre>

            <p>
                Comprima la carpeta como:
            </p>

            <pre>
apellido_nombre_parcial.zip
            </pre>

            <p>
                Revise que el archivo
                <strong>index.html</strong>
                funcione correctamente antes de realizar
                la entrega.
            </p>

        </section>


        <!-- ==========================================
             CRITERIOS
        =========================================== -->

        <section class="informacion">

            <h2>📊 Criterios de evaluación</h2>

            <table>

                <thead>

                    <tr>
                        <th>Criterio</th>
                        <th>Valor</th>
                    </tr>

                </thead>

                <tbody>

                    <tr>
                        <td>
                            Estructura HTML
                        </td>

                        <td>
                            20%
                        </td>
                    </tr>

                    <tr>
                        <td>
                            HTML semántico
                        </td>

                        <td>
                            20%
                        </td>
                    </tr>

                    <tr>
                        <td>
                            Conceptos de frontend
                        </td>

                        <td>
                            15%
                        </td>
                    </tr>

                    <tr>
                        <td>
                            Aplicación de CSS
                        </td>

                        <td>
                            25%
                        </td>
                    </tr>

                    <tr>
                        <td>
                            Organización y presentación
                        </td>

                        <td>
                            10%
                        </td>
                    </tr>

                    <tr>
                        <td>
                            Funcionamiento
                        </td>

                        <td>
                            10%
                        </td>
                    </tr>

                </tbody>

            </table>

        </section>


        <!-- ==========================================
             ENTREGA
        =========================================== -->

        <section class="informacion">

            <h2>📤 Entregar evaluación</h2>

            <p>
                Seleccione el archivo
                <strong>.zip</strong> que contiene
                su proyecto completo.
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
                    Archivo de evaluación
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
                    value="semana-05"
                >


                <button type="submit">
                    📤 Entregar evaluación
                </button>

            </form>

        </section>


    </div>

</main>


<?php

require_once __DIR__ . "/../../../../includes/footer.php";

?>

