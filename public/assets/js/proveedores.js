function mostrarproveedores() {
    fetch('/public/get_proveedores.php?format=json')
        .then(response => response.json())
        .then(proveedores => {
            proveedores.sort((a, b) => a.nombre.localeCompare(b.nombre));
            const lista = document.querySelector('.proveedores_lista');
            lista.innerHTML = '';
            proveedores.forEach(proveedor => {
                const item = document.createElement('div');
                const idproveedor = document.createElement('div');
                const nombreproveedor = document.createElement('div');
                const contactoproveedor = document.createElement('div');
                const editarprove = document.createElement('button');
                item.className = 'proveedor';
                idproveedor.className = 'idproveedor';
                idproveedor.innerHTML = proveedor.id;
                nombreproveedor.className = 'nombreproveedor';
                nombreproveedor.innerHTML = proveedor.nombre;
                contactoproveedor.className = 'contactoprov';
                contactoproveedor.innerHTML = proveedor.contacto;
                editarprove.innerHTML = 'Editar';
                editarprove.classList = 'editarprove';
                editarprove.dataset.proveedorid = proveedor.id;
                item.appendChild(idproveedor);
                item.appendChild(nombreproveedor);
                item.appendChild(contactoproveedor);
                item.appendChild(editarprove);
                lista.appendChild(item);

            });
            agregarEventoBoton();
        })
        .catch(error => console.error('Error:', error));
}
function agregarEventoBoton() {
    const botonesEditar = document.querySelectorAll('.editarprove');
    botonesEditar.forEach(boton => {
        boton.addEventListener('click', editarProveedor);
    });


}
function editarProveedor(event) {
    const proveedorId = event.target.getAttribute('data-proveedorid');
    const nuevocontacto = prompt("Contacto nuevo:");

    if (nuevocontacto) {
        fetch(`/api/proveedor.php`, {
            method: 'PUT',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({
                contacto: nuevocontacto,
                id: proveedorId
            }),
        })
            .then(response => {
                if (response.ok) {
                    mostrarproveedores();
                } else {
                    throw new Error('Error al actualizar el artículo');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('No se pudo actualizar el artículo. Intenta de nuevo.');
            });
    }
}
document.addEventListener('DOMContentLoaded', mostrarproveedores);