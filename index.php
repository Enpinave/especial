
<?php

require_once __DIR__ . "/includes/header.php";

require_once __DIR__ . "/includes/nav.php";

?>

<main class="inicio">

    <div class="contenedor">

        <section class="bienvenida">

            <h2>
                Bienvenidos
            </h2>

            <p>
                Este espacio contiene los contenidos,
                actividades, recursos y entregas de las
                asignaturas de Diseño Web y Laboratorios
                de Informática.
            </p>

        </section>


        <section>

            <h2>
                Grados
            </h2>

            <div class="tarjetas">


                <article class="tarjeta">

                    <h3>
                        Décimo
                    </h3>

                    <p>
                        Diseño Web y Laboratorios
                        de Informática.
                    </p>

                    <a href="/especial/decimo/">
                        Ingresar
                    </a>

                </article>


                <article class="tarjeta">

                    <h3>
                        Undécimo
                    </h3>

                    <p>
                        Diseño Web y Laboratorios
                        de Informática.
                    </p>

                    <a href="/especial/undecimo/">
                        Ingresar
                    </a>

                </article>


            </div>

        </section>


        <section>

            <h2>
                Recursos
            </h2>

            <p>
                Material de apoyo para HTML, CSS, PHP,
                MySQL, JavaScript, XAMPP, Git y GitHub.
            </p>

            <br>

            <a
                class="boton"
                href="/especial/recursos/"
            >
                Ver recursos
            </a>

        </section>


        <section>

            <h2>
                Entrega de actividades
            </h2>

            <p>
                Utiliza este espacio para entregar
                tus actividades y trabajos.
            </p>

            <br>

            <a
                class="boton boton-verde"
                href="/especial/entregas/"
            >
                📤 Entregar actividad
            </a>

        </section>

    </div>

</main>


<?php

require_once __DIR__ . "/includes/footer.php";

?>

