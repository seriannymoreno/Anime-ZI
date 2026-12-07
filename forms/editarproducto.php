<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Producto</title>
    <link rel="stylesheet" href="../css/editarproduct.css">
</head>
<body>
    <h1 class="header">Editar Producto</h1>
    <br>
    <div class="container">
        <?php
        include_once("../php/conex.php");
        $id = $_REQUEST['idproductos'];
        $sql = "SELECT * FROM productos WHERE idproductos = $id";
        $query = mysqli_query($conn, $sql);
        $producto = mysqli_fetch_array($query);
        ?>
        <form action="../CRUD/editarproduct.php" method="post">
            <input type="hidden" name="id" value="<?php echo $producto['idproductos'] ?>">
            <div class="form-group">
                <label for="nombre" class="form-label">Nombre</label>
                <input type="text" class="form-control" id="nombre" name="nombre" value="<?php echo $producto['nombre'] ?>" required>
            </div>
            <div class="form-group">
                <label for="descripcion" class="form-label">Descripción</label>
                <textarea class="form-control" id="descripcion" name="descripcion" required><?php echo $producto['descripcion']?></textarea>
            </div>
            <div class="form-group">
                <label for="precio" class="form-label">Precio</label>
                <input type="number" step="0.01" class="form-control" id="precio" name="precio" value="<?php echo $producto['precio'] ?>" required>
            </div>
            <div class="form-group">
                <label for="stock" class="form-label">Stock</label>
                <input type="number" class="form-control" id="stock" name="stock" value="<?php echo $producto['stock'] ?>" required>
            </div>
            <div class="form-group">
                <label for="talla" class="form-label">Talla</label>
                <input type="text" class="form-control" id="talla" name="talla" value="<?php echo $producto['talla'] ?>" required>
            </div>
            <div class="form-group">
                  <label for="imagen-url" class="form-label">Texto de la Imagen del Producto</label>
                   <input type="text" class="form-control" id="imagen-url" name="imagen_url" placeholder="../img/" required>
             </div>

            <div class="form-group">
                <label for="valoracion" class="form-label">Valoración (0-5)</label>
                <input type="number" step="0.1" min="0" max="5" class="form-control" id="valoracion" name="valoracion" value="<?php echo $producto['valoracion'] ?>" required>
            </div>
            <div class="button-group">
                <button type="submit" class="btn btn-primary">Actualizar Producto</button>
                <a href="../listas/listaproductos.php" class="btn btn-dark">Regresar</a>
            </div>
        </form>
    </div>
</body>
</html>




