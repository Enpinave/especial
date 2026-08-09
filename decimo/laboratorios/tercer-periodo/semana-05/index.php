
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

            <h1>📝 Semana 05</h1>

            <h2>
                Laboratorios de Informática — Grado Décimo
            </h2>

            <p>
                Tercer Período — Parcial práctico de Python
            </p>

        </section>


        <!-- ==========================================
             FRASE
        =========================================== -->

        <section class="informacion">

            <div class="tarjeta">

                <h2>
                    🐍 “Programar no es recordar código:
                    es saber construir una solución.”
                </h2>

            </div>

        </section>


        <!-- ==========================================
             PRESENTACIÓN
        =========================================== -->

        <section class="informacion">

            <h2>🎯 Parcial práctico</h2>

            <p>
                Esta semana aplicaremos los conocimientos
                trabajados durante las primeras cuatro semanas
                del período.
            </p>

            <p>
                El parcial será completamente práctico.
                El estudiante deberá analizar el problema,
                diseñar una solución y escribir el programa
                en Python.
            </p>

        </section>


        <!-- ==========================================
             TEMAS EVALUADOS
        =========================================== -->

        <section class="informacion">

            <div class="tarjeta">

                <h2>📚 Temas evaluados</h2>

                <ul>

                    <li>
                        🧩 Funciones.
                    </li>

                    <li>
                        📦 Parámetros.
                    </li>

                    <li>
                        ↩️ Valores de retorno.
                    </li>

                    <li>
                        🔤 Cadenas de texto.
                    </li>

                    <li>
                        🧰 Métodos básicos de strings.
                    </li>

                    <li>
                        ⌨️ Entrada de datos.
                    </li>

                    <li>
                        🧠 Análisis y solución de problemas.
                    </li>

                </ul>

            </div>

        </section>


        <!-- ==========================================
             CONDICIONES
        =========================================== -->

        <section class="informacion">

            <div class="tarjeta">

                <h2>📌 Condiciones del parcial</h2>

                <ul>

                    <li>
                        El programa debe ejecutarse correctamente.
                    </li>

                    <li>
                        Las funciones deben estar correctamente
                        definidas.
                    </li>

                    <li>
                        Las funciones deben recibir los datos
                        mediante parámetros cuando sea necesario.
                    </li>

                    <li>
                        Las funciones deben utilizar
                        <strong>return</strong> cuando se solicite
                        un resultado.
                    </li>

                    <li>
                        El código debe presentar una
                        indentación correcta.
                    </li>

                    <li>
                        Se debe utilizar código propio.
                    </li>

                    <li>
                        Se evaluará especialmente la
                        capacidad para analizar el problema.
                    </li>

                </ul>

            </div>

        </section>


        <!-- ==========================================
             PROBLEMA 1
        =========================================== -->

        <section class="semanas">

            <article class="tarjeta">

                <h2>🟢 Problema 1 — Saludo personalizado</h2>

                <p>
                    Crea una función llamada
                    <strong>saludar(nombre)</strong>.
                </p>

                <p>
                    La función debe:
                </p>

                <ul>

                    <li>
                        Recibir un nombre.
                    </li>

                    <li>
                        Eliminar espacios innecesarios.
                    </li>

                    <li>
                        Convertir el nombre a formato título.
                    </li>

                    <li>
                        Devolver un saludo personalizado.
                    </li>

                </ul>

                <p>
                    Ejemplo:
                </p>

                <pre>
Entrada:
   "   ana   "

Salida:
   "Hola, Ana. Bienvenida al laboratorio."
                </pre>

            </article>

        </section>


        <!-- ==========================================
             PROBLEMA 2
        =========================================== -->

        <section class="semanas">

            <article class="tarjeta">

                <h2>🟢 Problema 2 — Analizador de nombre</h2>

                <p>
                    Crea una función:
                </p>

                <pre>
