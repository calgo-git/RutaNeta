<!DOCTYPE html>
<!-- =====================================================================
     historial.php — Reporte mensual comparativo
     Etapa 1: solo HTML con 6 meses de ejemplo. En la etapa 3 PHP suma los
     meses de verdad y en la etapa 4 JavaScript pinta el neto de color.
     ===================================================================== -->
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Historial · RutaNeta</title>
    <link rel="stylesheet" href="css/estilos.css">
</head>
<body>
    <div class="contenedor">
        <aside class="menu-lateral">
            <a href="dashboard.php" class="menu-logo"><img src="logo.png" alt="RutaNeta, ir al panel"></a>
            <nav class="menu-nav" aria-label="Secciones">
                <a href="dashboard.php">Panel</a>
                <a href="ingresos.php">Ingresos</a>
                <a href="gastos.php">Gastos</a>
                <a href="historial.php" class="activo" aria-current="page">Historial</a>
            </nav>
            <div class="menu-usuario">
                <span>Hola, <strong>Luis Hernández</strong></span>
                <a href="logout.php">Cerrar sesión</a>
            </div>
        </aside>

        <main class="principal">
            <header class="encabezado">
                <h1>Historial mensual</h1>
                <p>Elige un mes y compáralo con los 5 anteriores.</p>
            </header>

            <section class="panel">
                <!-- GET: el mes elegido viaja en la URL (historial.php?mes=2026-10) -->
                <form method="get" action="historial.php" class="filtro-mes">
                    <div class="campo">
                        <label for="mes">Mes</label>
                        <input type="month" id="mes" name="mes" value="2026-11" required>
                    </div>
                    <button type="submit" class="btn btn-secundario">Ver mes</button>
                </form>
            </section>

            <section class="kpis" aria-label="Resumen del mes elegido">
                <article class="kpi">
                    <h2>Ingresos · Noviembre 2026</h2>
                    <p class="kpi-valor">$3,080.00</p>
                </article>
                <article class="kpi kpi-gastos">
                    <h2>Gastos · Noviembre 2026</h2>
                    <p class="kpi-valor">$2,389.00</p>
                </article>
                <article class="kpi">
                    <h2>Neto · Noviembre 2026</h2>
                    <p class="kpi-valor">$691.00</p>
                </article>
            </section>

            <section class="panel">
                <h2>Comparativa de 6 meses</h2>
                <div class="tabla-scroll">
                    <table class="tabla">
                        <thead>
                            <tr>
                                <th scope="col">Mes</th>
                                <th scope="col" class="num">Ingresos</th>
                                <th scope="col" class="num">Gastos</th>
                                <th scope="col" class="num">Neto</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>Junio 2026</td>
                                <td class="num">$0.00</td>
                                <td class="num">$0.00</td>
                                <td class="num celda-neto">$0.00</td>
                            </tr>
                            <tr>
                                <td>Julio 2026</td>
                                <td class="num">$0.00</td>
                                <td class="num">$0.00</td>
                                <td class="num celda-neto">$0.00</td>
                            </tr>
                            <tr>
                                <td>Agosto 2026</td>
                                <td class="num">$0.00</td>
                                <td class="num">$0.00</td>
                                <td class="num celda-neto">$0.00</td>
                            </tr>
                            <tr>
                                <td>Septiembre 2026</td>
                                <td class="num">$0.00</td>
                                <td class="num">$0.00</td>
                                <td class="num celda-neto">$0.00</td>
                            </tr>
                            <tr>
                                <td>Octubre 2026</td>
                                <td class="num">$3,810.50</td>
                                <td class="num">$4,499.00</td>
                                <td class="num celda-neto">−$688.50</td>
                            </tr>
                            <!-- La clase mes-elegido marca la fila del mes que se está viendo -->
                            <tr class="mes-elegido">
                                <td>Noviembre 2026</td>
                                <td class="num">$3,080.00</td>
                                <td class="num">$2,389.00</td>
                                <td class="num celda-neto">$691.00</td>
                            </tr>
                        </tbody>
                        <tfoot>
                            <tr>
                                <th scope="row">Total 6 meses</th>
                                <td class="num">$6,890.50</td>
                                <td class="num">$6,888.00</td>
                                <td class="num celda-neto">$2.50</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </section>
        </main>
    </div>
</body>
</html>
