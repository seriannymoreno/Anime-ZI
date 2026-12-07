<?php
include_once("../php/conex.php");

// Use prepared statements to prevent SQL injection
$stmt = $conn->prepare("UPDATE productos SET 
        nombre = ?, 
        descripcion = ?, 
        precio = ?, 
        stock = ?, 
        valoracion = ?, 
        talla = ?, 
        imagen = ? 
        WHERE idproductos = ?");

$id = $_POST['id'];
$nombre = $_POST['nombre'];
$descripcion = $_POST['descripcion'];
$precio = $_POST['precio'];
$stock = $_POST['stock'];
$valoracion = $_POST['valoracion'];
$talla = $_POST['talla'];
$imagen_url = $_POST['imagen_url'];

// Debugging: Check the value of imagen_url
if(empty($imagen_url)){
    echo "Image URL is empty.";
} else {
    echo "Image URL: " . htmlspecialchars($imagen_url);
}

// Bind parameters
$stmt->bind_param("ssdiissi", $nombre, $descripcion, $precio, $stock, $valoracion, $talla, $imagen_url, $id);

// Execute the statement
if ($stmt->execute()) {
    header("Location: ../listas/listaproductos.php");
    exit(); 
} else {
    echo "Error: " . $stmt->error;
}

$stmt->close(); // Close the statement
$conn->close(); // Close the connection
?>


