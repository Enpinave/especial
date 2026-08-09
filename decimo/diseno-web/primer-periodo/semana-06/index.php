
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

            <h2>Semana 6</h2>

            <p>
                Diseño Web - Décimo
            </p>

            <p class="horas">
                <strong>Primer Periodo</strong>
            </p>

            <p>
                🎨 Selectores CSS
            </p>

        </section>


        <!-- ==========================================
             CONTENIDO
        =========================================== -->

        <section class="informacion">

            <h2>📚 Contenido</h2>

            <h3>¿Qué es un selector CSS?</h3>

            <p>
                Un selector CSS permite indicar
                qué elementos HTML recibirán
                determinados estilos.
            </p>

            <p>
                Por ejemplo:
            </p>

            <pre>
p {
    color: blue;
}
            </pre>

            <p>
                En este caso, <strong>p</strong> es el selector
                y todos los elementos
                <strong>&lt;p&gt;</strong> recibirán
                el color indicado.
            </p>


            <h3>1. Selector de etiqueta</h3>

            <p>
                Selecciona todos los elementos de un
                determinado tipo.
            </p>

            <pre>
h1 {
    color: navy;
}

p {
    font-size: 18px;
}
            </pre>


            <h3>2. Selector de clase</h3>

            <p>
                Una clase permite aplicar un mismo estilo
                a diferentes elementos.
            </p>

            <p>
                En HTML utilizamos el atributo
                <strong>class</strong>.
            </p>

            <pre>
&lt;p class="destacado"&gt;
    Texto importante
&lt;/p&gt;
            </pre>

            <p>
                En CSS la clase se identifica utilizando
                un punto:
            </p>

            <pre>
.destacado {
    background-color: yellow;
    padding: 10px;
}
            </pre>


            <h3>3. Selector de ID</h3>

            <p>
                El selector de ID permite identificar
                un elemento específico.
            </p>

            <pre>
&lt;section id="principal"&gt;
    Contenido
&lt;/section&gt;
            </pre>

            <p>
                En CSS utilizamos el símbolo
                <strong>#</strong>.
            </p>

            <pre>
#principal {
    background-color: lightblue;
}
            </pre>


            <h3>4. Selector universal</h3>

            <p>
                El selector universal
                <strong>*</strong>
                permite seleccionar todos los elementos.
            </p>

            <pre>
* {
    box-sizing: border-box;
}
            </pre>


            <h3>5. Agrupar selectores</h3>

            <p>
                Podemos aplicar el mismo estilo
                a varios selectores.
            </p>

            <pre>
h1,
h2,
h3 {
    color: darkblue;
}
            </pre>

        </section>


        <!-- ==========================================
             MATERIAL DE APOYO
        =========================================== -->

        <section class="informacion">

            <h2>📖 Material de apoyo</h2>

            <h3>Resumen de selectores</h3>

            <table>

                <thead>

                    <tr>
                        <th>Selector</th>
                        <th>Símbolo</th>
                        <th>Ejemplo</th>
                    </tr>

                </thead>

                <tbody>

                    <tr>
                        <td>
                            Etiqueta
                        </td>

                        <td>
                            —
                        </td>

                        <td>
                            <code>p</code>
                        </td>
                    </tr>

                    <tr>
                        <td>
                            Clase
                        </td>

                        <td>
                            .
                        </td>

                        <td>
                            <code>.destacado</code>
                        </td>
                    </tr>

                    <tr>
                        <td>
                            ID
                        </td>

                        <td>
                            #
                        </td>

                        <td>
                            <code>#principal</code>
                        </td>
                    </tr>

                    <tr>
                        <td>
                            Universal
                        </td>

                        <td>
                            *
                        </td>

                        <td>
                            <code>*</code>
                        </td>
                    </tr>

                </tbody>

            </table>


            <h3>Ejemplo completo</h3>

            <pre>
