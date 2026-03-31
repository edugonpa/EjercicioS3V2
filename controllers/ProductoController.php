<?php

require_once "../models/Producto.php";

//Obtener la accion (crear, actualizar, eliminar)
$accion = $_GET['accion'];

//crear producto
if ($_SERVER["REQUEST_METHOD"] === "POST" && $accion === 'crear') {
    Producto::crear($_POST["nombre"]);
    header("Location: ../views/index.php");
    exit;
}

//actualizar producto
if ($_SERVER["REQUEST_METHOD"] === "POST" && $accion === 'actualizar') {
    Producto::actualizar($_POST["id"], $_POST["nombre"]);
    header("Location: ../views/index.php");
    exit;
}

//eliminar producto
if ($_SERVER["REQUEST_METHOD"] === "GET" && $accion === 'eliminar') {
    Producto::eliminar($_GET["id"]);
    header("Location: ../views/index.php");
    exit;
}