<?php
include 'bd_pdo.php'; 

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id_alimento'])) {
    $id = $_POST['id_alimento'];

    $stmt = $pdo->prepare('UPDATE public.alimentos SET estado = 0 WHERE id_alimento = :id');
    if ($stmt->execute(['id' => $id])) {
        header('Location: inventario_refri.php?eliminado=1');
        exit();
    } else {
        header('Location: inventario_refri.php?error=1');
        exit();
    }
} else {
    header('Location: inventario_refri.php');
    exit();
}
