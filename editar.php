<?php
$host = "localhost";
$user = "root";
$pass = "dIeg03101";
$db = "encuesta_db";

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) die("Conexión fallida: " . $conn->connect_error);

if (!isset($_GET['id'])) die("No se especificó el registro.");

$id = intval($_GET['id']);
$sql = "SELECT * FROM respuestas WHERE id=?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) die("Registro no encontrado.");
$row = $result->fetch_assoc();
?>
<!doctype html>
<html lang="es">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Editar Encuesta</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-5">
  <div class="row justify-content-center">
    <div class="col-lg-8">
      <div class="card shadow-sm">
        <div class="card-body">
          <h1 class="h3 mb-3">Editar Registro #<?php echo $row['id']; ?></h1>
          <form id="editForm" action="actualizar.php" method="POST" novalidate>
            <input type="hidden" name="id" value="<?php echo $row['id']; ?>">

            <div class="mb-3">
              <label class="form-label">Nombre</label>
              <input type="text" name="nombre" class="form-control" value="<?php echo $row['nombre']; ?>" required>
            </div>

            <div class="mb-3">
              <label class="form-label">Correo</label>
              <input type="email" name="email" class="form-control" value="<?php echo $row['email']; ?>" required>
            </div>

            <div class="mb-3">
              <label class="form-label">Edad</label>
              <input type="number" name="edad" class="form-control" value="<?php echo $row['edad']; ?>" required>
            </div>

            <div class="mb-3">
              <label class="form-label">Fecha</label>
              <input type="date" name="fecha" class="form-control" value="<?php echo $row['fecha']; ?>" required>
            </div>

            <div class="mb-3">
              <label class="form-label">Género</label>
              <select name="genero" class="form-select" required>
                <option value="Masculino" <?php if($row['genero']=='Masculino') echo 'selected'; ?>>Masculino</option>
                <option value="Femenino" <?php if($row['genero']=='Femenino') echo 'selected'; ?>>Femenino</option>
                <option value="Otro" <?php if($row['genero']=='Otro') echo 'selected'; ?>>Otro</option>
              </select>
            </div>

            <div class="mb-3">
              <label class="form-label">Ciudad</label>
              <input type="text" name="ciudad" class="form-control" value="<?php echo $row['ciudad']; ?>" required>
            </div>

            <div class="mb-3">
              <label class="form-label">Intereses</label>
              <input type="text" name="intereses" class="form-control" value="<?php echo $row['intereses']; ?>">
            </div>

            <div class="mb-3">
              <label class="form-label">Frecuencia de uso de internet</label>
              <select name="frecuencia" class="form-select" required>
                <option value="Diario" <?php if($row['frecuencia']=='Diario') echo 'selected'; ?>>Diario</option>
                <option value="Semanal" <?php if($row['frecuencia']=='Semanal') echo 'selected'; ?>>Semanal</option>
                <option value="Mensual" <?php if($row['frecuencia']=='Mensual') echo 'selected'; ?>>Mensual</option>
                <option value="Rara vez" <?php if($row['frecuencia']=='Rara vez') echo 'selected'; ?>>Rara vez</option>
              </select>
            </div>

            <div class="mb-3">
              <label class="form-label">Satisfacción (1-5)</label>
              <input type="number" name="satisfaccion" class="form-control" min="1" max="5" value="<?php echo $row['satisfaccion']; ?>" required>
            </div>

            <div class="mb-3">
              <label class="form-label">Comentarios</label>
              <textarea name="comentarios" class="form-control" rows="3"><?php echo $row['comentarios']; ?></textarea>
            </div>

            <button type="button" class="btn btn-primary" id="btnConfirm">Actualizar</button>
            <a href="lista.php" class="btn btn-secondary">Volver</a>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Modal de confirmación -->
<div class="modal fade" id="confirmModal" tabindex="-1">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Confirmar actualización</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <div id="summaryContent"></div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
        <button type="button" class="btn btn-primary" id="btnSubmit">Confirmar</button>
      </div>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
const form = document.getElementById('editForm');
const btnConfirm = document.getElementById('btnConfirm');
const btnSubmit = document.getElementById('btnSubmit');

btnConfirm.addEventListener('click', () => {
  if (!form.checkValidity()) {
    form.classList.add('was-validated');
    return;
  }

  const data = {
    nombre: form.nombre.value,
    email: form.email.value,
    edad: form.edad.value,
    fecha: form.fecha.value,
    genero: form.genero.value,
    ciudad: form.ciudad.value,
    intereses: form.intereses.value,
    frecuencia: form.frecuencia.value,
    satisfaccion: form.satisfaccion.value,
    comentarios: form.comentarios.value
  };

  let summary = `<dl class="row">`;
  for (let key in data) {
    summary += `<dt class="col-sm-4">${key.charAt(0).toUpperCase()+key.slice(1)}</dt><dd class="col-sm-8">${data[key]}</dd>`;
  }
  summary += `</dl>`;

  document.getElementById('summaryContent').innerHTML = summary;

  const modal = new bootstrap.Modal(document.getElementById('confirmModal'));
  modal.show();
});

btnSubmit.addEventListener('click', () => {
  form.submit();
});
</script>
</body>
</html>
