<?php
$host = "localhost";
$user = "root";
$pass = "dIeg03101";
$db = "encuesta_db";

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) die("Conexión fallida: " . $conn->connect_error);

$result = $conn->query("SELECT * FROM respuestas ORDER BY id ASC");
?>

<!doctype html>
<html lang="es">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Lista de Encuestas</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-5">

  <h1 class="mb-4">Registros de Encuestas</h1>

  <?php if(isset($_GET['msg']) && $_GET['msg']=='actualizado'): ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
      ✅ Registro actualizado correctamente.
      <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
  <?php endif; ?>

  <table class="table table-striped table-bordered">
    <thead class="table-dark">
      <tr>
        <th>ID</th>
        <th>Nombre</th>
        <th>Email</th>
        <th>Edad</th>
        <th>Fecha</th>
        <th>Género</th>
        <th>Ciudad</th>
        <th>Intereses</th>
        <th>Frecuencia</th>
        <th>Satisfacción</th>
        <th>Comentarios</th>
        <th>Acciones</th>
      </tr>
    </thead>
    <tbody>
      <?php while($row = $result->fetch_assoc()): ?>
      <tr>
        <td><?php echo $row['id']; ?></td>
        <td><?php echo $row['nombre']; ?></td>
        <td><?php echo $row['email']; ?></td>
        <td><?php echo $row['edad']; ?></td>
        <td><?php echo $row['fecha']; ?></td>
        <td><?php echo $row['genero']; ?></td>
        <td><?php echo $row['ciudad']; ?></td>
        <td><?php echo $row['intereses']; ?></td>
        <td><?php echo $row['frecuencia']; ?></td>
        <td><?php echo $row['satisfaccion']; ?></td>
        <td><?php echo $row['comentarios']; ?></td>
        <td>
          <a href="editar.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-warning">Editar</a>
        </td>
      </tr>
      <?php endwhile; ?>
    </tbody>
  </table>

</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
