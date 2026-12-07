<?php
include_once("../php/conex.php");

// Sanitizar el parámetro 'id'
$id = isset($_REQUEST['id']) ? intval($_REQUEST['id']) : 0;

// Verificar si el ID es válido
if ($id > 0) {
    // Obtener nombre de la imagen (url)
    $result = mysqli_query($conn, "SELECT imagen FROM productos WHERE idproductos = $id");

    // Verificar si la consulta fue exitosa
    if ($result) {
        $producto = mysqli_fetch_array($result);

        // Eliminar imagen si existe
        if ($producto && $producto['imagen']) {
            $imagen_url = $producto['imagen'];
            // Aquí puedes agregar lógica para eliminar archivos de tu servidor si corresponde
        }

        // Primero, eliminar las referencias en detalles_pedidos
        $deleteDetalles = "DELETE FROM detalles_pedidos WHERE id_productos = $id";
        if (!mysqli_query($conn, $deleteDetalles)) {
            echo "Error al eliminar detalles de pedidos: " . mysqli_error($conn);
        }

        // Ahora, eliminar el producto
        $sql = "DELETE FROM productos WHERE idproductos = $id";
        if (mysqli_query($conn, $sql)) {
            header("Location: ../listas/listaproductos.php");
            exit();
        } else {
            echo "Error al eliminar producto: " . mysqli_error($conn);
        }
    } else {
        echo "Error en la consulta: " . mysqli_error($conn);
    }
} else {
    echo "ID de producto inválido.";
}
?>




