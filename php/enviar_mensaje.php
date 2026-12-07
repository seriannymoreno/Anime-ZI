<?php

// Iniciar la sesión si aún no está iniciada
session_start();

// Incluir el archivo de conexión a la base de datos
include("../php/conex.php");

// Verificar si el formulario ha sido enviado
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Obtener los datos del formulario
    $mensaje = htmlspecialchars($_POST['mensaje']);
    $id_usuario = $_SESSION['u_id']; 

    // Validar que el campo de mensaje no esté vacío
    if (!empty($mensaje)) {
        // Preparar la consulta SQL para insertar los datos
        $sql = "INSERT INTO mensajes_contactanos(mensaje, id_usuario) VALUES (?, ?)";

        if ($stmt = $conn->prepare($sql)) {
            $stmt->bind_param("si", $mensaje, $id_usuario); // 's' para string, 'i' para integer

            // Ejecutar la consulta
            if ($stmt->execute()) {
                // Mostrar alerta y redirigir a la página anterior
                echo "<script>alert('Gracias, recibimos tu mensaje, revisaremos tu oferta.'); window.history.back();</script>";
            } else {
                echo "<script>alert('Error al guardar el mensaje: " . $stmt->error . "'); window.history.back();</script>";
            }

            // Cerrar la declaración
            $stmt->close();
        } else {
            echo "<script>alert('Error en la preparación de la consulta: " . $conn->error . "'); window.history.back();</script>";
        }
    } else {
        echo "<script>alert('Todos los campos son obligatorios.'); window.history.back();</script>";
    }
}

// Cerrar la conexión
$conn->close();
?>



