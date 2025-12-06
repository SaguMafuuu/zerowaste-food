<?php
include 'bd_pdo.php'; 
session_start();


$nombreRefri = $_POST['nombre_refri'];
$idUsuario = $_SESSION['id_usuario'];

try {
    
    $pdo->beginTransaction();

    $stmt = $pdo->prepare("INSERT INTO refrigerador (nombre) VALUES (:nombre)");
    $stmt->execute(['nombre' => $nombreRefri]);
    $idRefri = $pdo->lastInsertId();



    $stmt = $pdo->prepare("INSERT INTO usuario_refrigerador (id_user, id_refri) VALUES (:id_user, :id_refri)");
    $stmt->execute([
        'id_user' => $idUsuario,
        'id_refri' => $idRefri
    ]);

    $pdo->commit();

   header("Location: home.php");
exit();


} catch (Exception $e) {
  
    $pdo->rollBack();
    echo "Error: " . $e->getMessage();
}
?>
