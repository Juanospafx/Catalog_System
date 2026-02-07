<?php
session_start();
require_once "core/autoload.php";

if (!isset($_SESSION["admin_id"])) {
    Core::redir("./");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] === "POST" && !empty($_POST)) {
    foreach ($_POST as $key => $value) {
        $key   = trim($key);
        $value = trim($value);

        // Solo asegúrate de que la clave no esté vacía
        if ($key !== '') {
            ConfigurationData::updateValFromName($key, $value);
        }
    }
}

// Redirige a donde tú quieras después de guardar pagos:
Core::redir("./?view=payment_settings");
exit;
