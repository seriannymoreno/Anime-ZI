<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Agregar Producto</title>
    <link rel="stylesheet" href="../css/agregarproduct.css">
</head>
<body>
    <h1 class="header">Agregar Producto</h1>
    <br>
    <div class="container">
        <form action="../CRUD/insertarproduct.php" method="post" enctype="multipart/form-data">
            <div class="form-group">
                <input type="text" class="form-control" placeholder="Nombre del Producto" name="nombre" required>
            </div>
            <div class="form-group">
                <textarea class="form-control" placeholder="Descripción del Producto" name="descripcion" rows="4" required></textarea>
            </div>
            <div class="form-group">
                <input type="number" step="0.01" class="form-control" placeholder="Precio" name="precio" required>
            </div>
            <div class="form-group">
                <label for="stock" class="form-label">Cantidad</label>
                <input type="number" class="form-control" placeholder="Stock" name="stock" required>
            </div>
            <div class="form-group">
                <label for="talla" class="form-label">Talla</label>
                <input type="text" class="form-control" id="talla" name="talla" placeholder="Talla del Producto" required>
            </div>
            <div class="form-group">
                <label for="imagen-url" class="form-label">Texto de la Imagen del Producto</label>
                <input type="text" class="form-control" id="imagen-url" name="imagen_url" placeholder="../img/" required>
            </div>
            <div class="button-group">
                <button type="submit" class="btn btn-primary">Agregar Producto</button>
                <a href="../listas/listaproductos.php" class="btn btn-dark">Regresar</a>
            </div>
        </form>
    </div>
</body>
</html>



