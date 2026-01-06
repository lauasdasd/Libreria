<?php
define('ACCESS_ALLOWED', true);
require '../php/config.php';
require '../php/conexion.php';
require '../Ajax/clienteFunciones.php';

$errors = [];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = trim($_POST['email']);

    if (esNulo([$email])) {
        $errors[] = "Debe llenar todos los campos";
    }

    if (!esEmail($email)) {
        $errors[] = "La dirección de correo no es válida";
    }

    if (count($errors) == 0) {
        if (emailExiste($email, $pdo)) {
            $sql = $pdo->prepare("SELECT usuario.idusuario, persona.nombre FROM usuario
                                  INNER JOIN persona ON usuario.idpersona = persona.idpersona
                                  WHERE persona.email = ? LIMIT 1");
            $sql->execute([$email]);
            $row = $sql->fetch(PDO::FETCH_ASSOC);

            if ($row) {
                $user_id = $row['idusuario'];
                $nombre = $row['nombre'];

                $token = solicitaPassword($user_id, $pdo);

                if ($token !== null) {
                    require '../php/Mailer.php';
                    $mailer = new Mailer();

                    $url = SITE_URL . "/tienda/reset_password.php?id=" . $user_id . "&token=" . $token;

                    $asunto = "Recuperar Contraseña - Quipu Books";
                    $cuerpo = "Estimado $nombre:<br>
                               Si has solicitado el cambio de tu contraseña, haz clic en el siguiente enlace: 
                               <br>
                               <a href='$url'>$url</a>.<br>
                               Si no hiciste esta solicitud, ignora este correo.";

                if ($mailer->enviarEmail($email, $asunto, $cuerpo)) {
                    $success_message = "Hemos enviado un correo electrónico a $email para restablecer tu contraseña.";
                } else {
                    $errors[] = "No se pudo enviar el correo. Inténtalo más tarde.";
                }

                } else {
                    $errors[] = "No se pudo enviar el correo. Inténtalo más tarde.";
                }
                            
                } else {
                    $errors[] = "Error al generar el token. Inténtalo nuevamente.";
                }
            }
        } else {
            $errors[] = "Error al modificar la contraseña. Inténtalo nuevamente.";
        }
        
    }


?>

<!DOCTYPE html>
<html lang="es">
    <?php include 'header.php'; ?>
    <head>
    </head>
    

    <div class="container-g">
        <div class="container">

            <main class="form-login m-auto pt-4">
                <h3>Recuperar contraseña</h3>
                
                <?php mostrarMensajes($errors); ?>
                
                <form action="recupera.php" method="post" class="row g-3" autocomplete="off">
                    <div class="form-floating">
                    <input class="form-control" type="email" name="email" id="email" placeholder="Correo Electrónico" required>
                    <label for="email"></label>
                </div>

                <div class="d-grid gap-3 col-12">
                    <button type="submit" class="btn btn-primary">Continuar</button>
                </div>
                
                <hr>
                <div class="col-12">
                    ¿Ya tienes cuenta? <a href="mi_cuenta.php" id="recupera">Inicia Sesion Aquí</a>
                </div>
            </form>
        </main>
    </div>
    </div>

    <br>
    <?php include 'footer.php'; ?>
    <?php if (isset($success_message)) : ?>
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
        <script>
            Swal.fire({
                icon: 'success',
                title: '¡Correo enviado!',
                text: '<?= $success_message ?>',
                showConfirmButton: false,
                timer: 3000
            }).then(() => {
                window.location.href = 'mi_cuenta.php';
            });
        </script>
    <?php endif; ?>

</html>