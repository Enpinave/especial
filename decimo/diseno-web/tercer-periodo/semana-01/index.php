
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

            <h2>Tercer Periodo</h2>

            <p>
                Diseño Web - Décimo
            </p>

            <p>
                💻 Semana 1 — Introducción a JavaScript
            </p>

        </section>


        <!-- ==========================================
             INTRODUCCIÓN
        =========================================== -->

        <section class="informacion">

            <h2>📚 Introducción</h2>

            <p>
                Durante los dos primeros periodos
                aprendimos a construir y diseñar páginas
                web utilizando HTML y CSS.
            </p>

            <p>
                Ahora comenzaremos una nueva etapa:
                <strong>JavaScript</strong>.
            </p>

            <p>
                JavaScript permitirá que nuestras páginas
                puedan responder a las acciones del usuario
                y tengan un comportamiento interactivo.
            </p>

        </section>


        <!-- ==========================================
             OBJETIVO
        =========================================== -->

        <section class="informacion">

            <h2>🎯 Objetivo</h2>

            <p>
                Comprender qué es JavaScript, cómo se
                incorpora en una página HTML y cómo ejecutar
                las primeras instrucciones.
            </p>

        </section>


        <!-- ==========================================
             CONTENIDO
        =========================================== -->

        <section class="informacion">

            <h2>📖 Contenido</h2>

            <h3>¿Qué es JavaScript?</h3>

            <p>
                JavaScript es un lenguaje de programación
                utilizado principalmente para agregar
                comportamiento e interactividad a las
                páginas web.
            </p>

            <p>
                Con JavaScript podemos, por ejemplo:
            </p>

            <ul>

                <li>
                    Mostrar mensajes.
                </li>

                <li>
                    Responder a eventos del usuario.
                </li>

                <li>
                    Modificar contenido de una página.
                </li>

                <li>
                    Cambiar estilos.
                </li>

                <li>
                    Validar formularios.
                </li>

                <li>
                    Realizar cálculos.
                </li>

                <li>
                    Crear aplicaciones web interactivas.
                </li>

            </ul>

        </section>


        <!-- ==========================================
             HTML CSS JAVASCRIPT
        =========================================== -->

        <section class="informacion">

            <h2>🌐 HTML + CSS + JavaScript</h2>

            <p>
                Podemos pensar en una página web como una
                combinación de tres tecnologías:
            </p>

            <table>

                <thead>

                    <tr>

                        <th>
                            Tecnología
                        </th>

                        <th>
                            Función
                        </th>

                    </tr>

                </thead>

                <tbody>

                    <tr>

                        <td>
                            HTML
                        </td>

                        <td>
                            Estructura y contenido
                        </td>

                    </tr>

                    <tr>

                        <td>
                            CSS
                        </td>

                        <td>
                            Diseño y presentación
                        </td>

                    </tr>

                    <tr>

                        <td>
                            JavaScript
                        </td>

                        <td>
                            Comportamiento e interacción
                        </td>

                    </tr>

                </tbody>

            </table>

        </section>


        <!-- ==========================================
             FORMAS DE INCORPORAR JAVASCRIPT
        =========================================== -->

        <section class="informacion">

            <h2>📌 ¿Cómo agregamos JavaScript?</h2>

            <p>
                Existen diferentes formas de incorporar
                JavaScript en una página HTML.
            </p>

            <h3>1. JavaScript interno</h3>

            <p>
                Podemos escribir JavaScript dentro de la
                etiqueta <code>&lt;script&gt;</code>.
            </p>

<pre>
&lt;script&gt;

    alert("Hola mundo");

&lt;/script&gt;
</pre>

            <h3>2. JavaScript externo</h3>

            <p>
                También podemos crear un archivo separado
                con extensión <strong>.js</strong>.
            </p>

<pre>
js/
└── script.js
</pre>

            <p>
                Y conectarlo desde HTML:
            </p>

<pre>
&lt;script src="js/script.js"&gt;&lt;/script&gt;
</pre>

            <p>
                Esta será la forma que utilizaremos
                principalmente durante el curso.
            </p>

        </section>


        <!-- ==========================================
             PRIMER PROGRAMA
        =========================================== -->

        <section class="informacion">

            <h2>💻 Nuestro primer programa</h2>

            <p>
                Crearemos una página HTML y un archivo
                JavaScript externo.
            </p>

            <h3>HTML</h3>

<pre>
&lt;!DOCTYPE html&gt;

&lt;html lang="es"&gt;

&lt;head&gt;

    &lt;meta charset="UTF-8"&gt;

    &lt;title&gt;
        Mi primer JavaScript
    &lt;/title&gt;

&lt;/head&gt;

&lt;body&gt;

    &lt;h1&gt;
        Mi primera página con JavaScript
    &lt;/h1&gt;

    &lt;script src="js/script.js"&gt;&lt;/script&gt;

&lt;/body&gt;

&lt;/html&gt;
</pre>

            <h3>JavaScript</h3>

