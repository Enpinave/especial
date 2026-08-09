
<?php

require_once __DIR__ . "/../../../../../includes/header.php";
require_once __DIR__ . "/../../../../../includes/nav.php";

$preguntas = [

    [
        "pregunta" => "¿Cuál es la función principal de HTML en una página web?",
        "opciones" => [
            "A" => "Controlar la lógica del programa",
            "B" => "Definir la estructura y contenido de la página",
            "C" => "Crear bases de datos",
            "D" => "Ejecutar ciclos"
        ],
        "respuesta" => "B"
    ],

    [
        "pregunta" => "¿Cuál de los siguientes elementos HTML representa el título principal de una página?",
        "opciones" => [
            "A" => "<p>",
            "B" => "<title>",
            "C" => "<h1>",
            "D" => "<header>"
        ],
        "respuesta" => "C"
    ],

    [
        "pregunta" => "¿Cuál es la función principal de CSS?",
        "opciones" => [
            "A" => "Almacenar datos",
            "B" => "Controlar la presentación y apariencia de una página",
            "C" => "Crear variables JavaScript",
            "D" => "Ejecutar funciones"
        ],
        "respuesta" => "B"
    ],

    [
        "pregunta" => "¿Cuál de las siguientes instrucciones declara correctamente una variable en JavaScript?",
        "opciones" => [
            "A" => "variable nombre = 'Ana';",
            "B" => "let nombre = 'Ana';",
            "C" => "crear nombre = 'Ana';",
            "D" => "varible nombre = 'Ana';"
        ],
        "respuesta" => "B"
    ],

    [
        "pregunta" => "¿Qué resultado produce el siguiente código?",

        "codigo" => "let a = 10;
let b = 5;
console.log(a + b);",

        "opciones" => [
            "A" => "5",
            "B" => "10",
            "C" => "15",
            "D" => "50"
        ],
        "respuesta" => "C"
    ],

    [
        "pregunta" => "¿Qué operador se utiliza en JavaScript para obtener el residuo de una división?",

        "opciones" => [
            "A" => "/",
            "B" => "%",
            "C" => "*",
            "D" => "//"
        ],
        "respuesta" => "B"
    ],

    [
        "pregunta" => "¿Qué estructura permite ejecutar diferentes instrucciones dependiendo de una condición?",

        "opciones" => [
            "A" => "if / else",
            "B" => "for",
            "C" => "function",
            "D" => "console.log"
        ],
        "respuesta" => "A"
    ],

    [
        "pregunta" => "Observa el siguiente código. ¿Qué mensaje aparecerá?",

        "codigo" => "let edad = 16;

if (edad >= 18) {
    console.log('Mayor de edad');
} else {
    console.log('Menor de edad');
}",

        "opciones" => [
            "A" => "Mayor de edad",
            "B" => "Menor de edad",
            "C" => "16",
            "D" => "No aparece ningún mensaje"
        ],
        "respuesta" => "B"
    ],

    [
        "pregunta" => "¿Qué estructura se utiliza normalmente para repetir un bloque de código un número determinado de veces?",

        "opciones" => [
            "A" => "if",
            "B" => "else",
            "C" => "for",
            "D" => "return"
        ],
        "respuesta" => "C"
    ],

    [
        "pregunta" => "¿Cuántas veces se ejecutará el siguiente ciclo?",

        "codigo" => "for (let i = 1; i <= 5; i++) {
    console.log(i);
}",

        "opciones" => [
            "A" => "4",
            "B" => "5",
            "C" => "6",
            "D" => "10"
        ],
        "respuesta" => "B"
    ],

    [
        "pregunta" => "¿Cuál es la finalidad principal de una función en JavaScript?",

        "opciones" => [
            "A" => "Organizar y reutilizar un conjunto de instrucciones",
            "B" => "Crear exclusivamente estilos CSS",
            "C" => "Eliminar variables",
            "D" => "Crear archivos HTML automáticamente"
        ],
        "respuesta" => "A"
    ],

    [
        "pregunta" => "Observa la función. ¿Qué valor devuelve?",

        "codigo" => "function sumar(a, b) {
    return a + b;
}

