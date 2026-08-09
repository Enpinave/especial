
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
                📝 Semana 5 — Parcial práctico
            </p>

        </section>


        <!-- ==========================================
             PRESENTACIÓN
        =========================================== -->

        <section class="informacion">

            <h2>📝 PARCIAL — JAVASCRIPT BÁSICO</h2>

            <p>
                Esta evaluación práctica permitirá
                comprobar los conocimientos adquiridos
                durante las primeras cuatro semanas del
                tercer periodo.
            </p>

            <p>
                El estudiante deberá construir un pequeño
                programa utilizando JavaScript.
            </p>

        </section>


        <!-- ==========================================
             INFORMACIÓN
        =========================================== -->

        <section class="informacion">

            <h2>📋 Información de la evaluación</h2>

            <ul>

                <li>
                    <strong>Área:</strong> Diseño Web
                </li>

                <li>
                    <strong>Grado:</strong> Décimo
                </li>

                <li>
                    <strong>Periodo:</strong> Tercer Periodo
                </li>

                <li>
                    <strong>Tipo:</strong> Práctico
                </li>

                <li>
                    <strong>Tema:</strong> JavaScript básico
                </li>

                <li>
                    <strong>Semanas evaluadas:</strong> 1, 2, 3 y 4
                </li>

            </ul>

        </section>


        <!-- ==========================================
             COMPETENCIAS
        =========================================== -->

        <section class="informacion">

            <h2>🎯 ¿Qué se evaluará?</h2>

            <ul>

                <li>
                    Incorporación de JavaScript en una
                    página HTML.
                </li>

                <li>
                    Uso de <code>let</code> y
                    <code>const</code>.
                </li>

                <li>
                    Manejo de tipos de datos.
                </li>

                <li>
                    Uso de operadores aritméticos.
                </li>

                <li>
                    Uso de operadores de comparación.
                </li>

                <li>
                    Uso de operadores lógicos.
                </li>

                <li>
                    Uso de estructuras
                    <code>if</code>,
                    <code>else if</code> y
                    <code>else</code>.
                </li>

                <li>
                    Uso de <code>switch</code>.
                </li>

                <li>
                    Presentación de resultados en la
                    consola.
                </li>

            </ul>

        </section>


        <!-- ==========================================
             SITUACIÓN
        =========================================== -->

        <section class="informacion">

            <h2>🏫 Situación problema</h2>

            <p>
                El colegio necesita un pequeño programa
                que permita registrar información básica
                de un estudiante y determinar su
                desempeño académico.
            </p>

            <p>
                Tu misión será desarrollar este programa
                utilizando JavaScript.
            </p>

        </section>


        <!-- ==========================================
             PARTE 1
        =========================================== -->

        <section class="informacion">

            <h2>1️⃣ Datos del estudiante</h2>

            <p>
                Crea las siguientes variables:
            </p>

<pre>
nombre
edad
grado
colegio
</pre>

            <p>
                Utiliza los tipos de datos apropiados.
            </p>

            <p>
                Ejemplo de información:
            </p>

<pre>
Nombre: Laura
Edad: 15
Grado: Décimo
Colegio: Nuestra Señora del Rosario
</pre>

            <p>
                Muestra la información utilizando
                <code>console.log()</code>.
            </p>

        </section>


        <!-- ==========================================
             PARTE 2
        =========================================== -->

        <section class="informacion">

            <h2>2️⃣ Operaciones matemáticas</h2>

            <p>
                Crea las siguientes variables:
            </p>

<pre>
nota1
nota2
nota3
</pre>

            <p>
                Calcula el promedio de las tres notas.
            </p>

            <p>
                Debes utilizar operadores aritméticos.
            </p>

            <p>
                Muestra el resultado en la consola.
            </p>

        </section>


        <!-- ==========================================
             PARTE 3
        =========================================== -->

        <section class="informacion">

            <h2>3️⃣ Comparación</h2>

            <p>
                Utiliza el promedio obtenido para
                comprobar si el estudiante aprobó.
            </p>

            <p>
                La condición para aprobar será:
            </p>

<pre>
promedio >= 3
</pre>

            <p>
                Utiliza un operador de comparación.
            </p>

        </section>


        <!-- ==========================================
             PARTE 4
        =========================================== -->

        <section class="informacion">

            <h2>4️⃣ Condicionales</h2>

            <p>
                Utiliza <code>if</code>,
                <code>else if</code> y
                <code>else</code> para clasificar el
                resultado.
            </p>

            <table>

                <thead>

                    <tr>
                        <th>Promedio</th>
                        <th>Desempeño</th>
                    </tr>

                </thead>

                <tbody>

                    <tr>
                        <td>4.6 - 5.0</td>
                        <td>Superior</td>
                    </tr>

                    <tr>
                        <td>4.0 - 4.59</td>
                        <td>Alto</td>
                    </tr>

                    <tr>
                        <td>3.0 - 3.99</td>
                        <td>Básico</td>
                    </tr>

                    <tr>
                        <td>Menor de 3.0</td>
                        <td>Bajo</td>
                    </tr>

                </tbody>

            </table>

            <p>
                El programa debe mostrar en la consola
                el desempeño correspondiente.
            </p>

        </section>


        <!-- ==========================================
             PARTE 5
        =========================================== -->

        <section class="informacion">

            <h2>5️⃣ Operadores lógicos</h2>

            <p>
                Crea las variables:
            </p>

