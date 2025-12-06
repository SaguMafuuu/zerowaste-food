<?php
include 'bd_pdo.php';
session_start();

if (!isset($_SESSION['usuario'])) {
    header("Location:login.php");
    exit();
}

 $estado = 1;

if (isset($_POST['productos']) && isset($_POST['refrigerador'])) {
    $productos = json_decode($_POST['productos'], true);
    $id_refri = $_POST['refrigerador'];

    if (is_array($productos)) {
      
        $stmt = $pdo->prepare("SELECT id_inventario FROM refrigerador_inventario WHERE id_refri = :id_refri");
        $stmt->execute([':id_refri' => $id_refri]);
        $id_inventario = $stmt->fetchColumn();

      
        if (!$id_inventario) {
            $stmt = $pdo->prepare("INSERT INTO inventario DEFAULT VALUES RETURNING id_inventario");
            $stmt->execute();
            $id_inventario = $stmt->fetchColumn();

            $stmt = $pdo->prepare("INSERT INTO refrigerador_inventario (id_refri, id_inventario) VALUES (:id_refri, :id_inventario)");
            $stmt->execute([
                ':id_refri' => $id_refri,
                ':id_inventario' => $id_inventario
            ]);
        }

        
        $stmtCompra = $pdo->prepare("INSERT INTO compras (fecha) VALUES (NOW()) RETURNING id_compras");
        $stmtCompra->execute();
        $id_compra = $stmtCompra->fetchColumn();

        
        $stmtAlimento = $pdo->prepare("INSERT INTO alimentos (nombre, cantidad, fecha_caducidad, id_tipo,estado) VALUES (:nombre, :cantidad, :fecha, :tipo, :estado) RETURNING id_alimento");
        $stmtInvAlim = $pdo->prepare("INSERT INTO inventario_alimentos (id_inventario, id_alimento, id_compra) VALUES (:id_inventario, :id_alimento, :id_compra)");

        
        foreach ($productos as $producto) {
            $stmtAlimento->execute([
                ':nombre' => $producto['nombre'],
                ':cantidad' => $producto['cantidad'],
                ':fecha' => $producto['fecha'],
                ':tipo' => $producto['tipo'],
                ':estado' => $estado
            ]);

            $id_alimento = $stmtAlimento->fetchColumn();

            $stmtInvAlim->execute([
                ':id_inventario' => $id_inventario,
                ':id_alimento' => $id_alimento,
                ':id_compra' => $id_compra
            ]);
        }

        header("Location: home.php?guardado=1");
        exit();
    } else {
        header("Location: home.php?error=formato");
        exit();
    }
} else {
    header("Location: home.php?error=sin_datos");
    exit();
}
