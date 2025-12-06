<?php
session_start();
include 'bd_pdo.php';

if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit();
}


$usuario_anterior = $_SESSION['id_usuario'];
$usuario_nuevo = trim($_POST['usuario_editado'] ?? '');
$nueva_password = trim($_POST['nueva_password'] ?? '');
$confirmar_password = trim($_POST['confirmar_password'] ?? '');

if (empty($usuario_nuevo) || empty($nueva_password) || empty($confirmar_password)) {
    die("Error: Todos los campos son obligatorios.");
}

if ($nueva_password !== $confirmar_password) {
    die("Error: Las contraseñas no coinciden.");
}


$password_hash = password_hash($nueva_password, PASSWORD_DEFAULT);

try {
    $stmt = $pdo->prepare("UPDATE usuarios SET username = :nuevo_usuario, password = :nueva_password WHERE id_user = :usuario_anterior");
    $stmt->execute([
        ':nuevo_usuario' => $usuario_nuevo,
        ':nueva_password' => $password_hash,
        ':usuario_anterior' => $usuario_anterior
    ]);

    $_SESSION['usuario'] = $usuario_nuevo;

    header("Location: perfil.php?mensaje=Usuario actualizado correctamente");
    exit();

} catch (PDOException $e) {
    die("Error al actualizar el usuario: " . $e->getMessage());
}
?>
