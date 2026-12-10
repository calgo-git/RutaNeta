// =====================================================================
// js/app.js — JavaScript de RutaNeta
// Lo cargan todas las páginas del sistema al final del <body>, cuando el
// HTML ya existe. Cada bloque revisa si la página tiene sus elementos:
// si no los tiene, no hace nada. Así un solo archivo sirve para todas.
// JavaScript ayuda en el navegador; PHP sigue validando todo en el servidor.
// =====================================================================

// ---------------------------------------------------------------------
// 1. Mostrar u ocultar la contraseña (login y registro)
// Cada botón "Ver" dice en data-objetivo el id del input que controla.
// ---------------------------------------------------------------------
const botonesVer = document.querySelectorAll('.btn-ver');

botonesVer.forEach((boton) => {
    boton.addEventListener('click', () => {
        const campo = document.getElementById(boton.dataset.objetivo);

        if (campo.type === 'password') {
            campo.type = 'text';              // el navegador muestra lo escrito
            boton.textContent = 'Ocultar';
            boton.classList.add('activo');    // css/estilos.css cambia el aspecto del botón
        } else {
            campo.type = 'password';
            boton.textContent = 'Ver';
            boton.classList.remove('activo');
        }
    });
});

// ---------------------------------------------------------------------
// 2. Registro: nombre de al menos 3 letras y contraseñas iguales
// (como el ejercicio del formulario de estudiantes visto en clase)
// ---------------------------------------------------------------------
const formRegistro = document.getElementById('form-registro');

if (formRegistro) {
    const inputNombre = document.getElementById('nombre');
    const inputPassword = document.getElementById('password');
    const inputConfirmar = document.getElementById('confirmar');
    const avisoPassword = document.getElementById('aviso-password');

    formRegistro.addEventListener('submit', (evento) => {
        // .trim() quita los espacios: "  a  " no cuenta como nombre
        const nombreLimpio = inputNombre.value.trim();

        if (nombreLimpio.length < 3) {
            evento.preventDefault();
            alert('El nombre debe tener al menos 3 caracteres.');
            inputNombre.focus();
            return;                           // no sigue revisando las contraseñas
        }

        if (inputPassword.value !== inputConfirmar.value) {
            evento.preventDefault();          // detiene el envío: PHP no recibe nada
            avisoPassword.textContent = 'Las contraseñas no coinciden.';
            avisoPassword.classList.remove('oculto');
            inputConfirmar.focus();
        }
    });

    // En cuanto las contraseñas coinciden, el aviso desaparece
    inputConfirmar.addEventListener('input', () => {
        if (inputPassword.value === inputConfirmar.value) {
            avisoPassword.classList.add('oculto');
        }
    });
}

// ---------------------------------------------------------------------
// 3. Confirmar antes de eliminar (ingresos y gastos)
// Si el conductor pulsa Cancelar, el formulario de eliminar no se envía.
// ---------------------------------------------------------------------
const formsEliminar = document.querySelectorAll('.form-eliminar');

formsEliminar.forEach((form) => {
    form.addEventListener('submit', (evento) => {
        const seguro = confirm('¿Eliminar este registro? No se puede deshacer.');

        if (!seguro) {
            evento.preventDefault();
        }
    });
});

// ---------------------------------------------------------------------
// 4. Resaltar la fila en la que haces clic (el hover lo hace CSS)
// ---------------------------------------------------------------------
const filasSeleccionables = document.querySelectorAll('.tabla-seleccionable tbody tr');

filasSeleccionables.forEach((fila) => {
    fila.addEventListener('click', (evento) => {
        // Un clic en el botón Eliminar no debe marcar la fila
        if (evento.target.tagName === 'BUTTON') {
            return;
        }
        fila.classList.toggle('seleccionada');
    });
});

// ---------------------------------------------------------------------
// 5. Historial: pintar el neto de verde o rojo al cargar la página
// PHP deja el número en el atributo data-neto; JS lo lee y elige la clase.
// ---------------------------------------------------------------------
const celdasNeto = document.querySelectorAll('[data-neto]');

celdasNeto.forEach((celda) => {
    const neto = parseFloat(celda.dataset.neto);

    if (neto > 0) {
        celda.classList.add('positivo');
    } else if (neto < 0) {
        celda.classList.add('negativo');
    }
});

// ---------------------------------------------------------------------
// 6. Gastos: filtrar la tabla por categoría sin recargar la página
// Cada fila trae su categoría en data-categoria.
// ---------------------------------------------------------------------
const filtroCategoria = document.getElementById('filtro-categoria');

if (filtroCategoria) {
    const filasGastos = document.querySelectorAll('#tabla-gastos tbody tr');
    const sinResultados = document.getElementById('sin-resultados');

    filtroCategoria.addEventListener('change', () => {
        const elegida = filtroCategoria.value;
        let visibles = 0;

        filasGastos.forEach((fila) => {
            if (elegida === 'todas' || fila.dataset.categoria === elegida) {
                fila.classList.remove('oculto');
                visibles++;
            } else {
                fila.classList.add('oculto');
            }
        });

        // Si ninguna fila coincide, aparece el aviso "sin resultados"
        if (visibles === 0) {
            sinResultados.classList.remove('oculto');
        } else {
            sinResultados.classList.add('oculto');
        }
    });
}

// ---------------------------------------------------------------------
// 7. Ingresos y gastos: revisar el monto antes de enviar
// (como la calculadora de propinas vista en clase: parseFloat + isNaN)
// ---------------------------------------------------------------------
const formsAlta = document.querySelectorAll('.form-alta');

formsAlta.forEach((form) => {
    form.addEventListener('submit', (evento) => {
        const inputMonto = form.querySelector('#monto');
        const monto = parseFloat(inputMonto.value);

        if (isNaN(monto) || monto <= 0) {
            evento.preventDefault();          // PHP no recibe un monto inválido
            alert('Por favor, ingresa un monto válido mayor a cero.');
            inputMonto.focus();
        }
    });
});
