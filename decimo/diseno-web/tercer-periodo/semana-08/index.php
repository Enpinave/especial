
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
                🖥️ Semana 8 — JavaScript y DOM
            </p>

        </section>


        <!-- ==========================================
             INTRODUCCIÓN
        =========================================== -->

        <section class="informacion">

            <h2>📚 Introducción</h2>

            <p>
                Hasta ahora hemos utilizado JavaScript
                principalmente para mostrar resultados
                en la consola.
            </p>

            <p>
                Pero una página web necesita algo más:
                necesitamos que JavaScript pueda
                <strong>leer y modificar los elementos
                HTML</strong>.
            </p>

            <p>
                Para conseguirlo utilizaremos el
                <strong>DOM</strong>.
            </p>

        </section>


        <!-- ==========================================
             OBJETIVO
        =========================================== -->

        <section class="informacion">

            <h2>🎯 Objetivo</h2>

            <p>
                Comprender el funcionamiento básico del DOM
                y utilizar JavaScript para seleccionar,
                modificar y crear interacciones con
                elementos HTML.
            </p>

        </section>


        <!-- ==========================================
             ¿QUÉ ES DOM?
        =========================================== -->

        <section class="informacion">

            <h2>🌳 ¿Qué es el DOM?</h2>

            <p>
                DOM significa
                <strong>Document Object Model</strong>.
            </p>

            <p>
                El navegador convierte el documento HTML
                en una estructura de objetos que JavaScript
                puede consultar y modificar.
            </p>

            <p>
                Podemos imaginar el documento como un árbol:
            </p>

<pre>
HTML
│
├── HEAD
│
└── BODY
    │
    ├── HEADER
    ├── MAIN
    │   ├── H1
    │   └── P
    │
    └── FOOTER
</pre>

            <p>
                JavaScript puede acceder a esos elementos
                mediante el DOM.
            </p>

        </section>


        <!-- ==========================================
             SELECCIONAR ID
        =========================================== -->

        <section class="informacion">

            <h2>🎯 1. Seleccionar un elemento por ID</h2>

            <p>
                Supongamos que tenemos:
            </p>

<pre>
&lt;h1 id="titulo"&gt;Hola&lt;/h1&gt;
</pre>

            <p>
                Podemos seleccionarlo utilizando:
            </p>

<pre>
const titulo = document.getElementById("titulo");
</pre>

            <p>
                Ahora la variable
                <code>titulo</code> contiene una
                referencia al elemento HTML.
            </p>

        </section>


        <!-- ==========================================
             CAMBIAR TEXTO
        =========================================== -->

        <section class="informacion">

            <h2>✏️ 2. Cambiar texto</h2>

            <p>
                Podemos modificar el contenido utilizando
                <code>textContent</code>.
            </p>

<pre>
const titulo = document.getElementById("titulo");

titulo.textContent = "Bienvenidos a JavaScript";
</pre>

            <p>
                El texto del elemento cambiará
                automáticamente en la página.
            </p>

        </section>


        <!-- ==========================================
             QUERY SELECTOR
        =========================================== -->

        <section class="informacion">

            <h2>🔎 3. querySelector()</h2>

            <p>
                Otra forma muy útil de seleccionar
                elementos es <code>querySelector()</code>.
            </p>

<pre>
const titulo = document.querySelector("#titulo");
</pre>

            <p>
                También podemos seleccionar una clase:
            </p>

<pre>
const tarjeta = document.querySelector(".tarjeta");
</pre>

            <p>
                Su sintaxis utiliza los mismos selectores
                básicos de CSS.
            </p>

        </section>


        <!-- ==========================================
             QUERY SELECTOR ALL
        =========================================== -->

        <section class="informacion">

            <h2>📋 4. querySelectorAll()</h2>

            <p>
                Cuando necesitamos seleccionar varios
                elementos podemos utilizar
                <code>querySelectorAll()</code>.
            </p>

<pre>
const parrafos =
    document.querySelectorAll("p");
</pre>

            <p>
                Esto permite trabajar con todos los
                elementos que coincidan con el selector.
            </p>

        </section>


        <!-- ==========================================
             EVENTOS
        =========================================== -->

        <section class="informacion">

            <h2>🖱️ 5. Eventos</h2>

            <p>
                Los eventos permiten que JavaScript
                responda a las acciones del usuario.
            </p>

            <p>
                Algunos ejemplos:
            </p>

            <ul>

                <li>
                    click
                </li>

                <li>
                    mouseover
                </li>

                <li>
                    keydown
                </li>

                <li>
                    submit
                </li>

                <li>
                    change
                </li>

            </ul>

        </section>


        <!-- ==========================================
             ADD EVENT LISTENER
        =========================================== -->

        <section class="informacion">

            <h2>👆 6. addEventListener()</h2>

            <p>
                Una de las formas recomendadas para
                controlar eventos es
                <code>addEventListener()</code>.
            </p>

