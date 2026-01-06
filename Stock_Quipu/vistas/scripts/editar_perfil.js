document.addEventListener("DOMContentLoaded", function () {
    const editForm = document.getElementById("edit-profile-form");

    editForm.addEventListener("submit", function (event) {
        event.preventDefault(); // Evita el envío por defecto

        const formData = new FormData(editForm);

        fetch("../php/editar-perfil.php", {
            method: "POST",
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert("Perfil actualizado correctamente");
                location.reload(); // Recargar la página para ver los cambios
            } else {
                alert("Error al actualizar: " + data.message);
            }
        })
        .catch(error => console.error("Error en la petición:", error));
    });
});