let resultado = sumar(7, 3);",

        "opciones" => [
            "A" => "4",
            "B" => "7",
            "C" => "10",
            "D" => "21"
        ],
        "respuesta" => "C"
    ],

    [
        "pregunta" => "En la siguiente función, ¿qué representan 'nombre' y 'edad'?",

        "codigo" => "function presentar(nombre, edad) {
    console.log(nombre + edad);
}",

        "opciones" => [
            "A" => "Eventos",
            "B" => "Parámetros",
            "C" => "Condicionales",
            "D" => "Selectores CSS"
        ],
        "respuesta" => "B"
    ],

    [
        "pregunta" => "¿Qué palabra clave permite devolver un resultado desde una función?",

        "opciones" => [
            "A" => "send",
            "B" => "result",
            "C" => "return",
            "D" => "output"
        ],
        "respuesta" => "C"
    ],

    [
        "pregunta" => "¿Qué significa DOM en JavaScript?",

        "opciones" => [
            "A" => "Data Object Method",
            "B" => "Document Object Model",
            "C" => "Digital Online Manager",
            "D" => "Document Operation Method"
        ],
        "respuesta" => "B"
    ],

    [
        "pregunta" => "¿Qué método permite seleccionar un elemento HTML utilizando su atributo id?",

        "opciones" => [
            "A" => "document.getElementById()",
            "B" => "document.getClass()",
            "C" => "document.selectId()",
            "D" => "document.findElement()"
        ],
        "respuesta" => "A"
    ],

    [
        "pregunta" => "¿Qué propiedad permite cambiar el texto de un elemento HTML?",

        "opciones" => [
            "A" => "textContent",
            "B" => "textChange",
            "C" => "innerTextOnly",
            "D" => "changeText"
        ],
        "respuesta" => "A"
    ],

    [
        "pregunta" => "¿Qué método permite detectar eventos como un clic sobre un botón?",

        "opciones" => [
            "A" => "addEventListener()",
            "B" => "detectClick()",
            "C" => "eventClick()",
            "D" => "listenClickOnly()"
        ],
        "respuesta" => "A"
    ],

    [
        "pregunta" => "Observa el código. ¿Qué sucederá cuando el usuario haga clic?",

        "codigo" => "const boton = document.getElementById('boton');

boton.addEventListener('click', function() {
    document.getElementById('mensaje')
        .textContent = 'Hola estudiante';
});",

        "opciones" => [
            "A" => "Se eliminará el botón",
            "B" => "Se cambiará el texto del elemento mensaje",
            "C" => "Se cerrará la página",
            "D" => "No sucederá nada"
        ],
        "respuesta" => "B"
    ],

    [
        "pregunta" => "Un estudiante quiere crear una aplicación que reciba una nota, calcule el promedio y muestre 'Aprobado' si el resultado es mayor o igual a 3.0. ¿Qué combinación de herramientas necesita principalmente?",

        "opciones" => [
            "A" => "HTML solamente",
            "B" => "CSS solamente",
            "C" => "JavaScript con variables, funciones, condicionales y DOM",
            "D" => "Solamente etiquetas HTML"
        ],
        "respuesta" => "C"
    ]

];

?>

<main>

    <div class="contenedor">

        <!-- ==========================================
             ENCABEZADO
        =========================================== -->

        <section class="pagina-grado">

            <h2>🏆 Evaluación Acumulativa</h2>

            <p>
                Diseño Web - Décimo
            </p>

            <p>
                🧠 Evaluación tipo ICFES
            </p>

        </section>


        <!-- ==========================================
             INFORMACIÓN
        =========================================== -->

        <section class="informacion">

            <h2>📋 Instrucciones</h2>

            <p>
                Lee cuidadosamente cada pregunta y
                selecciona una sola respuesta.
            </p>

            <p>
                La evaluación contiene
                <strong>20 preguntas</strong>.
            </p>

            <p>
                Al finalizar presiona
                <strong>Finalizar evaluación</strong>
                para conocer tu resultado.
            </p>

        </section>


        <!-- ==========================================
             FORMULARIO
        =========================================== -->

        <form method="post" id="evaluacion">


            <?php foreach ($preguntas as $numero => $pregunta): ?>

                <section class="informacion">

                    <h3>
                        Pregunta <?= $numero + 1 ?>
                    </h3>

                    <p>
                        <strong>
                            <?= htmlspecialchars($pregunta["pregunta"]) ?>
                        </strong>
                    </p>


                    <?php if (isset($pregunta["codigo"])): ?>

                        <pre><?= htmlspecialchars($pregunta["codigo"]) ?></pre>

                    <?php endif; ?>


                    <?php foreach ($pregunta["opciones"] as $letra => $opcion): ?>

                        <p>

                            <label>

                                <input
                                    type="radio"
                                    name="pregunta<?= $numero ?>"
                                    value="<?= $letra ?>"
                                    required
                                >

                                <strong><?= $letra ?>.</strong>

                                <?= htmlspecialchars($opcion) ?>

                            </label>

                        </p>

                    <?php endforeach; ?>

                </section>

            <?php endforeach; ?>


            <!-- ======================================
                 BOTÓN
            ======================================= -->

            <section class="informacion">

                <button type="submit">
                    🏁 Finalizar evaluación
                </button>

            </section>


        </form>


        <?php

        if ($_SERVER["REQUEST_METHOD"] === "POST") {

            $correctas = 0;

            foreach ($preguntas as $numero => $pregunta) {

                $respuestaUsuario =
                    $_POST["pregunta" . $numero] ?? "";

                if ($respuestaUsuario === $pregunta["respuesta"]) {

                    $correctas++;

                }

            }

            $total = count($preguntas);

            $porcentaje =
                ($correctas / $total) * 100;

            $nota =
                ($correctas / $total) * 5;

            ?>

            <!-- ======================================
                 RESULTADO
            ======================================= -->

            <section class="informacion">

                <h2>📊 Resultado</h2>

                <p>

                    Respuestas correctas:
                    <strong>
                        <?= $correctas ?>
                    </strong>
                    de
                    <strong>
                        <?= $total ?>
                    </strong>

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
                    / 5.0

                </p>


                <?php if ($nota >= 4.6): ?>

                    <h3>
                        🏆 Desempeño Superior
                    </h3>

                <?php elseif ($nota >= 4.0): ?>

                    <h3>
                        ⭐ Desempeño Alto
                    </h3>

                <?php elseif ($nota >= 3.3): ?>

                    <h3>
                        👍 Desempeño Básico
                    </h3>

                <?php else: ?>

                    <h3>
                        📚 Debes seguir practicando
                    </h3>

                <?php endif; ?>


            </section>

            <?php

        }

        ?>


        <!-- ==========================================
             PIE
        =========================================== -->

        <section class="informacion">

            <h2>🏁 Final</h2>

            <p>
                Has llegado al final de la evaluación
                acumulativa del tercer periodo.
            </p>

            <p>
                Revisa tu resultado y continúa
                fortaleciendo tus conocimientos de
                desarrollo web.
            </p>

        </section>

    </div>

</main>


<?php

require_once __DIR__ . "/../../../../../includes/footer.php";

?>
