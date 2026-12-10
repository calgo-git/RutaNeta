# RutaNeta

Sistema web de gestión financiera para conductores de plataformas digitales: Rappi, DiDi, Uber, Mercado Libre Envíos y Amazon Flex.

## El problema

Un conductor ve que la plataforma le depositó $3,000 en la semana y cree que ganó $3,000. No descuenta la gasolina, el aceite, las llantas, la tenencia, el seguro, los lavados, las multas ni los datos móviles. RutaNeta registra ingresos y gastos y calcula la **ganancia neta real**:

```
Ganancia neta del mes = ingresos del mes − gastos del mes
```

## Estado del proyecto

El proyecto sigue el orden de la clase: HTML → CSS → PHP → JavaScript → base de datos.

| Etapa | Rama | Contenido | Estado |
|-------|------|-----------|--------|
| 1 | `etapa-1-html` | Estructura del proyecto y HTML de todas las páginas | Lista |
| 2 | `etapa-2-css` | Landing con CSS Grid y sistema interno con Flexbox | Lista |
| 3 | `etapa-3-php` | Sesiones, login, validaciones y cálculos con PHP, sin base de datos | Lista |
| 4 | `etapa-4-javascript` | Interacciones con JavaScript | Lista |
| 5 | `etapa-5-base-datos` | Base de datos MySQL y conexión PDO | Lista |
| 6 | `etapa-6-final` | Pruebas de seguridad, logo final y entrega | Lista |
| v2 | `entrega-final-v2` | Retroalimentación del avance 5: tabla `categorias` y mejoras vistas en clase | Lista |

Cada rama nace de la anterior y funciona por sí sola. `main` contiene la entrega final (v1.0), que llegó con el merge de `etapa-6-final`. `entrega-final-v2` nace de `main` y aplica la retroalimentación del profesor.

## Etapa 1: HTML

Ya existe el HTML semántico de todas las pantallas:

| Página | Qué contiene |
|--------|--------------|
| `index.html` | Landing: banner, menú lateral, el problema, tabla de una semana real, beneficios y formulario "Empieza gratis" |
| `login.php` y `registro.php` | Formularios de acceso |
| `dashboard.php` | Los 4 indicadores del mes y los últimos 5 ingresos |
| `ingresos.php` y `gastos.php` | Formulario de alta y tabla de registros |
| `historial.php` | Selector de mes y comparativa de 6 meses |
| `logout.php` | Pantalla de salida |

En esta etapa los formularios solo llevaban a la pantalla siguiente y las tablas mostraban datos de ejemplo fijos. Las páginas del sistema ya tenían extensión `.php` porque en la etapa 3 reciben código PHP.


## Etapa 2: CSS

Hay dos hojas de estilo, una para cada parte del proyecto:

**`styles.css` (landing) con CSS Grid.** El esqueleto de `index.html` es un mapa de 5 áreas:

```
┌──────────┬──────────────────────────────────┐
│  logo    │  header (banner)                 │
├──────────┼──────────────────────────────────┤
│ sidebar  │  cuerpo: problema, tabla,        │
│          │  beneficios, registro rápido     │
├──────────┴──────────────────────────────────┤
│  footer (ancho completo)                    │
└─────────────────────────────────────────────┘
```

Cada bloque se coloca con `grid-area`. En pantallas de menos de 768 px solo cambia el mapa de `grid-template-areas` y todo queda en una columna. Dentro de cada bloque se usa Flexbox.

**`css/estilos.css` (sistema interno) con Flexbox.** Menú lateral a la izquierda y área principal a la derecha; en pantallas angostas el menú pasa arriba. Incluye formularios, tarjetas de indicadores, tablas con hover hecho solo con CSS, etiquetas Fijo/Variable y barras de porcentaje.

Las dos usan las variables de la paleta (`--color-primario`, `--color-secundario`, `--color-acento`, `--color-fondo`, `--color-texto`, `--color-peligro`) y el mismo reset. Decisiones de contraste:

- Los botones naranjas llevan texto azul noche: el blanco sobre `#FF6B00` casi no se lee.
- El verde y el rojo se usan como fondo, no como color de letra.
- El logo va siempre sobre fondo blanco, porque su parte oscura desaparece sobre el azul noche.

## Etapa 3: PHP (sin base de datos)

PHP ya procesa los formularios, mantiene la sesión y hace los cálculos. Todavía no hay MySQL: los datos viven en arreglos de PHP y en la sesión.

