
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
                ⚙️ Semana 7 — Funciones en JavaScript
            </p>

        </section>


        <!-- ==========================================
             INTRODUCCIÓN
        =========================================== -->

        <section class="informacion">

            <h2>📚 Introducción</h2>

            <p>
                En las semanas anteriores aprendimos a
                utilizar variables, operadores,
                condicionales y ciclos.
            </p>

            <p>
                Ahora aprenderemos a organizar nuestro
                código utilizando <strong>funciones</strong>.
            </p>

            <p>
                Una función permite agrupar instrucciones
                que realizan una tarea específica y
                reutilizarlas cuando sea necesario.
            </p>

        </section>


        <!-- ==========================================
             OBJETIVO
        =========================================== -->

        <section class="informacion">

            <h2>🎯 Objetivo</h2>

            <p>
                Crear y utilizar funciones en JavaScript
                utilizando parámetros, argumentos y
                valores de retorno.
            </p>

        </section>


        <!-- ==========================================
             CONCEPTO
        =========================================== -->

        <section class="informacion">

            <h2>⚙️ ¿Qué es una función?</h2>

            <p>
                Una función es un bloque de código diseñado
                para realizar una tarea determinada.
            </p>

            <p>
                Una función puede ejecutarse cada vez que
                necesitemos realizar esa tarea.
            </p>

<pre>
function saludar() {

    console.log("Hola estudiantes");

}
</pre>

            <p>
                Para ejecutar la función utilizamos su
                nombre seguido de paréntesis:
            </p>

<pre>
saludar();
</pre>

        </section>


        <!-- ==========================================
             PARTES
        =========================================== -->

        <section class="informacion">

            <h2>🧩 Partes de una función</h2>

<pre>
function saludar() {

    console.log("Hola");

}
</pre>

            <p>
                En este ejemplo encontramos:
            </p>

            <ul>

                <li>
                    <strong>function</strong> → indica que
                    estamos creando una función.
                </li>

                <li>
                    <strong>saludar</strong> → nombre de
                    la función.
                </li>

                <li>
                    <strong>()</strong> → espacio para los
                    parámetros.
                </li>

                <li>
                    <strong>{ }</strong> → contienen las
                    instrucciones.
                </li>

            </ul>

        </section>


        <!-- ==========================================
             LLAMAR UNA FUNCIÓN
        =========================================== -->

        <section class="informacion">

            <h2>▶️ Ejecutar una función</h2>

            <p>
                Crear una función no significa que se
                ejecute automáticamente.
            </p>

            <p>
                Debemos llamarla:
            </p>

<pre>
function saludar() {

    console.log("Bienvenidos");

}

saludar();
</pre>

            <p>
                Podemos llamar la misma función varias
                veces:
            </p>

<pre>
saludar();
saludar();
saludar();
</pre>

        </section>


        <!-- ==========================================
             PARÁMETROS
        =========================================== -->

        <section class="informacion">

            <h2>📥 Parámetros</h2>

            <p>
                Una función puede recibir información.
                Esa información se recibe mediante
                <strong>parámetros</strong>.
            </p>

<pre>
function saludar(nombre) {

    console.log("Hola " + nombre);

}
</pre>

            <p>
                Podemos enviar diferentes valores:
            </p>

<pre>
saludar("Ana");
saludar("Carlos");
saludar("Laura");
</pre>

            <p>
                El resultado será diferente en cada caso.
            </p>

        </section>


        <!-- ==========================================
             DOS PARÁMETROS
        =========================================== -->

        <section class="informacion">

            <h2>📥📥 Varios parámetros</h2>

            <p>
                Una función puede recibir más de un
                parámetro.
            </p>

<pre>
function presentar(nombre, edad) {

    console.log(
        "Nombre: " + nombre +
        " Edad: " + edad
    );

}

presentar("Pedro", 15);
</pre>

        </section>


        <!-- ==========================================
             RETURN
        =========================================== -->

        <section class="informacion">

            <h2>📤 return</h2>

            <p>
                Una función puede devolver un resultado
                utilizando <code>return</code>.
            </p>

<pre>
function sumar(a, b) {

    return a + b;

}

let resultado = sumar(5, 3);

console.log(resultado);
</pre>

            <p>
                El resultado será:
            </p>

<pre>
8
</pre>

        </section>


        <!-- ==========================================
             FUNCIÓN MATEMÁTICA
        =========================================== -->

        <section class="informacion">

            <h2>➕ Función para calcular un promedio</h2>

<pre>
function promedio(a, b, c) {

    return (a + b + c) / 3;

}

let resultado = promedio(4, 3.5, 5);

console.log(resultado);
</pre>

            <p>
                La función puede reutilizarse con diferentes
                notas.
            </p>

        </section>


        <!-- ==========================================
             FUNCIONES Y CONDICIONALES
        =========================================== -->

        <section class="informacion">

            <h2>🔀 Funciones con condicionales</h2>

            <p>
                Podemos utilizar estructuras
                condicionales dentro de una función.
            </p>

<pre>
function evaluarNota(nota) {

    if (nota >= 4.6) {

        return "Superior";

    } else if (nota >= 4.0) {

        return "Alto";

    } else if (nota >= 3.0) {

        return "Básico";

    } else {

        return "Bajo";

    }

}

console.log(evaluarNota(4.5));
</pre>

        </section>


        <!-- ==========================================
             FUNCIONES Y CICLOS
        =========================================== -->

        <section class="informacion">

            <h2>🔁 Funciones con ciclos</h2>

            <p>
                También podemos utilizar ciclos dentro de
                una función.
            </p>

<pre>
function mostrarNumeros() {

    for (let i = 1; i <= 10; i++) {

        console.log(i);

    }

}

