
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
                🧮 Semana 3 — Operadores y expresiones
            </p>

        </section>


        <!-- ==========================================
             INTRODUCCIÓN
        =========================================== -->

        <section class="informacion">

            <h2>📚 Introducción</h2>

            <p>
                En la Semana 2 aprendimos a crear variables
                y almacenar diferentes tipos de datos.
            </p>

            <p>
                Ahora aprenderemos a trabajar con esos datos
                mediante los <strong>operadores de JavaScript</strong>.
            </p>

            <p>
                Los operadores nos permiten realizar
                cálculos, comparar valores y construir
                expresiones que posteriormente utilizaremos
                para tomar decisiones.
            </p>

        </section>


        <!-- ==========================================
             OBJETIVO
        =========================================== -->

        <section class="informacion">

            <h2>🎯 Objetivo</h2>

            <p>
                Utilizar correctamente los operadores
                aritméticos, de asignación, comparación y
                lógicos para construir expresiones en
                JavaScript.
            </p>

        </section>


        <!-- ==========================================
             OPERADORES ARITMÉTICOS
        =========================================== -->

        <section class="informacion">

            <h2>➕ Operadores aritméticos</h2>

            <p>
                Los operadores aritméticos permiten realizar
                operaciones matemáticas.
            </p>

            <table>

                <thead>

                    <tr>
                        <th>Operador</th>
                        <th>Operación</th>
                        <th>Ejemplo</th>
                    </tr>

                </thead>

                <tbody>

                    <tr>
                        <td>+</td>
                        <td>Suma</td>
                        <td>10 + 5</td>
                    </tr>

                    <tr>
                        <td>-</td>
                        <td>Resta</td>
                        <td>10 - 5</td>
                    </tr>

                    <tr>
                        <td>*</td>
                        <td>Multiplicación</td>
                        <td>10 * 5</td>
                    </tr>

                    <tr>
                        <td>/</td>
                        <td>División</td>
                        <td>10 / 5</td>
                    </tr>

                    <tr>
                        <td>%</td>
                        <td>Residuo</td>
                        <td>10 % 3</td>
                    </tr>

                    <tr>
                        <td>**</td>
                        <td>Potencia</td>
                        <td>2 ** 3</td>
                    </tr>

                </tbody>

            </table>

        </section>


        <!-- ==========================================
             EJEMPLOS ARITMÉTICOS
        =========================================== -->

        <section class="informacion">

            <h2>🧮 Ejemplos</h2>

<pre>
let a = 20;
let b = 6;

console.log(a + b);
console.log(a - b);
console.log(a * b);
console.log(a / b);
console.log(a % b);
console.log(a ** 2);
</pre>

            <p>
                El operador <code>%</code> es especialmente
                importante porque permite obtener el
                <strong>residuo</strong> de una división.
            </p>

            <p>
                Por ejemplo:
            </p>

<pre>
console.log(10 % 3);
</pre>

            <p>
                Resultado:
            </p>

<pre>
1
</pre>

        </section>


        <!-- ==========================================
             ASIGNACIÓN
        =========================================== -->

        <section class="informacion">

            <h2>📦 Operadores de asignación</h2>

            <p>
                El operador más conocido es:
            </p>

<pre>
=
</pre>

            <p>
                Se utiliza para asignar un valor.
            </p>

<pre>
let edad = 15;
</pre>

            <p>
                También podemos modificar una variable
                utilizando operadores abreviados.
            </p>

<pre>
let puntos = 10;

puntos += 5;

console.log(puntos);
</pre>

            <p>
                Resultado:
            </p>

<pre>
15
</pre>

            <p>
                Otros operadores de asignación:
            </p>

<pre>
puntos -= 2;
puntos *= 3;
puntos /= 2;
</pre>

        </section>


        <!-- ==========================================
             INCREMENTO Y DECREMENTO
        =========================================== -->

        <section class="informacion">

            <h2>⬆️ Incremento y decremento</h2>

            <p>
                JavaScript permite aumentar o disminuir
                una variable en una unidad.
            </p>

<pre>
let contador = 5;

contador++;

console.log(contador);
</pre>

            <p>
                Resultado:
            </p>

<pre>
6
</pre>

            <p>
                Para disminuir utilizamos:
            </p>

