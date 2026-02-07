<?php
session_start();
require_once "core/autoload.php";

if (!isset($_SESSION["admin_id"])) {
    Core::redir("./");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] === "POST" && !empty($_POST)) {

    // DEBUG: ver qué llega del formulario
    file_put_contents("debug_updatesettings.txt",
        date("Y-m-d H:i:s")."\n".print_r($_POST, true)."\n\n",
        FILE_APPEND
    );

    foreach ($_POST as $key => $value) {
        $key   = trim($key);
        $value = trim($value);

        if ($key !== '') {
            ConfigurationData::updateValFromName($key, $value);
        }
    }
}

Core::redir("index.php?view=settings");
exit;
