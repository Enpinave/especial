
<?php

require_once __DIR__ . "/../../../../../includes/header.php";
require_once __DIR__ . "/../../../../../includes/nav.php";

$preguntas = [

    1 => [
        "pregunta" => "¿Cuál de los siguientes elementos HTML representa el contenido principal de una página?",
        "opciones" => [
            "A" => "<main>",
            "B" => "<footer>",
            "C" => "<nav>",
            "D" => "<aside>"
        ],
        "respuesta" => "A"
    ],

    2 => [
        "pregunta" => "¿Cuál es la función principal del elemento <nav>?",
        "opciones" => [
            "A" => Mostrar imágenes",
            "B" => Contener enlaces de navegación",
            "C" => Crear formularios",
            "D" => Mostrar el pie de página"
        ],
        "respuesta" => "B"
    ],

    3 => [
        "pregunta" => "¿Qué selector CSS permite seleccionar un elemento mediante su atributo id?",
        "opciones" => [
            "A" => ".nombre",
            "B" => "*nombre",
            "C" => "#nombre",
            "D" => "@nombre"
        ],
        "respuesta" => "C"
    ],

    4 => [
        "pregunta" => "¿Qué selector CSS se utiliza normalmente para seleccionar una clase?",
        "opciones" => [
            "A" => "#",
            "B" => ".",
            "C" => "@",
            "D" => "$"
        ],
        "respuesta" => "B"
    ],

    5 => [
        "pregunta" => "¿Cuál es la forma correcta de declarar una variable que puede cambiar su valor en JavaScript?",
        "opciones" => [
            "A" => variable nombre;",
            "B" => let nombre;",
            "C" => int nombre;",
            "D" => string nombre;"
        ],
        "respuesta" => "B"
    ],

    6 => [
        "pregunta" => "Observa el siguiente código: let edad = 16; if (edad >= 18) { mensaje = 'Mayor'; } else { mensaje = 'Menor'; } ¿Qué valor tendrá mensaje?",
        "opciones" => [
            "A" => Mayor",
            "B" => Menor",
            "C" => 16",
            "D" => undefined"
        ],
        "respuesta" => "B"
    ],

    7 => [
        "pregunta" => "¿Qué operador representa una comparación de igualdad estricta en JavaScript?",
        "opciones" => [
            "A" => =",
            "B" => ==",
            "C" => ===",
            "D" => !="
        ],
        "respuesta" => "C"
    ],

    8 => [
        "pregunta" => "¿Qué palabra clave se utiliza para crear una función en JavaScript?",
        "opciones" => [
            "A" => function",
            "B" => method",
            "C" => def",
            "D" => procedure"
        ],
        "respuesta" => "A"
    ],

    9 => [
        "pregunta" => "¿Qué método permite seleccionar un elemento HTML mediante su atributo id?",
        "opciones" => [
            "A" => document.select()",
            "B" => document.getElementById()",
            "C" => document.getElement()",
            "D" => document.id()"
        ],
        "respuesta" => "B"
    ],

    10 => [
        "pregunta" => "¿Qué método permite crear un nuevo elemento HTML desde JavaScript?",
        "opciones" => [
            "A" => document.createElement()",
            "B" => document.newElement()",
            "C" => document.addElement()",
            "D" => document.makeElement()"
        ],
        "respuesta" => "A"
    ],

    11 => [
        "pregunta" => "¿Qué método permite agregar un elemento como hijo de otro elemento?",
        "opciones" => [
            "A" => addChild()",
            "B" => appendChild()",
            "C" => insertElement()",
            "D" => addElement()"
        ],
        "respuesta" => "B"
    ],

    12 => [
        "pregunta" => "¿Qué evento JavaScript ocurre cuando el usuario hace clic sobre un elemento?",
        "opciones" => [
            "A" => mouseover",
            "B" => change",
            "C" => click",
            "D" => submit"
        ],
        "respuesta" => "C"
    ],

    13 => [
        "pregunta" => "¿Qué método permite asociar una función a un evento?",
        "opciones" => [
            "A" => addEventListener()",
            "B" => addEvent()",
            "C" => listenEvent()",
            "D" => eventFunction()"
        ],
        "respuesta" => "A"
    ],

    14 => [
        "pregunta" => "¿Qué propiedad permite modificar el contenido textual de un elemento HTML?",
        "opciones" => [
            "A" => innerStyle",
            "B" => textContent",
            "C" => htmlText",
            "D" => contentTextOnly"
        ],
        "respuesta" => "B"
    ],

    15 => [
        "pregunta" => "¿Cuál es el propósito principal de validar un formulario?",
        "opciones" => [
            "A" => Cambiar los colores de la página",
            "B" => Comprobar que los datos ingresados sean correctos",
            "C" => Crear imágenes automáticamente",
            "D" => Eliminar todos los elementos HTML"
        ],
        "respuesta" => "B"
    ],

    16 => [
        "pregunta" => "Observa: let nota = 4.2; if (nota >= 3) { resultado = 'Aprobado'; } else { resultado = 'No aprobado'; } ¿Qué mostrará el programa?",
        "opciones" => [
            "A" => 4.2",
            "B" => No aprobado",
            "C" => Aprobado",
            "D" => Error"
        ],
        "respuesta" => "C"
    ],

    17 => [
        "pregunta" => "¿Qué ocurre cuando se ejecuta elemento.remove()?",
        "opciones" => [
            "A" => Se elimina el elemento del DOM",
            "B" => Se elimina todo el documento",
            "C" => Se cambia el color del elemento",
            "D" => Se crea un nuevo elemento"
        ],
        "respuesta" => "A"
    ],

    18 => [
        "pregunta" => "Un estudiante desea que cada vez que pulse un botón aparezca un nuevo <li> dentro de una lista. ¿Qué combinación resulta más apropiada?",
        "opciones" => [
            "A" => createElement() y appendChild()",
            "B" => remove() y textContent",
            "C" => querySelector() y remove()",
            "D" => alert() y console.log()"
        ],
        "respuesta" => "A"
    ],

    19 => [
        "pregunta" => "¿Cuál de las siguientes opciones representa una buena organización de un proyecto web?",
        "opciones" => [
            "A" => Colocar HTML, CSS e imágenes en un único archivo",
            "B" => Guardar todo el código dentro de index.html",
            "C" => Separar HTML, CSS y JavaScript en archivos organizados",
            "D" => Utilizar únicamente JavaScript"
        ],
        "respuesta" => "C"
    ],

    20 => [
        "pregunta" => "Un estudiante crea un formulario para registrar estudiantes. Después de pulsar 'Agregar', los datos aparecen en una lista sin recargar la página. ¿Qué tecnología permite principalmente esta interacción?",
        "opciones" => [
            "A" => JavaScript y manipulación del DOM",
            "B" => Solamente HTML",
            "C" => Solamente CSS",
            "D" => Una imagen HTML"
        ],
        "respuesta" => "A"
    ]

];

