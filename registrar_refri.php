<?php
include 'bd_pdo.php'; 
session_start(); 

$username = trim($_POST['usuario'] ?? '');
$passwordRaw = trim($_POST['password'] ?? '');
$refrisJSON = $_POST['refrigeradores'] ?? '[]';
$refris = json_decode($refrisJSON, true);

$passwordHash = password_hash($passwordRaw, PASSWORD_DEFAULT);

$stmt = $pdo->prepare("
    INSERT INTO public.usuarios(username, password)
    VALUES (:username, :password)
    RETURNING id_user;
");
$stmt->bindParam(':username', $username);
$stmt->bindParam(':password', $passwordHash);
$stmt->execute();
$id_usuario = $stmt->fetchColumn();

if (!$id_usuario) {
    header("Location: signup.php?error=1");
    exit();
}

$refri_ids = []; 

foreach ($refris as $nombreRefri) { 
    $nombreRefri = trim($nombreRefri);

    $stmt = $pdo->prepare("
        INSERT INTO public.refrigerador(nombre)
        VALUES (:nombre)
    ");
    $stmt->bindParam(':nombre', $nombreRefri);
    $stmt->execute();
    $id_refri = $pdo->lastInsertId();
    $refri_ids[] = $id_refri;
}

foreach ($refri_ids as $id_refri) {
    $stmt = $pdo->prepare("
        INSERT INTO public.usuario_refrigerador(id_user, id_refri)
        VALUES (:id_usuario, :id_refri);
    ");
    $stmt->bindParam(':id_usuario', $id_usuario);
    $stmt->bindParam(':id_refri', $id_refri);
    $stmt->execute();
}


$_SESSION['usuario'] = $username;
$_SESSION['id_usuario'] = $id_usuario;

header("Location: home.php"); 
?>
