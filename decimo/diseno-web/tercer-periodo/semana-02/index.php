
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
                📦 Semana 2 — Variables y tipos de datos
            </p>

        </section>


        <!-- ==========================================
             INTRODUCCIÓN
        =========================================== -->

        <section class="informacion">

            <h2>📚 Introducción</h2>

            <p>
                En la Semana 1 conocimos JavaScript,
                aprendimos a conectarlo con HTML y
                utilizamos herramientas como
                <code>alert()</code> y
                <code>console.log()</code>.
            </p>

            <p>
                Ahora aprenderemos a almacenar información
                dentro de nuestros programas utilizando
                <strong>variables</strong>.
            </p>

            <p>
                Las variables nos permiten guardar datos
                que posteriormente podemos utilizar,
                modificar y combinar.
            </p>

        </section>


        <!-- ==========================================
             OBJETIVO
        =========================================== -->

        <section class="informacion">

            <h2>🎯 Objetivo</h2>

            <p>
                Comprender qué son las variables en
                JavaScript, cómo declararlas y cómo
                utilizar diferentes tipos de datos.
            </p>

        </section>


        <!-- ==========================================
             CONTENIDO
        =========================================== -->

        <section class="informacion">

            <h2>📖 Contenido</h2>

            <h3>¿Qué es una variable?</h3>

            <p>
                Una variable es un espacio que utilizamos
                para almacenar un valor que nuestro programa
                puede utilizar.
            </p>

            <p>
                Por ejemplo:
            </p>

<pre>
let nombre = "Carlos";
let edad = 15;
</pre>

            <p>
                En este ejemplo:
            </p>

            <ul>

                <li>
                    <code>nombre</code> almacena un texto.
                </li>

                <li>
                    <code>edad</code> almacena un número.
                </li>

            </ul>

        </section>


        <!-- ==========================================
             LET
        =========================================== -->

        <section class="informacion">

            <h2>📦 let</h2>

            <p>
                Utilizamos <code>let</code> cuando
                necesitamos declarar una variable cuyo
                valor puede cambiar posteriormente.
            </p>

<pre>
let edad = 15;

edad = 16;

console.log(edad);
</pre>

            <p>
                El resultado será:
            </p>

<pre>
16
</pre>

            <p>
                Una variable declarada con
                <code>let</code> puede recibir un nuevo
                valor.
            </p>

        </section>


        <!-- ==========================================
             CONST
        =========================================== -->

        <section class="informacion">

            <h2>🔒 const</h2>

            <p>
                Utilizamos <code>const</code> cuando
                queremos declarar una variable cuyo valor
                no será reasignado.
            </p>

<pre>
const nombreColegio = "Nuestra Señora del Rosario";

console.log(nombreColegio);
</pre>

            <p>
                No debemos intentar reasignar esa variable:
            </p>

<pre>
const pi = 3.1416;

pi = 4;
</pre>

            <p>
                Esto genera un error porque una variable
                declarada con <code>const</code> no puede
                recibir otro valor mediante reasignación.
            </p>

        </section>


        <!-- ==========================================
             REGLAS PARA NOMBRAR VARIABLES
        =========================================== -->

        <section class="informacion">

            <h2>✏️ Nombres de variables</h2>

            <p>
                Los nombres de las variables deben seguir
                ciertas reglas.
            </p>

            <h3>Ejemplos correctos</h3>

<pre>
let nombre;
let edad;
let nombreCompleto;
let precioProducto;
let numeroEstudiantes;
</pre>

            <h3>Ejemplos incorrectos</h3>

<pre>
let 2nombre;
let nombre completo;
let @edad;
</pre>

            <p>
                Una práctica común es utilizar
                <strong>camelCase</strong>:
            </p>

<pre>
let nombreCompleto;
let numeroEstudiantes;
let precioTotal;
</pre>

        </section>


        <!-- ==========================================
             TIPOS DE DATOS
        =========================================== -->

        <section class="informacion">

            <h2>🧩 Tipos de datos básicos</h2>

            <p>
                Una variable puede almacenar diferentes
                tipos de información.
            </p>

            <h3>1. String</h3>

            <p>
                Representa texto.
            </p>

<pre>
let nombre = "María";
let ciudad = "Málaga";
</pre>

            <h3>2. Number</h3>

            <p>
                Representa números.
            </p>

<pre>
let edad = 15;
let precio = 25000;
let promedio = 4.5;
</pre>

            <h3>3. Boolean</h3>

            <p>
                Puede tener solamente dos valores:
                <code>true</code> o <code>false</code>.
            </p>

<pre>
let aprobado = true;
let activo = false;
</pre>

        </section>


        <!-- ==========================================
             TYPEOF
        =========================================== -->

        <section class="informacion">

            <h2>🔎 typeof</h2>

            <p>
                JavaScript proporciona el operador
                <code>typeof</code> para conocer el tipo
                de dato almacenado.
            </p>

<pre>
let nombre = "Ana";
let edad = 16;
let estudiante = true;

