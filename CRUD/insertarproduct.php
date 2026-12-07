<?php
include_once("../php/conex.php");

// Obtener datos del formulario
$nombre = $_POST['nombre'];
$descripcion = $_POST['descripcion'];
$precio = $_POST['precio'];
$stock = $_POST['stock'];
$talla = $_POST['talla']; 
$imagen_url = $_POST['imagen_url']; 

// Insertar producto en la base de datos
$sql = "INSERT INTO productos (nombre, descripcion, precio, stock, talla, imagen) VALUES ('$nombre', '$descripcion', '$precio', '$stock', '$talla', '$imagen_url')";
if (mysqli_query($conn, $sql)) {
    header("Location: ../listas/listaproductos.php");
} else {
    echo "Error: " . mysqli_error($conn);
}
?>


