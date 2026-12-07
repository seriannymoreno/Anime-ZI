<?php
session_start();
include("../php/conex.php");

// Configuración del directorio para subir las imágenes
$target_dir = __DIR__ . "/uploads_images";
if (!is_dir($target_dir)) {
    mkdir($target_dir, 0755, true);
}

// Manejar la subida de archivos
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (!isset($_SESSION['u_id'])) {
        echo "<script>alert('Debes iniciar sesión para realizar el pedido.'); window.location='../paginas/registro.html';</script>";
        exit();
    }

    $direccion = $_POST['address'] ?? '';
    $diseno = $_POST['design'] ?? '';
    $textoPersonalizado = $_POST['custom-text'] ?? '';
    $fuenteTexto = $_POST['fuentetext'] ?? '';
    $qrAnimacion = $_POST['qr-number'] ?? '';
    $talla = $_POST['size'] ?? '';
    $codigoDescuento = $_POST['codigoDescuento'] ?? '';
    $cantidad = (int)($_POST['quantity'] ?? 1);
    $precioTotal = $_POST['total-price'] ?? '0';
    $id_usuario = (int)$_SESSION['u_id'];

    // Procesar la imagen subida
    if (isset($_FILES['product_image']) && $_FILES['product_image']['error'] === UPLOAD_ERR_OK) {
        $safeName = time() . "_" . preg_replace('/[^A-Za-z0-9._-]/', '_', basename($_FILES["product_image"]["name"]));
        $target_file = $target_dir . "/" . $safeName;
        if (!move_uploaded_file($_FILES["product_image"]["tmp_name"], $target_file)) {
            die("Error al subir el archivo.");
        }
        $urlImagen = "../php/uploads_images/" . $safeName;
    } else {
        die("No se ha subido ningún archivo o ha ocurrido un error.");
    }

    $sql = "INSERT INTO pedido_personalizado (id_usuario, direccion, diseño, texto_personalizado, fuente_texto, qr, talla, codigo_descuento, cantidad, precio_total, imagen)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    if (!$stmt) {
        die("Error al preparar el pedido: " . $conn->error);
    }
    // tipos: id_usuario(i), direccion(s), diseno(s), texto(s), fuente(s), qr(s), talla(s), codigo(s), cantidad(i), precio_total(s), imagen(s)
    $stmt->bind_param("isssssssiss", $id_usuario, $direccion, $diseno, $textoPersonalizado, $fuenteTexto, $qrAnimacion, $talla, $codigoDescuento, $cantidad, $precioTotal, $urlImagen);

    if ($stmt->execute()) {
        header("Location: ../paginas_php/p_exito_personalizado.php");
        exit();
    } else {
        die("Error al guardar el pedido: " . $conn->error);
    }
}
?>



