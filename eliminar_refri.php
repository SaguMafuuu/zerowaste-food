<?php
include 'bd_pdo.php'; 

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id_refri'])) {
    $id_refri = $_POST['id_refri'];

    $stmt = $pdo->prepare("DELETE FROM public.refrigerador WHERE id_refri = :id");
    if ($stmt->execute(['id' => $id_refri])) {
        header("Location: perfil.php?refri_eliminado=1");
exit();


    } else {
        header("perfil.php?error=1");
        exit();
    }
} else {
    header("perfil.php");
    exit();
}
