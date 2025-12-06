<?php
session_start();
include 'bd_pdo.php';

if (isset($_POST["clientes_id"])) {
    $clientes_id = $_POST["clientes_id"];

    
    $stmt = $pdo->prepare('SELECT id_cliente, cliente_nombre, cliente_celular, cliente_direccion
                           FROM public."Cliente" 
                           WHERE id_cliente = :id_cliente;');
    $stmt->bindParam(':id_cliente', $clientes_id, PDO::PARAM_INT);
    $stmt->execute(); 
    $resultados = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $_SESSION['resultados'] = $resultados;

    header("Location: buscar.php");
    exit();
} else {
    $_SESSION['resultados'] = [];
    header("Location: buscar.php");
    exit();
}
