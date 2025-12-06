<?php
session_start();
include 'bd_pdo.php';


$stmt = $pdo->prepare('SELECT id_cliente, cliente_nombre FROM public."Cliente";');
$stmt->execute(); 
$clientes = $stmt->fetchAll(PDO::FETCH_ASSOC);


$resultados = isset($_SESSION['resultados']) ? $_SESSION['resultados'] : null;


if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["res"]) && $_POST["res"] == 1) {
    $stmt = $pdo->prepare('SELECT id_cliente, cliente_nombre, cliente_celular, cliente_direccion FROM public."Cliente";');
    $stmt->execute(); 
    $clientes_reporte = $stmt->fetchAll(PDO::FETCH_ASSOC);
} else {
    $clientes_reporte = [];
}

?>

<!DOCTYPE html>
<html>
<head>
    <title>Búsqueda de Cliente</title>
</head>
<body>

<form action="buscar_procesar.php" method="post">
    <p>Selecciona el cliente a buscar: </p>
    <select id="filter_tipo" name="clientes_id">
        <?php foreach ($clientes as $cliente) { ?>
            <option value="<?php echo $cliente["id_cliente"]; ?>">
                <?php echo htmlspecialchars($cliente["cliente_nombre"]); ?>
            </option>
        <?php } ?>
    </select>
    <input type="submit" value="Buscar">
</form>

<hr>

<?php if ($resultados): ?>
    <h3>Resultados:</h3>
    <table border="1">
        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Celular</th>
            <th>Dirección</th>
        </tr>
        <?php foreach ($resultados as $res): ?>
        <tr>
            <td><?php echo htmlspecialchars($res["id_cliente"]); ?></td>
            <td><?php echo htmlspecialchars($res["cliente_nombre"]); ?></td>
            <td><?php echo htmlspecialchars($res["cliente_celular"]); ?></td>
            <td><?php echo htmlspecialchars($res["cliente_direccion"]); ?></td>
        </tr>
        <?php endforeach; ?>
    </table>
<?php endif; ?>


<form action="buscar.php" method="post">
    <p>Imprimir los clientes: </p>
    <input type="hidden" value = "1" name="res">
    <input type="submit" value="Buscar">
</form>

<hr>

<?php if (!empty($clientes_reporte)): ?>

    <h3>Resultados:</h3>
    <table border="1">
        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Celular</th>
            <th>Dirección</th>
        </tr>
        <?php foreach ($clientes_reporte as $res): ?>
        <tr>
            <td><?php echo htmlspecialchars($res["id_cliente"]); ?></td>
            <td><?php echo htmlspecialchars($res["cliente_nombre"]); ?></td>
            <td><?php echo htmlspecialchars($res["cliente_celular"]); ?></td>
            <td><?php echo htmlspecialchars($res["cliente_direccion"]); ?></td>
        </tr>
        <?php endforeach; ?>
    </table>
<?php endif; ?>

</body>
</html>
