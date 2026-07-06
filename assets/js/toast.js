// assets/js/toast.js

/**
 * Muestra un toast de Bootstrap de forma dinámica.
 * Reutilizable por cualquier vista que necesite feedback sin recargar.
 * @param {string} mensaje
 * @param {'success'|'danger'} tipo
 */
function mostrarToast(mensaje, tipo = 'success') {
    const contenedor = document.createElement('div');
    contenedor.id = 'toast-container';
    contenedor.style.position = 'fixed';
    contenedor.style.top = '20px';
    contenedor.style.right = '20px';
    contenedor.style.zIndex = '1080';
    document.body.appendChild(contenedor);

    const toastDiv = document.createElement('div');
    toastDiv.className = `toast align-items-center text-white bg-${tipo} border-0`;
    toastDiv.setAttribute('role', 'alert');
    toastDiv.innerHTML = `
        <div class="d-flex">
            <div class="toast-body">${mensaje}</div>
            <button type="button" class="close ml-2 mr-2 text-white" data-dismiss="toast">&times;</button>
        </div>`;
    contenedor.appendChild(toastDiv);

    $(toastDiv).toast({delay: 3000}).toast('show');
    $(toastDiv).on('hidden.bs.toast', () => toastDiv.remove());
}