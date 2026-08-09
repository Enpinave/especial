
<?php

require_once __DIR__ . "/../../../../../includes/header.php";
require_once __DIR__ . "/../../../../../includes/nav.php";

?>

<main>

    <div class="contenedor">

        <section class="pagina-grado">

            <h2>📝 Evaluación Acumulativa</h2>

            <p>
                Diseño Web - Décimo
            </p>

            <p>
                Segundo Periodo
            </p>

            <p>
                <strong>Evaluación tipo ICFES</strong>
            </p>

        </section>


        <!-- ==========================================
             INSTRUCCIONES
        =========================================== -->

        <section class="informacion">

            <h2>📋 Instrucciones</h2>

            <p>
                Lee cuidadosamente cada situación y
                selecciona una sola respuesta.
            </p>

            <p>
                Todas las preguntas tienen cuatro
                opciones: A, B, C y D.
            </p>

            <p>
                <strong>
                    La evaluación contiene 20 preguntas.
                </strong>
            </p>

        </section>


        <form method="post" action="resultado.php">


            <!-- ======================================
                 PREGUNTA 1
            ======================================= -->

            <section class="informacion">

                <h3>Pregunta 1</h3>

                <p>
                    Un estudiante tiene las siguientes
                    reglas CSS:
                </p>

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
                    Un párrafo tiene las tres condiciones:
                </p>

<pre>
&lt;p id="principal" class="texto"&gt;
    Hola
&lt;/p&gt;
</pre>

                <p>
                    ¿Qué color tendrá finalmente el texto?
                </p>

                <label>
                    <input type="radio" name="p1" value="A">
                    A. Azul
                </label><br>

                <label>
                    <input type="radio" name="p1" value="B">
                    B. Verde
                </label><br>

                <label>
                    <input type="radio" name="p1" value="C">
                    C. Rojo
                </label><br>

                <label>
                    <input type="radio" name="p1" value="D">
                    D. Negro
                </label>

            </section>


            <!-- ======================================
                 PREGUNTA 2
            ======================================= -->

            <section class="informacion">

                <h3>Pregunta 2</h3>

                <p>
                    Observa el siguiente código:
                </p>

<pre>
div {
    color: blue;
}

.contenedor {
    color: red;
}
</pre>

<pre>
&lt;div class="contenedor"&gt;
    &lt;p&gt;Texto&lt;/p&gt;
&lt;/div&gt;
</pre>

                <p>
                    Si el párrafo no tiene una regla
                    propia de color, ¿qué propiedad permite
                    que el texto pueda recibir el color
                    heredado del elemento padre?
                </p>

                <label>
                    <input type="radio" name="p2" value="A">
                    A. El navegador siempre utiliza negro.
                </label><br>

                <label>
                    <input type="radio" name="p2" value="B">
                    B. El color puede heredarse del elemento padre.
                </label><br>

                <label>
                    <input type="radio" name="p2" value="C">
                    C. CSS elimina automáticamente el párrafo.
                </label><br>

                <label>
                    <input type="radio" name="p2" value="D">
                    D. La propiedad color nunca puede heredarse.
                </label>

            </section>


            <!-- ======================================
                 PREGUNTA 3
            ======================================= -->

            <section class="informacion">

                <h3>Pregunta 3</h3>

                <p>
                    Un estudiante observa que una regla CSS
                    no produce el resultado esperado porque
                    otra regla tiene mayor especificidad.
                </p>

                <p>
                    ¿Cuál selector tiene mayor especificidad?
                </p>

                <label>
                    <input type="radio" name="p3" value="A">
                    A. <code>p</code>
                </label><br>

                <label>
                    <input type="radio" name="p3" value="B">
                    B. <code>.texto</code>
                </label><br>

                <label>
                    <input type="radio" name="p3" value="C">
                    C. <code>#principal</code>
                </label><br>

                <label>
                    <input type="radio" name="p3" value="D">
                    D. <code>div p</code>
                </label>

            </section>


            <!-- ======================================
                 PREGUNTA 4
            ======================================= -->

            <section class="informacion">

                <h3>Pregunta 4</h3>

                <p>
                    Un botón cambia de color cuando el usuario
                    coloca el cursor sobre él.
                </p>

