<?php

define("SITE_URL", "");

if (!defined('ACCESS_ALLOWED')) {
    http_response_code(403);
    exit('Acceso no autorizado.');
}

define("MP_ACCESS_TOKEN", "");
define("MP_PUBLIC_KEY", "");
define("CURRENCY", "");
define("KEY_TOKEN", "");
define("MONEDA", "");

define("MAIL_HOST","");
define("MAIL_USER","");
define("MAIL_PASS","");
define("MAIL_PORT","");

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$num_cart = 0;
if(isset($_SESSION['carrito']['articulos'])){
    $num_cart = count($_SESSION['carrito']['articulos']);
}
?>