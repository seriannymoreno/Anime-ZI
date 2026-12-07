<?php

include_once("../php/conex.php");

$id = $_POST['id'];
$Nombre = $_POST['nombrecliente'];
$Apellido = $_POST['apellidocliente'];
$correo = $_POST['email'];
$telefono = $_POST['telefono']; 
$rol = $_POST['rol'];
$contraseña = $_POST['password'];


$sql = "UPDATE usuario SET 
            nombre='$Nombre', 
            apellido='$Apellido', 
            email='$correo', 
            telefono='$telefono', 
            rol='$rol', 
            password='$contraseña' 
        WHERE id='$id'"; 

$query = mysqli_query($conn, $sql);

// Verifica si la consulta fue exitosa
if ($query) {
    header('Location: ../listas/listaregistro.php');
} else {
    echo "Error: " . mysqli_error($conn); 
}

// Cierra la conexión
mysqli_close($conn);
?>
