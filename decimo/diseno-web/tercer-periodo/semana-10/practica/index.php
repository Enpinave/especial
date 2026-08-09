
<?php

require_once __DIR__ . "/../../../../../includes/header.php";
require_once __DIR__ . "/../../../../../includes/nav.php";

?>

<main>

    <div class="contenedor">

        <!-- ==========================================
             ENCABEZADO
        =========================================== -->

        <section class="pagina-grado">

            <h2>Evaluación acumulativa</h2>

            <p>
                Diseño Web - Décimo
            </p>

            <p>
                💻 Evaluación práctica
            </p>

        </section>


        <!-- ==========================================
             PRESENTACIÓN
        =========================================== -->

        <section class="informacion">

            <h2>📚 Proyecto práctico</h2>

            <p>
                Bienvenido a la evaluación práctica
                acumulativa del tercer periodo.
            </p>

            <p>
                En esta actividad deberás demostrar que
                puedes utilizar HTML, CSS y JavaScript
                para construir una página web interactiva.
            </p>

            <p>
                No se trata solamente de escribir código:
                debes demostrar que comprendes cómo
                funciona cada parte del proyecto.
            </p>

        </section>


        <!-- ==========================================
             INFORMACIÓN
        =========================================== -->

        <section class="informacion">

            <h2>📋 Información de la evaluación</h2>

            <ul>

                <li>
                    <strong>Área:</strong>
                    Diseño Web
                </li>

                <li>
                    <strong>Grado:</strong>
                    Décimo
                </li>

                <li>
                    <strong>Periodo:</strong>
                    Tercer periodo
                </li>

                <li>
                    <strong>Tipo:</strong>
                    Evaluación práctica
                </li>

                <li>
                    <strong>Modalidad:</strong>
                    Desarrollo individual
                </li>

            </ul>

        </section>


        <!-- ==========================================
             PROYECTO
        =========================================== -->

        <section class="informacion">

            <h2>🚀 Reto: Aplicación web interactiva</h2>

            <p>
                Debes desarrollar una pequeña aplicación
                web utilizando los conocimientos trabajados
                durante el tercer periodo.
            </p>

            <p>
                El tema de la aplicación puede ser elegido
                por el estudiante, siempre que cumpla los
                requisitos establecidos.
            </p>

        </section>


        <!-- ==========================================
             REQUISITOS
        =========================================== -->

        <section class="informacion">

            <h2>📋 Requisitos obligatorios</h2>

            <p>
                Tu proyecto debe incluir:
            </p>

            <ul>

                <li>
                    🌐 Una estructura HTML correctamente
                    organizada.
                </li>

                <li>
                    🎨 Diseño utilizando CSS.
                </li>

                <li>
                    ⚙️ JavaScript externo.
                </li>

                <li>
                    📦 Variables.
                </li>

                <li>
                    🔀 Al menos una estructura
                    condicional.
                </li>

                <li>
                    🔁 Al menos un ciclo.
                </li>

                <li>
                    ⚙️ Al menos dos funciones.
                </li>

                <li>
                    🌳 Manipulación del DOM.
                </li>

                <li>
                    🖱️ Al menos dos eventos.
                </li>

                <li>
                    ⌨️ Entrada de datos por parte del
                    usuario.
                </li>

                <li>
                    📊 Un resultado visible en la página.
                </li>

            </ul>

        </section>


        <!-- ==========================================
             IDEAS
        =========================================== -->

        <section class="informacion">

            <h2>💡 Algunas ideas</h2>

            <p>
                Puedes desarrollar una aplicación como:
            </p>

            <ul>

                <li>
                    🧮 Calculadora.
                </li>

                <li>
                    📊 Sistema de notas.
                </li>

                <li>
                    🛒 Carrito de compras.
                </li>

                <li>
                    🎓 Registro de estudiantes.
                </li>

                <li>
                    🎮 Juego de preguntas.
                </li>

                <li>
                    📋 Lista de tareas.
                </li>

                <li>
                    💰 Calculadora de presupuesto.
                </li>

            </ul>

            <p>
                También puedes proponer otra aplicación,
                siempre que cumpla los requisitos.
            </p>

        </section>


        <!-- ==========================================
             ESTRUCTURA
        =========================================== -->

        <section class="informacion">

            <h2>📁 Estructura del proyecto</h2>

            <p>
                Organiza tu proyecto utilizando una
                estructura similar a la siguiente:
            </p>

<pre>
evaluacion-practica/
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
    └── imagen.png
</pre>

            <p>
                Mantén separados HTML, CSS y JavaScript.
            </p>

        </section>


        <!-- ==========================================
             FUNCIONALIDAD
        =========================================== -->

        <section class="informacion">

            <h2>⚙️ Funcionalidad</h2>

            <p>
                La aplicación debe responder a las acciones
                del usuario.
            </p>

            <p>
                Por ejemplo:
            </p>

<pre>
Usuario introduce datos
        ↓
JavaScript procesa información
        ↓
Se ejecuta una función
        ↓
Se toma una decisión
        ↓
Se muestra el resultado
</pre>

            <p>
                El resultado debe aparecer dentro de la
                página y no solamente en la consola.
            </p>

        </section>


        <!-- ==========================================
             JAVASCRIPT
        =========================================== -->

        <section class="informacion">

            <h2>🟨 JavaScript</h2>

            <p>
                Debes demostrar el uso de los conceptos
                estudiados durante el periodo.
            </p>

            <p>
                Como mínimo:
            </p>

