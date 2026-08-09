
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
                🔁 Semana 6 — Ciclos en JavaScript
            </p>

        </section>


        <!-- ==========================================
             INTRODUCCIÓN
        =========================================== -->

        <section class="informacion">

            <h2>📚 Introducción</h2>

            <p>
                Hasta ahora nuestros programas ejecutan
                instrucciones una vez y pueden tomar
                decisiones mediante condicionales.
            </p>

            <p>
                Pero ¿qué ocurre cuando necesitamos
                repetir una misma instrucción muchas veces?
            </p>

            <p>
                Para solucionar este problema utilizamos
                los <strong>ciclos o bucles</strong>.
            </p>

            <p>
                Un ciclo permite repetir un bloque de
                código mientras se cumpla una condición
                o durante un número determinado de veces.
            </p>

        </section>


        <!-- ==========================================
             OBJETIVO
        =========================================== -->

        <section class="informacion">

            <h2>🎯 Objetivo</h2>

            <p>
                Comprender y utilizar los ciclos
                <code>for</code>, <code>while</code> y
                <code>do...while</code> para repetir
                instrucciones en JavaScript.
            </p>

        </section>


        <!-- ==========================================
             CONCEPTO
        =========================================== -->

        <section class="informacion">

            <h2>🔁 ¿Qué es un ciclo?</h2>

            <p>
                Un ciclo permite ejecutar repetidamente
                un bloque de instrucciones.
            </p>

            <p>
                Por ejemplo, si queremos mostrar los
                números del 1 al 5 podríamos escribir:
            </p>

<pre>
console.log(1);
console.log(2);
console.log(3);
console.log(4);
console.log(5);
</pre>

            <p>
                Pero esto sería poco práctico si
                necesitáramos mostrar 100 o 1000 números.
            </p>

            <p>
                Con un ciclo podemos hacerlo de manera
                mucho más sencilla.
            </p>

        </section>


        <!-- ==========================================
             FOR
        =========================================== -->

        <section class="informacion">

            <h2>🔵 1. Ciclo for</h2>

            <p>
                El ciclo <code>for</code> se utiliza
                normalmente cuando conocemos cuántas veces
                queremos repetir una acción.
            </p>

<pre>
for (let i = 1; i <= 5; i++) {

    console.log(i);

}
</pre>

            <p>
                El resultado será:
            </p>

<pre>
1
2
3
4
5
</pre>

        </section>


        <!-- ==========================================
             PARTES DEL FOR
        =========================================== -->

        <section class="informacion">

            <h2>🧩 Partes de un for</h2>

            <p>
                Observemos:
            </p>

<pre>
for (let i = 1; i <= 5; i++)
</pre>

            <p>
                Tenemos tres partes:
            </p>

            <ol>

                <li>
                    <strong>Inicio:</strong>
                    <code>let i = 1</code>
                </li>

                <li>
                    <strong>Condición:</strong>
                    <code>i <= 5</code>
                </li>

                <li>
                    <strong>Incremento:</strong>
                    <code>i++</code>
                </li>

            </ol>

        </section>


        <!-- ==========================================
             FOR DESCENDENTE
        =========================================== -->

        <section class="informacion">

            <h2>⬇️ Contar hacia atrás</h2>

            <p>
                También podemos disminuir el contador.
            </p>

<pre>
for (let i = 5; i >= 1; i--) {

    console.log(i);

}
</pre>

            <p>
                Resultado:
            </p>

<pre>
5
4
3
2
1
</pre>

        </section>


        <!-- ==========================================
             SUMA
        =========================================== -->

        <section class="informacion">

            <h2>➕ Acumuladores</h2>

            <p>
                Podemos utilizar un ciclo para realizar
                cálculos.
            </p>

<pre>
let suma = 0;

for (let i = 1; i <= 5; i++) {

    suma = suma + i;

}

console.log(suma);
</pre>

            <p>
                Resultado:
            </p>

