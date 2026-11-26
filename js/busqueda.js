
document.addEventListener('DOMContentLoaded', () => {

    const formulario = document.querySelector('#form-busqueda');
    const input = document.querySelector('#busqueda');
    const resultados = document.querySelector('#resultados');

    if (!formulario || !input || !resultados) {
        return;
    }

    formulario.addEventListener('submit', async (e) => {
        e.preventDefault();

        const texto = input.value.trim();

        resultados.innerHTML = '<p>Buscando servicios...</p>';

        try {
            const respuesta = await fetch(
                `../Api/buscar_servicios.php?q=${encodeURIComponent(texto)}`
            );

            if (!respuesta.ok) {
                throw new Error('Error al consultar los servicios.');
            }

            const datos = await respuesta.json();

            if (datos.status !== 'success') {
                throw new Error(datos.message || 'No se pudo realizar la búsqueda.');
            }

            resultados.innerHTML = '';

            if (datos.data.length === 0) {
                resultados.innerHTML = '<p>No se encontraron servicios.</p>';
                return;
            }

            datos.data.forEach(servicio => {
                const articulo = document.createElement('article');

                const nombre = document.createElement('h3');
                nombre.textContent = servicio.nombre;

                const descripcion = document.createElement('p');
                descripcion.textContent = servicio.descripcion;

                const precio = document.createElement('p');
                precio.textContent = `Precio: $${servicio.precio}`;

                articulo.appendChild(nombre);
                articulo.appendChild(descripcion);
                articulo.appendChild(precio);

                resultados.appendChild(articulo);
            });

        } catch (error) {
            resultados.innerHTML =
                '<p>Ocurrió un error al buscar los servicios. Intentá nuevamente.</p>';

            console.error(error);
        }
    });

});