&lt;!DOCTYPE html&gt;

&lt;html lang="es"&gt;

&lt;head&gt;

    &lt;meta charset="UTF-8"&gt;

    &lt;title&gt;Selectores CSS&lt;/title&gt;

    &lt;link rel="stylesheet"
          href="style.css"&gt;

&lt;/head&gt;

&lt;body&gt;

    &lt;h1&gt;
        Mi página
    &lt;/h1&gt;

    &lt;p class="destacado"&gt;
        Este texto es importante.
    &lt;/p&gt;

    &lt;p&gt;
        Este es otro párrafo.
    &lt;/p&gt;

    &lt;section id="principal"&gt;

        Contenido principal.

    &lt;/section&gt;

&lt;/body&gt;

&lt;/html&gt;
            </pre>


            <h3>Archivo style.css</h3>

            <pre>
* {
    box-sizing: border-box;
}

body {
    font-family: Arial, sans-serif;
}

h1 {
    color: navy;
}

p {
    color: #333;
}

.destacado {
    background-color: yellow;
    padding: 10px;
}

#principal {
    background-color: lightblue;
    padding: 20px;
}
            </pre>


            <h3>💡 Recuerde</h3>

            <p>
                Una <strong>clase</strong> puede utilizarse
                en varios elementos.
            </p>

            <p>
                Un <strong>ID</strong> debe identificar
                de manera única un elemento dentro
                de la página.
            </p>

        </section>


        <!-- ==========================================
             ACTIVIDAD
        =========================================== -->

        <section class="informacion">

            <h2>🛠️ Actividad</h2>

            <h3>
                Reto: Diseñando mi página con selectores
            </h3>

            <p>
                Utilice la página creada en las semanas
                anteriores y mejore su presentación
                utilizando diferentes selectores CSS.
            </p>


            <h3>Parte 1 — Selector de etiqueta</h3>

            <p>
                Modifique mediante CSS:
            </p>

            <ul>

                <li>
                    <strong>body</strong>
                </li>

                <li>
                    <strong>h1</strong>
                </li>

                <li>
                    <strong>h2</strong>
                </li>

                <li>
                    <strong>p</strong>
                </li>

            </ul>


            <h3>Parte 2 — Clases</h3>

            <p>
                Cree mínimo tres clases:
            </p>

            <pre>
.destacado

.importante

.tarjeta
            </pre>

            <p>
                Utilice cada clase en los elementos
                correspondientes de HTML.
            </p>


            <h3>Parte 3 — ID</h3>

            <p>
                Cree un elemento con un ID llamado:
            </p>

            <pre>
#principal
            </pre>

            <p>
                Utilice CSS para darle una apariencia
                diferente.
            </p>


            <h3>Parte 4 — Agrupar selectores</h3>

            <p>
                Cree una regla que permita aplicar
                el mismo estilo a varios títulos.
            </p>

            <pre>
h1,
h2,
h3 {
    color: darkblue;
}
            </pre>


            <h3>⭐ Reto adicional</h3>

            <p>
                Cree una sección de noticias utilizando
                tres elementos <strong>article</strong>.
            </p>

            <p>
                Utilice una clase llamada
                <strong>.noticia</strong>
                para darles a los tres artículos
                una apariencia similar.
            </p>


            <h3>Condiciones</h3>

            <ul>

                <li>
                    Utilizar archivo CSS externo.
                </li>

                <li>
                    Utilizar selectores de etiqueta.
                </li>

                <li>
                    Utilizar mínimo tres clases.
                </li>

                <li>
                    Utilizar mínimo un ID.
                </li>

                <li>
                    Utilizar agrupación de selectores.
                </li>

                <li>
                    Mantener HTML y CSS separados.
                </li>

            </ul>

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
selectores-css/
│
├── index.html
└── style.css
            </pre>

            <p>
                Comprima los dos archivos en un archivo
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
                    value="semana-06"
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