<pre>
.boton:hover {
    background-color: blue;
}
</pre>

                <p>
                    ¿Qué representa <code>:hover</code>?
                </p>

                <label>
                    <input type="radio" name="p4" value="A">
                    A. Una etiqueta HTML.
                </label><br>

                <label>
                    <input type="radio" name="p4" value="B">
                    B. Una pseudoclase.
                </label><br>

                <label>
                    <input type="radio" name="p4" value="C">
                    C. Un pseudoelemento.
                </label><br>

                <label>
                    <input type="radio" name="p4" value="D">
                    D. Una propiedad de Flexbox.
                </label>

            </section>


            <!-- ======================================
                 PREGUNTA 5
            ======================================= -->

            <section class="informacion">

                <h3>Pregunta 5</h3>

                <p>
                    Un diseñador desea insertar contenido
                    visual antes del contenido de un elemento
                    sin modificar directamente el HTML.
                </p>

<pre>
.titulo::before {
    content: "★ ";
}
</pre>

                <p>
                    ¿Qué característica está utilizando?
                </p>

                <label>
                    <input type="radio" name="p5" value="A">
                    A. Una pseudoclase.
                </label><br>

                <label>
                    <input type="radio" name="p5" value="B">
                    B. Un pseudoelemento.
                </label><br>

                <label>
                    <input type="radio" name="p5" value="C">
                    C. Una Media Query.
                </label><br>

                <label>
                    <input type="radio" name="p5" value="D">
                    D. Una propiedad Grid.
                </label>

            </section>


            <!-- ======================================
                 PREGUNTA 6
            ======================================= -->

            <section class="informacion">

                <h3>Pregunta 6</h3>

                <p>
                    Se desea colocar tres tarjetas una al lado
                    de otra utilizando Flexbox.
                </p>

<pre>
.contenedor {
    display: ______;
}
</pre>

                <p>
                    ¿Cuál propiedad permite activar Flexbox?
                </p>

                <label>
                    <input type="radio" name="p6" value="A">
                    A. display: block;
                </label><br>

                <label>
                    <input type="radio" name="p6" value="B">
                    B. display: flex;
                </label><br>

                <label>
                    <input type="radio" name="p6" value="C">
                    C. display: grid;
                </label><br>

                <label>
                    <input type="radio" name="p6" value="D">
                    D. position: flex;
                </label>

            </section>


            <!-- ======================================
                 PREGUNTA 7
            ======================================= -->

            <section class="informacion">

                <h3>Pregunta 7</h3>

                <p>
                    Un estudiante utiliza:
                </p>

<pre>
.contenedor {
    display: flex;
    justify-content: center;
}
</pre>

                <p>
                    ¿Cuál es el propósito principal de
                    <code>justify-content: center</code>?
                </p>

                <label>
                    <input type="radio" name="p7" value="A">
                    A. Centrar los elementos en el eje principal.
                </label><br>

                <label>
                    <input type="radio" name="p7" value="B">
                    B. Cambiar el color del texto.
                </label><br>

                <label>
                    <input type="radio" name="p7" value="C">
                    C. Crear columnas automáticamente.
                </label><br>

                <label>
                    <input type="radio" name="p7" value="D">
                    D. Ocultar los elementos.
                </label>

            </section>


            <!-- ======================================
                 PREGUNTA 8
            ======================================= -->

            <section class="informacion">

                <h3>Pregunta 8</h3>

                <p>
                    En un menú Flexbox se desea cambiar el
                    orden visual de un elemento sin cambiar
                    su posición en el HTML.
                </p>

                <p>
                    ¿Qué propiedad puede utilizarse?
                </p>

                <label>
                    <input type="radio" name="p8" value="A">
                    A. float
                </label><br>

                <label>
                    <input type="radio" name="p8" value="B">
                    B. order
                </label><br>

                <label>
                    <input type="radio" name="p8" value="C">
                    C. position
                </label><br>

                <label>
                    <input type="radio" name="p8" value="D">
                    D. z-index
                </label>

            </section>


            <!-- ======================================
                 PREGUNTA 9
            ======================================= -->

            <section class="informacion">

                <h3>Pregunta 9</h3>

                <p>
                    Un estudiante desea crear una cuadrícula
                    de tres columnas iguales.
                </p>

