<?php
// Conectar a la base de datos
include_once("../php/conex.php"); // Asegúrate de tener el archivo de conexión


session_start();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Recibir los datos del formulario
    $nombre = $_POST['username'];
    $calificacion = $_POST['rating'];
    $reseña = $_POST['review'];
    $id_usuario = $_SESSION['u_id']; // Obtener el ID del usuario de la sesión

    // Validar los datos (opcional)
    if (!empty($nombre) && !empty($calificacion) && !empty($reseña)) {
        // Preparar la consulta SQL para insertar los datos en la tabla 'reseñas'
        $sql = "INSERT INTO reseñas (correo, calificacion, reseña, id_usuario) VALUES (?, ?, ?, ?)";
        
        // Usar una consulta preparada para evitar inyecciones SQL
        if ($stmt = $conn->prepare($sql)) {
            $stmt->bind_param('sisi', $nombre, $calificacion, $reseña, $id_usuario); // 's' para string, 'i' para integer

            // Ejecutar la consulta
            if ($stmt->execute()) {
                echo "Reseña guardada correctamente.";
            } else {
                echo "Error al guardar la reseña: " . $stmt->error;
            }
        } else {
            echo "Error en la preparación de la consulta: " . $conn->error;
        }
    } else {
        echo "Todos los campos son obligatorios.";
    }

    // Cerrar la conexión
    $conn->close();
} else {
    echo "Método no permitido.";
}
?>


