<!DOCTYPE html>
<!-- =====================================================================
     ingresos.php — Formulario y tabla de ingresos
     Etapa 1: solo HTML. El formulario y los botones Eliminar todavía no
     hacen nada; la tabla trae filas de ejemplo. PHP llega en la etapa 3.
     ===================================================================== -->
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ingresos · RutaNeta</title>
    <link rel="stylesheet" href="css/estilos.css">
</head>
<body>
    <div class="contenedor">
        <aside class="menu-lateral">
            <a href="dashboard.php" class="menu-logo"><img src="logo.png" alt="RutaNeta, ir al panel"></a>
            <nav class="menu-nav" aria-label="Secciones">
                <a href="dashboard.php">Panel</a>
                <a href="ingresos.php" class="activo" aria-current="page">Ingresos</a>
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
                <h1>Ingresos</h1>
                <p>Registra cada pago de las plataformas con las horas y los kilómetros de ese trabajo.</p>
            </header>

            <section class="panel">
                <h2>Registrar ingreso</h2>
                <!-- En la etapa 3 PHP recibe este formulario en el mismo archivo (accion=crear) -->
                <form method="post" action="ingresos.php" class="form-alta">
                    <input type="hidden" name="accion" value="crear">

                    <div class="campo">
                        <label for="plataforma">Plataforma</label>
                        <select id="plataforma" name="plataforma" required>
                            <option value="">Elige una</option>
                            <option value="Rappi">Rappi</option>
                            <option value="DiDi">DiDi</option>
                            <option value="Uber" selected>Uber</option>
                            <option value="Mercado Libre Envíos">Mercado Libre Envíos</option>
                            <option value="Amazon Flex">Amazon Flex</option>
                            <option value="Otra">Otra</option>
                        </select>
                    </div>

                    <div class="campo">
                        <label for="monto">Monto ($)</label>
                        <input type="number" id="monto" name="monto" min="0.01" step="0.01" required>
                    </div>

                    <div class="campo">
                        <label for="horas_trab">Horas</label>
                        <input type="number" id="horas_trab" name="horas_trab" min="0" max="999.99" step="0.01" value="0">
                    </div>

                    <div class="campo">
                        <label for="km_recorr">Km</label>
                        <input type="number" id="km_recorr" name="km_recorr" min="0" step="0.01" value="0">
                    </div>

                    <div class="campo">
                        <label for="fecha">Fecha</label>
                        <input type="date" id="fecha" name="fecha" required>
                    </div>

                    <div class="campo campo-ancho">
                        <label for="notas">Notas (opcional)</label>
                        <input type="text" id="notas" name="notas" maxlength="500">
                    </div>

                    <button type="submit" class="btn btn-primario">Guardar ingreso</button>
                </form>
            </section>

            <section class="panel">
                <h2>Historial de ingresos</h2>
                <div class="tabla-scroll">
                    <table class="tabla">
                        <thead>
                            <tr>
                                <th scope="col">Fecha</th>
                                <th scope="col">Plataforma</th>
                                <th scope="col" class="num">Monto</th>
                                <th scope="col" class="num">Horas</th>
                                <th scope="col" class="num">Km</th>
                                <th scope="col">Notas</th>
                                <th scope="col" class="acciones">Acción</th>
                            </tr>
                        </thead>
                        <tbody>
                            <!-- Cada fila lleva su propio formulario de eliminar con el id del ingreso -->
                            <tr>
                                <td>23/11/2026</td>
                                <td>Mercado Libre Envíos</td>
                                <td class="num">$980.00</td>
                                <td class="num">6.0</td>
                                <td class="num">95.0</td>
                                <td>Ruta de paquetería</td>
                                <td class="acciones">
                                    <form method="post" action="ingresos.php" class="form-eliminar">
                                        <input type="hidden" name="accion" value="eliminar">
                                        <input type="hidden" name="id" value="5">
                                        <button type="submit" class="btn-eliminar">Eliminar</button>
                                    </form>
                                </td>
                            </tr>
                            <tr>
                                <td>01/11/2026</td>
                                <td>Uber</td>
                                <td class="num">$2,100.00</td>
                                <td class="num">10.0</td>
                                <td class="num">185.0</td>
                                <td>Fin de semana de quincena</td>
                                <td class="acciones">
                                    <form method="post" action="ingresos.php" class="form-eliminar">
                                        <input type="hidden" name="accion" value="eliminar">
                                        <input type="hidden" name="id" value="4">
                                        <button type="submit" class="btn-eliminar">Eliminar</button>
                                    </form>
                                </td>
                            </tr>
                            <tr>
                                <td>20/10/2026</td>
                                <td>Rappi</td>
                                <td class="num">$640.00</td>
                                <td class="num">4.5</td>
                                <td class="num">52.0</td>
                                <td>Tarde de lluvia, muchos pedidos</td>
                                <td class="acciones">
                                    <form method="post" action="ingresos.php" class="form-eliminar">
                                        <input type="hidden" name="accion" value="eliminar">
                                        <input type="hidden" name="id" value="3">
                                        <button type="submit" class="btn-eliminar">Eliminar</button>
                                    </form>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </section>
        </main>
    </div>
</body>
</html>