<pre>
edad
autorizado
</pre>

            <p>
                El estudiante podrá participar en una
                actividad cuando:
            </p>

            <ul>

                <li>
                    tenga 15 años o más
                </li>

                <li>
                    y tenga autorización
                </li>

            </ul>

            <p>
                Utiliza el operador:
            </p>

<pre>
&&
</pre>

            <p>
                Muestra:
            </p>

<pre>
Participación permitida
</pre>

            <p>
                o:
            </p>

<pre>
Participación no permitida
</pre>

        </section>


        <!-- ==========================================
             PARTE 6
        =========================================== -->

        <section class="informacion">

            <h2>6️⃣ Switch</h2>

            <p>
                Crea una variable llamada
                <code>dia</code>.
            </p>

            <p>
                Utiliza <code>switch</code> para mostrar
                el nombre correspondiente:
            </p>

<pre>
1 → Lunes
2 → Martes
3 → Miércoles
4 → Jueves
5 → Viernes
</pre>

            <p>
                Utiliza <code>default</code> para
                mostrar:
            </p>

<pre>
Día no válido
</pre>

        </section>


        <!-- ==========================================
             PARTE 7
        =========================================== -->

        <section class="informacion">

            <h2>7️⃣ Mensaje final</h2>

            <p>
                Utiliza un template literal para mostrar
                un resumen del estudiante.
            </p>

            <p>
                El mensaje debe incluir:
            </p>

            <ul>

                <li>
                    Nombre
                </li>

                <li>
                    Edad
                </li>

                <li>
                    Grado
                </li>

                <li>
                    Promedio
                </li>

                <li>
                    Desempeño
                </li>

            </ul>

            <p>
                El resultado debe aparecer en la consola.
            </p>

        </section>


        <!-- ==========================================
             ESTRUCTURA
        =========================================== -->

        <section class="informacion">

            <h2>📁 Estructura del proyecto</h2>

            <p>
                El proyecto debe tener como mínimo:
            </p>

<pre>
parcial-semana-05/
│
├── index.html
│
└── js/
    └── script.js
</pre>

            <p>
                El archivo JavaScript debe estar conectado
                correctamente al HTML.
            </p>

        </section>


        <!-- ==========================================
             REQUISITOS
        =========================================== -->

        <section class="informacion">

            <h2>⚠️ Requisitos</h2>

            <ul>

                <li>
                    El programa debe ejecutarse sin errores.
                </li>

                <li>
                    El JavaScript debe estar conectado
                    correctamente.
                </li>

                <li>
                    Los resultados deben aparecer en la
                    consola.
                </li>

                <li>
                    Deben utilizarse variables.
                </li>

                <li>
                    Deben utilizarse operadores.
                </li>

                <li>
                    Deben utilizarse condicionales.
                </li>

                <li>
                    Debe utilizarse <code>switch</code>.
                </li>

                <li>
                    El código debe estar organizado y
                    correctamente indentado.
                </li>

            </ul>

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
                        <td>Variables y tipos de datos</td>
                        <td>15%</td>
                    </tr>

                    <tr>
                        <td>Operadores</td>
                        <td>15%</td>
                    </tr>

                    <tr>
                        <td>Condicionales</td>
                        <td>20%</td>
                    </tr>

                    <tr>
                        <td>Operadores lógicos</td>
                        <td>15%</td>
                    </tr>

                    <tr>
                        <td>Switch</td>
                        <td>15%</td>
                    </tr>

                    <tr>
                        <td>Funcionamiento y organización</td>
                        <td>20%</td>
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
                Comprime la carpeta del proyecto y
                entrégala con el siguiente nombre:
            </p>

<pre>
apellido_nombre_parcial_javascript.zip
</pre>

            <p>
                Antes de entregar verifica que el programa
                funcione correctamente.
            </p>

        </section>


        <!-- ==========================================
             LISTA FINAL
        =========================================== -->

        <section class="informacion">

            <h2>✅ Lista de verificación</h2>

            <ul>

                <li>
                    ☐ El HTML funciona.
                </li>

                <li>
                    ☐ JavaScript está conectado.
                </li>

                <li>
                    ☐ Las variables funcionan.
                </li>

                <li>
                    ☐ Los cálculos funcionan.
                </li>

                <li>
                    ☐ Las comparaciones funcionan.
                </li>

                <li>
                    ☐ Los condicionales funcionan.
                </li>

                <li>
                    ☐ Los operadores lógicos funcionan.
                </li>

                <li>
                    ☐ El switch funciona.
                </li>

                <li>
                    ☐ La consola no presenta errores.
                </li>

                <li>
                    ☐ El proyecto está organizado.
                </li>

            </ul>

        </section>


        <!-- ==========================================
             CIERRE
        =========================================== -->

        <section class="informacion">

            <h2>🏁 Final</h2>

            <p>
                Este parcial reúne los conocimientos
                fundamentales trabajados hasta ahora.
            </p>

            <p>
                Si puedes resolver este proyecto,
                ya tienes una base sólida para continuar
                con <strong>ciclos, funciones y DOM</strong>.
            </p>

            <p>
                💻 ¡Éxitos en el parcial!
            </p>

        </section>

    </div>

</main>


<?php

require_once __DIR__ . "/../../../../includes/footer.php";

?>
