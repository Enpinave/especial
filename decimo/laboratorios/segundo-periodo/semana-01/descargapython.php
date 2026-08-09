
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

            <h1>🐍 Instalar Python</h1>

            <h2>
                Laboratorios de Informática — Grado Décimo
            </h2>

            <p>
                Segundo Período — Semana 01
            </p>

            <p>
                Guía rápida de instalación
            </p>

        </section>


        <!-- ==========================================
             INTRODUCCIÓN
        =========================================== -->

        <section class="informacion">

            <div class="tarjeta">

                <h2>🚀 Vamos a preparar nuestro computador</h2>

                <p>
                    Python será nuestro lenguaje de programación
                    durante este período.
                </p>

                <p>
                    Antes de escribir nuestro primer programa
                    debemos instalar Python correctamente.
                </p>

                <p>
                    No necesitamos memorizar nada todavía.
                    Primero vamos a preparar nuestro entorno
                    de trabajo.
                </p>

                <h3>
                    🐍 Python = nuestro lenguaje
                </h3>

            </div>

        </section>


        <!-- ==========================================
             PASO 1
        =========================================== -->

        <section class="semanas">

            <article class="tarjeta">

                <h2>1️⃣ Descargar Python</h2>

                <p>
                    Utilizaremos siempre la página oficial
                    de Python.
                </p>

                <p>
                    Haz clic en:
                </p>

                <p>

                    <a
                        href="https://www.python.org/downloads/"
                        target="_blank"
                        rel="noopener noreferrer"
                    >
                        🐍 Descargar Python desde Python.org →
                    </a>

                </p>

                <p>
                    La página detectará que estás utilizando
                    Windows y mostrará las opciones disponibles.
                </p>

                <p>
                    Descarga una versión estable y reciente
                    compatible con Windows.
                </p>

            </article>

        </section>


        <!-- ==========================================
             PASO 2
        =========================================== -->

        <section class="semanas">

            <article class="tarjeta">

                <h2>2️⃣ Ejecutar el instalador</h2>

                <p>
                    Cuando termine la descarga, busca el archivo
                    instalador en la carpeta <strong>Descargas</strong>.
                </p>

                <p>
                    Haz doble clic sobre el instalador para
                    comenzar.
                </p>

                <p>
                    Aparecerá la ventana de instalación de Python.
                </p>

            </article>

        </section>


        <!-- ==========================================
             PASO 3 — PATH
        =========================================== -->

        <section class="semanas">

            <article class="tarjeta">

                <h2>3️⃣ ⚠️ MUY IMPORTANTE: Python en PATH</h2>

                <p>
                    Antes de iniciar la instalación,
                    observa cuidadosamente la parte inferior
                    de la ventana.
                </p>

                <div class="tarjeta">

                    <h2>
                        ☑️ Add python.exe to PATH
                    </h2>

                </div>

                <p>
                    <strong>
                        Activa esta opción.
                    </strong>
                </p>

                <p>
                    Esto permitirá que Windows pueda encontrar
                    Python cuando escribamos comandos como:
                </p>

                <pre>
python
                </pre>

                <p>
                    o:
                </p>

                <pre>
python --version
                </pre>

                <p>
                    Después continúa con la instalación.
                </p>

            </article>

        </section>


        <!-- ==========================================
             PASO 4
        =========================================== -->

        <section class="semanas">

            <article class="tarjeta">

                <h2>4️⃣ Instalar</h2>

                <p>
                    Continúa con el proceso de instalación
                    utilizando las opciones recomendadas.
                </p>

                <p>
                    Espera hasta que el instalador indique
                    que Python se instaló correctamente.
                </p>

                <p>
                    Cuando termine, cierra el instalador.
                </p>

            </article>

        </section>


        <!-- ==========================================
             PASO 5 — TERMINAL
        =========================================== -->

        <section class="semanas">

            <article class="tarjeta">

                <h2>5️⃣ Abrir PowerShell</h2>

                <p>
                    Ahora comprobaremos que Python funciona.
                </p>

                <p>
                    Abre:
                </p>

                <ul>

                    <li>
                        PowerShell
                    </li>

                    <li>
                        o CMD
                    </li>

                </ul>

                <p>
                    Escribe:
                </p>

                <pre>
