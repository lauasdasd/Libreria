document.addEventListener("DOMContentLoaded", function () {
    const showRegisterBtn = document.getElementById("show-register-btn");
    const showLoginBtn = document.getElementById("show-login-btn");
    const loginFormContainer = document.getElementById("login-form-container");
    const registerFormContainer = document.getElementById("register-form-container");

    if (showRegisterBtn) {
        showRegisterBtn.addEventListener("click", function (event) {
            event.preventDefault();
            loginFormContainer.style.display = "none"; // Ocultar formulario de login
            registerFormContainer.style.display = "block"; // Mostrar formulario de registro
        });
    }

    if (showLoginBtn) {
        showLoginBtn.addEventListener("click", function (event) {
            event.preventDefault();
            registerFormContainer.style.display = "none"; // Ocultar formulario de registro
            loginFormContainer.style.display = "block"; // Mostrar formulario de login
        });
    }

    const loginForm = document.getElementById("login-form");
    const registerForm = document.getElementById("register-form");

    if (loginForm) {
        loginForm.addEventListener("submit", function (event) {
            event.preventDefault();
            let login = document.getElementById("login").value;
            let clave = document.getElementById("clave").value;

            fetch("../Ajax/mi_cuenta.php", {
                method: "POST",
                body: new URLSearchParams({ action: "login", login, clave }),
                headers: { "Content-Type": "application/x-www-form-urlencoded" }
            })
            .then(res => res.json())
            .then(data => {
                if (data.status === "success") {
                    location.reload(); // Recarga la página para actualizar la sesión
                } else {
                    alert(data.message);
                }
            });
        });
    }

    if (registerForm) {
        registerForm.addEventListener("submit", function (event) {
            event.preventDefault();
            let nombre = document.getElementById("nombre").value;
            let tipo_documento = document.getElementById("tipo-documento").value;
            let num_documento = document.getElementById("num-documento").value;
            let direccion = document.getElementById("direccion").value;
            let telefono = document.getElementById("telefono").value;
            let email = document.getElementById("email").value;
            let fecha_nac = document.getElementById("fecha_nac").value;
            let login = document.getElementById("login-register").value;
            let clave = document.getElementById("clave-register").value;

            fetch("../../Ajax/mi_cuenta.php", {
                method: "POST",
                body: new URLSearchParams({ 
                    action: "register",
                    nombre,
                    tipo_documento,
                    num_documento,
                    direccion,
                    telefono,
                    email,
                    fecha_nac,
                    cargo: "cliente",
                    login,
                    clave,
                    condicion: "1"
                }),
                headers: { "Content-Type": "application/x-www-form-urlencoded" }
            })
            .then(res => res.json())
            .then(data => {
                alert(data.message);
                if (data.status === "success") location.reload();
            });
        });
    }

    if (logoutBtn) {
        logoutBtn.addEventListener("click", function () {
            fetch("../../Ajax/mi_cuenta.php", {
                method: "POST",
                body: new URLSearchParams({ action: "logout" })
            }).then(() => location.reload());
        });
    }

});