analizar_nombre(nombre)
                </pre>

                <p>
                    La función debe devolver un mensaje
                    indicando:
                </p>

                <ul>

                    <li>
                        El nombre correctamente formateado.
                    </li>

                    <li>
                        La cantidad de caracteres.
                    </li>

                </ul>

                <p>
                    Ejemplo:
                </p>

                <pre>
Nombre: Carlos
Caracteres: 6
                </pre>

            </article>

        </section>


        <!-- ==========================================
             PROBLEMA 3
        =========================================== -->

        <section class="semanas">

            <article class="tarjeta">

                <h2>🟡 Problema 3 — Presentación</h2>

                <p>
                    Crea una función llamada
                    <strong>presentacion()</strong>.
                </p>

                <p>
                    Debe recibir:
                </p>

                <pre>
nombre
edad
ciudad
                </pre>

                <p>
                    La función debe devolver una presentación
                    utilizando un <strong>f-string</strong>.
                </p>

                <p>
                    Ejemplo:
                </p>

                <pre>
Mi nombre es Laura,
tengo 15 años
y vivo en Málaga.
                </pre>

            </article>

        </section>


        <!-- ==========================================
             PROBLEMA 4
        =========================================== -->

        <section class="semanas">

            <article class="tarjeta">

                <h2>🟡 Problema 4 — Validador de correo</h2>

                <p>
                    Crea una función:
                </p>

                <pre>
validar_correo(correo)
                </pre>

                <p>
                    La función debe comprobar si el correo
                    contiene:
                </p>

                <pre>
@
.
                </pre>

                <p>
                    Debe devolver:
                </p>

                <pre>
True
```

o

```text
False
                </pre>

                <p>
                    No es necesario utilizar expresiones
                    regulares.
                </p>

            </article>

        </section>


        <!-- ==========================================
             PROBLEMA 5
        =========================================== -->

        <section class="semanas">

            <article class="tarjeta">

                <h2>🔵 Problema 5 — Generador de usuario</h2>

                <p>
                    Crea una función:
                </p>

                <pre>
crear_usuario(nombre, apellido)
                </pre>

                <p>
                    Debe recibir el nombre y apellido
                    de una persona y devolver un posible
                    nombre de usuario.
                </p>

                <p>
                    Ejemplo:
                </p>

                <pre>
Nombre: Ana
Apellido: Gómez

Usuario:
ana.gomez
                </pre>

                <p>
                    Debes utilizar métodos de strings
                    para limpiar y transformar los datos.
                </p>

            </article>

        </section>


        <!-- ==========================================
             PROBLEMA 6
        =========================================== -->

        <section class="semanas">

            <article class="tarjeta">

                <h2>🔵 Problema 6 — Calculadora</h2>

                <p>
                    Construye cuatro funciones:
                </p>

                <pre>
sumar(a, b)

restar(a, b)

multiplicar(a, b)

dividir(a, b)
                </pre>

                <p>
                    Cada función debe devolver el resultado
                    mediante <strong>return</strong>.
                </p>

                <p>
                    El programa principal debe solicitar
                    dos números al usuario y mostrar los
                    resultados.
                </p>

            </article>

        </section>


        <!-- ==========================================
             RETO INTEGRADOR
        =========================================== -->

        <section class="semanas">

            <article class="tarjeta">

                <h2>🏆 Reto integrador</h2>

                <h3>
                    Sistema básico de registro
                </h3>

                <p>
                    Construye un pequeño programa que solicite
                    información de un estudiante.
                </p>

                <p>
                    Debe solicitar:
                </p>

                <ul>

                    <li>
                        Nombre.
                    </li>

                    <li>
                        Apellido.
                    </li>

                    <li>
                        Edad.
                    </li>

                    <li>
                        Ciudad.
                    </li>

                    <li>
                        Correo electrónico.
                    </li>

                </ul>

                <p>
                    El programa debe utilizar funciones
                    para procesar la información.
                </p>

                <p>
                    Como mínimo debe tener:
                </p>

                <ul>

                    <li>
                        Una función para formatear el nombre.
                    </li>

                    <li>
                        Una función para validar el correo.
                    </li>

                    <li>
                        Una función para construir la
                        presentación del estudiante.
                    </li>

                </ul>

                <p>
                    Finalmente debe mostrar la información
                    organizada en pantalla.
                </p>

            </article>

        </section>


        <!-- ==========================================
             EVIDENCIA
        =========================================== -->

        <section class="informacion">

            <div class="tarjeta">

                <h2>📂 Evidencia de trabajo</h2>

                <p>
                    El estudiante debe entregar su archivo
                    de Python con extensión:
                </p>

                <pre>
