<?php
include '../conexion.php';
session_start();

$usuarioActual = $_SESSION['usuario'];
$nuevoUsuario = $_POST['nuevo_usuario'];
$nuevoPassword = password_hash($_POST['nuevo_password'], PASSWORD_DEFAULT);


$stmt = $conn->prepare("SELECT id_user FROM usuarios WHERE username = ?");
$stmt->execute([$usuarioActual]);
$idActual = $stmt->fetchColumn();


$stmt = $conn->prepare("INSERT INTO usuarios (username, password) VALUES (?, ?)");
$stmt->execute([$nuevoUsuario, $nuevoPassword]);


$idNuevo = $conn->lastInsertId("usuarios_id_user_seq");


$stmt = $conn->prepare("SELECT id_refri FROM usuario_refrigerador WHERE id_user = ?");
$stmt->execute([$idActual]);
$refris = $stmt->fetchAll();

foreach ($refris as $refri) {
    $stmtInsert = $conn->prepare("INSERT INTO usuario_refrigerador (id_user, id_refri) VALUES (?, ?)");
    $stmtInsert->execute([$idNuevo, $refri['id_refri']]);
}

header("Location: ../home.php");
?>
