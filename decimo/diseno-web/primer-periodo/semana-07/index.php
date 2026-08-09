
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

            <p class="horas">
                <strong>Primer Periodo</strong>
            </p>

            <p>
                📦 Modelo de Caja en CSS
            </p>

        </section>


        <!-- ==========================================
             CONTENIDO
        =========================================== -->

        <section class="informacion">

            <h2>📚 Contenido</h2>

            <h3>¿Qué es el modelo de caja?</h3>

            <p>
                En CSS, cada elemento HTML puede entenderse
                como una caja.
            </p>

            <p>
                Esta caja está formada por diferentes partes
                que permiten controlar su tamaño y el espacio
                que ocupa dentro de la página.
            </p>


            <h3>Las cuatro partes de la caja</h3>

            <ol>

                <li>
                    <strong>Content:</strong>
                    contenido del elemento.
                </li>

                <li>
                    <strong>Padding:</strong>
                    espacio interno.
                </li>

                <li>
                    <strong>Border:</strong>
                    borde de la caja.
                </li>

                <li>
                    <strong>Margin:</strong>
                    espacio externo.
                </li>

            </ol>


            <h3>Representación</h3>

            <pre>
┌───────────────────────────────────┐
│              MARGIN               │
│   ┌───────────────────────────┐   │
│   │          BORDER           │   │
│   │   ┌───────────────────┐   │   │
│   │   │      PADDING      │   │   │
│   │   │   ┌───────────┐   │   │   │
│   │   │   │  CONTENT  │   │   │   │
│   │   │   └───────────┘   │   │   │
│   │   └───────────────────┘   │   │
│   └───────────────────────────┘   │
└───────────────────────────────────┘
            </pre>


            <h3>Width y Height</h3>

            <p>
                Las propiedades
                <strong>width</strong> y
                <strong>height</strong>
                permiten controlar el ancho y alto
                de un elemento.
            </p>

            <pre>
.tarjeta {
    width: 300px;
    height: 200px;
}
            </pre>


            <h3>Padding</h3>

            <p>
                El padding controla el espacio entre
                el contenido y el borde.
            </p>

            <pre>
.tarjeta {
    padding: 20px;
}
            </pre>


            <h3>Border</h3>

            <p>
                El border permite definir un borde
                alrededor del elemento.
            </p>

            <pre>
.tarjeta {
    border: 2px solid black;
}
            </pre>


            <h3>Margin</h3>

            <p>
                El margin controla el espacio exterior
                de un elemento.
            </p>

            <pre>
.tarjeta {
    margin: 20px;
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
.tarjeta {

    width: 300px;

    padding: 20px;

    border: 2px solid black;

    margin: 20px;

}
            </pre>


            <h3>¿Qué ocurre?</h3>

            <p>
                El contenido se encuentra en el centro
                de la caja.
            </p>

            <p>
                El <strong>padding</strong> crea espacio
                entre el contenido y el borde.
            </p>

            <p>
                El <strong>border</strong> rodea la caja.
            </p>

            <p>
                El <strong>margin</strong> separa la caja
                de otros elementos.
            </p>


            <h3>Box-sizing</h3>

            <p>
                Una regla muy utilizada en CSS es:
            </p>

            <pre>
* {
    box-sizing: border-box;
}
            </pre>

            <p>
                Esto facilita el control del tamaño
                de los elementos porque el ancho y alto
                incluyen el contenido, el padding y el borde.
            </p>


            <h3>Ejemplo de tarjeta</h3>

            <pre>
.tarjeta {

    width: 300px;

    padding: 20px;

    border: 1px solid #333;

    margin: 20px;

    border-radius: 10px;

}
            </pre>


            <h3>💡 Recuerde</h3>

            <p>
                <strong>Padding</strong> = espacio interno.
            </p>

            <p>
                <strong>Margin</strong> = espacio externo.
            </p>

            <p>
                <strong>Border</strong> = borde de la caja.
            </p>

        </section>


        <!-- ==========================================
             ACTIVIDAD
        =========================================== -->

        <section class="informacion">

            <h2>🛠️ Actividad</h2>

            <h3>
                Reto: Construyendo tarjetas con CSS
            </h3>

            <p>
                Cree una página web que presente
                información mediante tarjetas.
            </p>


            <h3>Parte 1 — Estructura HTML</h3>

            <p>
                Cree mínimo tres elementos
                <strong>article</strong>.
            </p>

            <pre>
&lt;article class="tarjeta"&gt;

    &lt;h2&gt;Tarjeta 1&lt;/h2&gt;

    &lt;p&gt;
        Contenido de la tarjeta.
    &lt;/p&gt;

&lt;/article&gt;
            </pre>


            <h3>Parte 2 — Aplicar el modelo de caja</h3>

            <p>
                Cree en CSS una clase llamada
                <strong>.tarjeta</strong>.
            </p>

            <p>
                La clase debe utilizar como mínimo:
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
                    margin
                </li>

            </ul>


            <h3>Parte 3 — Modificar la presentación</h3>

            <p>
                Agregue:
            </p>

            <ul>

                <li>
                    color de fondo
                </li>

                <li>
                    color del texto
                </li>

                <li>
                    border-radius
                </li>

                <li>
                    tamaño de los títulos
                </li>

            </ul>


            <h3>Parte 4 — Experimentar</h3>

            <p>
                Modifique los valores de
                <strong>padding</strong> y
                <strong>margin</strong>
                y observe cómo cambia la separación
                de las tarjetas.
            </p>


            <h3>⭐ Reto adicional</h3>

            <p>
                Cree tres tarjetas diferentes:
            </p>

            <ul>

                <li>
                    Una tarjeta sobre HTML.
                </li>

                <li>
                    Una tarjeta sobre CSS.
                </li>

                <li>
                    Una tarjeta sobre JavaScript.
                </li>

            </ul>

            <p>
                Las tres deben utilizar la misma clase
                <strong>.tarjeta</strong>.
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
                    Utilizar una clase
                    <strong>.tarjeta</strong>.
                </li>

                <li>
                    Aplicar width.
                </li>

                <li>
                    Aplicar padding.
                </li>

                <li>
                    Aplicar border.
                </li>

                <li>
                    Aplicar margin.
                </li>

                <li>
                    Utilizar box-sizing.
                </li>

            </ul>

        </section>


        <!-- ==========================================
             MATERIAL PARA EXPERIMENTAR
        =========================================== -->

        <section class="informacion">

            <h2>🧪 Experimentación</h2>

            <p>
                Pruebe diferentes valores y observe
                qué sucede.
            </p>

            <pre>
padding: 5px;
padding: 20px;
padding: 40px;
            </pre>

            <p>Ahora pruebe:</p>

            <pre>
margin: 5px;
margin: 20px;
margin: 40px;
            </pre>

            <p>
                Finalmente modifique:
            </p>

            <pre>
width: 200px;
width: 300px;
width: 400px;
            </pre>

            <p>
                Explique con sus propias palabras qué
                efecto produce cada propiedad.
            </p>

        </section>


        <!-- ==========================================
             ENTREGA
        =========================================== -->

        <section class="informacion">

            <h2>📤 Entrega</h2>

            <p>
                Organice el proyecto así:
            </p>

            <pre>
modelo-caja/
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
