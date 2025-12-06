<?php
include 'bd_pdo.php'; 

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id_alimento'];
    $nueva_fecha = $_POST['nueva_fecha'];

    if (!$id || !$nueva_fecha || $nueva_fecha > date('Y-m-d')) {
        echo json_encode(['success' => false, 'message' => 'Fecha inválida.']);
        exit;
    }

    $stmt = $conn->prepare("UPDATE alimentos SET fecha_caducidad = :fecha WHERE id_alimento = :id");
    $stmt->bindParam(':fecha', $nueva_fecha);
    $stmt->bindParam(':id', $id, PDO::PARAM_INT);

    if ($stmt->execute()) {
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Error al actualizar.']);
    }
}
?>
