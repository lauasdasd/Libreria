        
        document.addEventListener('DOMContentLoaded', function () {
            mostrarCarritoResumen(); // Cargar el carrito cuando la página esté lista
        });

        // Escuchar el evento personalizado 'carritoActualizado'
        document.addEventListener('carritoActualizado', function () {
            mostrarCarritoResumen();
        });


        // Obtenemos los contenedores y los botones
        const formularioDatos = document.getElementById('formulario-datos');
        const container = document.querySelector('.container-g');

        document.addEventListener('DOMContentLoaded', function() {
            const btnMercadoPago = document.getElementById('btn-mercadopago');
            const btnWhatsApp = document.getElementById('btn-whatsapp');
            const btnDescargarPDF = document.getElementById('btn-descargar-pdf');
            const formCliente = document.getElementById('form-datos'); // Formulario de datos del cliente
            const checkboxTerminos = document.getElementById('checkbox-terminos');
            const camposFormulario = ['nombre', 'direccion', 'email', 'telefono', 'num_documento']; // Campos a verificar

            // Función para verificar si todos los campos están completos
            function verificarCamposCompletos() {
                let camposCompletos = camposFormulario.every(campo => {
                    const input = document.getElementById(campo);
                    return input && input.value.trim() !== '';
                });

                // Si el checkbox existe (es decir, el usuario NO está logueado), verificar si está marcado
                if (checkboxTerminos) {
                    camposCompletos = camposCompletos && checkboxTerminos.checked;
                }
                btnMercadoPago.disabled = !camposCompletos;
                btnWhatsApp.disabled = !camposCompletos;
                btnDescargarPDF.disabled = !camposCompletos;
            }

            // Verificar al cargar
            verificarCamposCompletos();

            // Verificar cuando cambia un campo
            camposFormulario.forEach(campo => {
                const input = document.getElementById(campo);
                if (input) {
                    input.addEventListener('input', verificarCamposCompletos);
                }
            });

            // Verificar cuando se marca/desmarca el checkbox (si existe)
            if (checkboxTerminos) {
                checkboxTerminos.addEventListener('change', verificarCamposCompletos);
            }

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
        if (btnMercadoPago) {
            btnMercadoPago.addEventListener('click', async function () {
                const nombre = document.getElementById('nombre').value;
                const direccion = document.getElementById('direccion').value;
                const email = document.getElementById('email').value;
                const telefono = document.getElementById('telefono').value;
                const num_documento = document.getElementById('num_documento').value;

                const datosCliente = { nombre, direccion, email, telefono, num_documento };
                const guardado = await guardarDatosCliente(datosCliente);

                if (!guardado) return;

                const carrito = JSON.parse(localStorage.getItem('carrito')) || [];

                const response = await fetch('../Ajax/crear_preferencia.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ 
                        carrito,
                        nombre,
                        direccion,
                        email,
                        telefono,
                        num_documento
                    })
                });


                const result = await response.json();

                if (result.init_point) {
                    window.location.href = result.init_point; // Redirige a Mercado Pago
                } else {
                    alert("Error al generar la preferencia de Mercado Pago");
                }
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

                    window.open(`https://wa.me/xxxxx?text=${mensaje}`, '_blank');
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
                        img.src = '../Stock_Quipu/media_quipu/logo.png.png';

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
                            // Verificamos que la posición final no se salga de la hoja
                            let posY = doc.lastAutoTable.finalY + 25;
                            if (posY > 270) {
                                doc.addPage(); // Añade nueva página si se pasa del límite
                                posY = 30; // Nueva posición en la nueva página
                            }

                            // Pie de página legal
                            doc.setFontSize(9);
                            doc.setTextColor(100);
                            const legalText = [
                                "Esta orden de compra no constituye una factura ni confirma una transacción completada.",
                                "Debe ser presentada en el local comercial para efectuar el medio y forma de pago para poder retirar los productos."
                            ];
                            legalText.forEach(linea => {
                                doc.text(linea, 10, posY);
                                posY += 5;
                            });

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
                // Verificamos que la posición final no se salga de la hoja
                let posY = doc.lastAutoTable.finalY + 25;
                if (posY > 270) {
                    doc.addPage(); // Añade nueva página si se pasa del límite
                    posY = 30; // Nueva posición en la nueva página
                }

                // Pie de página legal
                doc.setFontSize(9);
                doc.setTextColor(100);
                const legalText = [
                    "Esta orden de compra no constituye una factura ni confirma una transacción completada.",
                    "Debe ser presentada en el local comercial para efectuar el pago y retirar los productos."
                ];
                legalText.forEach(linea => {
                    doc.text(linea, 10, posY);
                    posY += 5;
                });

                doc.save("orden_compra.pdf");
            }
        });

        // Función para mostrar el resumen del carrito en la página de finalizar compra
        function mostrarCarritoResumen() {
            let carrito = JSON.parse(localStorage.getItem('carrito')) || [];
            const listaCarrito = document.getElementById('lista-carrito');
            const totalCompra = document.getElementById('total-compra');

            // Limpiar el contenido anterior
            listaCarrito.innerHTML = '';

            let total = 0;

            carrito.forEach(item => {
                // Crear contenedor del item
                const itemContainer = document.createElement('div');
                itemContainer.className = 'carrito-item';

                // Crear y configurar elementos para nombre, cantidad y precio
                const nombre = document.createElement('span');
                nombre.className = 'carrito-nombre';
                nombre.textContent = item.nombre;

                const cantidad = document.createElement('span');
                cantidad.className = 'carrito-cantidad';
                cantidad.textContent = `Cantidad: ${item.cantidad}`;

                const precio = document.createElement('span');
                precio.className = 'carrito-precio';
                precio.textContent = `Precio: $${(item.precio * item.cantidad).toFixed(2)}`;

                // Agregar los elementos al contenedor del item
                itemContainer.appendChild(nombre);
                itemContainer.appendChild(cantidad);
                itemContainer.appendChild(precio);

                // Agregar el contenedor del item a la lista del carrito
                listaCarrito.appendChild(itemContainer);

                // Sumar al total
                total += item.precio * item.cantidad;
            });

            // Mostrar el total en el elemento correspondiente
            totalCompra.textContent = total.toFixed(2);
        }
