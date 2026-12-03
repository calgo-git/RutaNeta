<!DOCTYPE html>
<!-- =====================================================================
     gastos.php — Formulario, tabla y subtotales de gastos
     Etapa 1: solo HTML con filas de ejemplo. PHP llega en la etapa 3 y el
     filtro por categoría con JavaScript en la etapa 4.
     ===================================================================== -->
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gastos · RutaNeta</title>
    <link rel="stylesheet" href="css/estilos.css">
</head>
<body>
    <div class="contenedor">
        <aside class="menu-lateral">
            <a href="dashboard.php" class="menu-logo"><img src="logo.png" alt="RutaNeta, ir al panel"></a>
            <nav class="menu-nav" aria-label="Secciones">
                <a href="dashboard.php">Panel</a>
                <a href="ingresos.php">Ingresos</a>
                <a href="gastos.php" class="activo" aria-current="page">Gastos</a>
                <a href="historial.php">Historial</a>
            </nav>
            <div class="menu-usuario">
                <span>Hola, <strong>Luis Hernández</strong></span>
                <a href="logout.php">Cerrar sesión</a>
            </div>
        </aside>

        <main class="principal">
            <header class="encabezado">
                <h1>Gastos</h1>
                <p>Todo lo que cuesta trabajar: gasolina, mantenimiento, seguro, datos... Cada gasto se resta de tu ganancia.</p>
            </header>

            <section class="panel">
                <h2>Registrar gasto</h2>
                <form method="post" action="gastos.php" class="form-alta">
                    <input type="hidden" name="accion" value="crear">

                    <div class="campo">
                        <label for="categoria">Categoría</label>
                        <!-- Los 14 valores son los mismos que tendrá el ENUM de la tabla gastos (etapa 5) -->
                        <select id="categoria" name="categoria" required>
                            <option value="">Elige una</option>
                            <option value="gasolina">Gasolina</option>
                            <option value="aceite">Aceite</option>
                            <option value="llantas">Llantas</option>
                            <option value="frenos">Frenos</option>
                            <option value="mantenimiento_general">Mantenimiento general</option>
                            <option value="lavado">Lavado</option>
                            <option value="tenencia">Tenencia</option>
                            <option value="seguro">Seguro</option>
                            <option value="verificacion">Verificación</option>
                            <option value="multa">Multa</option>
                            <option value="estacionamiento">Estacionamiento</option>
                            <option value="telefono">Teléfono</option>
                            <option value="datos_internet">Datos e internet</option>
                            <option value="otros">Otros</option>
                        </select>
                    </div>

                    <div class="campo campo-ancho">
                        <label for="descripcion">Descripción (opcional)</label>
                        <input type="text" id="descripcion" name="descripcion" maxlength="200">
                    </div>

                    <div class="campo">
                        <label for="monto">Monto ($)</label>
                        <input type="number" id="monto" name="monto" min="0.01" step="0.01" required>
                    </div>

                    <div class="campo">
                        <label for="fecha">Fecha</label>
                        <input type="date" id="fecha" name="fecha" required>
                    </div>

                    <!-- es_fijo es solo una etiqueta: el sistema no repite el gasto cada mes -->
                    <div class="campo campo-check">
                        <input type="checkbox" id="es_fijo" name="es_fijo" value="1">
                        <label for="es_fijo">Es fijo (se repite cada mes)</label>
                    </div>

                    <button type="submit" class="btn btn-primario">Guardar gasto</button>
                </form>
            </section>

            <section class="panel">
                <h2>Tus gastos</h2>
                <div class="tabla-scroll">
                    <table class="tabla">
                        <thead>
                            <tr>
                                <th scope="col">Fecha</th>
                                <th scope="col">Categoría</th>
                                <th scope="col">Descripción</th>
                                <th scope="col">Tipo</th>
                                <th scope="col" class="num">Monto</th>
                                <th scope="col" class="acciones">Acción</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>23/11/2026</td>
                                <td>Gasolina</td>
                                <td>Gasolina de la semana</td>
                                <td><span class="etiqueta etiqueta-variable">Variable</span></td>
                                <td class="num">$820.00</td>
                                <td class="acciones">
                                    <form method="post" action="gastos.php" class="form-eliminar">
                                        <input type="hidden" name="accion" value="eliminar">
                                        <input type="hidden" name="id" value="7">
                                        <button type="submit" class="btn-eliminar">Eliminar</button>
                                    </form>
                                </td>
                            </tr>
                            <tr>
                                <td>01/11/2026</td>
                                <td>Seguro</td>
                                <td>Mensualidad del seguro</td>
                                <td><span class="etiqueta etiqueta-fijo">Fijo</span></td>
                                <td class="num">$1,150.00</td>
                                <td class="acciones">
                                    <form method="post" action="gastos.php" class="form-eliminar">
                                        <input type="hidden" name="accion" value="eliminar">
                                        <input type="hidden" name="id" value="5">
                                        <button type="submit" class="btn-eliminar">Eliminar</button>
                                    </form>
                                </td>
                            </tr>
                            <tr>
                                <td>03/10/2026</td>
                                <td>Llantas</td>
                                <td>2 llantas delanteras</td>
                                <td><span class="etiqueta etiqueta-variable">Variable</span></td>
                                <td class="num">$2,400.00</td>
                                <td class="acciones">
                                    <form method="post" action="gastos.php" class="form-eliminar">
                                        <input type="hidden" name="accion" value="eliminar">
                                        <input type="hidden" name="id" value="1">
                                        <button type="submit" class="btn-eliminar">Eliminar</button>
                                    </form>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </section>

            <section class="panel">
                <h2>Subtotales por categoría</h2>
                <div class="tabla-scroll">
                    <table class="tabla">
                        <thead>
                            <tr>
                                <th scope="col">Categoría</th>
                                <th scope="col" class="num">Registros</th>
                                <th scope="col" class="num">Subtotal</th>
                                <th scope="col" class="num">% del total</th>
                                <th scope="col">Peso</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>Llantas</td>
                                <td class="num">1</td>
                                <td class="num">$2,400.00</td>
                                <td class="num">54.9%</td>
                                <!-- El ancho de la barra es el porcentaje; en la etapa 3 lo calcula PHP -->
                                <td><div class="barra"><span style="width: 54.9%"></span></div></td>
                            </tr>
                            <tr>
                                <td>Seguro</td>
                                <td class="num">1</td>
                                <td class="num">$1,150.00</td>
                                <td class="num">26.3%</td>
                                <td><div class="barra"><span style="width: 26.3%"></span></div></td>
                            </tr>
                            <tr>
                                <td>Gasolina</td>
                                <td class="num">1</td>
                                <td class="num">$820.00</td>
                                <td class="num">18.8%</td>
                                <td><div class="barra"><span style="width: 18.8%"></span></div></td>
                            </tr>
                        </tbody>
                        <tfoot>
                            <tr>
                                <th scope="row">Total</th>
                                <td class="num">3</td>
                                <td class="num">$4,370.00</td>
                                <td class="num">100%</td>
                                <td></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </section>
        </main>
    </div>
</body>
</html>