| Archivo | Qué hace |
|---------|----------|
| `config/sesion.php` | Arranca la sesión en cada página, fija la hora de México y ofrece `requerir_login()`, el token CSRF y los mensajes que se muestran una sola vez |
| `config/datos_prueba.php` | La cuenta de prueba y sus 5 ingresos y 8 gastos, con fechas del mes actual y el anterior. Se borró en la etapa 5 |
| `registro.php` | Valida los datos, revisa que el email no exista, guarda la contraseña con `password_hash()` y redirige al login |
| `login.php` | Busca la cuenta por email, compara con `password_verify()`, regenera el id de sesión y guarda al conductor en `$_SESSION` |
| `logout.php` | Vacía y destruye la sesión y regresa al login |
| `dashboard.php` | Suma los ingresos, gastos y horas del mes actual y calcula la ganancia neta |
| `ingresos.php` y `gastos.php` | Registran, listan y eliminan movimientos, con las validaciones del servidor; gastos calcula subtotales por categoría |
| `historial.php` | Suma por mes los 6 meses que terminan en el mes elegido |

Reglas que ya se cumplen: `requerir_login()` en cada página interna, token CSRF en cada formulario POST (sin él responde 403), eliminar siempre por POST, `htmlspecialchars()` en todo lo que se imprime y Post/Redirect/Get después de guardar o borrar.

**El límite de esta etapa:** sin base de datos, una cuenta nueva y los movimientos registrados vivían solo en la sesión del navegador y se perdían al cerrar sesión. La etapa 5 lo resuelve.

## Etapa 4: JavaScript

`js/app.js` agrega interacciones en el navegador. Se carga al final del `<body>` de las páginas del sistema, y cada bloque revisa primero si la página tiene sus elementos:

| Dónde | Qué hace JavaScript |
|-------|---------------------|
| Login y registro | El botón **Ver** cambia el campo de contraseña entre `password` y `text`, y su clase `activo` |
| Registro | Antes de enviar, revisa que las dos contraseñas coincidan; si no, cancela el envío y muestra el aviso sin recargar |
| Ingresos y gastos | Pide confirmación con `confirm()` antes de enviar el formulario de eliminar |
| Tablas | Un clic en una fila la marca con la clase `seleccionada` (`classList.toggle`); el hover es solo CSS |
| Historial | Pinta el neto de verde o rojo al cargar la página, leyendo el número que PHP dejó en `data-neto` |
| Gastos | Filtra la tabla por categoría sin recargar, ocultando filas con la clase `oculto` |

Usa lo visto en clase: `getElementById`, `querySelectorAll` con `forEach`, `addEventListener` con funciones flecha, `classList`, `textContent`, `value` y `parseFloat`. JavaScript solo ayuda: si se desactiva, PHP sigue validando todo.

## Etapa 5: base de datos

Los datos pasan de la sesión a MySQL. Las páginas conservan el mismo HTML; solo cambia el bloque PHP de arriba, que ahora consulta la base con PDO.

**`sql/rutaneta.sql`** crea la base `rutaneta` con tres tablas:

| Tabla | Para qué sirve |
|-------|----------------|
| `usuarios` | Un conductor por fila; `email` es único y la contraseña se guarda como hash |
| `ingresos` | Pagos de las plataformas, con horas y kilómetros |
| `gastos` | Gastos de trabajo; `categoria` es un `ENUM` con las 14 categorías y `es_fijo` marca los recurrentes (en la v2 el `ENUM` se reemplaza por la tabla `categorias`) |

`ingresos` y `gastos` apuntan a `usuarios` con llave foránea y `ON DELETE CASCADE`, tienen reglas `CHECK` (monto mayor que 0, horas y kilómetros de 0 o más) y un índice por `(usuario_id, fecha)`. El script trae los mismos datos de prueba que antes, fechados el día que lo importas.

**`config/conexion.php`** crea la conexión `$pdo` con `charset=utf8mb4`, errores como excepciones y consultas preparadas reales. Las páginas lo incluyen con `require_once`.

Qué hace cada página con la base de datos:

| Página | Consulta |
|--------|----------|
| `registro.php` | `SELECT` para revisar que el email no exista e `INSERT` de la cuenta nueva |
| `login.php` | `SELECT` por email y `password_verify()` contra el hash guardado |
| `dashboard.php` | `SUM` de ingresos, gastos y horas del mes, y los últimos 5 ingresos con `ORDER BY` y `LIMIT` |
| `ingresos.php` y `gastos.php` | `INSERT`, `SELECT` y `DELETE`; gastos calcula los subtotales con `GROUP BY` |
| `historial.php` | `SUM` agrupado por mes con `GROUP BY` para los 6 meses |

Todas las consultas usan `prepare()` con parámetros, y todas filtran por el `usuario_id` de la sesión. En el `DELETE`, ese filtro evita que alguien borre registros de otra cuenta cambiando el `id` en el formulario. `config/datos_prueba.php` se borró porque ya no hace falta.

## Etapa 6: entrega final

