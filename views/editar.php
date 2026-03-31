<?php

require_once '../models/Producto.php';

//Obtener el producto a editar
$id = $_GET['id'] ?? null;
if(!$id){
    header("Location: index.php");
    exit;
}

$producto = Producto::obtener($id);
if(!$producto){
    header("Location: index.php");
    exit;
}

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Productos</title>
</head>
<body>
    <h2>Editar Producto</h2>
    
    <form action="../controllers/ProductoController.php?accion=actualizar" method="POST">
        <input type="hidden" name="id" value="<?= $producto['id'] ?>">
        <label for="nombre">Nombre del producto</label>
        <input type="text" name="nombre" id='nombre' value="<?= $producto['nombre'] ?>" required>
        <button type="submit">Guardar Cambios</button>
        <button type="button" onclick="window.location.href='index.php'">Cancelar</button>
    </form>
</body>
</html>