<pre>
let / const

if / else

for o while

function

return

getElementById()
o querySelector()

addEventListener()

textContent
o innerHTML
</pre>

        </section>


        <!-- ==========================================
             EJEMPLO
        =========================================== -->

        <section class="informacion">

            <h2>🧩 Ejemplo de interacción</h2>

<pre>
const boton =
    document.getElementById("boton");

boton.addEventListener("click", function() {

    const numero =
        Number(document.getElementById("numero").value);

    if (numero >= 10) {

        document.getElementById("resultado")
            .textContent = "Número válido";

    } else {

        document.getElementById("resultado")
            .textContent = "Número menor que 10";

    }

});
</pre>

            <p>
                Este ejemplo combina entrada de datos,
                evento, variable, condicional y DOM.
            </p>

        </section>


        <!-- ==========================================
             PLAN DE TRABAJO
        =========================================== -->

        <section class="informacion">

            <h2>🗂️ Plan de trabajo</h2>

            <h3>1. Diseña</h3>

            <p>
                Decide qué aplicación vas a desarrollar.
            </p>

            <h3>2. Construye el HTML</h3>

            <p>
                Crea la estructura de la página.
            </p>

            <h3>3. Diseña con CSS</h3>

            <p>
                Aplica estilos y organiza visualmente la
                interfaz.
            </p>

            <h3>4. Programa con JavaScript</h3>

            <p>
                Agrega funciones, condiciones, ciclos y
                eventos.
            </p>

            <h3>5. Prueba</h3>

            <p>
                Introduce diferentes datos y comprueba
                que el programa funcione.
            </p>

            <h3>6. Corrige</h3>

            <p>
                Revisa la consola del navegador y corrige
                los errores.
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

                        <th>Aspecto</th>

                        <th>Valor</th>

                    </tr>

                </thead>

                <tbody>

                    <tr>

                        <td>
                            Estructura HTML
                        </td>

                        <td>
                            15%
                        </td>

                    </tr>

                    <tr>

                        <td>
                            Diseño CSS
                        </td>

                        <td>
                            15%
                        </td>

                    </tr>

                    <tr>

                        <td>
                            Variables y operadores
                        </td>

                        <td>
                            10%
                        </td>

                    </tr>

                    <tr>

                        <td>
                            Condicionales y ciclos
                        </td>

                        <td>
                            15%
                        </td>

                    </tr>

                    <tr>

                        <td>
                            Funciones
                        </td>

                        <td>
                            15%
                        </td>

                    </tr>

                    <tr>

                        <td>
                            DOM y eventos
                        </td>

                        <td>
                            15%
                        </td>

                    </tr>

                    <tr>

                        <td>
                            Funcionamiento y presentación
                        </td>

                        <td>
                            15%
                        </td>

                    </tr>

                </tbody>

            </table>

        </section>


        <!-- ==========================================
             ENTREGA
        =========================================== -->

        <section class="informacion">

            <h2>📤 Entrega</h2>

            <p>
                Comprime la carpeta completa del proyecto.
            </p>

            <p>
                Nombre sugerido:
            </p>

<pre>
apellido_nombre_acumulativa.zip
</pre>

            <p>
                Antes de entregar verifica que funcionen
                correctamente todos los archivos.
            </p>

        </section>


        <!-- ==========================================
             LISTA DE VERIFICACIÓN
        =========================================== -->

        <section class="informacion">

            <h2>✅ Lista de verificación</h2>

            <ul>

                <li>
                    ☐ HTML funciona correctamente.
                </li>

                <li>
                    ☐ CSS está conectado.
                </li>

                <li>
                    ☐ JavaScript está conectado.
                </li>

                <li>
                    ☐ Utilicé variables.
                </li>

                <li>
                    ☐ Utilicé condicionales.
                </li>

                <li>
                    ☐ Utilicé ciclos.
                </li>

                <li>
                    ☐ Creé funciones.
                </li>

                <li>
                    ☐ Utilicé parámetros o argumentos.
                </li>

                <li>
                    ☐ Utilicé eventos.
                </li>

                <li>
                    ☐ Manipulé el DOM.
                </li>

                <li>
                    ☐ El resultado aparece en la página.
                </li>

                <li>
                    ☐ Probé diferentes casos.
                </li>

                <li>
                    ☐ No tengo errores en la consola.
                </li>

            </ul>

        </section>


        <!-- ==========================================
             INICIAR
        =========================================== -->

        <section class="informacion">

            <h2>🚀 Comenzar evaluación</h2>

            <p>
                Cuando estés listo, comienza el desarrollo
                de tu proyecto.
            </p>

            <p>
                Recuerda que debes demostrar los
                conocimientos adquiridos durante el tercer
                periodo.
            </p>

            <a
                href="actividad.php"
            >
                💻 Iniciar evaluación práctica
            </a>

        </section>


        <!-- ==========================================
             CIERRE
        =========================================== -->

        <section class="informacion">

            <h2>🏆 ¡Éxitos!</h2>

            <p>
                Organiza tu trabajo, prueba tu código y
                demuestra todo lo aprendido.
            </p>

            <p>
                🚀 ¡Manos a la obra!
            </p>

        </section>

    </div>

</main>


<?php

require_once __DIR__ . "/../../../../../includes/footer.php";

?>