- **Sesión endurecida** en `config/sesion.php`: la cookie de sesión es `HttpOnly` (JavaScript no la puede leer) y `SameSite=Lax` (no viaja en formularios que vienen de otros sitios), y la cabecera `X-Frame-Options: DENY` impide cargar RutaNeta dentro de un iframe ajeno.
- **Logo final:** `logo.png` recortado y con fondo transparente.
- **JavaScript revisado:** `js/app.js` no tiene código muerto ni listas propias; no necesitó cambios.

### Pruebas de seguridad

Resultados del 03/12/2026, con PHP 8.3, MariaDB 10.11 (los mismos motores de XAMPP) y un navegador real. No se ejecutaron dentro de XAMPP.

| Prueba | Cómo se hizo | Resultado |
|--------|--------------|-----------|
| Abrir páginas internas sin sesión | Pedir `dashboard.php`, `ingresos.php`, `gastos.php` e `historial.php` sin haber iniciado sesión | Las 4 redirigen a `login.php`. **Pasa** |
| Borrar un registro de otro usuario cambiando el `id` | Con otra cuenta, cambiar con F12 el `<input name="id">` de una fila por `1` (un registro del usuario demo) y pulsar Eliminar, en ingresos y en gastos | "No se encontró ese ingreso / gasto en tu cuenta." y el registro del demo sigue en la BD. **Pasa** |
| Enviar un formulario sin token CSRF | Borrar con F12 el `<input name="csrf_token">` y enviar registro, login, alta de ingreso y alta de gasto | Los 4 responden 403 con "El formulario expiró o no vino de RutaNeta…" y no guardan nada. **Pasa** |
| Inyección SQL en el login | Escribir `' OR '1'='1` como email y contraseña | "Email o contraseña incorrectos." **Pasa** |
| HTML en los campos de texto | Guardar `<script>alert(1)</script>` en las notas de un ingreso | Se muestra como texto, no se ejecuta. **Pasa** |
| Cookie de sesión | Revisar `PHPSESSID` en F12 → Application → Cookies | `HttpOnly` y `SameSite=Lax`; JavaScript no la ve. **Pasa** |
| RutaNeta dentro de un iframe | Cargar `login.php` en un `<iframe>` de otra página | El navegador lo bloquea. **Pasa** |

También pasó el recorrido completo: registro → login → registrar ingreso → registrar gasto → panel → historial → eliminar → cerrar sesión, y lo registrado sigue guardado al volver a entrar.

### Revisión de consistencia

| Lista | Base de datos | Formularios | JavaScript |
|-------|---------------|-------------|------------|
| Plataformas (6) | `VARCHAR(50)`; PHP solo acepta la lista | El mismo arreglo en `registro.php` e `ingresos.php` | No tiene lista propia |
| Vehículos (4) | `VARCHAR(50)`; PHP solo acepta la lista | Arreglo en `registro.php` | No tiene lista propia |
| Categorías (14) | Tabla `categorias` en `sql/rutaneta.sql` (v2) | `gastos.php` arma el `<select>` con un `SELECT` a esa tabla: no hay lista escrita a mano | Lee `data-categoria` del HTML |

### Seguridad aplicada

- Contraseñas con `password_hash()` y `password_verify()`.
- `requerir_login()` al inicio de cada página interna.
- Todas las consultas con PDO, `prepare()` y parámetros.
- Toda lectura y borrado filtra por el `usuario_id` de la sesión, nunca por un dato del formulario o de la URL.
- Token CSRF en todos los formularios POST, comparado con `hash_equals()`; eliminar siempre es POST.
- Salidas escapadas con `htmlspecialchars()`.
- Sesión regenerada al iniciar sesión, cookie `HttpOnly` y `SameSite=Lax`, y `X-Frame-Options: DENY`.

## Entrega final v2

Cambios después de la revisión del avance 5. La rama `entrega-final-v2` sale de `main`.

### Categorías en su propia tabla

El profesor pidió sacar las categorías de gastos a una tabla aparte. Antes eran un `ENUM` en `gastos` y la misma lista estaba escrita otra vez en `gastos.php`: si una cambiaba y la otra no, el formulario mandaba una categoría que la base rechazaba.

Ahora la lista vive en un solo lugar:

| Tabla | Columnas | Para qué sirve |
|-------|----------|----------------|
| `categorias` | `id`, `clave` (única, por ejemplo `datos_internet`), `nombre` (por ejemplo "Datos e internet") | Catálogo de las 14 categorías |
| `gastos` | `categoria_id` en lugar de `categoria` | Llave foránea a `categorias.id` con `ON DELETE RESTRICT` |

- **`gastos.php`** consulta `categorias` y con eso arma el `<select>` del formulario y el del filtro. El formulario manda el `id`; PHP revisa que ese `id` exista antes del `INSERT`.
- **La tabla y los subtotales** usan `JOIN categorias` para mostrar el nombre, y los subtotales agrupan con `GROUP BY c.id, c.nombre`.
- **La llave foránea** rechaza un `categoria_id` que no exista, y `ON DELETE RESTRICT` impide borrar una categoría que ya tiene gastos.
- **El filtro de JavaScript** no cambió: sigue leyendo `data-categoria`, que ahora trae la `clave` de la tabla.

