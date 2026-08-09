
<?php

$preguntas = [

    [
        "pregunta" => "¿Cuál es la función principal de una variable en Python?",
        "opciones" => [
            "Guardar un dato que puede utilizar el programa",
            "Repetir automáticamente un programa",
            "Crear solamente números",
            "Cerrar el programa"
        ],
        "respuesta" => 0
    ],

    [
        "pregunta" => "¿Qué función permite recibir información escrita por el usuario?",
        "opciones" => [
            "print()",
            "input()",
            "len()",
            "range()"
        ],
        "respuesta" => 1
    ],

    [
        "pregunta" => "¿Qué resultado produce range(5)?",
        "opciones" => [
            "1, 2, 3, 4, 5",
            "0, 1, 2, 3, 4",
            "0, 1, 2, 3, 4, 5",
            "5"
        ],
        "respuesta" => 1
    ],

    [
        "pregunta" => "¿Cuál estructura permite tomar una decisión?",
        "opciones" => [
            "for",
            "while",
            "if",
            "range"
        ],
        "respuesta" => 2
    ],

    [
        "pregunta" => "¿Qué estructura se utiliza normalmente para recorrer una lista?",
        "opciones" => [
            "for",
            "input",
            "print",
            "int"
        ],
        "respuesta" => 0
    ],

    [
        "pregunta" => "¿Qué hace append()?",
        "opciones" => [
            "Elimina una lista",
            "Agrega un elemento a una lista",
            "Ordena automáticamente una lista",
            "Cuenta los elementos"
        ],
        "respuesta" => 1
    ],

    [
        "pregunta" => "¿Qué devuelve len(lista)?",
        "opciones" => [
            "El último elemento",
            "El primer índice",
            "La cantidad de elementos",
            "La suma de los elementos"
        ],
        "respuesta" => 2
    ],

    [
        "pregunta" => "Observa el código: frutas = ['manzana', 'pera', 'mango']. ¿Qué muestra frutas[1]?",
        "opciones" => [
            "manzana",
            "pera",
            "mango",
            "1"
        ],
        "respuesta" => 1
    ],

    [
        "pregunta" => "¿Qué concepto permite guardar un total que se va incrementando?",
        "opciones" => [
            "Condición",
            "Acumulador",
            "Índice",
            "Entrada"
        ],
        "respuesta" => 1
    ],

    [
        "pregunta" => "¿Qué estructura es adecuada cuando queremos repetir mientras una condición sea verdadera?",
        "opciones" => [
            "if",
            "for",
            "while",
            "list"
        ],
        "respuesta" => 2
    ],

    [
        "pregunta" => "¿Cuál es el resultado del siguiente código? for i in range(3): print(i)",
        "opciones" => [
            "1 2 3",
            "0 1 2",
            "0 1 2 3",
            "3"
        ],
        "respuesta" => 1
    ],

    [
        "pregunta" => "¿Por qué es importante la indentación en Python?",
        "opciones" => [
            "Porque determina la organización de los bloques de código",
            "Porque convierte texto en números",
            "Porque crea variables automáticamente",
            "Porque reemplaza los paréntesis"
        ],
        "respuesta" => 0
    ],

    [
        "pregunta" => "¿Qué tipo de dato representa 3.14?",
        "opciones" => [
            "str",
            "int",
            "float",
            "bool"
        ],
        "respuesta" => 2
    ],

    [
        "pregunta" => "¿Qué tipo de dato representa 'Python'?",
        "opciones" => [
            "int",
            "str",
            "float",
            "bool"
        ],
        "respuesta" => 1
    ],

    [
        "pregunta" => "Si notas = [4, 3, 5], ¿qué resultado produce len(notas)?",
        "opciones" => [
            "2",
            "3",
            "4",
            "5"
        ],
        "respuesta" => 1
    ]

];


