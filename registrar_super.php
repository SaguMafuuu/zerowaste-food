<?php
include 'bd_pdo.php'; 

session_start();
if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit();
}

$stmt = $pdo->prepare("
    SELECT id_tipo, nombre_tipo
    FROM public.tipos_alimento;
");
$stmt->execute();
$tipo_alimentos = $stmt->fetchAll();


$stmt = $pdo->prepare('
SELECT 
    u.id_user,
    u.username,
    r.id_refri,
    r.nombre AS nombre_refri
FROM 
    usuarios u
JOIN 
    usuario_refrigerador ur ON u.id_user = ur.id_user
JOIN 
    refrigerador r ON ur.id_refri = r.id_refri
WHERE u.id_user = :id_user

');
$stmt->bindParam(':id_user', $_SESSION['id_usuario']);
$stmt->execute();
$refrigeradores_usu = $stmt->fetchAll();


?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Registrar Productos del Súper</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  
  <link rel="stylesheet" href="styles/body.css"> 
    <link rel="stylesheet" href="styles/buttons.css">
</head>
<body class="bg-glass d-flex flex-column min-vh-100">

<?php include 'header_user.php'; ?>

<div class="container py-5">
  <div class="text-center mb-5">
    <h2 class="fw-bold ">Registrar Productos del Súper</h2>
    <p class="text-muted">Lleva el control de tus productos fácilmente</p>
  </div>

 
  <div class="d-flex justify-content-end mb-4">
    <button class="btn btn-dark btn-lg shadow-sm" data-bs-toggle="modal" data-bs-target="#productoModal">
      <i class="bi bi-plus-circle"></i> Agregar Producto
    </button>
  </div>


  <ul class="list-group mb-4 shadow-sm" id="lista-productos">
 
  </ul>

  
  <form action="guardar_productos.php" method="POST" id="form-envio" class="border p-4 rounded shadow-sm bg-light">
    <input type="hidden" name="productos" id="productos_json">

    <div class="mb-4 row align-items-center">
      <label for="refrigerador" class="col-sm-4 col-form-label fw-semibold">Selecciona un Refrigerador</label>
      <div class="col-sm-8">
        <select id="refrigerador" name="refrigerador" class="form-select">
          <?php foreach ($refrigeradores_usu as $tipo) { ?>
            <option value="<?php echo $tipo["id_refri"]; ?>">
              <?php echo $tipo["nombre_refri"]; ?>
            </option>
          <?php } ?>
        </select>
      </div>
    </div>

    <div class="text-end">
      <button type="submit" class="btn btn-light btn-lg shadow-sm">
        <i class="bi bi-database-fill-check"></i> Guardar Super
      </button>
    </div>
  </form>
</div>


<div class="modal fade" id="productoModal" tabindex="-1" aria-labelledby="productoModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content shadow-lg">
      <form id="form-producto">
        <div class="modal-header bg-primary text-white">
          <h5 class="modal-title" id="productoModalLabel">Agregar Producto</h5>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Cerrar"></button>
        </div>
        <div class="modal-body">

          <div class="mb-3">
            <label for="nombre" class="form-label">Nombre del producto</label>
            <input type="text" class="form-control" id="nombre" required>
            <div class="invalid-feedback">El nombre del producto no puede estar vacío.</div>
          </div>

          <div class="mb-3">
            <label for="cantidad" class="form-label">Cantidad</label>
            <input type="number" class="form-control" id="cantidad" required min="1">
            <div class="invalid-feedback">La cantidad debe ser mayor o igual a 1.</div>
          </div>

          <div class="mb-3">
            <label for="fecha" class="form-label">Fecha de caducidad</label>
            <input type="date" class="form-control" id="fecha" required>
            <div class="invalid-feedback">La fecha de caducidad debe ser posterior al día de hoy.</div>
          </div>

          <div class="mb-3">
            <label for="tipo" class="form-label">Tipo de alimento</label>
            <select class="form-select" id="tipo" name="tipo" required>
              <option value="">Selecciona una opción</option>
              <?php foreach ($tipo_alimentos as $tipo): ?>
                <option value="<?= htmlspecialchars($tipo['id_tipo']) ?>">
                  <?= htmlspecialchars($tipo['nombre_tipo']) ?>
                </option>
              <?php endforeach; ?>
            </select>
            <div class="invalid-feedback">Debe seleccionar un tipo de alimento.</div>
          </div>

        </div>
        <div class="modal-footer">
          <button type="submit" class="btn btn-primary">
            <i class="bi bi-plus-lg"></i> Agregar
          </button>
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
        </div>
      </form>
    </div>
  </div>
</div>



<div class="modal fade" id="productoModal" tabindex="-1" aria-labelledby="productoModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <form id="form-producto">
        <div class="modal-header">
          <h5 class="modal-title" id="productoModalLabel">Agregar Producto</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
        </div>
        <div class="modal-body">

        <div class="mb-3">
            <label for="nombre" class="form-label">Nombre del producto</label>
            <input type="text" class="form-control" id="nombre" required>
            <div class="invalid-feedback">El nombre del producto no puede estar vacío.</div>
        </div>

        <div class="mb-3">
            <label for="cantidad" class="form-label">Cantidad</label>
            <input type="number" class="form-control" id="cantidad" required min="1">
            <div class="invalid-feedback">La cantidad debe ser mayor o igual a 1.</div>
        </div>

        <div class="mb-3">
            <label for="fecha" class="form-label">Fecha de caducidad</label>
            <input type="date" class="form-control" id="fecha" required>
            <div class="invalid-feedback">La fecha de caducidad debe ser posterior al día de hoy.</div>
        </div>

        <div class="mb-3">
            <label for="tipo" class="form-label">Tipo de alimento</label>
            <select class="form-select" id="tipo" name="tipo" required>
                <option value="">Selecciona una opción</option>
                <?php foreach ($tipo_alimentos as $tipo): ?>
                    <option value="<?= htmlspecialchars($tipo['id_tipo']) ?>">
                        <?= htmlspecialchars($tipo['nombre_tipo']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <div class="invalid-feedback">Debe seleccionar un tipo de alimento.</div>
        </div>


        </div>
        <div class="modal-footer">
          <button type="submit" class="btn btn-primary">Agregar</button>
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
        </div>
      </form>
    </div>
  </div>
</div>

<?php include 'footer_user.php'; ?>

<script>
  document.addEventListener('DOMContentLoaded', function () {
    const modal = document.getElementById('productoModal');

    if (modal) {
      modal.addEventListener('hidden.bs.modal', function () {
        setTimeout(() => {
          const anyVisibleModal = document.querySelector('.modal.show');
          if (!anyVisibleModal) {
            document.querySelectorAll('.modal-backdrop').forEach(el => el.remove());
            document.body.classList.remove('modal-open');
          }
        }, 300);
      });
    }
  });
</script>



<script>
  let productos = [];
  let editandoIndex = null;

  document.getElementById('form-producto').addEventListener('submit', function(e) {
    e.preventDefault();

   
    const nombre = document.getElementById('nombre').value.trim();
    const cantidad = parseInt(document.getElementById('cantidad').value);
    const fecha = document.getElementById('fecha').value;
    const tipo = document.getElementById('tipo').value;

  
    limpiarErrores();

    
    if (!validarProducto(nombre, cantidad, fecha)) {
      return; 
    }

    const producto = { nombre, cantidad, fecha, tipo };

    if (editandoIndex !== null) {
      productos[editandoIndex] = producto;
      editandoIndex = null;
    } else {
      productos.push(producto);
    }

    actualizarLista();

    const modal = bootstrap.Modal.getInstance(document.getElementById('productoModal'));
    modal.hide();
    this.reset();
    document.querySelector('#form-producto button[type="submit"]').textContent = "Agregar";
    document.getElementById('productoModalLabel').textContent = "Agregar Producto";
  });

  function validarProducto(nombre, cantidad, fecha) {
    let valido = true;

    
    if (nombre === "") {
      document.getElementById('nombre').classList.add('is-invalid');
      const errorMsg = document.createElement('div');
      errorMsg.classList.add('invalid-feedback');
      errorMsg.textContent = 'El nombre del producto no puede estar vacío.';
      document.getElementById('nombre').parentElement.appendChild(errorMsg);
      valido = false;
    }

    
    if (isNaN(cantidad) || cantidad < 1) {
      document.getElementById('cantidad').classList.add('is-invalid');
      const errorMsg = document.createElement('div');
      errorMsg.classList.add('invalid-feedback');
      errorMsg.textContent = 'La cantidad debe ser mayor o igual a 1.';
      document.getElementById('cantidad').parentElement.appendChild(errorMsg);
      valido = false;
    }

   
    const hoy = new Date();
    const fechaInput = new Date(fecha);
    hoy.setHours(0, 0, 0, 0); 

    if (fecha === "" || fechaInput <= hoy) {
      document.getElementById('fecha').classList.add('is-invalid');
      const errorMsg = document.createElement('div');
      errorMsg.classList.add('invalid-feedback');
      errorMsg.textContent = 'La fecha de caducidad debe ser posterior al día de hoy.';
      document.getElementById('fecha').parentElement.appendChild(errorMsg);
      valido = false;
    }

    return valido; 
  }


  function limpiarErrores() {
    const campos = ['nombre', 'cantidad', 'fecha'];
    campos.forEach(campo => {
      document.getElementById(campo).classList.remove('is-invalid');
      const feedback = document.querySelector(`#${campo} + .invalid-feedback`);
      if (feedback) {
        feedback.remove();
      }
    });
  }

  function actualizarLista() {
    const lista = document.getElementById('lista-productos');
    lista.innerHTML = "";

    productos.forEach((producto, index) => {
      const item = document.createElement('li');
      item.className = 'list-group-item d-flex justify-content-between align-items-center';
      item.innerHTML = `
        <div>
          <strong>${producto.nombre}</strong> - ${producto.cantidad} unidades - ${producto.tipo} (Caduca: ${producto.fecha})
        </div>
        <div>
          <button class="btn btn-sm btn-warning me-2" onclick="editarProducto(${index})">Editar</button>
          <button class="btn btn-sm btn-danger" onclick="eliminarProducto(${index})">Eliminar</button>
        </div>
      `;
      lista.appendChild(item);
    });
  }

  function eliminarProducto(index) {
    productos.splice(index, 1);
    actualizarLista();
  }

  function editarProducto(index) {
    const producto = productos[index];
    editandoIndex = index;

    document.getElementById('nombre').value = producto.nombre;
    document.getElementById('cantidad').value = producto.cantidad;
    document.getElementById('fecha').value = producto.fecha;
    document.getElementById('tipo').value = producto.tipo;

    document.querySelector('#form-producto button[type="submit"]').textContent = "Guardar cambios";
    document.getElementById('productoModalLabel').textContent = "Editar Producto";

    const modal = new bootstrap.Modal(document.getElementById('productoModal'));
    modal.show();
  }

  document.getElementById('form-envio').addEventListener('submit', function() {
    document.getElementById('productos_json').value = JSON.stringify(productos);
  });
</script>




</body>
</html>