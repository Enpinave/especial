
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

            <p>
                <strong>Segundo Periodo</strong>
            </p>

            <p>
                📝 Formularios HTML y diseño con CSS
            </p>

        </section>


        <!-- ==========================================
             CONTENIDO
        =========================================== -->

        <section class="informacion">

            <h2>📚 Contenido</h2>

            <p>
                En esta semana aprenderemos a crear y
                diseñar formularios HTML utilizando
                diferentes tipos de controles y
                propiedades CSS.
            </p>

            <p>
                Los formularios permiten recopilar
                información proporcionada por los
                usuarios.
            </p>

            <p>
                Aprenderemos a combinar
                <strong>HTML</strong> y
                <strong>CSS</strong> para crear
                formularios claros, organizados y
                adaptables a diferentes pantallas.
            </p>

        </section>


        <!-- ==========================================
             FORMULARIO
        =========================================== -->

        <section class="informacion">

            <h2>📝 ¿Qué es un formulario?</h2>

            <p>
                Un formulario HTML permite al usuario
                introducir información que posteriormente
                puede ser procesada por una aplicación
                web.
            </p>

            <p>
                La estructura básica es:
            </p>

            <pre>
&lt;form&gt;

    ...

&lt;/form&gt;
            </pre>

        </section>


        <!-- ==========================================
             LABEL
        =========================================== -->

        <section class="informacion">

            <h2>🏷️ label</h2>

            <p>
                La etiqueta
                <strong>&lt;label&gt;</strong>
                permite identificar el propósito de
                un campo del formulario.
            </p>

            <pre>
&lt;label for="nombre"&gt;
    Nombre:
&lt;/label&gt;

&lt;input
    type="text"
    id="nombre"
&gt;
            </pre>

            <p>
                El atributo
                <strong>for</strong>
                debe coincidir con el
                <strong>id</strong>
                del campo correspondiente.
            </p>

        </section>


        <!-- ==========================================
             INPUT
        =========================================== -->

        <section class="informacion">

            <h2>⌨️ input</h2>

            <p>
                La etiqueta
                <strong>&lt;input&gt;</strong>
                permite crear diferentes tipos de
                campos.
            </p>

            <pre>
&lt;input type="text"&gt;
            </pre>

            <p>
                Algunos tipos importantes son:
            </p>

            <ul>

                <li>
                    text
                </li>

                <li>
                    email
                </li>

                <li>
                    password
                </li>

                <li>
                    number
                </li>

                <li>
                    date
                </li>

                <li>
                    tel
                </li>

                <li>
                    url
                </li>

            </ul>

        </section>


        <!-- ==========================================
             REQUIRED
        =========================================== -->

        <section class="informacion">

            <h2>✅ required</h2>

            <p>
                El atributo
                <strong>required</strong>
                permite indicar que un campo debe ser
                diligenciado antes de enviar el formulario.
            </p>

            <pre>
&lt;input
    type="text"
    required
&gt;
            </pre>

        </section>


        <!-- ==========================================
             PLACEHOLDER
        =========================================== -->

        <section class="informacion">

            <h2>💬 placeholder</h2>

            <p>
                El atributo
                <strong>placeholder</strong>
                muestra una indicación dentro del campo.
            </p>

            <pre>
&lt;input
    type="text"
    placeholder="Escriba su nombre"
&gt;
            </pre>

            <p>
                El placeholder sirve como orientación,
                pero no reemplaza al elemento
                <strong>label</strong>.
            </p>

        </section>


        <!-- ==========================================
             TEXTAREA
        =========================================== -->

        <section class="informacion">

            <h2>📝 textarea</h2>

            <p>
                Utilizamos
                <strong>&lt;textarea&gt;</strong>
                cuando necesitamos que el usuario escriba
                un texto más extenso.
            </p>

            <pre>
&lt;textarea
    name="mensaje"
    rows="5"
&gt;&lt;/textarea&gt;
            </pre>

        </section>


        <!-- ==========================================
             SELECT
        =========================================== -->

        <section class="informacion">

            <h2>📋 select y option</h2>

            <p>
                Permiten crear listas desplegables.
            </p>

            <pre>
&lt;select name="grado"&gt;

    &lt;option value="decimo"&gt;
        Décimo
    &lt;/option&gt;

    &lt;option value="undecimo"&gt;
        Undécimo
    &lt;/option&gt;

&lt;/select&gt;
            </pre>

        </section>


        <!-- ==========================================
             RADIO
        =========================================== -->

        <section class="informacion">

            <h2>🔘 Radio buttons</h2>

            <p>
                Los botones de tipo
                <strong>radio</strong>
                permiten seleccionar una opción entre
                varias alternativas.
            </p>

            <pre>
&lt;input
    type="radio"
    name="jornada"
    value="manana"
&gt;

&lt;label&gt;
    Mañana
&lt;/label&gt;
            </pre>

            <p>
                Los elementos que pertenecen al mismo
                grupo deben compartir el mismo atributo
                <strong>name</strong>.
            </p>

        </section>


        <!-- ==========================================
             CHECKBOX
        =========================================== -->

        <section class="informacion">

            <h2>☑️ Checkbox</h2>

            <p>
                Los checkbox permiten seleccionar una
                o varias opciones.
            </p>

            <pre>
&lt;input
    type="checkbox"
    name="intereses"
    value="html"
&gt;

&lt;label&gt;
    HTML
&lt;/label&gt;
            </pre>

        </section>


        <!-- ==========================================
             BUTTON
        =========================================== -->

        <section class="informacion">

            <h2>🔘 button</h2>

            <p>
                Podemos utilizar botones para realizar
                diferentes acciones.
            </p>

            <pre>