Relaciones de la base: `usuarios` 1 → N `ingresos`, `usuarios` 1 → N `gastos` y `categorias` 1 → N `gastos`.

### Mejoras tomadas de los ejercicios de clase

| Ejercicio de clase | Qué se tomó | Dónde quedó |
|--------------------|-------------|-------------|
| Registro de estudiantes (`guardar.php`) | `try/catch` alrededor del `INSERT` | `registro.php`, `ingresos.php` y `gastos.php`: si MySQL rechaza el `INSERT`, el formulario muestra un aviso en lugar de un error de PHP |
| Registro de estudiantes (`app.js`) | `nombre.trim().length < 3` con `preventDefault`, `alert` y `focus` | Bloque 2 de `js/app.js`; `registro.php` aplica la misma regla en el servidor |
| Calculadora de propinas | `parseFloat` + `isNaN` para revisar un número antes de usarlo | Bloque 7 de `js/app.js`: revisa el monto en los formularios de ingresos y gastos |

### Pruebas de la v2

Resultados del 10/12/2026, con PHP 8.3, MariaDB 10.11 y un navegador real. No se ejecutaron dentro de XAMPP.

| Prueba | Resultado |
|--------|-----------|
| Las 14 categorías del formulario y del filtro salen de la tabla `categorias` | **Pasa** |
| Subtotales por categoría con `JOIN` y `GROUP BY` | **Pasa** |
| PHP rechaza un `categoria_id` que no existe y no inserta nada | **Pasa** |
| La BD rechaza `categoria_id = 99` (llave foránea) | **Pasa** |
| La BD no deja borrar una categoría que ya tiene gastos (`ON DELETE RESTRICT`) | **Pasa** |
| JS: nombre de menos de 3 letras → `alert`, el cursor vuelve al campo y no se envía; sin JS, PHP también lo rechaza | **Pasa** |
| JS: monto 0 en ingresos y gastos → `alert`, el cursor vuelve al campo y no se envía; un monto válido sí se guarda | **Pasa** |
| `try/catch`: con MySQL forzado a rechazar el `INSERT`, registro, ingresos y gastos muestran el aviso, conservan lo escrito y no muestran un error de PHP | **Pasa** |
| Recorrido completo y las 15 pruebas de seguridad de la etapa 6 | **Pasa** |

## Estructura

```
RutaNeta/
├── index.html           ← Landing page (CSS Grid)
├── styles.css           ← Estilos de la landing
├── login.php            ← Inicio de sesión
├── registro.php         ← Crear cuenta
├── logout.php           ← Cerrar sesión
├── dashboard.php        ← Panel principal con KPIs
├── ingresos.php         ← Formulario y tabla de ingresos
├── gastos.php           ← Formulario y tabla de gastos
├── historial.php        ← Reporte mensual comparativo
├── logo.png             ← Logo
├── README.md            ← Este archivo
├── config/
│   ├── conexion.php     ← Conexión PDO a MySQL
│   └── sesion.php       ← Guardia de sesión y tokens CSRF
├── css/
│   └── estilos.css      ← Estilos del sistema interno
├── js/
│   └── app.js           ← JavaScript: validaciones e interacciones
└── sql/
    └── rutaneta.sql     ← Script de la base de datos
```

## Cómo verlo en XAMPP

1. Clona el proyecto dentro de `htdocs` (la versión final está en `main`; para ver una etapa agrega `-b` y el nombre de su rama, por ejemplo `-b etapa-3-php`):

   ```bash
   cd C:/xampp/htdocs
   git clone https://github.com/calgo-git/RutaNeta.git RutaNeta
   ```

2. En el panel de XAMPP pulsa **Start** en **Apache** y en **MySQL**.
3. Abre `http://localhost/phpmyadmin`, entra a la pestaña **Importar**, elige `sql/rutaneta.sql` y pulsa **Importar**. Si lo vuelves a importar, borra las tablas y las crea de nuevo con los datos de prueba.
4. Revisa `config/conexion.php`: los valores por defecto (`localhost`, puerto `3306`, usuario `root` sin contraseña) sirven para una instalación normal de XAMPP.
5. Abre `http://localhost/RutaNeta/` y entra con el usuario de prueba:

   | Email | Contraseña |
   |-------|------------|
   | `demo@rutaneta.test` | `demo1234` |

   Con los datos recién importados, el panel muestra $3,080.00 de ingresos, $2,389.00 de gastos, $691.00 de ganancia neta y 16.0 horas. Lo que registres ahora se queda guardado aunque cierres sesión.