if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $puntaje = 0;

    foreach ($preguntas as $indice => $pregunta) {

        if (
            isset($_POST["respuesta_$indice"]) &&
            $_POST["respuesta_$indice"] == $pregunta["respuesta"]
        ) {

            $puntaje++;

        }

    }

    $total = count($preguntas);

    $porcentaje = ($puntaje / $total) * 100;

    ?>

    <!DOCTYPE html>

    <html lang="es">

    <head>

        <meta charset="UTF-8">

        <meta name="viewport"
              content="width=device-width, initial-scale=1.0">

        <title>Resultado ICFES</title>

        <link rel="stylesheet"
              href="../../../../../css/estilos.css">

    </head>

    <body>

        <main>

            <div class="contenedor">

                <section class="pagina-grado">

                    <h1>🏆 Resultado</h1>

                    <h2>
                        Evaluación ICFES — Python
                    </h2>

                </section>


                <section class="informacion">

                    <div class="tarjeta">

                        <h2>
                            Puntaje:
                            <?= $puntaje ?> /
                            <?= $total ?>
                        </h2>

                        <h2>
                            <?= number_format($porcentaje, 1) ?>%
                        </h2>

                        <?php if ($porcentaje >= 60): ?>

                            <h2>
                                🎉 ¡Excelente trabajo!
                            </h2>

                            <p>
                                Has demostrado una buena
                                comprensión de los conceptos
                                trabajados durante el período.
                            </p>

                        <?php else: ?>

                            <h2>
                                💪 ¡A seguir practicando!
                            </h2>

                            <p>
                                Revisa los temas del período
                                y vuelve a intentarlo.
                            </p>

                        <?php endif; ?>


                        <a href="preguntas.php" class="boton">
                            🔄 Intentar nuevamente
                        </a>

                        <a href="index.php" class="boton">
                            ↩️ Volver
                        </a>

                    </div>

                </section>

            </div>

        </main>

    </body>

    </html>

    <?php

    exit;

}

?>


<?php

require_once __DIR__ . "/../../../../../includes/header.php";
require_once __DIR__ . "/../../../../../includes/nav.php";

?>


<main>

    <div class="contenedor">

        <section class="pagina-grado">

            <h1>🧠 Prueba ICFES</h1>

            <h2>
                Segundo Período — Python
            </h2>

            <p>
                Grado Décimo
            </p>

        </section>


        <section class="informacion">

            <div class="tarjeta">

                <h2>
                    📋 Instrucciones
                </h2>

                <ul>

                    <li>
                        Lee cuidadosamente cada pregunta.
                    </li>

                    <li>
                        Selecciona una sola respuesta.
                    </li>

                    <li>
                        Analiza el código antes de responder.
                    </li>

                    <li>
                        Al finalizar podrás conocer tu resultado.
                    </li>

                </ul>

            </div>

        </section>


        <form method="POST">


            <?php foreach ($preguntas as $indice => $pregunta): ?>


                <section class="semanas">

                    <article class="tarjeta">

                        <h2>
                            Pregunta <?= $indice + 1 ?>
                        </h2>

                        <p>
                            <strong>
                                <?= htmlspecialchars(
                                    $pregunta["pregunta"]
                                ) ?>
                            </strong>
                        </p>


                        <?php foreach (
                            $pregunta["opciones"]
                            as $opcionIndice => $opcion
                        ): ?>

                            <div>

                                <label>

                                    <input
                                        type="radio"
                                        name="respuesta_<?= $indice ?>"
                                        value="<?= $opcionIndice ?>"
                                        required
                                    >

                                    <?= htmlspecialchars($opcion) ?>

                                </label>

                            </div>

                        <?php endforeach; ?>

                    </article>

                </section>


            <?php endforeach; ?>


            <section class="informacion">

                <div class="tarjeta">

                    <button
                        type="submit"
                        class="boton"
                    >
                        🏆 Finalizar evaluación
                    </button>

                </div>

            </section>


        </form>

    </div>

</main>


<?php

require_once __DIR__ . "/../../../../../includes/footer.php";

?>
