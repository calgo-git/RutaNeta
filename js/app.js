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
// 2. Registro: las dos contraseñas deben coincidir antes de enviar
// ---------------------------------------------------------------------
const formRegistro = document.getElementById('form-registro');

if (formRegistro) {
    const inputPassword = document.getElementById('password');
    const inputConfirmar = document.getElementById('confirmar');
    const avisoPassword = document.getElementById('aviso-password');

    formRegistro.addEventListener('submit', (evento) => {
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