<pre>
contador--;
</pre>

        </section>


        <!-- ==========================================
             COMPARACIÓN
        =========================================== -->

        <section class="informacion">

            <h2>⚖️ Operadores de comparación</h2>

            <p>
                Los operadores de comparación permiten
                comprobar la relación entre dos valores.
            </p>

            <table>

                <thead>

                    <tr>
                        <th>Operador</th>
                        <th>Significado</th>
                    </tr>

                </thead>

                <tbody>

                    <tr>
                        <td>==</td>
                        <td>Igualdad de valor</td>
                    </tr>

                    <tr>
                        <td>===</td>
                        <td>Igualdad estricta</td>
                    </tr>

                    <tr>
                        <td>!=</td>
                        <td>Diferente</td>
                    </tr>

                    <tr>
                        <td>!==</td>
                        <td>Diferente de forma estricta</td>
                    </tr>

                    <tr>
                        <td>&gt;</td>
                        <td>Mayor que</td>
                    </tr>

                    <tr>
                        <td>&lt;</td>
                        <td>Menor que</td>
                    </tr>

                    <tr>
                        <td>&gt;=</td>
                        <td>Mayor o igual</td>
                    </tr>

                    <tr>
                        <td>&lt;=</td>
                        <td>Menor o igual</td>
                    </tr>

                </tbody>

            </table>

        </section>


        <!-- ==========================================
             TRUE FALSE
        =========================================== -->

        <section class="informacion">

            <h2>✅ Resultado de una comparación</h2>

            <p>
                Las comparaciones producen un valor
                booleano: <code>true</code> o
                <code>false</code>.
            </p>

<pre>
let edad = 16;

console.log(edad >= 18);
</pre>

            <p>
                Resultado:
            </p>

<pre>
false
</pre>

            <p>
                Otro ejemplo:
            </p>

<pre>
let nota = 4.5;

console.log(nota >= 3);
</pre>

            <p>
                Resultado:
            </p>

<pre>
true
</pre>

        </section>


        <!-- ==========================================
             IGUALDAD ESTRICTA
        =========================================== -->

        <section class="informacion">

            <h2>🔎 == y ===</h2>

            <p>
                Es importante distinguir entre
                <code>==</code> y <code>===</code>.
            </p>

<pre>
console.log(5 == "5");
console.log(5 === "5");
</pre>

            <p>
                La igualdad estricta
                <code>===</code> compara tanto el valor
                como el tipo de dato.
            </p>

            <p>
                Por eso, para evitar conversiones
                inesperadas, utilizaremos normalmente
                <strong>===</strong>.
            </p>

        </section>


        <!-- ==========================================
             OPERADORES LÓGICOS
        =========================================== -->

        <section class="informacion">

            <h2>🧠 Operadores lógicos</h2>

            <p>
                Los operadores lógicos permiten combinar
                condiciones.
            </p>

            <table>

                <thead>

                    <tr>
                        <th>Operador</th>
                        <th>Nombre</th>
                    </tr>

                </thead>

                <tbody>

                    <tr>
                        <td>&amp;&amp;</td>
                        <td>AND — y</td>
                    </tr>

                    <tr>
                        <td>||</td>
                        <td>OR — o</td>
                    </tr>

                    <tr>
                        <td>!</td>
                        <td>NOT — negación</td>
                    </tr>

                </tbody>

            </table>

        </section>


        <!-- ==========================================
             AND
        =========================================== -->

        <section class="informacion">

            <h2>🔗 AND — &&</h2>

            <p>
                El operador <code>&amp;&amp;</code> exige
                que las dos condiciones sean verdaderas.
            </p>

<pre>
let edad = 20;
let tieneDocumento = true;

console.log(
    edad >= 18 && tieneDocumento === true
);
</pre>

            <p>
                Resultado:
            </p>

<pre>
true
</pre>

        </section>


        <!-- ==========================================
             OR
        =========================================== -->

        <section class="informacion">

            <h2>🔀 OR — ||</h2>

            <p>
                El operador <code>||</code> permite que
                al menos una de las condiciones sea
                verdadera.
            </p>

<pre>
let tieneCarnet = false;
let tieneDocumento = true;

console.log(
    tieneCarnet || tieneDocumento
);
</pre>

            <p>
                Resultado:
            </p>

<pre>
true
</pre>

        </section>


        <!-- ==========================================
             NOT
        =========================================== -->

        <section class="informacion">

            <h2>🔄 NOT — !</h2>

            <p>
                El operador <code>!</code> invierte un
                valor booleano.
            </p>