<pre>
alert("¡Hola! Estoy aprendiendo JavaScript");
</pre>

        </section>


        <!-- ==========================================
             CONSOLA
        =========================================== -->

        <section class="informacion">

            <h2>🛠️ Herramientas del navegador</h2>

            <p>
                Los navegadores modernos incluyen
                herramientas para desarrolladores.
            </p>

            <p>
                Podemos abrirlas utilizando:
            </p>

<pre>
F12
</pre>

            <p>
                o mediante el menú del navegador:
            </p>

<pre>
Más herramientas
        ↓
Herramientas para desarrolladores
        ↓
Console
</pre>

            <p>
                La consola nos permitirá observar
                mensajes y posteriormente comprobar
                errores de nuestros programas.
            </p>

        </section>


        <!-- ==========================================
             CONSOLE.LOG
        =========================================== -->

        <section class="informacion">

            <h2>🖥️ console.log()</h2>

            <p>
                Una de las primeras instrucciones que
                aprenderemos será:
            </p>

<pre>
console.log("Hola mundo");
</pre>

            <p>
                Esta instrucción muestra información en
                la consola del navegador.
            </p>

            <p>
                Por ejemplo:
            </p>

<pre>
console.log("Estoy aprendiendo JavaScript");

console.log(10);

console.log(5 + 3);
</pre>

        </section>


        <!-- ==========================================
             ACTIVIDAD
        =========================================== -->

        <section class="informacion">

            <h2>🧪 Actividad práctica</h2>

            <p>
                Crea una carpeta llamada:
            </p>

<pre>
semana-01/
</pre>

            <p>
                Dentro crea la siguiente estructura:
            </p>

<pre>
semana-01/
│
├── index.html
│
└── js/
    └── script.js
</pre>

            <h3>Paso 1</h3>

            <p>
                Crea una página HTML con un título,
                un encabezado y un párrafo.
            </p>

            <h3>Paso 2</h3>

            <p>
                Crea el archivo
                <code>script.js</code>.
            </p>

            <h3>Paso 3</h3>

            <p>
                Conecta JavaScript con HTML mediante
                <code>&lt;script src=""&gt;</code>.
            </p>

            <h3>Paso 4</h3>

            <p>
                Utiliza <code>alert()</code> para mostrar
                un mensaje de bienvenida.
            </p>

            <h3>Paso 5</h3>

            <p>
                Utiliza <code>console.log()</code> para
                mostrar:
            </p>

            <ul>

                <li>
                    Tu nombre.
                </li>

                <li>
                    El grado.
                </li>

                <li>
                    El nombre de la institución.
                </li>

                <li>
                    Una operación matemática sencilla.
                </li>

            </ul>

        </section>


        <!-- ==========================================
             RETO
        =========================================== -->

        <section class="informacion">

            <h2>🚀 Reto</h2>

            <p>
                Modifica tu programa para que muestre
                mediante <code>console.log()</code> tres
                mensajes diferentes.
            </p>

            <p>
                Después abre las herramientas de
                desarrollador del navegador y comprueba
                que los mensajes aparecen correctamente
                en la consola.
            </p>

        </section>


        <!-- ==========================================
             ENTREGA
        =========================================== -->

        <section class="informacion">

            <h2>📤 Entrega</h2>

            <p>
                Entrega la carpeta completa:
            </p>

<pre>
semana-01/
│
├── index.html
│
└── js/
    └── script.js
</pre>

            <p>
                Comprueba que el archivo HTML funciona
                correctamente y que JavaScript se carga
                sin errores.
            </p>

            <p>
                Nombre sugerido del archivo comprimido:
            </p>

<pre>
apellido_nombre_semana01.zip
</pre>

        </section>


        <!-- ==========================================
             LISTA DE VERIFICACIÓN
        =========================================== -->

        <section class="informacion">

            <h2>✅ Antes de entregar</h2>

            <ul>

                <li>
                    ☐ Creé el archivo index.html.
                </li>

                <li>
                    ☐ Creé la carpeta js.
                </li>

                <li>
                    ☐ Creé script.js.
                </li>

                <li>
                    ☐ Conecté correctamente JavaScript.
                </li>

                <li>
                    ☐ Probé alert().
                </li>

                <li>
                    ☐ Probé console.log().
                </li>

                <li>
                    ☐ Revisé la consola del navegador.
                </li>

                <li>
                    ☐ No aparecen errores.
                </li>

            </ul>

        </section>


        <!-- ==========================================
             CIERRE
        =========================================== -->

        <section class="informacion">

            <h2>🏁 Para recordar</h2>

            <p>
                <strong>HTML</strong> construye la estructura.
            </p>

            <p>
                <strong>CSS</strong> diseña la página.
            </p>

            <p>
                <strong>JavaScript</strong> permite darle
                comportamiento e interacción.
            </p>

            <p>
                🚀 Este es el comienzo de nuestra etapa
                de programación web.
            </p>

        </section>

    </div>

</main>


<?php
require_once __DIR__ . "/../../../../includes/footer.php";


?>
