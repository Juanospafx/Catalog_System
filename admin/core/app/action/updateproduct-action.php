<?php
// updateproduct-action.php

// Asegúrate de que viene el ID del producto
if (!isset($_POST["id"])) {
    die("ID de producto no enviado.");
}

// Puedes usar este patrón: o bien reconstruir el objeto,
// o, mejor aún, traerlo de la BD si tu PostData tiene ese método:
$product = PostData::getById($_POST["id"]);
if (!$product) {
    die("Producto no encontrado.");
}

// Actualizar campos básicos de forma explícita
$product->id          = (int)$_POST["id"];
$product->code        = isset($_POST['code']) ? trim($_POST['code']) : $product->code;
$product->name        = isset($_POST['name']) ? trim($_POST['name']) : $product->name;
$product->description = isset($_POST['description']) ? trim($_POST['description']) : $product->description;

// Categoría (nullable)
if (isset($_POST["category_id"]) && $_POST["category_id"] !== "") {
    $product->category_id = (int)$_POST["category_id"];
} else {
    $product->category_id = null;
}

// Flags
$product->is_public   = isset($_POST["is_public"])   ? 1 : 0;
$product->is_featured = isset($_POST["is_featured"]) ? 1 : 0;

// ------------------ IMAGEN (solo si hay archivo) ------------------ //
if (isset($_FILES['image']) && is_uploaded_file($_FILES['image']['tmp_name'])) {

    // Aseguramos que el directorio exista
    $url = "storage/products/";
    if (!is_dir($url)) {
        mkdir($url, 0777, true);
    }

    $handle = new Upload($_FILES['image']);
    if ($handle->uploaded) {
        $handle->Process($url);

        // Guardar nombre de archivo en el modelo
        $product->image = $handle->file_dst_name;

        // Si tu modelo tiene lógica específica de actualización de imagen:
        if (method_exists($product, 'update_image')) {
            $product->update_image();
        }
    }
}
// ----------------------------------------------------------------- //

// Actualizar resto de campos en BD
$product->update();

// Marcar en sesión para mostrar el mensaje en la vista
$_SESSION["product_updated"] = 1;

// Redirigir de vuelta al formulario de edición
Core::redir("index.php?view=editproduct&product_id=" . $product->id);
