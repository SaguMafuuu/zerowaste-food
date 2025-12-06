<?php
include 'bd_pdo.php';

$stmt = $pdo->prepare('
            SELECT id_tipo, nombre
	        FROM public.tipo_producto;
');
$stmt->execute(); 
$tproducto = $stmt->fetchAll(PDO::FETCH_ASSOC);
if(isset($_GET["id_tipo"]) && !empty($_GET["id_tipo"])){
    $id_tipo = $_GET["id_tipo"]; 

    $stmt = $pdo->prepare('
            SELECT 
                tp.id_tipo,
                a.id_categoria,
                a.nombre
            FROM public.tipo_producto tp
            JOIN public.categoria a on tp.id_tipo = a.id_tipo
            WHERE tp.id_tipo = :tipo
    ');

    $stmt->bindParam(':tipo', $id_tipo, PDO::PARAM_INT); 
    $stmt->execute(); 
    $categorias = $stmt->fetchAll(PDO::FETCH_ASSOC);
}
?>


<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Supermercado</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>
    <style>
        body {
            display: flex;
            flex-direction: column;
            min-height: 100vh;
            background-color: #eef2f3;
            position: relative;
            z-index: 1;
            font-family: 'Arial', sans-serif;
            color: #333;
        }
        .header {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            background: #2d6a4f;
            color: white;
            padding: 15px;
            text-align: center;
            transition: top 0.3s;
            display: flex;
            align-items: center;
            justify-content: space-between;
            z-index: 1000;
            box-shadow: 0px 4px 6px rgba(0, 0, 0, 0.1);
        }
        .header.hidden {
            top: -60px;
        }
        .search-bar {
            display: none;
            padding: 10px;
            border-radius: 8px;
            border: none;
        }
        .sidebar {
            width: 250px;
            background: #40916c;
            color: white;
            padding: 15px;
            position: fixed;
            height: 100%;
            transition: transform 0.3s ease;
            top: 60px;
            transform: translateX(-100%);
            z-index: 999;
            box-shadow: 2px 0 10px rgba(0, 0, 0, 0.2);
        }
        .sidebar.visible {
            transform: translateX(0);
        }
        .sidebar a {
            display: block;
            color: white;
            padding: 10px;
            text-decoration: none;
            border-radius: 5px;
            transition: 0.3s;
        }
        .sidebar a:hover {
            background: #52b788;
        }
        .content {
            padding: 80px 20px 20px;
            flex-grow: 1;
            transition: margin-left 0.3s ease;
        }
        .toggle-btn {
            background: #52b788;
            color: white;
            border: none;
            padding: 10px;
            border-radius: 5px;
            cursor: pointer;
        }
        .card {
            border: none;
            border-radius: 10px;
            box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.1);
        }
        .card-title {
            color: #2d6a4f;
        }
        .btn-primary {
            background-color: #2d6a4f;
            border: none;
        }
        .btn-primary:hover {
            background-color: #1b4332;
        }
    </style>

    <style>
        .button-container {
            display: flex;
            flex-wrap: wrap;
            gap: 10px; 
        }

        .categoria-btn {
            width: 120px; 
            height: 50px;
            background-color: #d6803b;
            border: none;
            border-radius: 15px;
        }

        .categoria-btn:nth-child(odd) {
            margin-top: 10px; 
        }
    </style>
</head>
<body>
    <div class="header" id="header">
        <button class="toggle-btn" onclick="toggleSidebar()">☰</button>
        <h2>ZeroWay</h2>
        <input type="text" class="form-control search-bar" id="searchBar" placeholder="Buscar productos...">
    </div>

    <div class="sidebar" id="sidebar">
        <a href="index.php"><i class="fas fa-home"></i> Inicio</a>
        <?php
        foreach ($tproducto as $filas) {
            echo '<a href="sales_body.php?id_tipo='.$filas["id_tipo"].'"> '.$filas["nombre"].'</a>';
        }
        ?>
    </div>

    <div class="content" id="content">
        <h1 class="text-center">ZeroWay</h1>

        <?php if (!empty($categorias)): ?>
    <div class="button-container">
        <?php 
        $count = 0;
        foreach ($categorias as $categoria): 
            // Nueva fila cada 5 botones
            if ($count % 5 == 0): ?>
                <div class="row-container <?= ($count / 5) % 2 == 1 ? 'offset-row' : '' ?>">
            <?php endif; ?>

            <button class="btn btn-primary categoria-btn"><?= htmlspecialchars($categoria["nombre"]) ?></button>

            <?php 
            $count++;

            // Cierra la fila después de 5 botones
            if ($count % 5 == 0): ?>
                </div>
            <?php endif; ?>

        <?php endforeach; ?>

        <!-- Cierra la última fila si el número total de botones no es múltiplo de 5 -->
        <?php if ($count % 5 != 0): ?>
            </div>
        <?php endif; ?>
    </div>
<?php endif; ?>



    
        <div class="row">
            <div class="col-md-4">
                <div class="card">
                    <img src="https://via.placeholder.com/150" class="card-img-top" alt="Producto">
                    <div class="card-body">
                        <h5 class="card-title">Producto 1</h5>
                        <p class="card-text">Descripción breve del producto.</p>
                        <a href="#" class="btn btn-primary">Añadir al carrito</a>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card">
                    <img src="https://via.placeholder.com/150" class="card-img-top" alt="Producto">
                    <div class="card-body">
                        <h5 class="card-title">Producto 2</h5>
                        <p class="card-text">Descripción breve del producto.</p>
                        <a href="#" class="btn btn-primary">Añadir al carrito</a>
                    </div>
                </div>
            </div>
        </div>
        
    </div>


    <script>
        let lastScrollTop = 0;
        window.addEventListener("scroll", function() {
            let header = document.getElementById("header");ss
            let searchBar = document.getElementById("searchBar");
            let currentScroll = window.pageYOffset || document.documentElement.scrollTop;
            if (currentScroll > lastScrollTop) {
                header.classList.add("hidden");
                searchBar.style.display = "block";
            } else {
                header.classList.remove("hidden");
                searchBar.style.display = "none";
            }
            lastScrollTop = currentScroll;
        });
        
        function toggleSidebar() {
            const sidebar = document.getElementById("sidebar");
            sidebar.classList.toggle("visible");
        }
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
