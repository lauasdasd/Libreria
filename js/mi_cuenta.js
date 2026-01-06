document.addEventListener("DOMContentLoaded", function () {
    // Botones de cambio de formulario
    const showRegisterBtn = document.getElementById("show-register-btn");
    const showLoginBtn = document.getElementById("show-login-btn");
    const loginFormContainer = document.getElementById("login-form-container");
    const registerFormContainer = document.getElementById("register-form-container");

    if (showRegisterBtn) {
        showRegisterBtn.addEventListener("click", function (event) {
            event.preventDefault();
            loginFormContainer.style.display = "none";
            registerFormContainer.style.display = "block";
        });
    }

    if (showLoginBtn) {
        showLoginBtn.addEventListener("click", function (event) {
            event.preventDefault();
            registerFormContainer.style.display = "none";
            loginFormContainer.style.display = "block";
        });
    }

    // FORMULARIO LOGIN
    const loginForm = document.getElementById("login-form");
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
                    location.reload();
                } else {
                    Swal.fire({
                        icon: "error",
                        title: "Error al iniciar sesión",
                        text: data.message,
                        confirmButtonColor: "#FF9934"
                    });
                }
            });
        });
    }

    // FORMULARIO REGISTRO
    const registerForm = document.getElementById("register-form");
    if (registerForm) {
        const termsCheckbox = registerForm.querySelector("input[type='checkbox']");
        const registerBtn = document.getElementById("register-btn");

        if (termsCheckbox && registerBtn) {
            termsCheckbox.addEventListener("change", () => {
                registerBtn.disabled = !termsCheckbox.checked;
            });
        }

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

            fetch("../Ajax/mi_cuenta.php", {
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
                Swal.fire({
                    icon: data.status === "success" ? "success" : "error",
                    title: data.status === "success" ? "Registro exitoso" : "Error al registrarse",
                    text: data.message,
                    confirmButtonColor: "#FF9934"
                }).then(() => {
                    if (data.status === "success") location.reload();
                });
            });
        });
    }

    // BOTÓN CERRAR SESIÓN
    const logoutBtn = document.getElementById("logout-btn");
    if (logoutBtn) {
        logoutBtn.addEventListener("click", function () {
            fetch("../Ajax/mi_cuenta.php", {
                method: "POST",
                body: new URLSearchParams({ action: "logout" })
            }).then(() => location.reload());
        });
    }
});
