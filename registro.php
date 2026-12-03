<!DOCTYPE html>
<!-- =====================================================================
     registro.php — Crear cuenta
     Etapa 1: solo HTML. Crear cuenta lleva al login; en la etapa 3 PHP
     valida los datos y guarda la contraseña con password_hash().
     ===================================================================== -->
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Crear cuenta · RutaNeta</title>
    <link rel="stylesheet" href="css/estilos.css">
</head>
<body class="pagina-acceso">
    <main class="tarjeta-acceso">
        <a href="index.html" class="acceso-logo"><img src="logo.png" alt="RutaNeta, ir a la página principal"></a>
        <h1>Crea tu cuenta</h1>
        <p class="acceso-intro">Registra lo que ganas y lo que gastas. RutaNeta te dice cuánto te queda de verdad.</p>

        <!-- Por ahora el formulario manda al login. En la etapa 3 cambia a
             action="registro.php" para que PHP procese la cuenta. -->
        <form method="post" action="login.php" class="formulario">
            <div class="campo">
                <label for="nombre">Nombre</label>
                <input type="text" id="nombre" name="nombre" maxlength="100" required autocomplete="name">
            </div>

            <div class="campo">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" maxlength="150" required autocomplete="email">
            </div>

            <div class="fila-campos">
                <div class="campo">
                    <label for="plataforma">Plataforma principal</label>
                    <!-- Las 6 plataformas válidas del sistema -->
                    <select id="plataforma" name="plataforma" required>
                        <option value="">Elige una</option>
                        <option value="Rappi">Rappi</option>
                        <option value="DiDi">DiDi</option>
                        <option value="Uber">Uber</option>
                        <option value="Mercado Libre Envíos">Mercado Libre Envíos</option>
                        <option value="Amazon Flex">Amazon Flex</option>
                        <option value="Otra">Otra</option>
                    </select>
                </div>

                <div class="campo">
                    <label for="vehiculo">Vehículo</label>
                    <select id="vehiculo" name="vehiculo" required>
                        <option value="">Elige uno</option>
                        <option value="Auto">Auto</option>
                        <option value="Motocicleta">Motocicleta</option>
                        <option value="Bicicleta">Bicicleta</option>
                        <option value="Otro">Otro</option>
                    </select>
                </div>
            </div>

            <div class="campo">
                <label for="password">Contraseña</label>
                <input type="password" id="password" name="password" minlength="8" required autocomplete="new-password">
                <small>Mínimo 8 caracteres.</small>
            </div>

            <div class="campo">
                <label for="confirmar">Confirma tu contraseña</label>
                <input type="password" id="confirmar" name="confirmar" minlength="8" required autocomplete="new-password">
            </div>

            <button type="submit" class="btn btn-primario btn-bloque">Crear cuenta</button>
        </form>

        <p class="acceso-pie">¿Ya tienes cuenta? <a href="login.php">Inicia sesión</a></p>
    </main>
</body>
</html>
