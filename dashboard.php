<?php
// =====================================================================
// dashboard.php — Panel principal
// PHP recorre los movimientos del conductor, suma los del mes actual y
// pinta 4 KPI más la tabla con los últimos 5 ingresos.
// Todavía sin base de datos: los movimientos vienen de la sesión.
// En la etapa 5 estas sumas las hace MySQL.
// =====================================================================
require_once 'config/sesion.php';
requerir_login();                       // sin sesión → login.php

$ingresos = $_SESSION['ingresos'] ?? [];
$gastos   = $_SESSION['gastos'] ?? [];

// Mes actual como rango: del día 1 al día 1 del mes siguiente (sin incluirlo).
// Las fechas en formato AAAA-MM-DD se pueden comparar como texto.
$inicio = date('Y-m-01');
$fin    = date('Y-m-01', strtotime('first day of next month'));

// KPI 1 y 4: ingresos y horas del mes
$ingresos_mes = 0;
$horas_mes    = 0;
foreach ($ingresos as $ingreso) {
    if ($ingreso['fecha'] >= $inicio && $ingreso['fecha'] < $fin) {
        $ingresos_mes += $ingreso['monto'];
        $horas_mes    += $ingreso['horas_trab'];
    }
}

// KPI 2: gastos del mes (fijos y variables cuentan igual)
$gastos_mes = 0;
foreach ($gastos as $gasto) {
    if ($gasto['fecha'] >= $inicio && $gasto['fecha'] < $fin) {
        $gastos_mes += $gasto['monto'];
    }
}

// KPI 3: la regla central de RutaNeta.
// round() quita restos como 0.0000001 que deja la resta de decimales en PHP.
$neto_mes = round($ingresos_mes - $gastos_mes, 2);

// Clase CSS del KPI neto: verde si ganó, rojo si perdió, sin color si está en cero
$clase_neto = '';
if ($neto_mes > 0) {
    $clase_neto = 'positivo';
} elseif ($neto_mes < 0) {
    $clase_neto = 'negativo';
}

// Últimos 5 ingresos: se ordenan del más reciente al más antiguo y se toman 5
usort($ingresos, function ($a, $b) {
    if ($a['fecha'] === $b['fecha']) {
        return $b['id'] - $a['id'];
    }
    return strcmp($b['fecha'], $a['fecha']);
});
$ultimos = array_slice($ingresos, 0, 5);

// Nombre del mes en español para el encabezado
$nombres_meses = [1 => 'enero', 'febrero', 'marzo', 'abril', 'mayo', 'junio', 'julio',
                  'agosto', 'septiembre', 'octubre', 'noviembre', 'diciembre'];
$mes_texto = $nombres_meses[(int) date('n')] . ' de ' . date('Y');
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel · RutaNeta</title>
    <link rel="stylesheet" href="css/estilos.css">
</head>
<body>
    <!-- .contenedor es Flexbox: menú lateral a la izquierda, área principal a la derecha -->
    <div class="contenedor">
        <aside class="menu-lateral">
            <a href="dashboard.php" class="menu-logo"><img src="logo.png" alt="RutaNeta, ir al panel"></a>
            <nav class="menu-nav" aria-label="Secciones">
                <a href="dashboard.php" class="activo" aria-current="page">Panel</a>
                <a href="ingresos.php">Ingresos</a>
                <a href="gastos.php">Gastos</a>
                <a href="historial.php">Historial</a>
            </nav>
            <div class="menu-usuario">
                <!-- El nombre lo guardó login.php en la sesión -->
                <span>Hola, <strong><?= htmlspecialchars($_SESSION['nombre']) ?></strong></span>
                <a href="logout.php">Cerrar sesión</a>
            </div>
        </aside>

        <main class="principal">
            <header class="encabezado">
                <h1>Tu mes en números</h1>
                <p>Resumen de <?= htmlspecialchars($mes_texto) ?>: ingresos menos gastos = lo que de verdad ganaste.</p>
            </header>

            <!-- Los 4 KPI. number_format() solo devuelve dígitos, comas y punto: no necesita escape -->
            <section class="kpis" aria-label="Indicadores del mes">
                <article class="kpi">
                    <h2>Ingresos del mes</h2>
                    <p class="kpi-valor">$<?= number_format($ingresos_mes, 2) ?></p>
                    <p class="kpi-detalle">Lo que te pagaron las plataformas</p>
                </article>

                <article class="kpi kpi-gastos">
                    <h2>Gastos del mes</h2>
                    <p class="kpi-valor">$<?= number_format($gastos_mes, 2) ?></p>
                    <p class="kpi-detalle">Fijos y variables</p>
                </article>

                <!-- PHP elige la clase de color según el signo del neto -->
                <article class="kpi <?= $clase_neto ?>">
                    <h2>Ganancia neta</h2>
                    <p class="kpi-valor"><?= $neto_mes < 0 ? '−' : '' ?>$<?= number_format(abs($neto_mes), 2) ?></p>
                    <p class="kpi-detalle"><?= $neto_mes < 0 ? 'Este mes vas en pérdida' : 'Lo que de verdad te queda' ?></p>
                </article>

                <article class="kpi kpi-horas">
                    <h2>Horas trabajadas</h2>
                    <p class="kpi-valor"><?= number_format($horas_mes, 1) ?> h</p>
                    <p class="kpi-detalle">
                        <?php if ($horas_mes > 0): ?>
                            <?= $neto_mes < 0 ? '−' : '' ?>$<?= number_format(abs($neto_mes / $horas_mes), 2) ?> netos por hora
                        <?php else: ?>
                            Aún sin horas registradas
                        <?php endif; ?>
                    </p>
                </article>
            </section>

            <section class="panel">
                <div class="panel-cabecera">
                    <h2>Últimos 5 ingresos</h2>
                    <a href="ingresos.php" class="btn btn-secundario">Ver todos y registrar</a>
                </div>

                <?php if (!$ultimos): ?>
                    <p class="vacio">Aún no registras ingresos. <a href="ingresos.php">Registra el primero</a>.</p>
                <?php else: ?>
                    <div class="tabla-scroll">
                        <table class="tabla tabla-seleccionable">
                            <thead>
                                <tr>
                                    <th scope="col">Fecha</th>
                                    <th scope="col">Plataforma</th>
                                    <th scope="col" class="num">Monto</th>
                                    <th scope="col" class="num">Horas</th>
                                    <th scope="col" class="num">Km</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($ultimos as $ingreso): ?>
                                    <tr>
                                        <td><?= date('d/m/Y', strtotime($ingreso['fecha'])) ?></td>
                                        <td><?= htmlspecialchars($ingreso['plataforma']) ?></td>
                                        <td class="num">$<?= number_format((float) $ingreso['monto'], 2) ?></td>
                                        <td class="num"><?= number_format((float) $ingreso['horas_trab'], 1) ?></td>
                                        <td class="num"><?= number_format((float) $ingreso['km_recorr'], 1) ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </section>
        </main>
    </div>

    <script src="js/app.js"></script>
</body>
</html>
