function mostrarArticulos() {
    fetch('/public/get_articulos.php')
        .then(response => response.json())
        .then(articulos => {
            articulos.sort((a, b) => a.nombre.localeCompare(b.nombre));
            const lista = document.querySelector('.articulos_lista');
            lista.innerHTML = '';
            articulos.forEach(articulo => {
                const item = document.createElement('div');
                const idarticulo = document.createElement('div');
                const nombrearticulo = document.createElement('div');
                const descripcionart = document.createElement('div');
                const cantidadart = document.createElement('div');
                const precioart = document.createElement('div');
                const fechaart = document.createElement('div');
                const eliminarart = document.createElement('button');
                const editarart = document.createElement('button');
                const agregarart = document.createElement('button');
                item.className = 'articulo';
                idarticulo.className = 'idarticulo';
                idarticulo.innerHTML = articulo.id;
                nombrearticulo.className = 'nombrearticulo';
                nombrearticulo.innerHTML = articulo.nombre;
                descripcionart.className = 'descripcionart';
                descripcionart.innerHTML = articulo.descripcion;
                cantidadart.className = 'cantidadart';
                cantidadart.innerHTML = articulo.cantidad;
                precioart.className = 'precioart';
                precioart.innerHTML = `$${articulo.precio}`;
                fechaart.className = 'fechaart';
                fechaart.innerHTML = articulo.fecha_ingreso;
                eliminarart.innerHTML = 'Eliminar';
                eliminarart.classList = 'eliminarart';
                agregarart.innerHTML = 'Agregar';
                agregarart.classList = 'agregarart';
                editarart.innerHTML = 'Editar';
                editarart.classList = 'editarart';
                eliminarart.dataset.articuloid = articulo.id;
                editarart.dataset.articuloid = articulo.id;
                agregarart.dataset.articuloid = articulo.id;
                idarticulo.dataset.proveedorId = articulo.proveedor_id;
                idarticulo.dataset.categoriaId = articulo.categoria_id;
                item.appendChild(idarticulo);
                item.appendChild(nombrearticulo);
                item.appendChild(descripcionart);
                item.appendChild(cantidadart);
                item.appendChild(precioart);
                item.appendChild(fechaart);
                item.appendChild(agregarart);
                item.appendChild(eliminarart);
                item.appendChild(editarart);
                lista.appendChild(item);

            });
            agregarEventosBotones();
        })
        .catch(error => console.error('Error:', error));
}
document.addEventListener('DOMContentLoaded', mostrarArticulos);
function agregarEventosBotones() {
    const botonesEliminar = document.querySelectorAll('.eliminarart');
    const botonesEditar = document.querySelectorAll('.editarart');
    const botonesAgregar = document.querySelectorAll('.agregarart');

    botonesEliminar.forEach(boton => {
        boton.addEventListener('click', eliminarArticulo);
    });

    botonesEditar.forEach(boton => {
        boton.addEventListener('click', editarArticulo);
    });
    botonesAgregar.forEach(boton => {
        boton.addEventListener('click', agregarCantidad);
    });

}
function eliminarArticulo(event) {
    const articuloId = event.target.getAttribute('data-articuloid');
    if (confirm("¿Estás seguro de que deseas eliminar este artículo?")) {
        fetch('/api/articulos.php', {
            method: 'DELETE',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({ id: articuloId })
        })
            .then(response => {
                if (response.ok) {
                    mostrarArticulos();
                } else {
                    throw new Error('Error al eliminar el artículo');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('No se pudo eliminar el artículo. Intenta de nuevo.');
            });
    }
}
function editarArticulo(event) {
    const articuloId = event.target.getAttribute('data-articuloid');
    const nuevacantidad = prompt("Cantidad:");
    const nuevoprecio = prompt("Precio:");

    if (nuevacantidad && nuevoprecio) {
        fetch(`/api/articulos.php`, {
            method: 'PUT',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({
                cantidad: nuevacantidad,
                precio: nuevoprecio,
                id: articuloId
            }),
        })
            .then(response => {
                if (response.ok) {
                    mostrarArticulos();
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
function agregarCantidad(event) {
    const articuloId = event.target.getAttribute('data-articuloid');
    const cantidadAAgregar = prompt("¿Cuántas unidades deseas agregar?");

    if (cantidadAAgregar && !isNaN(cantidadAAgregar) && cantidadAAgregar > 0) {
        fetch(`/api/articulos.php`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({
                id: articuloId,
                cantidad: parseInt(cantidadAAgregar)
            }),
        })
            .then(response => {
                if (response.ok) {
                    mostrarArticulos();
                } else {
                    throw new Error('Error al agregar cantidad');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('No se pudo agregar la cantidad. Intenta de nuevo.');
            });
    } else {
        alert("Por favor, ingresa un número válido.");
    }
}
function filtrar() {
    const proveedorSelect = document.getElementById('articuloproveedor');
    const proveedorId = proveedorSelect.value;
    const categoriaSelect = document.getElementById('articulocategoria');
    const categoriaId = categoriaSelect.value;
    const buscador = document.getElementById('buscador');
    const query = buscador.value;
    const lista = document.querySelector('.articulos_lista');
    const articulos = lista.childNodes;

    articulos.forEach(articulo => {
        const articuloProveedorId = articulo.querySelector('.idarticulo').dataset.proveedorId;
        const articuloCategoriaId = articulo.querySelector('.idarticulo').dataset.categoriaId;
        if (((proveedorId === '' || articuloProveedorId === proveedorId) && (categoriaId === '' || articuloCategoriaId === categoriaId)) && (articulo.querySelector('.nombrearticulo').textContent.toLowerCase().includes(query) ||
            articulo.querySelector('.descripcionart').textContent.toLowerCase().includes(query))) {
            articulo.style.display = "";
        } else {
            articulo.style.display = "none";
        }
    });
}
document.getElementById('buscador').addEventListener('input', filtrar);
document.getElementById('articuloproveedor').addEventListener('change', filtrar);
document.getElementById('articulocategoria').addEventListener('change', filtrar);
mostrarArticulos();