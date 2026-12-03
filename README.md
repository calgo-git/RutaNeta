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
| 3 | `etapa-3-php` | Sesiones, login, validaciones y cálculos con PHP, sin base de datos | Pendiente |
| 4 | `etapa-4-javascript` | Interacciones con JavaScript | Pendiente |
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

Todavía no hay lógica: los formularios solo llevan a la pantalla siguiente y las tablas muestran datos de ejemplo fijos. Las páginas del sistema ya tienen extensión `.php` porque en la etapa 3 reciben código PHP; por ahora Apache las envía como HTML.

Los archivos que se construyen más adelante (`js/app.js`, `config/` y `sql/`) ya existen con una cabecera que dice en qué etapa se completan.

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

1. Clona el proyecto dentro de `htdocs`:

   ```bash
   cd C:/xampp/htdocs
   git clone -b etapa-2-css https://github.com/calgo-git/RutaNeta.git RutaNeta
   ```

2. En el panel de XAMPP pulsa **Start** en **Apache**. En esta etapa no se necesita MySQL.
3. Abre `http://localhost/RutaNeta/`.

Recorrido: en la landing, "Ya tengo cuenta" lleva al login, "Entrar" lleva al panel y el menú lateral recorre Ingresos, Gastos e Historial. "Cerrar sesión" muestra la pantalla de salida.