console.log(typeof nombre);
console.log(typeof edad);
console.log(typeof estudiante);
</pre>

            <p>
                En la consola podremos observar:
            </p>

<pre>
string
number
boolean
</pre>

        </section>


        <!-- ==========================================
             COMBINAR VARIABLES
        =========================================== -->

        <section class="informacion">

            <h2>🔗 Utilizando varias variables</h2>

            <p>
                Podemos utilizar varias variables dentro
                del mismo programa.
            </p>

<pre>
let nombre = "Carlos";
let edad = 16;
let ciudad = "Málaga";

console.log(nombre);
console.log(edad);
console.log(ciudad);
</pre>

            <p>
                También podemos mostrar información
                combinando texto y variables:
            </p>

<pre>
console.log("Mi nombre es " + nombre);
console.log("Tengo " + edad + " años");
</pre>

        </section>


        <!-- ==========================================
             TEMPLATE LITERALS
        =========================================== -->

        <section class="informacion">

            <h2>✨ Template literals</h2>

            <p>
                JavaScript también permite utilizar
                <strong>template literals</strong> para
                combinar texto y variables de una manera
                más sencilla.
            </p>

<pre>
let nombre = "Carlos";
let edad = 16;

console.log(`Mi nombre es ${nombre} y tengo ${edad} años.`);
</pre>

            <p>
                Observa que utilizamos las comillas
                invertidas:
                <code>` `</code>
            </p>

        </section>


        <!-- ==========================================
             ACTIVIDAD
        =========================================== -->

        <section class="informacion">

            <h2>🧪 Actividad práctica</h2>

            <p>
                Utiliza el proyecto de la Semana 1 o crea
                uno nuevo con la siguiente estructura:
            </p>

<pre>
semana-02/
│
├── index.html
│
└── js/
    └── script.js
</pre>

            <h3>Paso 1</h3>

            <p>
                Crea variables para almacenar:
            </p>

            <ul>

                <li>
                    Nombre del estudiante.
                </li>

                <li>
                    Edad.
                </li>

                <li>
                    Grado.
                </li>

                <li>
                    Nombre del colegio.
                </li>

                <li>
                    Ciudad.
                </li>

            </ul>

            <h3>Paso 2</h3>

            <p>
                Utiliza <code>console.log()</code> para
                mostrar cada variable.
            </p>

            <h3>Paso 3</h3>

            <p>
                Utiliza <code>typeof</code> para comprobar
                el tipo de cada dato.
            </p>

            <h3>Paso 4</h3>

            <p>
                Construye un mensaje utilizando
                template literals.
            </p>

            <p>
                Ejemplo:
            </p>

<pre>
Mi nombre es Ana, tengo 15 años
y estudio Diseño Web.
</pre>

        </section>


        <!-- ==========================================
             RETO
        =========================================== -->

        <section class="informacion">

            <h2>🚀 Reto</h2>

            <p>
                Crea las siguientes variables:
            </p>

<pre>
let producto;
let cantidad;
let precio;
</pre>

            <p>
                Asigna valores y calcula mentalmente cuál
                sería el valor total de la compra.
            </p>

            <p>
                Luego muestra en la consola un mensaje
                utilizando template literals.
            </p>

            <p>
                Ejemplo:
            </p>

<pre>
Producto: Cuaderno
Cantidad: 3
Precio: 5000
Total: 15000
</pre>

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
semana-02/
│
├── index.html
│
└── js/
    └── script.js
</pre>

            <p>
                El programa debe funcionar correctamente
                y los resultados deben aparecer en la
                consola del navegador.
            </p>

            <p>
                Nombre sugerido:
            </p>

<pre>
apellido_nombre_semana02.zip
</pre>

        </section>


        <!-- ==========================================
             LISTA DE VERIFICACIÓN
        =========================================== -->

        <section class="informacion">

            <h2>✅ Antes de entregar</h2>

            <ul>

                <li>
                    ☐ Utilicé <code>let</code>.
                </li>

                <li>
                    ☐ Utilicé <code>const</code>.
                </li>

                <li>
                    ☐ Creé variables de tipo String.
                </li>

                <li>
                    ☐ Creé variables de tipo Number.
                </li>

                <li>
                    ☐ Creé variables Boolean.
                </li>

                <li>
                    ☐ Utilicé <code>typeof</code>.
                </li>

                <li>
                    ☐ Utilicé template literals.
                </li>

                <li>
                    ☐ Comprobé el resultado en la consola.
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
                Las variables permiten que nuestros
                programas puedan almacenar y trabajar con
                información.
            </p>

            <p>
                <strong>let</strong> → variable que puede
                cambiar.
            </p>

            <p>
                <strong>const</strong> → valor que no será
                reasignado.
            </p>

            <p>
                <strong>String</strong> → texto.
            </p>

            <p>
                <strong>Number</strong> → números.
            </p>

            <p>
                <strong>Boolean</strong> → verdadero o falso.
            </p>

            <p>
                🚀 Ya estamos empezando a programar de verdad.
            </p>

        </section>

    </div>

</main>


<?php

require_once __DIR__ . "/../../../../includes/footer.php";

?>