$enviado = $_SERVER["REQUEST_METHOD"] === "POST";

$puntaje = 0;
$respondidas = 0;

if ($enviado) {

    foreach ($preguntas as $numero => $pregunta) {

        $respuestaUsuario =
            $_POST["pregunta_" . $numero] ?? "";

        if ($respuestaUsuario !== "") {

            $respondidas++;

        }

        if ($respuestaUsuario === $pregunta["respuesta"]) {

            $puntaje++;

        }

    }

    $porcentaje =
        ($puntaje / count($preguntas)) * 100;

    $nota =
        ($puntaje / count($preguntas)) * 5;

    if ($nota >= 4.6) {

        $nivel = "Superior";

    } elseif ($nota >= 4.0) {

        $nivel = "Alto";

    } elseif ($nota >= 3.3) {

        $nivel = "Básico";

    } else {

        $nivel = "Bajo";

    }

}

?>

<main>

    <div class="contenedor">

        <!-- ==========================================
             ENCABEZADO
        =========================================== -->

        <section class="pagina-grado">

            <h2>Evaluación Acumulativa</h2>

            <p>
                Diseño Web - Décimo
            </p>

            <p>
                📖 Evaluación tipo ICFES
            </p>

        </section>


        <?php if (!$enviado): ?>

        <!-- ==========================================
             INSTRUCCIONES
        =========================================== -->

        <section class="informacion">

            <h2>📋 Instrucciones</h2>

            <p>
                Lee cuidadosamente cada pregunta.
            </p>

            <p>
                Selecciona una sola respuesta entre
                A, B, C o D.
            </p>

            <p>
                La evaluación contiene
                <strong>20 preguntas</strong>.
            </p>

            <p>
                Al finalizar, pulsa
                <strong>Finalizar evaluación</strong>.
            </p>

        </section>


        <!-- ==========================================
             FORMULARIO
        =========================================== -->

        <form method="POST">

            <?php foreach ($preguntas as $numero => $pregunta): ?>

                <section class="informacion">

                    <h3>
                        Pregunta <?= $numero ?>
                    </h3>

                    <p>
                        <strong>
                            <?= htmlspecialchars(
                                $pregunta["pregunta"]
                            ) ?>
                        </strong>
                    </p>


                    <?php foreach (
                        $pregunta["opciones"]
                        as $letra => $opcion
                    ): ?>

                        <p>

                            <label>

                                <input
                                    type="radio"
                                    name="pregunta_<?= $numero ?>"
                                    value="<?= $letra ?>"
                                    required
                                >

                                <strong>
                                    <?= $letra ?>.
                                </strong>

                                <?= htmlspecialchars($opcion) ?>

                            </label>

                        </p>

                    <?php endforeach; ?>

                </section>

            <?php endforeach; ?>


            <!-- ==========================================
                 BOTÓN FINALIZAR
            =========================================== -->

            <section class="informacion">

                <button
                    type="submit"
                    class="boton"
                >
                    🏆 Finalizar evaluación
                </button>

            </section>

        </form>


        <?php else: ?>

        <!-- ==========================================
             RESULTADO
        =========================================== -->

        <section class="informacion">

            <h2>🎉 Evaluación finalizada</h2>

            <p>
                Has respondido
                <strong><?= $respondidas ?></strong>
                de
                <strong><?= count($preguntas) ?></strong>
                preguntas.
            </p>

            <h3>
                Resultado
            </h3>

            <p>
                Respuestas correctas:
                <strong><?= $puntaje ?></strong>
                de
                <?= count($preguntas) ?>
            </p>

            <p>
                Porcentaje:
                <strong>
                    <?= number_format($porcentaje, 1) ?>%
                </strong>
            </p>

            <p>
                Nota:
                <strong>
                    <?= number_format($nota, 2) ?>
                </strong>
            </p>

            <p>
                Nivel:
                <strong>
                    <?= $nivel ?>
                </strong>
            </p>

        </section>


        <!-- ==========================================
             TABLA DE RESULTADOS
        =========================================== -->

        <section class="informacion">

            <h2>📊 Revisión de respuestas</h2>

            <?php foreach (
                $preguntas as $numero => $pregunta
            ): ?>

                <?php

                $respuestaUsuario =
                    $_POST["pregunta_" . $numero] ?? "";

                $correcta =
                    $respuestaUsuario ===
                    $pregunta["respuesta"];

                ?>

                <div>

                    <h3>
                        Pregunta <?= $numero ?>
                    </h3>

                    <p>

                        Tu respuesta:
                        <strong>
                            <?= $respuestaUsuario ?: "Sin respuesta" ?>
                        </strong>

                        <?php if ($correcta): ?>

                            ✅ Correcta

                        <?php else: ?>

                            ❌ Incorrecta

                            <br>

                            Respuesta correcta:
                            <strong>
                                <?= $pregunta["respuesta"] ?>
                            </strong>

                        <?php endif; ?>

                    </p>

                </div>

            <?php endforeach; ?>

        </section>


        <!-- ==========================================
             ESCALA
        =========================================== -->

        <section class="informacion">

            <h2>📈 Escala de valoración</h2>

            <ul>

                <li>
                    <strong>Superior:</strong>
                    4.6 – 5.0
                </li>

                <li>
                    <strong>Alto:</strong>
                    4.0 – 4.59
                </li>

                <li>
                    <strong>Básico:</strong>
                    3.3 – 3.9
                </li>

                <li>
                    <strong>Bajo:</strong>
                    0 – 3.29
                </li>

            </ul>

        </section>


        <!-- ==========================================
             VOLVER
        =========================================== -->

        <section class="informacion">

            <a
                href="index.php"
                class="boton"
            >
                ↩️ Volver a la evaluación
            </a>

        </section>

        <?php endif; ?>

    </div>

</main>


<?php

require_once __DIR__ . "/../../../../../includes/footer.php";

?>