<pre>
const boton = document.getElementById("boton");

boton.addEventListener("click", function() {

    console.log("Hiciste clic");

});
</pre>

            <p>
                Cuando el usuario haga clic en el botón,
                JavaScript ejecutará la función.
            </p>

        </section>


        <!-- ==========================================
             CAMBIAR TEXTO CON BOTÓN
        =========================================== -->

        <section class="informacion">

            <h2>🔄 Ejemplo completo</h2>

<pre>
&lt;h1 id="titulo"&gt;Texto original&lt;/h1&gt;

&lt;button id="boton"&gt;
    Cambiar texto
&lt;/button&gt;
</pre>

            <p>
                JavaScript:
            </p>

<pre>
const titulo = document.getElementById("titulo");
const boton = document.getElementById("boton");

boton.addEventListener("click", function() {

    titulo.textContent = "Texto modificado";

});
</pre>

            <p>
                Ahora el usuario puede modificar el
                contenido de la página haciendo clic.
            </p>

        </section>


        <!-- ==========================================
             CAMBIAR CSS
        =========================================== -->

        <section class="informacion">

            <h2>🎨 7. Modificar estilos</h2>

            <p>
                JavaScript también puede modificar
                propiedades de estilo.
            </p>

<pre>
const titulo = document.getElementById("titulo");

titulo.style.fontSize = "40px";
titulo.style.textAlign = "center";
</pre>

            <p>
                Sin embargo, para proyectos más grandes
                es recomendable trabajar principalmente
                con clases CSS.
            </p>

        </section>


        <!-- ==========================================
             CLASS LIST
        =========================================== -->

        <section class="informacion">

            <h2>🏷️ 8. classList</h2>

            <p>
                Podemos agregar o quitar clases CSS
                utilizando <code>classList</code>.
            </p>

<pre>
elemento.classList.add("activo");
</pre>

            <p>
                Para eliminar:
            </p>

<pre>
elemento.classList.remove("activo");
</pre>

            <p>
                Para alternar:
            </p>

<pre>
elemento.classList.toggle("activo");
</pre>

        </section>


        <!-- ==========================================
             VALUE
        =========================================== -->

        <section class="informacion">

            <h2>⌨️ 9. Leer un input</h2>

            <p>
                Podemos obtener lo que escribe el usuario
                en un campo de formulario utilizando
                <code>value</code>.
            </p>

<pre>
const nombre =
    document.getElementById("nombre");

console.log(nombre.value);
</pre>

        </section>


        <!-- ==========================================
             EJEMPLO INTERACTIVO
        =========================================== -->

        <section class="informacion">

            <h2>💻 Ejemplo — Saludo interactivo</h2>

<pre>
&lt;input
    type="text"
    id="nombre"
    placeholder="Escribe tu nombre"
&gt;

&lt;button id="saludar"&gt;
    Saludar
&lt;/button&gt;

&lt;p id="resultado"&gt;&lt;/p&gt;
</pre>

            <p>
                JavaScript:
            </p>

<pre>
const nombre =
    document.getElementById("nombre");

const boton =
    document.getElementById("saludar");

const resultado =
    document.getElementById("resultado");

boton.addEventListener("click", function() {

    resultado.textContent =
        "Hola " + nombre.value;

});
</pre>

        </section>


        <!-- ==========================================
             ACTIVIDAD 1
        =========================================== -->

        <section class="informacion">

            <h2>🧪 Actividad 1 — Cambiar título</h2>

            <p>
                Crea una página con:
            </p>

<pre>
&lt;h1 id="titulo"&gt;
    Página de prueba
&lt;/h1&gt;

&lt;button id="boton"&gt;
    Cambiar título
&lt;/button&gt;
</pre>

            <p>
                Al hacer clic, el título debe cambiar.
            </p>

        </section>


        <!-- ==========================================
             ACTIVIDAD 2
        =========================================== -->

        <section class="informacion">

            <h2>🧪 Actividad 2 — Saludo</h2>

            <p>
                Crea un formulario sencillo con:
            </p>

            <ul>

                <li>
                    Un campo para el nombre.
                </li>

                <li>
                    Un botón.
                </li>

                <li>
                    Un elemento para mostrar el resultado.
                </li>

            </ul>

            <p>
                Al hacer clic debe aparecer:
            </p>

