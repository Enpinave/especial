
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

            <h2>Semana 03</h2>

            <p>
                Laboratorios de Informática - Décimo
            </p>

            <p>
                📈 Variables, estados y cambios en los sistemas
            </p>

        </section>


        <!-- ==========================================
             INTRODUCCIÓN
        =========================================== -->

        <section class="informacion">

            <h2>📈 Un sistema puede cambiar</h2>

            <p>
                En la semana anterior aprendimos que un
                sistema está formado por elementos que se
                relacionan entre sí.
            </p>

            <p>
                Pero los sistemas no permanecen siempre
                iguales.
            </p>

            <p>
                Algunos cambian lentamente, otros rápidamente.
                Algunos cambios son predecibles y otros
                dependen de diferentes factores.
            </p>

            <p>
                Para estudiar estos cambios necesitamos
                identificar <strong>variables</strong>.
            </p>

        </section>


        <!-- ==========================================
             ¿QUÉ ES UNA VARIABLE?
        =========================================== -->

        <section class="informacion">

            <h2>🔢 ¿Qué es una variable?</h2>

            <p>
                Una variable es una característica o cantidad
                que puede cambiar y que podemos observar,
                medir o representar.
            </p>

            <div class="contenedor-tarjetas">

                <article class="tarjeta">

                    <h3>🌡️ Temperatura</h3>

                    <p>
                        Puede aumentar o disminuir
                        durante el día.
                    </p>

                </article>


                <article class="tarjeta">

                    <h3>👥 Número de estudiantes</h3>

                    <p>
                        Puede cambiar cuando llegan
                        nuevos estudiantes o cuando otros
                        terminan sus estudios.
                    </p>

                </article>


                <article class="tarjeta">

                    <h3>💧 Cantidad de agua</h3>

                    <p>
                        Puede aumentar con la lluvia
                        o disminuir por el consumo.
                    </p>

                </article>


                <article class="tarjeta">

                    <h3>💰 Dinero</h3>

                    <p>
                        Puede aumentar con ingresos
                        y disminuir con gastos.
                    </p>

                </article>

            </div>

        </section>


        <!-- ==========================================
             ESTADO
        =========================================== -->

        <section class="informacion">

            <h2>📊 El estado de un sistema</h2>

            <p>
                El <strong>estado</strong> describe cómo se
                encuentra un sistema en un momento determinado.
            </p>

            <p>
                Por ejemplo, si analizamos una tienda podemos
                conocer su estado observando:
            </p>

            <ul>

                <li>
                    Cantidad de productos.
                </li>

                <li>
                    Dinero disponible.
                </li>

                <li>
                    Número de clientes.
                </li>

                <li>
                    Productos vendidos.
                </li>

            </ul>

            <p>
                Si alguna de estas variables cambia,
                el estado del sistema también puede cambiar.
            </p>

        </section>


        <!-- ==========================================
             TIEMPO
        =========================================== -->

        <section class="informacion">

            <h2>⏱️ El tiempo importa</h2>

            <p>
                Para estudiar la dinámica de un sistema
                debemos observar cómo cambian sus variables
                a través del tiempo.
            </p>

            <div class="contenedor-tarjetas">

                <article class="tarjeta">

                    <h3>🕐 Momento inicial</h3>

                    <p>
                        El sistema comienza con determinado
                        estado.
                    </p>

                </article>


                <article class="tarjeta">

                    <h3>🔄 Cambio</h3>

                    <p>
                        Algo modifica una o varias variables.
                    </p>

                </article>


                <article class="tarjeta">

                    <h3>📈 Nuevo estado</h3>

                    <p>
                        El sistema adquiere un nuevo estado.
                    </p>

                </article>

            </div>

            <h3>
                Estado inicial → Cambio → Nuevo estado
            </h3>

        </section>


        <!-- ==========================================
             EJEMPLO
        =========================================== -->

        <section class="semanas">

            <h2>💡 Ejemplo: una cuenta de ahorro</h2>

            <article class="tarjeta">

                <p>
                    Supongamos que una persona tiene
                    $100.000 en una cuenta.
                </p>

                <p>
                    La variable que observamos es:
                </p>

                <h3>
                    💰 Saldo
                </h3>

                <p>
                    Si recibe $50.000:
                </p>

                <p>
                    $100.000 → $150.000
                </p>

                <p>
                    Posteriormente gasta $30.000:
                </p>

                <p>
                    $150.000 → $120.000
                </p>

                <p>
                    El saldo cambia con el tiempo debido
                    a las entradas y salidas de dinero.
                </p>

            </article>

        </section>


        <!-- ==========================================
             ENTRADAS Y SALIDAS
        =========================================== -->

        <section class="informacion">

            <h2>🔄 Variables que entran y salen</h2>

            <p>
                Muchos sistemas cambian porque reciben
                entradas y producen salidas.
            </p>

            <h3>
                📥 Entrada → ⚙️ Sistema → 📤 Salida
            </h3>

            <p>
                Pero algunas entradas pueden modificar
                directamente el estado del sistema.
            </p>

            <p>
                Por ejemplo, en una cuenta bancaria:
            </p>

            <ul>

                <li>
                    Depósitos → aumentan el saldo.
                </li>

                <li>
                    Retiros → disminuyen el saldo.
                </li>

            </ul>

        </section>


        <!-- ==========================================
             ACTIVIDAD 1
        =========================================== -->

        <section class="semanas">

            <h2>🧪 Actividad 1: encuentra las variables</h2>

            <article class="tarjeta">

                <p>
                    Identifica al menos cinco variables
                    que puedan cambiar en los siguientes
                    sistemas:
                </p>

                <ol>

                    <li>
                        🏫 Colegio
                    </li>

                    <li>
                        🚌 Transporte escolar
                    </li>

                    <li>
                        🏪 Tienda
                    </li>

                    <li>
                        🌱 Cultivo
                    </li>

                </ol>

                <p>
                    Para cada variable indica:
                </p>

                <ul>

                    <li>
                        ¿Puede aumentar?
                    </li>

                    <li>
                        ¿Puede disminuir?
                    </li>

                    <li>
                        ¿Qué podría provocar ese cambio?
                    </li>

                </ul>

            </article>

        </section>


        <!-- ==========================================
             ACTIVIDAD 2
        =========================================== -->

        <section class="semanas">

            <h2>📊 Actividad 2: sigue el cambio</h2>

            <article class="tarjeta">

                <h3>🏪 Una pequeña tienda</h3>

                <p>
                    Una tienda comienza el lunes con
                    <strong>100 productos</strong>.
                </p>

                <p>
                    Durante el día vende 20 productos.
                </p>

                <p>
                    Al día siguiente recibe 30 productos
                    nuevos y vende 15.
                </p>

                <p>
                    Calcula cuántos productos tiene al
                    finalizar cada día.
                </p>

                <table>

                    <thead>

                        <tr>

                            <th>
                                Día
                            </th>

                            <th>
                                Estado inicial
                            </th>

                            <th>
                                Entradas
                            </th>

                            <th>
                                Salidas
                            </th>

                            <th>
                                Estado final
                            </th>

                        </tr>

                    </thead>

                    <tbody>

                        <tr>

                            <td>
                                Lunes
                            </td>

                            <td>
                                100
                            </td>

                            <td>
                                0
                            </td>

                            <td>
                                20
                            </td>

                            <td>
                                ______
                            </td>

                        </tr>


                        <tr>

                            <td>
                                Martes
                            </td>

                            <td>
                                ______
                            </td>

                            <td>
                                30
                            </td>

                            <td>
                                15
                            </td>

                            <td>
                                ______
                            </td>

                        </tr>

                    </tbody>

                </table>

            </article>

        </section>


        <!-- ==========================================
             ACTIVIDAD 3
        =========================================== -->

        <section class="semanas">

            <h2>🔍 Actividad 3: causa y consecuencia</h2>

            <article class="tarjeta">

                <p>
                    Analiza las siguientes situaciones:
                </p>

                <ul>

                    <li>
                        Aumenta la cantidad de estudiantes
                        del colegio.
                    </li>

                    <li>
                        Disminuye la cantidad de agua
                        disponible.
                    </li>

                    <li>
                        Aumenta el precio de un producto.
                    </li>

                    <li>
                        Aumenta el número de clientes
                        de una tienda.
                    </li>

                </ul>

                <p>
                    Para cada situación responde:
                </p>

                <ol>

                    <li>
                        ¿Qué variable cambia?
                    </li>

                    <li>
                        ¿Qué puede provocar ese cambio?
                    </li>

                    <li>
                        ¿Qué otras variables podrían cambiar
                        como consecuencia?
                    </li>

                </ol>

            </article>

        </section>


        <!-- ==========================================
             MODELO
        =========================================== -->

        <section class="informacion">

            <h2>🧩 Primer modelo de un sistema</h2>

            <p>
                Podemos comenzar a representar un sistema
                de una manera sencilla:
            </p>

            <h3>
                Estado inicial
                → Entradas y salidas
                → Cambio
                → Nuevo estado
            </h3>

            <p>
                Este modelo será fundamental para estudiar
                posteriormente la dinámica de sistemas y
                construir programas que puedan simular
                comportamientos.
            </p>

        </section>


        <!-- ==========================================
             REFLEXIÓN
        =========================================== -->

        <section class="informacion">

            <h2>🤔 Para pensar</h2>

            <p>
                Si podemos identificar una variable y
                observar cómo cambia con el tiempo,
                podemos comenzar a construir un modelo.
            </p>

            <p>
                Más adelante aprenderemos a hacer que
                un computador calcule y represente esos
                cambios automáticamente.
            </p>

            <h3>
                💡 Idea clave
            </h3>

            <p>
                <strong>
                    Un modelo es una representación
                    simplificada de un sistema que nos
                    ayuda a comprender su comportamiento.
                </strong>
            </p>

        </section>


        <!-- ==========================================
             MATERIAL
        =========================================== -->

        <section class="informacion">

            <h2>📂 Material de la semana</h2>

            <ul>

                <li>
                    <strong>actividades/</strong>
                    — ejercicios de la semana.
                </li>

                <li>
                    <strong>archivos/</strong>
                    — recursos y material de apoyo.
                </li>

            </ul>

        </section>


        <!-- ==========================================
             CIERRE
        =========================================== -->

        <section class="informacion">

            <h2>🎯 Lo que aprendimos</h2>

            <p>
                Un sistema puede cambiar con el tiempo.
            </p>

            <p>
                Las variables permiten describir esos cambios.
            </p>

            <p>
                El estado representa cómo se encuentra
                el sistema en un momento determinado.
            </p>

            <p>
                Las entradas y salidas pueden modificar
                el estado del sistema.
            </p>

            <h3>
                🧠 Pensar → representar → comprender
            </h3>

        </section>

    </div>

</main>


<?php

require_once __DIR__ . "/../../../../includes/footer.php";

?>
