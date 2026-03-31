<?php

require_once '../models/Producto.php';

$productos = Producto::listar();

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Productos</title>
</head>
<body>
    <h2>Nuevo Producto</h2>
    
    <form action="../controllers/ProductoController.php?accion=crear" method="POST">
        <input type="text" name="nombre" required>
        <button type="submit">Guardar</button>
    </form>

    <h2>Listado</h2>
    <table>
        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Acciones</th>
        </tr>
        <?php foreach ($productos as $p): ?>
            <tr>
                <td><?= $p["id"] ?></td>
                <td><?= htmlspecialchars($p["nombre"]) ?></td>
                <td>
                    <a href="../views/editar.php?id=<?= $p["id"] ?>">Editar</a>
                    <a href="../controllers/ProductoController.php?accion=eliminar&id=<?= $p["id"] ?>"
                    onclick="return confirm('Estas segura de eliminar este producto?')">Eliminar</a>
                </td>
            </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>