<pre>
15
</pre>

            <p>
                La variable <code>suma</code> funciona como
                un <strong>acumulador</strong>.
            </p>

        </section>


        <!-- ==========================================
             TABLA
        =========================================== -->

        <section class="informacion">

            <h2>✖️ Tabla de multiplicar</h2>

            <p>
                Los ciclos también permiten generar tablas
                de multiplicar.
            </p>

<pre>
let numero = 7;

for (let i = 1; i <= 10; i++) {

    console.log(numero + " x " + i + " = " + (numero * i));

}
</pre>

        </section>


        <!-- ==========================================
             WHILE
        =========================================== -->

        <section class="informacion">

            <h2>🟢 2. Ciclo while</h2>

            <p>
                El ciclo <code>while</code> repite un bloque
                mientras una condición sea verdadera.
            </p>

<pre>
let contador = 1;

while (contador <= 5) {

    console.log(contador);

    contador++;

}
</pre>

            <p>
                Es muy importante modificar la variable
                dentro del ciclo.
            </p>

            <p>
                De lo contrario podríamos crear un ciclo
                que nunca termine.
            </p>

        </section>


        <!-- ==========================================
             DO WHILE
        =========================================== -->

        <section class="informacion">

            <h2>🟡 3. Ciclo do...while</h2>

            <p>
                El ciclo <code>do...while</code> ejecuta
                primero el bloque y después comprueba
                la condición.
            </p>

<pre>
let numero = 1;

do {

    console.log(numero);

    numero++;

} while (numero <= 5);
</pre>

            <p>
                Una característica importante es que el
                bloque se ejecuta al menos una vez.
            </p>

        </section>


        <!-- ==========================================
             BREAK
        =========================================== -->

        <section class="informacion">

            <h2>🛑 break</h2>

            <p>
                La instrucción <code>break</code> permite
                detener un ciclo antes de que termine
                normalmente.
            </p>

<pre>
for (let i = 1; i <= 10; i++) {

    if (i === 6) {

        break;

    }

    console.log(i);

}
</pre>

            <p>
                El ciclo se detendrá cuando
                <code>i</code> llegue a 6.
            </p>

        </section>


        <!-- ==========================================
             CONTINUE
        =========================================== -->

        <section class="informacion">

            <h2>⏭️ continue</h2>

            <p>
                <code>continue</code> permite saltar una
                repetición y continuar con la siguiente.
            </p>

<pre>
for (let i = 1; i <= 5; i++) {

    if (i === 3) {

        continue;

    }

    console.log(i);

}
</pre>

            <p>
                Resultado:
            </p>

<pre>
1
2
4
5
</pre>

        </section>


        <!-- ==========================================
             ACTIVIDAD 1
        =========================================== -->

        <section class="informacion">

            <h2>🧪 Actividad 1 — Números</h2>

            <p>
                Utiliza un ciclo <code>for</code> para
                mostrar los números del 1 al 20.
            </p>

            <p>
                Después realiza otro ciclo para mostrar
                los números del 20 al 1.
            </p>

        </section>


        <!-- ==========================================
             ACTIVIDAD 2
        =========================================== -->

        <section class="informacion">

            <h2>🧪 Actividad 2 — Números pares</h2>

            <p>
                Utiliza un ciclo para mostrar únicamente
                los números pares entre 1 y 30.
            </p>

            <p>
                Pista: utiliza el operador
                <code>%</code>.
            </p>

<pre>
numero % 2 === 0
</pre>

        </section>


        <!-- ==========================================
             ACTIVIDAD 3
        =========================================== -->

        <section class="informacion">

            <h2>🧪 Actividad 3 — Tabla de multiplicar</h2>

            <p>
                Crea una variable:
            </p>

