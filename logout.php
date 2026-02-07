<?php
session_start();
require_once "core/autoload.php"; 

// ✅ Guardar el carrito antes de destruir la sesión
if (isset($_SESSION["cart"])) {
    setcookie("cart", json_encode($_SESSION["cart"]), time() + (86400 * 30), "/"); // Guardar carrito por 30 días
}

// ✅ Eliminar solo la sesión del usuario, pero NO el carrito
Session::unsetUID();
unset($_SESSION["user_id"]);
unset($_SESSION["user_name"]);

// ❌ NO usar session_destroy() porque borra TODAS las variables de sesión

// Redirigir al login
header("Location: login.php");
exit;