<pre>
.contenedor {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
}
</pre>

                <p>
                    ¿Qué resultado se espera?
                </p>

                <label>
                    <input type="radio" name="p9" value="A">
                    A. Tres columnas de tamaño proporcional igual.
                </label><br>

                <label>
                    <input type="radio" name="p9" value="B">
                    B. Una sola columna.
                </label><br>

                <label>
                    <input type="radio" name="p9" value="C">
                    C. Tres filas obligatorias.
                </label><br>

                <label>
                    <input type="radio" name="p9" value="D">
                    D. Se desactiva Grid.
                </label>

            </section>


            <!-- ======================================
                 PREGUNTA 10
            ======================================= -->

            <section class="informacion">

                <h3>Pregunta 10</h3>

                <p>
                    ¿Cuál propiedad se utiliza para definir
                    las columnas principales de una cuadrícula
                    CSS Grid?
                </p>

                <label>
                    <input type="radio" name="p10" value="A">
                    A. flex-direction
                </label><br>

                <label>
                    <input type="radio" name="p10" value="B">
                    B. grid-template-columns
                </label><br>

                <label>
                    <input type="radio" name="p10" value="C">
                    C. column-flex
                </label><br>

                <label>
                    <input type="radio" name="p10" value="D">
                    D. display-columns
                </label>

            </section>


            <!-- ======================================
                 PREGUNTA 11
            ======================================= -->

            <section class="informacion">

                <h3>Pregunta 11</h3>

                <p>
                    Un estudiante necesita conectar su archivo
                    HTML con una hoja de estilos externa llamada
                    <code>estilos.css</code>.
                </p>

<pre>
&lt;link
    rel="stylesheet"
    href="estilos.css"
&gt;
</pre>

                <p>
                    ¿Cuál es la función de
                    <code>rel="stylesheet"</code>?
                </p>

                <label>
                    <input type="radio" name="p11" value="A">
                    A. Indicar que el recurso es una hoja de estilos.
                </label><br>

                <label>
                    <input type="radio" name="p11" value="B">
                    B. Crear un formulario.
                </label><br>

                <label>
                    <input type="radio" name="p11" value="C">
                    C. Crear una imagen.
                </label><br>

                <label>
                    <input type="radio" name="p11" value="D">
                    D. Ejecutar JavaScript.
                </label>

            </section>


            <!-- ======================================
                 PREGUNTA 12
            ======================================= -->

            <section class="informacion">

                <h3>Pregunta 12</h3>

                <p>
                    En el siguiente código:
                </p>

<pre>
&lt;link
    rel="stylesheet"
    href="css/estilos.css"