<pre>
Hola, [nombre]
</pre>

        </section>


        <!-- ==========================================
             ACTIVIDAD 3
        =========================================== -->

        <section class="informacion">

            <h2>🧪 Actividad 3 — Contador</h2>

            <p>
                Construye un contador con:
            </p>

<pre>
0
</pre>

            <p>
                y tres botones:
            </p>

<pre>
Incrementar
Decrementar
Reiniciar
</pre>

            <p>
                Utiliza JavaScript y eventos para modificar
                el número.
            </p>

        </section>


        <!-- ==========================================
             ACTIVIDAD 4
        =========================================== -->

        <section class="informacion">

            <h2>🧪 Actividad 4 — Cambiar clase</h2>

            <p>
                Crea una clase CSS llamada
                <code>activo</code>.
            </p>

            <p>
                Utiliza un botón y
                <code>classList.toggle()</code> para
                activar y desactivar esa clase.
            </p>

        </section>


        <!-- ==========================================
             RETO
        =========================================== -->

        <section class="informacion">

            <h2>🚀 Reto — Selector de colores</h2>

            <p>
                Crea tres botones:
            </p>

<pre>
Rojo
Azul
Verde
</pre>

            <p>
                Cuando el usuario haga clic en un botón,
                cambia la apariencia de un elemento de la
                página.
            </p>

            <p>
                Utiliza:
            </p>

<pre>
addEventListener()
classList
</pre>

        </section>


        <!-- ==========================================
             MINI PROYECTO
        =========================================== -->

        <section class="informacion">

            <h2>💡 Mini proyecto — Tarjeta interactiva</h2>

            <p>
                Construye una tarjeta de estudiante que
                contenga:
            </p>

            <ul>

                <li>
                    Nombre.
                </li>

                <li>
                    Grado.
                </li>

                <li>
                    Una descripción.
                </li>

                <li>
                    Un botón.
                </li>

            </ul>

            <p>
                Al presionar el botón, JavaScript debe
                cambiar algún elemento de la tarjeta.
            </p>

            <p>
                Puedes cambiar el texto, mostrar u ocultar
                información o modificar una clase CSS.
            </p>

        </section>


        <!-- ==========================================
             ESTRUCTURA
        =========================================== -->

        <section class="informacion">

            <h2>📁 Estructura del proyecto</h2>

<pre>
semana-08/
│
├── index.html
│
├── css/
│   └── estilos.css
│
└── js/
    └── script.js
</pre>

        </section>


        <!-- ==========================================
             ENTREGA
        =========================================== -->

        <section class="informacion">

            <h2>📤 Entrega</h2>

            <p>
                Comprime la carpeta del proyecto.
            </p>

            <p>
                Nombre sugerido:
            </p>

<pre>
apellido_nombre_semana08.zip
</pre>

        </section>


        <!-- ==========================================
             LISTA DE VERIFICACIÓN
        =========================================== -->

        <section class="informacion">

            <h2>✅ Antes de entregar</h2>

            <ul>

                <li>
                    ☐ Comprendo qué es el DOM.
                </li>

                <li>
                    ☐ Puedo seleccionar elementos.
                </li>

                <li>
                    ☐ Utilicé getElementById().
                </li>

                <li>
                    ☐ Utilicé querySelector().
                </li>

                <li>
                    ☐ Utilicé textContent.
                </li>

                <li>
                    ☐ Utilicé addEventListener().
                </li>

                <li>
                    ☐ Utilicé value.
                </li>

                <li>
                    ☐ Utilicé classList.
                </li>

                <li>
                    ☐ Probé diferentes eventos.
                </li>

                <li>
                    ☐ No aparecen errores en la consola.
                </li>

            </ul>

        </section>


        <!-- ==========================================
             CIERRE
        =========================================== -->

        <section class="informacion">

            <h2>🏁 Para recordar</h2>

            <p>
                El DOM permite que JavaScript pueda
                interactuar directamente con una página
                HTML.
            </p>

            <p>
                Podemos seleccionar elementos, cambiar
                contenido, modificar clases y responder
                a las acciones del usuario.
            </p>

            <p>
                🚀 En la siguiente semana utilizaremos
                todo lo aprendido para construir un
                <strong>proyecto integrador</strong>.
            </p>

        </section>

    </div>

</main>


<?php

require_once __DIR__ . "/../../../../includes/footer.php";

?>
