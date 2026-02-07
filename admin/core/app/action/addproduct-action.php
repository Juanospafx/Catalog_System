<?php
// addproduct-action.php

// Crear nueva instancia del modelo
$product = new PostData();

// 1. Campos básicos desde el formulario
$product->code        = isset($_POST['code']) ? trim($_POST['code']) : '';
$product->name        = isset($_POST['name']) ? trim($_POST['name']) : '';
$product->description = isset($_POST['description']) ? trim($_POST['description']) : '';

// 2. Categoría (nullable)
$product->category_id = !empty($_POST['category_id'])
    ? (int)$_POST['category_id']
    : null;

// 3. Flags booleanas
$product->is_public    = isset($_POST["is_public"]) ? 1 : 0;
$product->in_existence = isset($_POST["in_existence"]) ? 1 : 0;
$product->is_featured  = isset($_POST["is_featured"]) ? 1 : 0;

// 4. short_name aleatorio (código interno)
$alphabeth = "abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWYZ1234567890_-";
$code = "";
for ($i = 0; $i < 11; $i++) {
    $code .= $alphabeth[rand(0, strlen($alphabeth) - 1)];
}
$product->short_name = $code;

// 5. Imagen (solo si se sube archivo)
if (isset($_FILES['image']) && is_uploaded_file($_FILES['image']['tmp_name'])) {

    // Nos aseguramos de que exista el directorio destino
    $url = "storage/products/";
    if (!is_dir($url)) {
        mkdir($url, 0777, true);
    }

    $handle = new Upload($_FILES['image']);
    if ($handle->uploaded) {
        $handle->Process($url);

        // Nombre final de archivo
        $product->image = $handle->file_dst_name;
    }
}

// 6. Guardar en BD
$product->add();

// 7. Redirigir al listado
Core::redir("index.php?view=posts");
