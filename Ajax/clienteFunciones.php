<?php

function esNulo(array $parametros)
{
    foreach ($parametros as $parametro) {
        if (strlen(trim($parametro)) < 1) {
            return true;
        }
    }
    return false;
}

function esEmail($email)
{
    return filter_var($email, FILTER_VALIDATE_EMAIL) ? true : false;
}

function validaPassword($password, $repassword)
{
    return strcmp($password, $repassword) === 0;
}

function generarToken()
{
    return md5(uniqid(mt_rand(), false));
}

function registraPersona(array $datos, $pdo) 
{
    $sql = $pdo->prepare("INSERT INTO persona (tipo_persona, nombre, tipo_documento, num_documento, direccion, telefono, email) VALUES ('Cliente', ?, 'DNI', ?, '', ?, ?)");
    if ($sql->execute($datos)) {
        return $pdo->lastInsertId();
    }
    return 0;
}

function registraUsuario(array $datos, $pdo)
{
    $sql = $pdo->prepare("INSERT INTO usuario (idpersona, tipo_documento, num_documento, nombre, login, clave, cargo, token, condicion) VALUES (?, 'DNI', ?, ?, ?, ?, 'Cliente', ?, 1)");
    if ($sql->execute($datos)){
        return $pdo->lastInsertId();
    }
    return 0;
}

function usuarioExiste($usuario, $pdo) 
{
    $sql = $pdo->prepare("SELECT idusuario FROM usuario WHERE login = ? LIMIT 1");
    $sql->execute([$usuario]);
    return $sql->fetchColumn() > 0;
}

function emailExiste($email, $pdo) 
{
    $sql = $pdo->prepare("SELECT idpersona FROM persona WHERE email = ? LIMIT 1");
    $sql->execute([$email]);
    return $sql->fetchColumn() > 0;
}


function mostrarMensajes(array $errors)
{
    if (count($errors) > 0) {
        echo '<div class="alert alert-warning alert-dismissible fade show" role="alert"><ul>';
        foreach ($errors as $error) {
            echo '<li>' . $error . '</li>';
        }
        echo '</ul>';
        echo '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>';
    }
}
/* para validar correo y cuenta
function validaToken($id, $token, $con)
{
    $msg = "";
    $sql = $con->prepare("SELECT idusuario FROM usuario WHERE idusuario = ? AND token_recuperacion = ? LIMIT 1");
    $sql->execute([$id, $token]);
    if ($sql->fetchColumn() > 0) {
        if (activarUsuario($id, $con)) {
            $msg = "Cuenta activada.";
        } else {
            $msg = "Error al activar cuenta.";
        }
    } else {
        $msg = "No existe el registro de la persona.";
    }
    return $msg;
}
*/
function activarUsuario($id, $pdo)
{
    $sql = $pdo->prepare("UPDATE usuario SET condicion = 1, token_recuperacion = '' WHERE idusuario = ?");
    return $sql->execute([$id]);
}


function login($usuario, $password, $con, $proceso)
{
    $sql = $con->prepare("SELECT idusuario, login, clave, idpersona FROM usuario WHERE login LIKE ? LIMIT 1");
    $sql->execute([$usuario]);
    if ($row = $sql->fetch(PDO::FETCH_ASSOC)) {
        if (esActivo($usuario, $con)) {
            if (password_verify($password, $row['clave'])) {
                $_SESSION['user_id'] = $row['idusuario'];
                $_SESSION['user_name'] = $row['login'];
                $_SESSION['user_persona'] = $row['idpersona'];
                if ($proceso == 'pago') {
                    header("Location: checkout.php");
                } else {
                    header("Location: index.php");
                }
                exit;
            }
        } else {
            return 'El usuario no ha sido activado.';
        }
    }
    return 'El usuario y/o contraseña son incorrectos.';
}

function esActivo($usuario, $con)
{
    return true;
}

function solicitaPassword($user_id, $pdo)
{
    $token = generarToken();
    $sql = $pdo->prepare("UPDATE usuario SET token_recuperacion=?, token_expira=DATE_ADD(NOW(), INTERVAL 1 HOUR) WHERE idusuario = ?");
    if ($sql->execute([$token, $user_id])) {
        return $token;
    }
    return null;
}

function verificaTokenRequest($user_id, $token, $pdo)
{
    $sql = $pdo->prepare("SELECT idusuario FROM usuario WHERE idusuario = ? AND token_recuperacion = ? AND token_expira > NOW() LIMIT 1");
    $sql->execute([$user_id, $token]);
    return $sql->fetchColumn() > 0;
}

function actualizaPassword($user_id, $password, $pdo)
{
    $sql = $pdo->prepare("UPDATE usuario SET clave = ?, token_recuperacion = '', token_expira = NULL WHERE idusuario = ?");
    return $sql->execute([$password, $user_id]);
}
