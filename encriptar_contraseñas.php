<?php
include 'bd_pdo.php'; 


$stmt = $pdo->query("SELECT id_user, password FROM public.usuarios");
$usuarios = $stmt->fetchAll(PDO::FETCH_ASSOC);


foreach ($usuarios as $usuario) {
    $id = $usuario['id_user'];
    $passPlano = $usuario['password'];

    if (password_get_info($passPlano)['algo'] === null) {
        $hash = password_hash($passPlano, PASSWORD_DEFAULT);
        $update = $pdo->prepare("UPDATE public.usuarios SET password = :hash WHERE id_user = :id");
        $update->bindParam(':hash', $hash);
        $update->bindParam(':id', $id);
        $update->execute();
    }
}

echo "✅ Contraseñas encriptadas correctamente.";
?>
