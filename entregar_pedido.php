<?php
session_start();
include 'conexion.php';
if (!isset($_SESSION['cliente_email']) || $_SESSION['cliente_email'] !== 'jefe@turismo.com') die("Acceso denegado");

$id = intval($_GET['id']);
$conn->query("UPDATE pedidos SET estado = 'entregado' WHERE id = $id");
header("Location: panel_jefe.php");
?>