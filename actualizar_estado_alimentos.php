<?php
include 'bd_pdo.php'; 

try {
    $hoy = date('Y-m-d');

    
    $stmt = $pdo->prepare("UPDATE public.alimentos SET estado = 0 WHERE fecha_caducidad < :hoy AND estado != 0");
    $stmt->execute(['hoy' => $hoy]);

   
} catch (PDOException $e) {
  
}
?>