<pre>
let activo = true;

console.log(!activo);
</pre>

            <p>
                Resultado:
            </p>

<pre>
false
</pre>

        </section>


        <!-- ==========================================
             EXPRESIONES
        =========================================== -->

        <section class="informacion">

            <h2>🧩 Expresiones</h2>

            <p>
                Una expresión combina valores, variables
                y operadores para producir un resultado.
            </p>

<pre>
let precio = 10000;
let cantidad = 3;

let total = precio * cantidad;

console.log(total);
</pre>

            <p>
                En este caso, JavaScript calcula:
            </p>

<pre>
10000 × 3 = 30000
</pre>

        </section>


        <!-- ==========================================
             ACTIVIDAD
        =========================================== -->

        <section class="informacion">

            <h2>🧪 Actividad práctica</h2>

            <p>
                Crea la estructura:
            </p>

<pre>
semana-03/
│
├── index.html
│
└── js/
    └── script.js
</pre>

            <h3>Actividad 1 — Calculadora</h3>

            <p>
                Crea dos variables:
            </p>

<pre>
let numero1 = 25;
let numero2 = 7;
</pre>

            <p>
                Muestra en la consola:
            </p>

            <ul>

                <li>
                    Suma
                </li>

                <li>
                    Resta
                </li>

                <li>
                    Multiplicación
                </li>

                <li>
                    División
                </li>

                <li>
                    Residuo
                </li>

            </ul>


            <h3>Actividad 2 — Comparaciones</h3>

            <p>
                Crea una variable llamada
                <code>nota</code>.
            </p>

            <p>
                Comprueba:
            </p>

<pre>
nota >= 3
nota >= 4
nota === 5
nota < 3
</pre>


            <h3>Actividad 3 — Operadores lógicos</h3>

            <p>
                Crea:
            </p>

<pre>
let edad = 17;
let autorizado = true;
</pre>

            <p>
                Comprueba mediante operadores lógicos
                diferentes situaciones.
            </p>

        </section>


        <!-- ==========================================
             RETO
        =========================================== -->

        <section class="informacion">

            <h2>🚀 Reto — Compra escolar</h2>

            <p>
                Una papelería vende:
            </p>

<pre>
Cuaderno = $6000
Cantidad = 4
</pre>

            <p>
                Crea las variables necesarias y calcula
                el total de la compra.
            </p>

            <p>
                Después determina si el total supera
                los $20.000.
            </p>

            <p>
                Finalmente muestra un mensaje en la
                consola indicando el resultado.
            </p>

        </section>


        <!-- ==========================================
             ENTREGA
        =========================================== -->

        <section class="informacion">

            <h2>📤 Entrega</h2>

            <p>
                Entrega:
            </p>

<pre>
semana-03/
│
├── index.html
│
└── js/
    └── script.js
</pre>

            <p>
                Nombre sugerido:
            </p>

<pre>
apellido_nombre_semana03.zip
</pre>

        </section>


        <!-- ==========================================
             LISTA DE VERIFICACIÓN
        =========================================== -->

        <section class="informacion">

            <h2>✅ Antes de entregar</h2>

            <ul>

                <li>
                    ☐ Utilicé operadores aritméticos.
                </li>

                <li>
                    ☐ Utilicé operadores de asignación.
                </li>

                <li>
                    ☐ Utilicé incremento y decremento.
                </li>

                <li>
                    ☐ Utilicé operadores de comparación.
                </li>

                <li>
                    ☐ Comprendí la diferencia entre == y ===.
                </li>

                <li>
                    ☐ Utilicé &&.
                </li>

                <li>
                    ☐ Utilicé ||.
                </li>

                <li>
                    ☐ Utilicé !.
                </li>

                <li>
                    ☐ Probé los resultados en la consola.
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
                Los operadores permiten trabajar con los
                datos almacenados en nuestras variables.
            </p>

            <p>
                <strong>Aritméticos</strong> → realizan
                cálculos.
            </p>

            <p>
                <strong>Comparación</strong> → permiten
                comparar valores.
            </p>

            <p>
                <strong>Lógicos</strong> → permiten combinar
                condiciones.
            </p>

            <p>
                🚀 En la próxima semana utilizaremos estas
                expresiones para que nuestros programas
                puedan <strong>tomar decisiones</strong>.
            </p>

        </section>

    </div>

</main>


<?php

require_once __DIR__ . "/../../../../includes/footer.php";

?>
