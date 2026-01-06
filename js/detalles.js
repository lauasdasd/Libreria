document.addEventListener('DOMContentLoaded', async () => {
    const urlParams = new URLSearchParams(window.location.search);
    const idArticulo = urlParams.get('id_articulo');  // Cambié aquí para coincidir con el nombre del parámetro en la URL

    console.log('ID Articulo:', idArticulo);  // Agrega esto para verificar el ID

    const detalleArticulo = document.querySelector('.detalles-articulo');  // Cambié aquí

    if (!detalleArticulo) {
        console.error("Elemento con la clase 'detalles-articulo' no encontrado en el DOM.");
        return;
    }

    if (idArticulo) {
        try {
            const data = await obtenerDetalles(idArticulo);
            mostrarDetalles(data);
        } catch (error) {
            detalleArticulo.innerHTML = "<p>Error al cargar los detalles del artículo.</p>";
            console.error('Error al obtener los detalles:', error);
        }
    } else {
        detalleArticulo.innerHTML = "<p>ID de artículo no válido.</p>";
    }
});

async function obtenerDetalles(idArticulo) {
    try {
        const response = await fetch(`../Ajax/detalles.php?id_articulo=${idArticulo}`);
        const text = await response.text();  // Obtenemos la respuesta como texto
        console.log(text);  // Para ver qué devuelve realmente el servidor

        const data = JSON.parse(text);  // Intentamos parsear el texto como JSON

        if (data.error) {
            throw new Error(data.error);  // Si hay un error, lo lanzamos
        }

        return data;  // Si no hay error, retornamos los datos
    } catch (error) {
        console.error('Error al obtener los detalles:', error);
        throw error;  // Lanza el error para ser manejado más arriba
    }
}

function mostrarDetalles(data) {
    console.log(data);  // Agrega esta línea para inspeccionar los datos

    const detalleArticulo = document.querySelector('.detalles-articulo');
    
    if (!detalleArticulo) {
        console.error("Elemento con la clase 'detalles-articulo' no encontrado en el DOM.");
        return;
    }

    detalleArticulo.innerHTML = `

        <img src="/QUUIPU/Stock_quipu/files/articulos/${data.imagen}" alt="${data.titulo}">
        <h1>${data.titulo}</h1>
        <p><strong>Precio:</strong> $${data.precio}</p>
        
        ${data.idcategoria == 20 ? `
            <p><strong>Autor:</strong> ${data.autor}</p>
            <p><strong>Editorial:</strong> ${data.editorial}</p>
            <p><strong>Páginas:</strong> ${data.paginas}</p>
        ` : ''}

        ${data.idcategoria == 21 ? `
            <p><strong>Marca:</strong> ${data.marca}</p>
            <p><strong>Modelo:</strong> ${data.modelo}</p>
            <p><strong>Especificaciones:</strong> ${data.especificaciones}</p>
        ` : ''}

        <a href="#" class="btn-comprar">Comprar</a>
    `;
}
