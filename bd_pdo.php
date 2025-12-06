<?php
try {
    
    $host = "localhost";
    $dbname = "ZeroWaste_Local";  
    $user = "postgres";  
    $password = "Esparkito23";  

    
    $pdo = new PDO("pgsql:host=$host;dbname=$dbname", $user, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

} catch (PDOException $e) {
    die("Error en la conexión a la base de datos: " . $e->getMessage());
}
?>