&lt;button type="submit"&gt;
    Enviar
&lt;/button&gt;
            </pre>

            <p>
                El botón
                <strong>submit</strong>
                permite enviar el formulario.
            </p>

        </section>


        <!-- ==========================================
             NAME
        =========================================== -->

        <section class="informacion">

            <h2>🏷️ El atributo name</h2>

            <p>
                El atributo
                <strong>name</strong>
                identifica el dato que será enviado
                cuando se procese el formulario.
            </p>

            <pre>
&lt;input
    type="text"
    name="nombre"
&gt;
            </pre>

            <p>
                Este concepto será especialmente
                importante cuando posteriormente
                trabajemos con PHP.
            </p>

        </section>


        <!-- ==========================================
             FORMULARIO COMPLETO
        =========================================== -->

        <section class="informacion">

            <h2>🧩 Formulario completo</h2>

            <pre>
&lt;form&gt;

    &lt;label for="nombre"&gt;
        Nombre:
    &lt;/label&gt;

    &lt;input
        type="text"
        id="nombre"
        name="nombre"
        required
    &gt;


    &lt;label for="correo"&gt;
        Correo:
    &lt;/label&gt;

    &lt;input
        type="email"
        id="correo"
        name="correo"
        required
    &gt;


    &lt;button type="submit"&gt;
        Enviar
    &lt;/button&gt;

&lt;/form&gt;
            </pre>

        </section>


        <!-- ==========================================
             CSS PARA FORMULARIOS
        =========================================== -->

        <section class="informacion">

            <h2>🎨 CSS para formularios</h2>

            <p>
                Podemos utilizar CSS para mejorar la
                presentación de los formularios.
            </p>

            <pre>
form {

    max-width: 600px;

    margin: auto;

}


input,
textarea,
select {

    width: 100%;

    padding: 10px;

    margin-bottom: 15px;

}
            </pre>

        </section>


        <!-- ==========================================
             FOCUS
        =========================================== -->

        <section class="informacion">

            <h2>🎯 :focus</h2>

            <p>
                La pseudoclase
                <strong>:focus</strong>
                permite modificar un campo cuando el
                usuario está interactuando con él.
            </p>

            <pre>
input:focus {

    outline: 2px solid #333;

}
            </pre>

        </section>


        <!-- ==========================================
             BOTONES
        =========================================== -->

        <section class="informacion">

            <h2>✨ Diseñando botones</h2>

            <pre>
button {

    padding: 10px 20px;

    border: none;

    border-radius: 6px;

    cursor: pointer;

}


button:hover {

    transform: scale(1.03);

}
            </pre>

        </section>


        <!-- ==========================================
             FORMULARIOS RESPONSIVE
        =========================================== -->

        <section class="informacion">

            <h2>📱 Formularios Responsive</h2>

            <p>
                Los formularios también deben adaptarse
                a diferentes tamaños de pantalla.
            </p>

            <pre>
form {

    width: 90%;

    max-width: 600px;

    margin: auto;

}
            </pre>

            <p>
                De esta manera el formulario puede
                visualizarse correctamente tanto en
                computadores como en dispositivos móviles.
            </p>

        </section>


        <!-- ==========================================
             ACTIVIDAD
        =========================================== -->

        <section class="informacion">

            <h2>🛠️ Actividad</h2>

            <h3>
                Laboratorio: Formulario de registro
            </h3>

            <p>
                Diseñe un formulario para registrar
                estudiantes de la institución.
            </p>

            <p>
                El formulario debe contener:
            </p>

            <ul>

                <li>
                    Nombre completo.
                </li>

                <li>
                    Correo electrónico.
                </li>

                <li>
                    Número telefónico.
                </li>

                <li>
                    Fecha de nacimiento.
                </li>

                <li>
                    Grado.
                </li>

                <li>
                    Jornada.
                </li>

                <li>
                    Intereses.
                </li>

                <li>
                    Comentarios.
                </li>

                <li>
                    Botón de envío.
                </li>

            </ul>


            <h3>Requisitos</h3>

            <ul>

                <li>
                    Cada campo debe tener su
                    correspondiente label.
                </li>

                <li>
                    Utilizar correctamente los atributos
                    id y name.
                </li>

                <li>
                    Utilizar required en los campos
                    necesarios.
                </li>

                <li>
                    Aplicar estilos CSS.
                </li>

                <li>
                    Utilizar :focus.
                </li>

                <li>
                    Aplicar :hover al botón.
                </li>

                <li>
                    El formulario debe ser responsive.
                </li>

            </ul>

        </section>


        <!-- ==========================================
             RETO
        =========================================== -->

        <section class="informacion">

            <h2>⭐ Reto</h2>

            <p>
                Cree un formulario de inscripción para
                una actividad institucional.
            </p>

            <p>
                El formulario debe utilizar al menos
                cinco tipos diferentes de controles HTML.
            </p>

            <p>
                Además, debe presentar un diseño visual
                coherente utilizando CSS.
            </p>

        </section>


        <!-- ==========================================
             MATERIAL DE APOYO
        =========================================== -->

        <section class="informacion">

            <h2>📖 Material de apoyo</h2>

            <pre>
form

label

input

textarea

select

option

button

name

id

for

required

placeholder

:focus

:hover
            </pre>

            <p>
                Recuerde:
                <strong>label</strong>,
                <strong>id</strong> y
                <strong>for</strong>
                deben estar correctamente relacionados.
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
semana-08-formulario/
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
apellido_nombre_formulario.zip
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