&gt;
</pre>

                <p>
                    ¿Qué representa
                    <code>href="css/estilos.css"</code>?
                </p>

                <label>
                    <input type="radio" name="p12" value="A">
                    A. La ubicación del archivo CSS.
                </label><br>

                <label>
                    <input type="radio" name="p12" value="B">
                    B. El nombre de una etiqueta HTML.
                </label><br>

                <label>
                    <input type="radio" name="p12" value="C">
                    C. Una pseudoclase.
                </label><br>

                <label>
                    <input type="radio" name="p12" value="D">
                    D. Una propiedad de Grid.
                </label>

            </section>


            <!-- ======================================
                 PREGUNTA 13
            ======================================= -->

            <section class="informacion">

                <h3>Pregunta 13</h3>

                <p>
                    Una página debe mostrar cuatro columnas
                    en computadores, pero una sola columna
                    en celulares.
                </p>

                <p>
                    ¿Qué herramienta CSS es especialmente
                    apropiada para establecer reglas
                    diferentes según el ancho de pantalla?
                </p>

                <label>
                    <input type="radio" name="p13" value="A">
                    A. Media Query
                </label><br>

                <label>
                    <input type="radio" name="p13" value="B">
                    B. Pseudoelemento
                </label><br>

                <label>
                    <input type="radio" name="p13" value="C">
                    C. Herencia
                </label><br>

                <label>
                    <input type="radio" name="p13" value="D">
                    D. Especificidad
                </label>

            </section>


            <!-- ======================================
                 PREGUNTA 14
            ======================================= -->

            <section class="informacion">

                <h3>Pregunta 14</h3>

                <p>
                    Observa:
                </p>

<pre>
@media (max-width: 600px) {

    .tarjetas {
        grid-template-columns: 1fr;
    }

}
</pre>

                <p>
                    ¿Cuándo se aplicará esta regla?
                </p>

                <label>
                    <input type="radio" name="p14" value="A">
                    A. Cuando la pantalla tenga más de 600px.
                </label><br>

                <label>
                    <input type="radio" name="p14" value="B">
                    B. Cuando la pantalla tenga como máximo 600px.
                </label><br>

                <label>
                    <input type="radio" name="p14" value="C">
                    C. Solamente al imprimir.
                </label><br>

                <label>
                    <input type="radio" name="p14" value="D">
                    D. Nunca.
                </label>

            </section>


            <!-- ======================================
                 PREGUNTA 15
            ======================================= -->

            <section class="informacion">

                <h3>Pregunta 15</h3>

                <p>
                    Una imagen debe adaptarse al ancho
                    disponible de su contenedor sin
                    desbordarse.
                </p>

                <p>
                    ¿Cuál regla es una solución apropiada?
                </p>

                <label>
                    <input type="radio" name="p15" value="A">
                    A. width: 5000px;
                </label><br>

                <label>
                    <input type="radio" name="p15" value="B">
                    B. max-width: 100%;
                </label><br>

                <label>
                    <input type="radio" name="p15" value="C">
                    C. display: none;
                </label><br>

                <label>
                    <input type="radio" name="p15" value="D">
                    D. position: fixed;
                </label>

            </section>


            <!-- ======================================
                 PREGUNTA 16
            ======================================= -->

            <section class="informacion">

                <h3>Pregunta 16</h3>

                <p>
                    Un estudiante desea que un botón cambie
                    visualmente cuando recibe el foco mediante
                    teclado.
                </p>

                <p>
                    ¿Qué pseudoclase resulta apropiada?
                </p>

                <label>
                    <input type="radio" name="p16" value="A">
                    A. :hover
                </label><br>

                <label>
                    <input type="radio" name="p16" value="B">
                    B. :focus
                </label><br>

                <label>
                    <input type="radio" name="p16" value="C">
                    C. ::before
                </label><br>

                <label>
                    <input type="radio" name="p16" value="D">
                    D. :rooter
                </label>

            </section>


            <!-- ======================================
                 PREGUNTA 17
            ======================================= -->

            <section class="informacion">

                <h3>Pregunta 17</h3>

                <p>
                    Un formulario contiene:
                </p>

<pre>
&lt;label for="correo"&gt;
    Correo
&lt;/label&gt;

&lt;input
    type="email"
    id="correo"
    name="correo"
    required
