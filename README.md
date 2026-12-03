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
| 5 | `etapa-5-base-datos` | Base de datos MySQL y conexión PDO | Pendiente |
| 6 | `etapa-6-final` | Pruebas de seguridad, logo final y entrega | Pendiente |

Cada rama nace de la anterior y funciona por sí sola. `main` solo recibe el merge de la entrega final.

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

Los archivos que se construyen más adelante (`config/conexion.php` y `sql/`) ya existen con una cabecera que dice en qué etapa se completan.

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
| `config/datos_prueba.php` | La cuenta de prueba y sus 5 ingresos y 8 gastos, con fechas del mes actual y el anterior. Se borra en la etapa 5 |
| `registro.php` | Valida los datos, revisa que el email no exista, guarda la contraseña con `password_hash()` y redirige al login |
| `login.php` | Busca la cuenta por email, compara con `password_verify()`, regenera el id de sesión y guarda al conductor en `$_SESSION` |
| `logout.php` | Vacía y destruye la sesión y regresa al login |
| `dashboard.php` | Suma los ingresos, gastos y horas del mes actual y calcula la ganancia neta |
| `ingresos.php` y `gastos.php` | Registran, listan y eliminan movimientos, con las validaciones del servidor; gastos calcula subtotales por categoría |
| `historial.php` | Suma por mes los 6 meses que terminan en el mes elegido |

Reglas que ya se cumplen: `requerir_login()` en cada página interna, token CSRF en cada formulario POST (sin él responde 403), eliminar siempre por POST, `htmlspecialchars()` en todo lo que se imprime y Post/Redirect/Get después de guardar o borrar.

**Lo que falta y por qué importa la etapa 5:** sin base de datos, una cuenta nueva y los movimientos que registres viven solo en la sesión de tu navegador. Al cerrar sesión se pierden, y al volver a entrar con la cuenta de prueba sus datos regresan a los originales.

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
│   ├── datos_prueba.php ← Datos de prueba sin BD (etapas 3 y 4)
│   └── sesion.php       ← Guardia de sesión y tokens CSRF
├── css/
│   └── estilos.css      ← Estilos del sistema interno
├── js/
│   └── app.js           ← JavaScript: validaciones e interacciones
└── sql/
    └── rutaneta.sql     ← Script de la base de datos
```

## Cómo verlo en XAMPP

1. Clona el proyecto dentro de `htdocs`:

   ```bash
   cd C:/xampp/htdocs
   git clone -b etapa-4-javascript https://github.com/calgo-git/RutaNeta.git RutaNeta
   ```

2. En el panel de XAMPP pulsa **Start** en **Apache**. Hasta la etapa 4 no se necesita MySQL.
3. Abre `http://localhost/RutaNeta/` y entra con el usuario de prueba:

   | Email | Contraseña |
   |-------|------------|
   | `demo@rutaneta.test` | `demo1234` |

   Con los datos de prueba, el panel muestra $3,080.00 de ingresos, $2,389.00 de gastos, $691.00 de ganancia neta y 16.0 horas.
