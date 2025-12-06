<?php

session_start();


include 'bd_pdo.php';


if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $usuario = $_POST['usuario'] ?? '';
    $contrasena = $_POST['contrasena'] ?? '';


    $stmt = $pdo->prepare("SELECT * FROM public.usuarios WHERE username = :usuario");
    $stmt->bindParam(':usuario', $usuario);
    $stmt->execute();
    $usuarioEncontrado = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($usuarioEncontrado && password_verify($contrasena, $usuarioEncontrado['password'])) {
 
        $_SESSION['usuario'] = $usuarioEncontrado['username'];
        $_SESSION['id_usuario'] = $usuarioEncontrado['id_user'];

        
        header("Location: home.php");
        exit();
    } else {
        
        header("Location: login.php?error=1");
        exit();
    }
} else {
    
    header("Location: login.php");
    exit();
}
?>
