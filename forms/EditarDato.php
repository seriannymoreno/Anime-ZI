<?php
include_once("../php/conex.php");
$id = $_REQUEST["id"];

$sql = "SELECT * FROM usuario WHERE id = $id";
$query = mysqli_query($conn, $sql);
$fila = mysqli_fetch_array($query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Cliente</title>
    <link rel="stylesheet" href="../css/editardato.css"> <!-- Link to the custom CSS file -->
</head>
<body>
    <h1 class="header">Editar Cliente</h1>
    <div class="container">
        <form action="../CRUD/editar.php" method="post">
            <input type="hidden" name="id" value="<?php echo htmlspecialchars($fila['id']); ?>">
            <div class="input-group">
                <input type="text" class="form-control" placeholder="Nombre Cliente" name="nombrecliente" value="<?php echo htmlspecialchars($fila['nombre']); ?>">
            </div>
            <div class="input-group">
                <input type="text" class="form-control" placeholder="Apellido Cliente" name="apellidocliente" value="<?php echo htmlspecialchars($fila['apellido']); ?>">
            </div>
            <div class="input-group">
                <input type="email" class="form-control" placeholder="Correo Cliente" name="email" value="<?php echo htmlspecialchars($fila['email']); ?>">
            </div>
            <div class="input-group">
                <input type="text" class="form-control" placeholder="Teléfono Cliente" name="telefono" value="<?php echo htmlspecialchars($fila['telefono']); ?>" required>
            </div>
              
            <div class="input-group">
                <label for="rol">Rol:</label>
                <select name="rol" class="custom-select" required>
                    <option value="1" <?php echo ($fila['rol'] == 1) ? 'selected' : ''; ?>>Administrador</option>
                    <option value="2" <?php echo ($fila['rol'] == 2) ? 'selected' : ''; ?>>Usuario</option>
                    <!-- Agrega más opciones si es necesario -->
                </select>
            </div>
            <div class="input-group">
                <input type="text" class="form-control" placeholder="Contraseña Cliente" name="password" value="<?php echo htmlspecialchars($fila['password']); ?>">
            </div>
            <img src="https://giffiles.alphacoders.com/221/221968.gif" alt="" class="img">
            <div class="button-group">
                <button type="submit" class="btn edit-btn">Editar cliente</button>
                <a href="../listas/listaregistro.php" class="btn back-btn">Regresar</a>
            </div>
        </form>
    </div>
</body>
</html>
