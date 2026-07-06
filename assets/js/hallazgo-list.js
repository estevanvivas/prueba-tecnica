// assets/js/hallazgo-list.js

function onChangeEstadoHallazgo(selectElement, hallazgoId) {
    const nuevoEstadoId = selectElement.value;
    const estadoAnteriorId = selectElement.dataset.estadoActual;
    const nombreNuevoEstado = selectElement.options[selectElement.selectedIndex].text;

    if (!confirm(`¿Confirmar cambio de estado a "${nombreNuevoEstado}"?`)) {
        selectElement.value = estadoAnteriorId;
        return;
    }

    actualizarEstadoHallazgo(
        hallazgoId,
        nuevoEstadoId,
        selectElement
    );
}

function actualizarEstadoHallazgo(hallazgoId, nuevoEstadoId, selectElement) {
    const estadoAnteriorId = selectElement.dataset.estadoActual;
    const body = new URLSearchParams();
    body.append('id_estado', nuevoEstadoId);
    fetch(`index.php?entity=hallazgo&action=actualizar_estado&id=${hallazgoId}`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded'
        },
        body: body.toString()
    })
        .then(response => {
            if (response.ok) {
                selectElement.dataset.estadoActual = nuevoEstadoId;
                mostrarToast('Estado actualizado con éxito', 'success');
                return;
            }

            return response.json().then(data => {
                throw new Error(data.mensaje || 'No se pudo actualizar el estado.');
            });
        })
        .catch(err => {
            selectElement.value = estadoAnteriorId;
            mostrarToast(err.message, 'danger');
        });

}

function onChangeProcesoOrigen(idProcesoOrigen) {
    const url = new URL(window.location.href);
    url.searchParams.set('entity', 'hallazgo');
    url.searchParams.set('action', 'index');

    if (idProcesoOrigen === '') {
        url.searchParams.delete('id_proceso_origen');
    } else {
        url.searchParams.set('id_proceso_origen', idProcesoOrigen);
    }

    window.location.href = url.toString();
}