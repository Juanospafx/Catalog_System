<?php
session_start();
require_once "core/autoload.php"; 

// ✅ Cargar `Session.php` y `UserData.php` si no están cargados
if (!class_exists("Session")) {
    require_once __DIR__ . "core/controller/Session.php";
}

if (!class_exists("UserData")) {
    require_once __DIR__ . "/admin/core/app/model/UserData.php";
}

// ✅ Si el usuario ya está logueado, redirigirlo al dashboard correspondiente
if (Session::issetUID()) {
    if (Session::hasRole("Administrador")) {
        header("Location: admin/");
    } else {
        header("Location: /katalog-master/katalog-master/");
    }
    exit;
}

$error = null;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST["username"];
    $password = $_POST["password"];

    // Buscar usuario en la base de datos
    $user = UserData::getByUsername($username);

    if ($user && sha1(md5($password)) == $user->password) {
        // ✅ Regenerar la sesión para evitar que se comparta entre diferentes usuarios en el mismo navegador
        session_regenerate_id(true);

        // ✅ Guardar usuario en sesión
        $_SESSION["user_id"] = $user->id;
        $_SESSION["roles"] = UserData::getRolesByUserId($user->id);

        if (empty($_SESSION["roles"])) {
            $error = "No tienes permisos para acceder.";
            session_destroy(); // Eliminar la sesión si no tiene permisos
        } else {
            // ✅ Redirigir correctamente según el rol
            if (Session::hasRole("Administrador")) {
                header("Location: admin/");
            } else {
                header("Location: /katalog-master/katalog-master/");
            }
            exit;
        }
    } else {
        $error = "Usuario o contraseña incorrectos.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login | Brigtronix</title>
    <link rel="stylesheet" href="plugins/bootstrap/css/bootstrap.min.css">
    <style>
        /* Centrar el formulario en la pantalla */
        html, body {
            height: 100%;
            margin: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #f1f2f7;
            font-family: Arial, sans-serif;
        }

        /* Contenedor del login */
        .login-container {
            width: 360px;
            padding: 20px;
            background: white;
            border-radius: 8px;
            box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.1);
            text-align: center;
        }

        /* Estilos para el título */
        .login-container h2 {
            font-size: 26px;
            font-weight: bold;
            margin-bottom: 10px;
        }

        .login-container p {
            font-size: 14px;
            color: #777;
            margin-bottom: 20px;
        }

        /* Estilo para inputs */
        .login-container input {
            width: 90%;
            padding: 10px;
            margin: 10px 0;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 14px;
        }

        /* Botón de acceso */
        .btn-access {
            width: 100%;
            padding: 10px;
            background: #5bc0de;
            color: white;
            font-size: 16px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        .btn-access:hover {
            background: #31b0d5;
        }

        /* Mensaje de error */
        .alert-danger {
            font-size: 14px;
            margin-top: 10px;
            padding: 10px;
        }
    </style>
</head>
<body>

<div class="login-container">
    <h2>Welcome</h2>
    <p>Login</p>

    <?php if ($error): ?>
        <div class="alert alert-danger"><?php echo $error; ?></div>
    <?php endif; ?>

    <form method="post" action="login.php">
        <input type="text" name="username" placeholder="User" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit" class="btn-access">Access</button>
    </form>
</div>

</body>
</html>