.py
                </pre>

                <p>
                    El archivo debe contener únicamente
                    el trabajo realizado durante el parcial.
                </p>

                <p>
                    Se recomienda utilizar nombres claros
                    para las funciones y variables.
                </p>

            </div>

        </section>


        <!-- ==========================================
             CRITERIOS DE EVALUACIÓN
        =========================================== -->

        <section class="informacion">

            <div class="tarjeta">

                <h2>📊 Criterios de evaluación</h2>

                <table>

                    <tr>
                        <th>Criterio</th>
                        <th>Valor</th>
                    </tr>

                    <tr>
                        <td>Análisis del problema</td>
                        <td>20%</td>
                    </tr>

                    <tr>
                        <td>Uso correcto de funciones</td>
                        <td>20%</td>
                    </tr>

                    <tr>
                        <td>Parámetros y argumentos</td>
                        <td>15%</td>
                    </tr>

                    <tr>
                        <td>Uso correcto de return</td>
                        <td>15%</td>
                    </tr>

                    <tr>
                        <td>Manipulación de strings</td>
                        <td>15%</td>
                    </tr>

                    <tr>
                        <td>Orden, indentación y claridad</td>
                        <td>15%</td>
                    </tr>

                </table>

            </div>

        </section>


        <!-- ==========================================
             PENSAMIENTO COMPUTACIONAL
        =========================================== -->

        <section class="informacion">

            <div class="tarjeta">

                <h2>🧠 Pensamiento computacional</h2>

                <p>
                    Este parcial no busca solamente comprobar
                    si el estudiante recuerda instrucciones.
                </p>

                <p>
                    Busca comprobar si puede:
                </p>

                <pre>
Pensar
   ↓
Analizar
   ↓
Descomponer
   ↓
Diseñar
   ↓
Programar
   ↓
Probar
   ↓
Corregir
                </pre>

                <p>
                    La programación es una herramienta para
                    resolver problemas.
                </p>

            </div>

        </section>


        <!-- ==========================================
             AUTOEVALUACIÓN
        =========================================== -->

        <section class="informacion">

            <div class="tarjeta">

                <h2>💭 Autoevaluación</h2>

                <p>
                    Antes de entregar tu trabajo,
                    responde mentalmente:
                </p>

                <ul>

                    <li>
                        ¿Mi programa funciona?
                    </li>

                    <li>
                        ¿Mis funciones tienen una tarea clara?
                    </li>

                    <li>
                        ¿Estoy utilizando parámetros?
                    </li>

                    <li>
                        ¿Utilizo return cuando necesito devolver
                        información?
                    </li>

                    <li>
                        ¿Estoy utilizando correctamente los
                        strings?
                    </li>

                    <li>
                        ¿Mi código está correctamente indentado?
                    </li>

                    <li>
                        ¿Podría explicar mi programa a un compañero?
                    </li>

                </ul>

            </div>

        </section>


        <!-- ==========================================
             CIERRE
        =========================================== -->

        <section class="informacion">

            <div class="tarjeta">

                <h2>
                    🐍 Semana 05 — Parcial práctico
                </h2>

                <p>
                    Ya no se trata solamente de escribir código.
                </p>

                <p>
                    Se trata de demostrar que puedes
                    <strong>pensar una solución y convertirla
                    en un programa</strong>.
                </p>

                <h2>
                    🚀 ¡Manos al código!
                </h2>

            </div>

        </section>

    </div>

</main>


<?php

require_once __DIR__ . "/../../../../includes/footer.php";

?>