<pre>
let numero = 9;
</pre>

            <p>
                Utiliza un ciclo <code>for</code> para
                mostrar su tabla del 1 al 10.
            </p>

        </section>


        <!-- ==========================================
             ACTIVIDAD 4
        =========================================== -->

        <section class="informacion">

            <h2>🧪 Actividad 4 — Suma</h2>

            <p>
                Utiliza un acumulador para calcular la
                suma de los números del 1 al 100.
            </p>

            <p>
                Al finalizar muestra el resultado en
                la consola.
            </p>

        </section>


        <!-- ==========================================
             ACTIVIDAD 5
        =========================================== -->

        <section class="informacion">

            <h2>🧪 Actividad 5 — while</h2>

            <p>
                Utiliza un ciclo <code>while</code> para
                mostrar los números del 1 al 10.
            </p>

            <p>
                Recuerda incrementar el contador.
            </p>

        </section>


        <!-- ==========================================
             RETO
        =========================================== -->

        <section class="informacion">

            <h2>🚀 Reto — Contador inteligente</h2>

            <p>
                Crea un programa que recorra los números
                del 1 al 50.
            </p>

            <p>
                El programa debe:
            </p>

            <ul>

                <li>
                    Mostrar los números pares.
                </li>

                <li>
                    Mostrar los números impares.
                </li>

                <li>
                    Contar cuántos números pares existen.
                </li>

                <li>
                    Contar cuántos números impares existen.
                </li>

            </ul>

            <p>
                Al finalizar debe mostrar:
            </p>

<pre>
Cantidad de pares: ...
Cantidad de impares: ...
</pre>

        </section>


        <!-- ==========================================
             MINI PROYECTO
        =========================================== -->

        <section class="informacion">

            <h2>💡 Mini proyecto — Tabla de multiplicar</h2>

            <p>
                Construye un programa que permita generar
                la tabla de multiplicar de un número.
            </p>

            <p>
                El programa debe utilizar un ciclo
                <code>for</code>.
            </p>

            <p>
                Como mínimo debe mostrar las operaciones
                del 1 al 10.
            </p>

            <p>
                Ejemplo:
            </p>

<pre>
7 x 1 = 7
7 x 2 = 14
7 x 3 = 21
...
7 x 10 = 70
</pre>

        </section>


        <!-- ==========================================
             ESTRUCTURA
        =========================================== -->

        <section class="informacion">

            <h2>📁 Estructura del proyecto</h2>

<pre>
semana-06/
│
├── index.html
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
apellido_nombre_semana06.zip
</pre>

        </section>


        <!-- ==========================================
             LISTA DE VERIFICACIÓN
        =========================================== -->

        <section class="informacion">

            <h2>✅ Antes de entregar</h2>

            <ul>

                <li>
                    ☐ Utilicé un ciclo <code>for</code>.
                </li>

                <li>
                    ☐ Utilicé un ciclo <code>while</code>.
                </li>

                <li>
                    ☐ Comprendo <code>do...while</code>.
                </li>

                <li>
                    ☐ Utilicé un contador.
                </li>

                <li>
                    ☐ Utilicé un acumulador.
                </li>

                <li>
                    ☐ Utilicé el operador <code>%</code>.
                </li>

                <li>
                    ☐ Probé <code>break</code>.
                </li>

                <li>
                    ☐ Comprendo <code>continue</code>.
                </li>

                <li>
                    ☐ Probé el código en la consola.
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
                Los ciclos permiten repetir instrucciones
                sin tener que escribirlas una y otra vez.
            </p>

            <p>
                <strong>for</strong> → ideal cuando
                conocemos la cantidad de repeticiones.
            </p>

            <p>
                <strong>while</strong> → repite mientras
                una condición sea verdadera.
            </p>

            <p>
                <strong>do...while</strong> → ejecuta
                primero y comprueba después.
            </p>

            <p>
                🚀 Ya podemos almacenar datos, tomar
                decisiones y repetir instrucciones.
                El siguiente paso será aprender a crear
                <strong>funciones</strong>.
            </p>

        </section>

    </div>

</main>


<?php

require_once __DIR__ . "/../../../../includes/footer.php";

?>
