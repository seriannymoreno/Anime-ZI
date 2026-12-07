<?php
include_once("../php/conex.php");

// Obtén los datos del formulario
$nombreCliente = $_POST["nombrecliente"];
$apellidoCliente = $_POST["apellidocliente"];
$correo = $_POST["email"];
$telefono = $_POST['telefono']; 
$contraseña = $_POST["password"];
$rol = $_POST["rol"]; // Obtén el rol seleccionado del formulario

// Prepara la consulta SQL para insertar un nuevo usuario
$sql = "INSERT INTO usuario (nombre, apellido, email, telefono, rol, password)
 VALUES ('$nombreCliente', '$apellidoCliente', '$correo', '$telefono', '$rol', '$contraseña')"; 

// Ejecuta la consulta
$query = mysqli_query($conn, $sql);

// Verifica si la consulta fue exitosa y redirige
if ($query === TRUE) {
    header("Location: ../listas/listaregistro.php");
} else {
    // Maneja el error en caso de que la consulta falle
    echo "Error: " . mysqli_error($conn);
}

// Cierra la conexión
mysqli_close($conn);
?>


