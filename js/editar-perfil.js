document.addEventListener("DOMContentLoaded", function () {
    const editForm = document.getElementById("edit-profile-form");

    editForm.addEventListener("submit", function (event) {
        event.preventDefault();

        const formData = new FormData(editForm);

        fetch("../php/editar-perfil.php", {
            method: "POST",
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Cerrar modal con Bootstrap
                const modal = bootstrap.Modal.getInstance(document.getElementById('editProfileModal'));
                modal.hide();

                // Mostrar mensaje con SweetAlert2
                Swal.fire({
                    icon: "success",
                    title: "Perfil actualizado",
                    text: "Los cambios se guardaron correctamente.",
                    showConfirmButton: false,
                    timer: 1800
                }).then(() => {
                    location.reload();
                });
            } else {
                Swal.fire({
                    icon: "error",
                    title: "Error",
                    text: data.message || "No se pudo actualizar el perfil.",
                    confirmButtonColor: "#FF9934"
                });
            }
        })
        .catch(error => {
            console.error("Error en la petición:", error);
            Swal.fire({
                icon: "error",
                title: "Error de conexión",
                text: "No se pudo conectar con el servidor.",
                confirmButtonColor: "#FF9934"
            });
        });
    });
});
