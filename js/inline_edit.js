// Maneja el comportamiento de edición en dos pasos:
// 1) Primer clic en "Editar": habilita los inputs de esa fila.
// 2) Segundo clic en "Editar": muestra confirmación con botones Sí/No.

function editarFila(boton) {
    const tr = boton.closest('tr');
    if (!tr) return;

    const estado = tr.getAttribute('data-estado') || 'vista';
    const inputs = tr.querySelectorAll('input[type="text"], input[type="number"], input[type="email"], input[type="date"]');
    const panelConfirmacion = tr.querySelector('.confirmacion');

    if (estado === 'vista') {
        // Guardar valores originales y habilitar edición
        inputs.forEach(function(input) {
            input.dataset.original = input.value;
            input.removeAttribute('readonly');
        });
        tr.classList.add('fila-editando');
        tr.setAttribute('data-estado', 'editando');
        boton.innerHTML = '<i class="material-icons left">done</i>Confirmar';
    } else if (estado === 'editando') {
        // Mostrar cuadro de confirmacion
        if (panelConfirmacion) {
            panelConfirmacion.style.display = 'block';
        }
        tr.setAttribute('data-estado', 'confirmando');
    } else if (estado === 'confirmando') {
        // No hacemos nada aquí, los botones Sí/No se encargan
    }
}

function cancelarEdicion(boton) {
    const tr = boton.closest('tr');
    if (!tr) return;

    const inputs = tr.querySelectorAll('input[type="text"], input[type="number"], input[type="email"], input[type="date"]');
    const panelConfirmacion = tr.querySelector('.confirmacion');
    const botonEditar = tr.querySelector('button.btn-small.blue');

    // Restaurar valores originales y volver a solo lectura
    inputs.forEach(function(input) {
        if (input.dataset.original !== undefined) {
            input.value = input.dataset.original;
        }
        input.setAttribute('readonly', 'readonly');
    });

    if (panelConfirmacion) {
        panelConfirmacion.style.display = 'none';
    }

    if (botonEditar) {
        botonEditar.innerHTML = '<i class="material-icons left">edit</i>Editar';
    }

    tr.classList.remove('fila-editando');
    tr.setAttribute('data-estado', 'vista');
}
