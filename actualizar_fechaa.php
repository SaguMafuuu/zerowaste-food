    <?php
    include 'bd_pdo.php'; 

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $id = $_POST['id_alimento'];
        $nueva_fecha = $_POST['nueva_fecha'];

        if (strtotime($nueva_fecha) < strtotime(date('Y-m-d'))) {
            header("Location: inventario_refri.php?error=fecha_invalida");
            exit();
        }

        $stmt = $pdo->prepare('UPDATE public.alimentos SET fecha_caducidad = :fecha WHERE id_alimento = :id');
        if ($stmt->execute(['fecha' => $nueva_fecha, 'id' => $id])) {
            header("Location: inventario_refri.php?actualizado=1");
            exit();
        } else {
            header("Location: inventario_refri.php?error=1");
            exit();
        }
    } else {
        header("Location: inventario_refri.php");
        exit();
    }
