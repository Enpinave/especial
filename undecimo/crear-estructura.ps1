```powershell
$base = "C:\xampp\htdocs\especial\decimo\laboratorios"

$periodos = @(
    "primer-periodo",
    "segundo-periodo",
    "tercer-periodo",
    "cuarto-periodo"
)

foreach ($periodo in $periodos) {

    $rutaPeriodo = Join-Path $base $periodo

    New-Item -ItemType Directory -Path $rutaPeriodo -Force | Out-Null

    # Index del periodo
    $indexPeriodo = @"
<?php

require_once __DIR__ . "/../../../includes/header.php";
require_once __DIR__ . "/../../../includes/nav.php";

?>

<main>

    <div class="contenedor">

        <section class="pagina-grado">

            <h2>$periodo</h2>

            <p>
                Laboratorios de Informática - Décimo
            </p>

        </section>

        <section class="semanas">

            <h2>📅 Semanas del periodo</h2>

            <div class="contenedor-tarjetas">

"@

    # Crear semanas 01 a 10
    for ($i = 1; $i -le 10; $i++) {

        $semana = "semana-{0:D2}" -f $i

        $rutaSemana = Join-Path $rutaPeriodo $semana

        New-Item `
            -ItemType Directory `
            -Path $rutaSemana `
            -Force | Out-Null

        New-Item `
            -ItemType Directory `
            -Path (Join-Path $rutaSemana "actividades") `
            -Force | Out-Null

        New-Item `
            -ItemType Directory `
            -Path (Join-Path $rutaSemana "archivos") `
            -Force | Out-Null


        # Index de la semana
        $indexSemana = @"
<?php

require_once __DIR__ . "/../../../../includes/header.php";
require_once __DIR__ . "/../../../../includes/nav.php";

?>

<main>

    <div class="contenedor">

        <section class="pagina-grado">

            <h2>Semana $i</h2>

            <p>
                Laboratorios de Informática - Décimo
            </p>

        </section>

        <section class="informacion">

            <h2>📚 Semana $i</h2>

            <p>
                Actividades de Laboratorios de Informática.
            </p>

        </section>

    </div>

</main>

<?php

require_once __DIR__ . "/../../../../includes/footer.php";

?>

"@

        Set-Content `
            -Path (Join-Path $rutaSemana "index.php") `
            -Value $indexSemana `
            -Encoding UTF8


        # Tarjeta de la semana
        $indexPeriodo += @"

                <article class="tarjeta">

                    <h3>Semana $i</h3>

                    <p>
                        Actividades de Laboratorios
                        de Informática.
                    </p>

                    <a href="$semana/">
                        Ver semana
                    </a>

                </article>

"@

        Write-Host "Creada: $periodo\$semana" -ForegroundColor Green
    }


    # Cerrar index del periodo
    $indexPeriodo += @"

            </div>

        </section>

    </div>

</main>

<?php

require_once __DIR__ . "/../../../includes/footer.php";

?>

"@

    Set-Content `
        -Path (Join-Path $rutaPeriodo "index.php") `
        -Value $indexPeriodo `
        -Encoding UTF8

    Write-Host ""
    Write-Host "PERIODO COMPLETADO: $periodo" -ForegroundColor Cyan
    Write-Host ""
}

Write-Host ""
Write-Host "============================================" -ForegroundColor Yellow
Write-Host " ESTRUCTURA COMPLETA CREADA" -ForegroundColor Yellow
Write-Host "============================================" -ForegroundColor Yellow
```

