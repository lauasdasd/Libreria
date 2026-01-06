document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('form_cliente'); // Asegúrate de tener un formulario con id="form_cliente"

    form.addEventListener('submit', function(e) {
        e.preventDefault(); // Prevenimos el comportamiento por defecto del formulario

        // Recolectamos los datos del formulario
        const nombre = document.getElementById('nombre').value;
        const tipo_documento = document.getElementById('tipo_documento').value;
        const num_documento = document.getElementById('num_documento').value;
        const direccion = document.getElementById('direccion').value;
        const telefono = document.getElementById('telefono').value;
        const email = document.getElementById('email').value;
        const fecha_nac = document.getElementById('fecha_nac').value;


        // Validación simple (puedes agregar más validaciones)
        if (!nombre || !num_documento || !email) {
            alert("Por favor complete todos los campos obligatorios.");
            return;
        }

        // Enviar datos con Fetch (AJAX)
        fetch('../Ajax/guardar_cliente.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded'
            },
            body: new URLSearchParams({
                nombre: nombre,
                tipo_documento: tipo_documento,
                num_documento: num_documento,
                direccion: direccion,
                telefono: telefono,
                email: email,
                fecha_nac: fecha_nac
            })
        })
        .then(response => response.text()) // O recibes JSON si lo prefieres
        .then(data => {
            alert(data); // Muestra el mensaje de respuesta
            if (data.includes("exitosamente")) {
                form.reset(); // Limpiamos el formulario si el cliente se registró exitosamente
            }
        })
        .catch(error => {
            console.error('Error al registrar cliente:', error);
        });
    });
});