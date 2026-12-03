<?php
// =====================================================================
// config/datos_prueba.php — Datos de prueba mientras no hay base de datos
// Solo existe en las etapas 3 y 4. login.php lo usa para encontrar la cuenta
// de prueba y copiar sus ingresos y gastos a la sesión. En la etapa 5 se
// borra: MySQL guarda usuarios, ingresos y gastos de verdad.
// =====================================================================

// Fechas relativas a hoy: así el mes actual y el anterior siempre tienen datos
$mes_actual   = date('Y-m-01');
$mes_anterior = date('Y-m-01', strtotime('first day of last month'));
$hoy          = date('Y-m-d');

// Usuario de prueba
//   Email:      demo@rutaneta.test
//   Contraseña: demo1234
// 'password' guarda el resultado de password_hash('demo1234', PASSWORD_DEFAULT)
$usuarios_prueba = [
    [
        'id'         => 1,
        'nombre'     => 'Luis Hernández',
        'email'      => 'demo@rutaneta.test',
        'password'   => '$2y$10$fvTCn4KDzkH7ESGubjgDBeySKnIiFO5V3kgVqEC0UQgp/nLRpIUfC',
        'plataforma' => 'Uber',
        'vehiculo'   => 'Auto',
    ],
];

// 5 ingresos: 3 del mes anterior y 2 del mes actual
$ingresos_prueba = [
    ['id' => 1, 'plataforma' => 'Uber', 'monto' => 1850.00, 'horas_trab' => 9.5, 'km_recorr' => 160.0,
     'fecha' => date('Y-m-d', strtotime("$mes_anterior +4 days")), 'notas' => 'Viernes con tarifa dinámica'],
    ['id' => 2, 'plataforma' => 'DiDi', 'monto' => 1320.50, 'horas_trab' => 7.0, 'km_recorr' => 118.5,
     'fecha' => date('Y-m-d', strtotime("$mes_anterior +11 days")), 'notas' => null],
    ['id' => 3, 'plataforma' => 'Rappi', 'monto' => 640.00, 'horas_trab' => 4.5, 'km_recorr' => 52.0,
     'fecha' => date('Y-m-d', strtotime("$mes_anterior +19 days")), 'notas' => 'Tarde de lluvia, muchos pedidos'],
    ['id' => 4, 'plataforma' => 'Uber', 'monto' => 2100.00, 'horas_trab' => 10.0, 'km_recorr' => 185.0,
     'fecha' => $mes_actual, 'notas' => 'Fin de semana de quincena'],
    ['id' => 5, 'plataforma' => 'Mercado Libre Envíos', 'monto' => 980.00, 'horas_trab' => 6.0, 'km_recorr' => 95.0,
     'fecha' => $hoy, 'notas' => 'Ruta de paquetería'],
];

// 8 gastos de categorías distintas; seguro y datos móviles son fijos
$gastos_prueba = [
    ['id' => 1, 'categoria' => 'llantas', 'descripcion' => '2 llantas delanteras', 'monto' => 2400.00,
     'fecha' => date('Y-m-d', strtotime("$mes_anterior +2 days")), 'es_fijo' => 0],
    ['id' => 2, 'categoria' => 'aceite', 'descripcion' => 'Cambio de aceite y filtro', 'monto' => 650.00,
     'fecha' => date('Y-m-d', strtotime("$mes_anterior +9 days")), 'es_fijo' => 0],
    ['id' => 3, 'categoria' => 'multa', 'descripcion' => 'Multa de tránsito', 'monto' => 1100.00,
     'fecha' => date('Y-m-d', strtotime("$mes_anterior +14 days")), 'es_fijo' => 0],
    ['id' => 4, 'categoria' => 'telefono', 'descripcion' => 'Funda y mica para el celular', 'monto' => 349.00,
     'fecha' => date('Y-m-d', strtotime("$mes_anterior +21 days")), 'es_fijo' => 0],
    ['id' => 5, 'categoria' => 'seguro', 'descripcion' => 'Mensualidad del seguro', 'monto' => 1150.00,
     'fecha' => $mes_actual, 'es_fijo' => 1],
    ['id' => 6, 'categoria' => 'datos_internet', 'descripcion' => 'Paquete de datos móviles', 'monto' => 299.00,
     'fecha' => $mes_actual, 'es_fijo' => 1],
    ['id' => 7, 'categoria' => 'gasolina', 'descripcion' => 'Gasolina de la semana', 'monto' => 820.00,
     'fecha' => $hoy, 'es_fijo' => 0],
    ['id' => 8, 'categoria' => 'lavado', 'descripcion' => 'Lavado por dentro y por fuera', 'monto' => 120.00,
     'fecha' => $hoy, 'es_fijo' => 0],
];
