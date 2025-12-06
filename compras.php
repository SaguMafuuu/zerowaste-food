<?php
include 'bd_pdo.php';
session_start();

if (!isset($_SESSION['id_usuario'])) {
    http_response_code(401);
    echo json_encode(['error' => 'Usuario no autenticado']);
    exit();
}

$id_usuario = $_SESSION['id_usuario'];

$stmt = $pdo->prepare("
    SELECT c.id_compras, c.fecha, 
           a.nombre, a.cantidad, a.fecha_caducidad, a.id_tipo
    FROM compras c
    JOIN inventario_alimentos ia ON c.id_compras = ia.id_compra
    JOIN alimentos a ON ia.id_alimento = a.id_alimento
    JOIN inventario i ON ia.id_inventario = i.id_inventario
    JOIN refrigerador_inventario ri ON ri.id_inventario = i.id_inventario
    JOIN usuario_refrigerador ur ON ur.id_refri = ri.id_refri
    WHERE ur.id_user = :id_usuario
    ORDER BY c.fecha DESC
");

$stmt->execute([':id_usuario' => $id_usuario]);
$rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

$datos = [];
foreach ($rows as $row) {
    $id = $row['id_compras'];
    if (!isset($datos[$id])) {
        $datos[$id] = [
            'id_compras' => $id,
            'fecha' => $row['fecha'],
            'productos' => []
        ];
    }
    $datos[$id]['productos'][] = [
        'nombre' => $row['nombre'],
        'cantidad' => $row['cantidad'],
        'fecha' => $row['fecha_caducidad'],
        'tipo' => $row['id_tipo']
    ];
}

echo json_encode(array_values($datos));
