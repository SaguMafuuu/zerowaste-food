<?php
include 'bd_pdo.php'; 

session_start();
if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit();
}

$id_user = $_SESSION['id_usuario'];
$alimentos = $pdo->prepare("SELECT * FROM obtener_alimentos_validos(:id_user)");
$alimentos->execute(['id_user' => $id_user]);
$lista = $alimentos->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Recetas</title>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="styles/login.css">
    <link rel="stylesheet" href="styles/buttons.css">
    <link rel="stylesheet" href="styles/body.css">
    <link rel="stylesheet" href="styles/footer.css">
</head>
<style>
.card-alimento {
    transition: all 0.3s ease;
    border: 2px solid transparent;
    border-radius: 1rem;
    cursor: pointer;
    background-color: #f8f9fa; 
}

.card-alimento:hover {
    box-shadow: 0 4px 16px rgba(0,0,0,0.1);
    transform: translateY(-2px);
}

.card-alimento.checked {
    border-color: #0d6efd;
    background-color: #e0f0ff; 
}
</style>

    
<body class="bg-glass d-flex flex-column min-vh-100">

    <?php include 'header_user.php'; ?>

    <main class="flex-grow-1 d-flex justify-content-center align-items-center">
       <div class="container mt-4">
    <h2>Selecciona los ingredientes para tu receta:</h2>
    <form id="formIngredientes">
    <div class="row gy-3">
        <?php foreach ($lista as $alimento): ?>
           <div class="col-md-4">
                    <label class="card h-100 card-alimento position-relative">
                        <input type="checkbox" name="ingredientes[]" value="<?= htmlspecialchars($alimento['nombre']) ?>" class="input-check d-none">
                        <div class="card-body">
                            <h5 class="card-title text-dark"><?= htmlspecialchars($alimento['nombre']) ?></h5>
                            <p class="card-text mb-1"><strong>Cantidad:</strong> <?= $alimento['cantidad'] ?></p>
                            <p class="card-text mb-1"><strong>Tipo:</strong> <?= htmlspecialchars($alimento['tipo']) ?></p>
                            <p class="card-text"><strong>Caduca:</strong> <?= htmlspecialchars($alimento['fecha_caducidad']) ?></p>
                        </div>
                    </label>
            </div>
        <?php endforeach; ?>
    </div>
    <button type="submit" class="btn btn-success mt-4">Generar Receta</button>
</form>


    <div id="resultado" class="mt-5"></div>
</div>
    </main>

    <?php include 'footer_user.php'; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

<script>
document.getElementById('formIngredientes').addEventListener('submit', async function(e) {
    e.preventDefault();
    const formData = new FormData(e.target);
    const ingredientes = formData.getAll('ingredientes[]');

    const resultado = document.getElementById('resultado');

    if (ingredientes.length === 0) {
        resultado.innerHTML = `<div class="alert alert-warning">Selecciona al menos un ingrediente para generar la receta.</div>`;
        return;
    }

    resultado.innerHTML = `
        <div class="alert alert-info">
            <strong>Generando receta...</strong> Esto puede tardar unos segundos. Por favor, espera.
        </div>
    `;

    try {
        const res = await fetch('generar_receta.php', {
            method: 'POST',
            headers: {'Content-Type': 'application/json'},
            body: JSON.stringify({ ingredientes })
        });

        const resText = await res.text();
        console.log("Respuesta bruta del servidor:", resText); 

        let data;
        try {
            data = JSON.parse(resText);
        } catch (e) {
            throw new Error("La respuesta no es JSON. Esto es lo que regresó el servidor:\n\n" + resText);
        }

        if (data.error) {
            resultado.innerHTML = `<div class="alert alert-danger"> ${data.error}</div>`;
        } else {
            resultado.innerHTML = `
                <div class="card shadow">
                    <div class="card-header bg-success text-white">
                        <h4>${data.nombre}</h4>
                    </div>
                    <div class="card-body">
                        <pre style="white-space: pre-wrap;">${data.receta}</pre>
                    </div>
                </div>
            `;
        }
    } catch (error) {
        console.error('Error al generar la receta:', error);
        resultado.innerHTML = `
            <div class="alert alert-danger">
                Error al contactar al generador de recetas.<br>
                <strong>Detalles:</strong><br>${error.message}
            </div>
        `;
    }
});
</script>

<script>
$(document).ready(function () {
    $('.card-alimento').click(function (e) {
        const checkbox = $(this).find('input[type=checkbox]');
        const isChecked = checkbox.prop("checked");

        checkbox.prop("checked", !isChecked); 
        $(this).toggleClass('checked', !isChecked); 
    });

    $('.card-alimento input[type=checkbox]').each(function () {
        if ($(this).is(':checked')) {
            $(this).closest('.card-alimento').addClass('checked');
        }
    });
});
</script>


<script>
  $(document).ready(function () {
    $("main .container").hide().fadeIn(600);

    $("h2").css({ opacity: 0, marginTop: "20px" })
           .animate({ opacity: 1, marginTop: "0px" }, 800);

    $(".form-check").each(function (i) {
      $(this).css({ opacity: 0, marginTop: "10px" })
             .delay(i * 50)
             .animate({ opacity: 1, marginTop: "0px" }, 300);
    });

    $("button[type=submit]").css({ opacity: 0, transform: "scale(0.9)" })
                            .delay(500).animate({ opacity: 1, transform: "scale(1)" }, 500);

    $("button[type=submit]").hover(
      function () {
        $(this).css({
          transform: "scale(1.05)",
          boxShadow: "0 4px 12px rgba(0,0,0,0.2)"
        });
      },
      function () {
        $(this).css({
          transform: "scale(1)",
          boxShadow: "none"
        });
      }
    );
  });
</script>





</html>
