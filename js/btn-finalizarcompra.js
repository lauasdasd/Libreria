document.addEventListener('DOMContentLoaded', function() {
    const btnWhatsApp = document.getElementById('btn-whatsapp');
    const btnDescargarPDF = document.getElementById('btn-descargar-pdf');
    const formCliente = document.getElementById('form-datos'); // Formulario de datos del cliente
    const camposFormulario = ['nombre', 'direccion', 'email', 'telefono', 'num_documento']; // Campos a verificar

    // Función para verificar si todos los campos están completos
    function verificarCamposCompletos() {
        let camposCompletos = true;

        // Verificar si algún campo está vacío
        camposFormulario.forEach(campo => {
            const input = document.getElementById(campo);
            if (!input.value) {
                camposCompletos = false;
            }
        });

        // Activar o desactivar los botones en función de la validación
        if (btnWhatsApp && btnDescargarPDF) {
            btnWhatsApp.disabled = !camposCompletos;
            btnDescargarPDF.disabled = !camposCompletos;
        }
    }

    // Verificar campos al cargar la página y cuando los campos cambien
    camposFormulario.forEach(campo => {
        const input = document.getElementById(campo);
        input.addEventListener('input', verificarCamposCompletos); // Se ejecuta cada vez que un campo cambia
    });

    // Llamar a la función para verificar los campos al inicio
    verificarCamposCompletos();

    // Función para guardar los datos del cliente
    function guardarDatosCliente(datosCliente) {
        return fetch('../Ajax/guardar_cliente.php', { // El archivo PHP que guardará los datos
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded'
            },
            body: new URLSearchParams(datosCliente)
        })
        .then(response => response.text())
        .then(data => {
            if (data.includes('Cliente ya registrado.')) {
                return true;
            } else if (data.includes('Cliente registrado exitosamente.')) {
                return true;
            } else {
                alert(data);
                return false;
            }
        })
        .catch(error => {
            console.error('Error al guardar los datos del cliente:', error);
            return false;
        });
    }

    // Evento para finalizar compra por WhatsApp
    if (btnWhatsApp) {
        btnWhatsApp.addEventListener('click', function () {
            const nombre = document.getElementById('nombre').value;
            const direccion = document.getElementById('direccion').value;
            const email = document.getElementById('email').value;
            const telefono = document.getElementById('telefono').value;
            const num_documento = document.getElementById('num_documento').value;

            if (!nombre || !direccion || !email || !telefono || !num_documento) {
                alert("Por favor, complete todos los campos del formulario.");
                return;
            }

            const datosCliente = { nombre, direccion, email, telefono, num_documento };
            guardarDatosCliente(datosCliente);

            const carrito = JSON.parse(localStorage.getItem('carrito')) || [];
            let mensaje = `Hola, quiero finalizar mi compra con los siguientes productos:%0A`;
            mensaje += `Datos del Cliente:%0A`;
            mensaje += `Nombre: ${nombre}%0A`;
            mensaje += `Dirección: ${direccion}%0A`;
            mensaje += `Teléfono: ${telefono}%0A`;
            mensaje += `Correo: ${email}%0A`;
            mensaje += `%0A`;

            carrito.forEach(item => {
                mensaje += `- ${item.nombre} (Cantidad: ${item.cantidad}) - $${(item.precio * item.cantidad).toFixed(2)}%0A`;
            });

            const total = document.getElementById('total-compra').textContent;
            mensaje += `%0ATotal: $${total}`;

            window.open(`https://wa.me/543644657649?text=${mensaje}`, '_blank');
        });
    }

    // Evento para descargar la orden de compra en PDF
    if (btnDescargarPDF) {
        btnDescargarPDF.addEventListener('click', function () {
            const nombre = document.getElementById('nombre').value;
            const direccion = document.getElementById('direccion').value;
            const email = document.getElementById('email').value;
            const telefono = document.getElementById('telefono').value;
            const num_documento = document.getElementById('num_documento').value;

            if (!nombre || !direccion || !email || !telefono || !num_documento) {
                alert("Por favor, complete todos los campos del formulario.");
                return;
            }

            const datosCliente = { nombre, direccion, email, telefono, num_documento };
            guardarDatosCliente(datosCliente).then(() => {
                const carrito = JSON.parse(localStorage.getItem('carrito')) || [];
                if (carrito.length === 0) {
                    alert("El carrito está vacío.");
                    return;
                }

                const { jsPDF } = window.jspdf;
                const doc = new jsPDF();
                const img = new Image();
                img.src = '../media_quipu/logo.png';

                img.onload = function () {
                    const pageWidth = doc.internal.pageSize.width;
                    const pageHeight = doc.internal.pageSize.height;
                    doc.addImage(img, 'PNG', 10, 30, 60, 30); // Logo
                    doc.setFont("helvetica", "bold");
                    doc.setFontSize(16);
                    const recuadroAncho = 70;
                    const recuadroAlto = 15;
                    const recuadroX = (pageWidth - recuadroAncho) / 2;
                    const recuadroY = 15;
                    doc.rect(recuadroX, recuadroY, recuadroAncho, recuadroAlto);

                    const text = "ORDEN DE COMPRA";
                    const textWidth = doc.getTextWidth(text);
                    const centerX = recuadroX + (recuadroAncho / 2) - (textWidth / 2);
                    const centerY = recuadroY + (recuadroAlto / 2) + 2;
                    doc.text(text, centerX, centerY);

                    doc.line(recuadroX + (recuadroAncho / 2), recuadroY + recuadroAlto, recuadroX + (recuadroAncho / 2), 70);

                    const fechaEmision = new Date().toLocaleDateString();
                    const fechaVencimiento = new Date();
                    fechaVencimiento.setDate(fechaVencimiento.getDate() + 10);
                    const fechaVencimientoStr = fechaVencimiento.toLocaleDateString();

                    doc.setFontSize(12);
                    doc.text(`Fecha Emisión: ${fechaEmision}`, pageWidth - 70, 40);
                    doc.text(`Fecha Vencimiento: ${fechaVencimientoStr}`, pageWidth - 70, 50);

                    doc.setLineWidth(0.5);
                    doc.line(10, 70, pageWidth - 10, 70);

                    doc.setFont("helvetica", "normal");
                    doc.setFontSize(12);
                    doc.text(`Nombre: ${nombre}`, 10, 80);
                    doc.text(`Dirección: ${direccion}`, 10, 90);
                    doc.text(`Teléfono: ${telefono}`, 10, 100);
                    doc.text(`Correo: ${email}`, 10, 110);

                    doc.setLineWidth(0.5);
                    doc.line(10, 115, pageWidth - 10, 115);

                    const columnas = ["Producto", "Cantidad", "Precio Unit.", "Subtotal"];
                    const filas = carrito.map(item => [
                        item.nombre,
                        item.cantidad,
                        `$${parseFloat(item.precio).toFixed(2)}`,
                        `$${(item.cantidad * item.precio).toFixed(2)}`
                    ]);

                    doc.autoTable({
                        startY: 120,
                        head: [columnas],
                        body: filas,
                        theme: "grid",
                        headStyles: { fillColor: [255, 140, 0] },
                        alternateRowStyles: { fillColor: [240, 240, 240] },
                        styles: { fontSize: 10 }
                    });

                    const total = carrito.reduce((sum, item) => sum + (item.cantidad * item.precio), 0).toFixed(2);
                    doc.setFontSize(14);
                    doc.text(`Total a pagar: $${total}`, 140, doc.lastAutoTable.finalY + 15);

                    doc.save("Orden_compra.pdf");
                };

                img.onerror = function () {
                    console.warn("No se pudo cargar el logo. Generando PDF sin imagen.");
                    generarPDF(doc, carrito);
                };
            });
        });
    }

    function generarPDF(doc, carrito) {
        const pageWidth = doc.internal.pageSize.width;
        doc.setFont("helvetica", "bold");
        doc.setFontSize(16);
        doc.text("Orden de Compra", pageWidth / 2 - 40, 95);
        doc.setFontSize(12);
        doc.text(`Fecha: ${new Date().toLocaleDateString()}`, pageWidth - 50, 95);

        const columnas = ["Producto", "Cantidad", "Precio Unit.", "Subtotal"];
        const filas = carrito.map(item => [
            item.nombre,
            item.cantidad,
            `$${parseFloat(item.precio).toFixed(2)}`,
            `$${(item.cantidad * item.precio).toFixed(2)}`
        ]);

        doc.autoTable({
            startY: 105,
            head: [columnas],
            body: filas,
            theme: "grid",
            headStyles: { fillColor: [255, 140, 0] },
            alternateRowStyles: { fillColor: [240, 240, 240] },
            styles: { fontSize: 10 }
        });

        const total = carrito.reduce((sum, item) => sum + (item.cantidad * item.precio), 0).toFixed(2);
        doc.setFontSize(14);
        doc.text(`Total: $${total}`, 140, doc.lastAutoTable.finalY + 15);
        doc.save("orden_compra.pdf");
    }
});