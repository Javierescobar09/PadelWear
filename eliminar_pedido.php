<?php
session_start();

if (!isset($_SESSION["usuario"]) || $_SESSION["rol"] !== "admin") {
    echo "<script>alert('Acceso denegado.'); window.location='principal.php';</script>";
    exit;
}

if (!isset($_GET['id'])) {
    header("Location: admin.php");
    exit;
}

$id = (int)$_GET['id'];
$bd = new PDO('mysql:host=localhost;dbname=padelwear', "root", "");

// Eliminar pedido
$stmt = $bd->prepare("DELETE FROM pedidos WHERE id = ?");
$stmt->execute([$id]);

echo "<script>alert('Pedido eliminado correctamente.'); window.location='admin.php';</script>";
exit;
?>