&gt;
</pre>

                <p>
                    ¿Cuál es la función de
                    <code>required</code>?
                </p>

                <label>
                    <input type="radio" name="p17" value="A">
                    A. Ocultar el campo.
                </label><br>

                <label>
                    <input type="radio" name="p17" value="B">
                    B. Hacer obligatorio el campo.
                </label><br>

                <label>
                    <input type="radio" name="p17" value="C">
                    C. Cambiar el color del campo.
                </label><br>

                <label>
                    <input type="radio" name="p17" value="D">
                    D. Eliminar el formulario.
                </label>

            </section>


            <!-- ======================================
                 PREGUNTA 18
            ======================================= -->

            <section class="informacion">

                <h3>Pregunta 18</h3>

                <p>
                    Un estudiante crea un formulario y quiere
                    asociar correctamente una etiqueta
                    <code>label</code> con un campo
                    <code>input</code>.
                </p>

<pre>
&lt;label for="nombre"&gt;
    Nombre
&lt;/label&gt;

&lt;input id="nombre"&gt;
</pre>

                <p>
                    ¿Por qué funciona esta relación?
                </p>

                <label>
                    <input type="radio" name="p18" value="A">
                    A. Porque for y id tienen el mismo valor.
                </label><br>

                <label>
                    <input type="radio" name="p18" value="B">
                    B. Porque ambos elementos tienen la misma clase.
                </label><br>

                <label>
                    <input type="radio" name="p18" value="C">
                    C. Porque HTML siempre relaciona todos los campos.
                </label><br>

                <label>
                    <input type="radio" name="p18" value="D">
                    D. Porque CSS realiza la conexión.
                </label>

            </section>


            <!-- ======================================
                 PREGUNTA 19
            ======================================= -->

            <section class="informacion">

                <h3>Pregunta 19</h3>

                <p>
                    Un estudiante tiene una carpeta llamada
                    <code>imagenes</code> y dentro de ella
                    está el archivo <code>logo.png</code>.
                </p>

                <p>
                    El archivo HTML está en la carpeta
                    principal del proyecto.
                </p>

                <p>
                    ¿Cuál ruta es correcta para mostrar
                    la imagen?
                </p>

                <label>
                    <input type="radio" name="p19" value="A">
                    A. src="logo.png"
                </label><br>

                <label>
                    <input type="radio" name="p19" value="B">
                    B. src="/logo.png"
                </label><br>

                <label>
                    <input type="radio" name="p19" value="C">
                    C. src="imagenes/logo.png"
                </label><br>

                <label>
                    <input type="radio" name="p19" value="D">
                    D. src="css/logo.png"
                </label>

            </section>


            <!-- ======================================
                 PREGUNTA 20
            ======================================= -->

            <section class="informacion">

                <h3>Pregunta 20</h3>

                <p>
                    Un estudiante termina su página web y
                    observa que en computador se ve
                    correctamente, pero en un celular las
                    tarjetas se salen de la pantalla.
                </p>

                <p>
                    ¿Cuál sería la mejor estrategia para
                    solucionar el problema?
                </p>

                <label>
                    <input type="radio" name="p20" value="A">
                    A. Aumentar todas las imágenes.
                </label><br>

                <label>
                    <input type="radio" name="p20" value="B">
                    B. Utilizar diseño responsive y Media Queries.
                </label><br>

                <label>
                    <input type="radio" name="p20" value="C">
                    C. Eliminar todo el CSS.
                </label><br>

                <label>
                    <input type="radio" name="p20" value="D">
                    D. Utilizar únicamente etiquetas &lt;h1&gt;.
                </label>

            </section>


            <!-- ======================================
                 FINALIZAR
            ======================================= -->

            <section class="informacion">

                <h2>🏁 Finalizar evaluación</h2>

                <p>
                    Revisa cuidadosamente tus respuestas
                    antes de enviar la evaluación.
                </p>

                <button type="submit">
                    📝 Enviar evaluación
                </button>

            </section>


        </form>

    </div>

</main>


<?php

require_once __DIR__ . "/../../../../../../includes/footer.php";

?>
