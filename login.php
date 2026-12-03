<!DOCTYPE html>
<!-- =====================================================================
     login.php — Inicio de sesión
     Etapa 1: solo HTML. El botón Entrar lleva al panel de ejemplo; en la
     etapa 3 PHP revisa el email y la contraseña antes de dejarte pasar.
     ===================================================================== -->
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar sesión · RutaNeta</title>
    <!-- Las páginas del sistema comparten css/estilos.css (etapa 2) -->
    <link rel="stylesheet" href="css/estilos.css">
</head>
<body class="pagina-acceso">
    <main class="tarjeta-acceso">
        <a href="index.html" class="acceso-logo"><img src="logo.png" alt="RutaNeta, ir a la página principal"></a>
        <h1>Inicia sesión</h1>
        <p class="acceso-intro">Revisa cuánto llevas ganado este mes.</p>

        <!-- Por ahora el formulario manda directo al panel. En la etapa 3 cambia a
             action="login.php" para que PHP valide los datos. -->
        <form method="post" action="dashboard.php" class="formulario">
            <div class="campo">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" maxlength="150" required autocomplete="email">
            </div>

            <div class="campo">
                <label for="password">Contraseña</label>
                <input type="password" id="password" name="password" required autocomplete="current-password">
            </div>

            <button type="submit" class="btn btn-primario btn-bloque">Entrar</button>
        </form>

        <p class="acceso-pie">¿No tienes cuenta? <a href="registro.php">Crea una gratis</a></p>
    </main>
</body>
</html>
