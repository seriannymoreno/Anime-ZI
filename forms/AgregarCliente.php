<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Agregar Cliente</title>
    <link rel="stylesheet" href="../css/agregarcliente.css"> 
</head>
<body>
    <h1 class="header">Agregar Cliente</h1>
    <div class="container">
        <form action="../CRUD/insertar.php" method="post">
            <div class="input-group">
                <input type="text" class="form-control" placeholder="Nombre Cliente" name="nombrecliente">
            </div>
            <div class="input-group">
                <input type="text" class="form-control" placeholder="Apellido Cliente" name="apellidocliente">
            </div>
            <div class="input-group">
                <input type="email" class="form-control" placeholder="Correo Cliente" name="email">
            </div>
            <div class="input-group">
                <input type="text" class="form-control" placeholder="Teléfono Cliente" name="telefono" required>
            </div>
            <select name="rol" class="custom-select" required>
                <option value="1">Administrador</option>
                <option value="2">Usuario</option>
                 <!-- Agrega más opciones si es necesario -->
            </select>
            <div class="input-group">
                <input type="text" class="form-control" placeholder="Contraseña Cliente" name="password">
            </div>
            <img src="https://www.icegif.com/wp-content/uploads/2023/04/icegif-622.gif" alt="" class="img">
            <div class="button-group">
                <button type="submit" class="btn add-btn">Agregar cliente</button>
                <a href="../listas/listaregistro.php" class="btn back-btn">Regresar</a>
            </div>
        </form>
    </div>
</body>
</html>