python --version
                </pre>

                <p>
                    Presiona <strong>Enter</strong>.
                </p>

                <div class="tarjeta">

                    <h3>
                        ✅ Resultado esperado
                    </h3>

                    <p>
                        Debe aparecer la versión instalada
                        de Python.
                    </p>

                </div>

            </article>

        </section>


        <!-- ==========================================
             PASO 6 — PYTHON INTERACTIVO
        =========================================== -->

        <section class="semanas">

            <article class="tarjeta">

                <h2>6️⃣ Entrar a Python</h2>

                <p>
                    En PowerShell escribe:
                </p>

                <pre>
python
                </pre>

                <p>
                    Ahora estamos dentro del intérprete
                    interactivo de Python.
                </p>

                <p>
                    Escribe:
                </p>

                <pre>
print("Hola desde Python")
                </pre>

                <p>
                    Presiona <strong>Enter</strong>.
                </p>

                <p>
                    Debe aparecer:
                </p>

                <pre>
Hola desde Python
                </pre>

                <h2>
                    🎉 ¡Acabas de ejecutar Python!
                </h2>

            </article>

        </section>


        <!-- ==========================================
             PASO 7 — SALIR
        =========================================== -->

        <section class="semanas">

            <article class="tarjeta">

                <h2>7️⃣ Salir de Python</h2>

                <p>
                    Para regresar a PowerShell escribe:
                </p>

                <pre>
exit()
                </pre>

                <p>
                    Presiona <strong>Enter</strong>.
                </p>

            </article>

        </section>


        <!-- ==========================================
             ERRORES
        =========================================== -->

        <section class="informacion">

            <div class="tarjeta">

                <h2>🐞 ¿Python no se reconoce?</h2>

                <p>
                    Si al escribir:
                </p>

                <pre>
python --version
                </pre>

                <p>
                    aparece un mensaje indicando que
                    Python no se reconoce como comando,
                    no entres en pánico.
                </p>

                <p>
                    Primero revisa que durante la instalación
                    hayas activado:
                </p>

                <h3>
                    ☑️ Add python.exe to PATH
                </h3>

                <p>
                    Si el problema continúa, informa al docente.
                </p>

                <p>
                    <strong>
                        No instales nuevamente Python sin
                        consultar primero.
                    </strong>
                </p>

            </div>

        </section>


        <!-- ==========================================
             COMPROBACIÓN FINAL
        =========================================== -->

        <section class="semanas">

            <article class="tarjeta">

                <h2>🧪 Lista de comprobación</h2>

                <p>
                    Antes de continuar debes poder responder
                    afirmativamente:
                </p>

                <ul>

                    <li>
                        ✅ Python está instalado.
                    </li>

                    <li>
                        ✅ Puedo consultar su versión.
                    </li>

                    <li>
                        ✅ Puedo abrir Python desde PowerShell.
                    </li>

                    <li>
                        ✅ Puedo ejecutar un
                        <strong>print()</strong>.
                    </li>

                    <li>
                        ✅ Puedo salir de Python.
                    </li>

                </ul>

            </article>

        </section>


        <!-- ==========================================
             SIGUIENTE PASO
        =========================================== -->

        <section class="semanas">

            <article class="tarjeta">

                <h2>➡️ Siguiente paso</h2>

                <p>
                    ¡Excelente!
                </p>

                <p>
                    Ya tenemos instalado nuestro lenguaje
                    de programación.
                </p>

                <p>
                    Ahora vamos a preparar nuestra herramienta
                    de trabajo:
                </p>

                <h2>
                    💻 Visual Studio Code
                </h2>

                <p>
                    <a href="descargavscode.php">
                        💻 Ir a la guía de Visual Studio Code →
                    </a>
                </p>

                <p>
                    <a href="index.php">
                        ← Volver a Semana 01
                    </a>
                </p>

            </article>

        </section>


        <!-- ==========================================
             FRASE FINAL
        =========================================== -->

        <section class="informacion">

            <div class="tarjeta">

                <h2>
                    🧠 Primero preparamos.
                </h2>

                <h2>
                    🐍 Después programamos.
                </h2>

                <h2>
                    🚀 Y aprendemos haciendo.
                </h2>

            </div>

        </section>

    </div>

</main>


<?php

require_once __DIR__ . "/../../../../includes/footer.php";

?>
