<?php
define('ACCESS_ALLOWED', true);
require '../php/config.php';
require '../php/conexion.php';
require '../Ajax/clienteFunciones.php';

$user_id = $_GET['id'] ?? $_POST['user_id'] ?? '';
$token = $_GET['token'] ?? $_POST['token'] ?? '';

if ($user_id == '' || $token == '') {
    header("Location: index.php");
    exit;
}

$errors = [];

if (!verificaTokenRequest($user_id, $token, $pdo)) {
    echo "No se pudo verificar la información";
    exit;
}

if (!empty($_POST)) {

    $password = trim($_POST['password']);
    $repassword = trim($_POST['repassword']);

    if (esNulo([$user_id, $token, $password, $repassword])) {
        $errors[] = "Debe llenar todos los campos";
    }

    if (!validaPassword($password, $repassword)) {
        $errors[] = "Las contraseñas no coinciden";
    }

    if (count($errors) == 0) {
        $pass_hash = password_hash($password, PASSWORD_DEFAULT);
        if (actualizaPassword($user_id, $pass_hash, $pdo)) {
            $success_message = "Tu contraseña ha sido modificada correctamente. Serás redirigido a Iniciar Sesión.";
        } else {
            $errors[] = "Error al modificar la contraseña. Inténtalo nuevamente.";
        }
    }
}

include 'header.php';
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <link rel="stylesheet" href="../css/reset.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
<div class="container-g">
    <main class="form-login m-auto pt-4" style="max-width: 350px;">
        <h3 class="text-center mb-3">Cambiar contraseña</h3>

        <?php mostrarMensajes($errors); ?>

        <form action="reset_password.php" method="post" class="row g-3" autocomplete="off">

            <input type="hidden" name="user_id" value="<?= $user_id; ?>">
            <input type="hidden" name="token" value="<?= $token; ?>">

            <div class="form-floating">
                <input class="form-control form-control-sm" type="password" name="password" id="password" placeholder="Nueva Contraseña" required>
                <label for="password">Nueva Contraseña</label>
            </div>
            
            <div class="form-floating">
                <input class="form-control form-control-sm" type="password" name="repassword" id="repassword" placeholder="Confirmar Contraseña" required>
                <label for="repassword">Confirmar Contraseña</label>
            </div>

            <div class="d-grid gap-3 col-12 mt-2">
                <button type="submit" class="btn btn-primary btn-sm">Continuar</button>
            </div>
            
            <div class="col-12 text-center mt-2">
                <a href="mi_cuenta.php" id="recupera">Iniciar Sesión</a>
            </div>
        </form>
    </main>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<?php if (isset($success_message)) : ?>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        Swal.fire({
            icon: 'success',
            title: '¡Contraseña modificada!',
            text: '<?= $success_message ?>',
            showConfirmButton: false,
            timer: 3000
        }).then(() => {
            window.location.href = 'mi_cuenta.php';
        });
    </script>
<?php endif; ?>

<?php include 'footer.php'; ?>
</body>
</html>
