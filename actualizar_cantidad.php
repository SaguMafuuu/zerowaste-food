<?php

include 'bd_pdo.php'; 


$id = $_POST['id_alimento'];
$cantidad = $_POST['cantidad'];

if (!is_numeric($id) || !is_numeric($cantidad)) {
    http_response_code(400);
    echo "Datos inválidos";
    exit;
}


if ($cantidad == 0) {
    
    $sql = "UPDATE alimentos SET cantidad = 0, estado = 0 WHERE id_alimento = :id";
} else {
   
    $sql = "UPDATE alimentos SET cantidad = :cantidad WHERE id_alimento = :id";
}

$stmt = $pdo->prepare($sql);
$stmt->bindValue(':id', $id, PDO::PARAM_INT);
if ($cantidad > 0) {
    $stmt->bindValue(':cantidad', $cantidad, PDO::PARAM_INT);
}

if ($stmt->execute()) {
    http_response_code(200);
    echo "Actualizado correctamente";
} else {
    http_response_code(500);
    echo "Error al actualizar";
}
?>