mostrarNumeros();
</pre>

        </section>


        <!-- ==========================================
             SCOPE
        =========================================== -->

        <section class="informacion">

            <h2>🔒 Alcance de las variables</h2>

            <p>
                Las variables creadas dentro de una función
                normalmente pertenecen a esa función.
            </p>

<pre>
function ejemplo() {

    let mensaje = "Hola";

    console.log(mensaje);

}

ejemplo();
</pre>

            <p>
                En esta etapa es importante acostumbrarnos
                a declarar las variables en el lugar donde
                realmente las necesitamos.
            </p>

        </section>


        <!-- ==========================================
             ACTIVIDAD 1
        =========================================== -->

        <section class="informacion">

            <h2>🧪 Actividad 1 — Saludo</h2>

            <p>
                Crea una función llamada
                <code>saludar</code> que reciba un nombre
                y muestre un saludo.
            </p>

            <p>
                Prueba la función con al menos tres
                nombres diferentes.
            </p>

        </section>


        <!-- ==========================================
             ACTIVIDAD 2
        =========================================== -->

        <section class="informacion">

            <h2>🧪 Actividad 2 — Suma</h2>

            <p>
                Crea una función llamada
                <code>sumar</code>.
            </p>

            <p>
                Debe recibir dos números y devolver
                el resultado.
            </p>

<pre>
sumar(10, 5);
sumar(20, 7);
sumar(100, 50);
</pre>

        </section>


        <!-- ==========================================
             ACTIVIDAD 3
        =========================================== -->

        <section class="informacion">

            <h2>🧪 Actividad 3 — Área de un rectángulo</h2>

            <p>
                Crea una función llamada
                <code>areaRectangulo</code>.
            </p>

            <p>
                Debe recibir:
            </p>

<pre>
base
altura
</pre>

            <p>
                y devolver:
            </p>

<pre>
base * altura
</pre>

        </section>


        <!-- ==========================================
             ACTIVIDAD 4
        =========================================== -->

        <section class="informacion">

            <h2>🧪 Actividad 4 — Par o impar</h2>

            <p>
                Crea una función llamada
                <code>esPar</code>.
            </p>

            <p>
                Debe recibir un número y determinar si
                es par o impar utilizando el operador
                <code>%</code>.
            </p>

<pre>
esPar(8);
esPar(13);
esPar(20);
</pre>

        </section>


        <!-- ==========================================
             ACTIVIDAD 5
        =========================================== -->

        <section class="informacion">

            <h2>🧪 Actividad 5 — Tabla</h2>

            <p>
                Crea una función llamada
                <code>tablaMultiplicar</code>.
            </p>

            <p>
                Debe recibir un número y utilizar un
                ciclo <code>for</code> para mostrar su
                tabla del 1 al 10.
            </p>

        </section>


        <!-- ==========================================
             RETO
        =========================================== -->

        <section class="informacion">

            <h2>🚀 Reto — Calculadora</h2>

            <p>
                Crea cuatro funciones:
            </p>

<pre>
sumar()
restar()
multiplicar()
dividir()
</pre>

            <p>
                Cada función debe recibir dos números y
                devolver el resultado correspondiente.
            </p>

            <p>
                Después realiza diferentes pruebas
                utilizando las cuatro funciones.
            </p>

        </section>


        <!-- ==========================================
             MINI PROYECTO
        =========================================== -->

        <section class="informacion">

            <h2>💡 Mini proyecto — Sistema de notas</h2>

            <p>
                Construye un programa utilizando funciones
                para procesar las notas de un estudiante.
            </p>

            <p>
                El programa debe tener como mínimo:
            </p>

            <ul>

                <li>
                    Una función para calcular el promedio.
                </li>

                <li>
                    Una función para determinar el
                    desempeño.
                </li>

                <li>
                    Una función para mostrar la información.
                </li>

            </ul>

            <p>
                Utiliza los conocimientos adquiridos en
                las semanas anteriores.
            </p>

        </section>


        <!-- ==========================================
             ESTRUCTURA
        =========================================== -->

        <section class="informacion">

            <h2>📁 Estructura del proyecto</h2>

<pre>
semana-07/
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
apellido_nombre_semana07.zip
</pre>

        </section>


        <!-- ==========================================
             LISTA DE VERIFICACIÓN
        =========================================== -->

        <section class="informacion">

            <h2>✅ Antes de entregar</h2>

            <ul>

                <li>
                    ☐ Creé funciones correctamente.
                </li>

                <li>
                    ☐ Sé llamar una función.
                </li>

                <li>
                    ☐ Utilicé parámetros.
                </li>

                <li>
                    ☐ Utilicé argumentos.
                </li>

                <li>
                    ☐ Utilicé <code>return</code>.
                </li>

                <li>
                    ☐ Utilicé funciones con condicionales.
                </li>

                <li>
                    ☐ Utilicé funciones con ciclos.
                </li>

                <li>
                    ☐ Probé diferentes valores.
                </li>

                <li>
                    ☐ El código está organizado.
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
                Las funciones permiten dividir un programa
                grande en pequeñas tareas.
            </p>

            <p>
                Una función puede recibir información
                mediante parámetros y devolver resultados
                utilizando <code>return</code>.
            </p>

            <p>
                🚀 Ya sabemos almacenar datos, tomar
                decisiones, repetir instrucciones y
                organizar nuestro código.
            </p>

            <p>
                El siguiente paso será utilizar JavaScript
                para <strong>interactuar directamente con
                los elementos de una página web</strong>.
            </p>

        </section>

    </div>

</main>


<?php

require_once __DIR__ . "/../../../../includes/footer.php";

?>
