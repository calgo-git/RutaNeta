<!DOCTYPE html>
<!-- =====================================================================
     dashboard.php — Panel principal
     Etapa 1: solo HTML con números de ejemplo fijos. En la etapa 3 PHP los
     calcula con los movimientos del mes, y en la etapa 5 salen de MySQL.
     ===================================================================== -->
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel · RutaNeta</title>
    <link rel="stylesheet" href="css/estilos.css">
</head>
<body>
    <!-- .contenedor: menú lateral a la izquierda y área principal a la derecha (Flexbox, etapa 2) -->
    <div class="contenedor">
        <!-- Menú lateral: se repite igual en las 4 páginas internas -->
        <aside class="menu-lateral">
            <a href="dashboard.php" class="menu-logo"><img src="logo.png" alt="RutaNeta, ir al panel"></a>
            <nav class="menu-nav" aria-label="Secciones">
                <a href="dashboard.php" class="activo" aria-current="page">Panel</a>
                <a href="ingresos.php">Ingresos</a>
                <a href="gastos.php">Gastos</a>
                <a href="historial.php">Historial</a>
            </nav>
            <div class="menu-usuario">
                <span>Hola, <strong>Luis Hernández</strong></span>
                <a href="logout.php">Cerrar sesión</a>
            </div>
        </aside>

        <main class="principal">
            <header class="encabezado">
                <h1>Tu mes en números</h1>
                <p>Resumen del mes: ingresos menos gastos = lo que de verdad ganaste.</p>
            </header>

            <!-- Los 4 indicadores del mes -->
            <section class="kpis" aria-label="Indicadores del mes">
                <article class="kpi">
                    <h2>Ingresos del mes</h2>
                    <p class="kpi-valor">$3,080.00</p>
                    <p class="kpi-detalle">Lo que te pagaron las plataformas</p>
                </article>

                <article class="kpi kpi-gastos">
                    <h2>Gastos del mes</h2>
                    <p class="kpi-valor">$2,389.00</p>
                    <p class="kpi-detalle">Fijos y variables</p>
                </article>

                <!-- La clase "positivo" pinta la tarjeta de verde; en la etapa 3 PHP la elige según el resultado -->
                <article class="kpi positivo">
                    <h2>Ganancia neta</h2>
                    <p class="kpi-valor">$691.00</p>
                    <p class="kpi-detalle">Lo que de verdad te queda</p>
                </article>

                <article class="kpi kpi-horas">
                    <h2>Horas trabajadas</h2>
                    <p class="kpi-valor">16.0 h</p>
                    <p class="kpi-detalle">$43.19 netos por hora</p>
                </article>
            </section>

            <section class="panel">
                <div class="panel-cabecera">
                    <h2>Últimos 5 ingresos</h2>
                    <a href="ingresos.php" class="btn btn-secundario">Ver todos y registrar</a>
                </div>

                <div class="tabla-scroll">
                    <table class="tabla">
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
                            <tr>
                                <td>23/11/2026</td>
                                <td>Mercado Libre Envíos</td>
                                <td class="num">$980.00</td>
                                <td class="num">6.0</td>
                                <td class="num">95.0</td>
                            </tr>
                            <tr>
                                <td>01/11/2026</td>
                                <td>Uber</td>
                                <td class="num">$2,100.00</td>
                                <td class="num">10.0</td>
                                <td class="num">185.0</td>
                            </tr>
                            <tr>
                                <td>20/10/2026</td>
                                <td>Rappi</td>
                                <td class="num">$640.00</td>
                                <td class="num">4.5</td>
                                <td class="num">52.0</td>
                            </tr>
                            <tr>
                                <td>12/10/2026</td>
                                <td>DiDi</td>
                                <td class="num">$1,320.50</td>
                                <td class="num">7.0</td>
                                <td class="num">118.5</td>
                            </tr>
                            <tr>
                                <td>05/10/2026</td>
                                <td>Uber</td>
                                <td class="num">$1,850.00</td>
                                <td class="num">9.5</td>
                                <td class="num">160.0</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </section>
        </main>
    </div>
</body>
</html>
