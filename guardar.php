<?php
// Datos de conexión
$host = "localhost";
$user = "root";
$pass = "dIeg03101";
$db = "encuesta_db";

// Crear conexión
$conn = new mysqli($host, $user, $pass, $db);

// Revisar conexión
if ($conn->connect_error) {
    die("❌ Conexión fallida: " . $conn->connect_error);
}

// Recibir datos del formulario
$nombre       = $_POST['nombre'];
$email        = $_POST['email'];
$edad         = $_POST['edad'];
$fecha        = $_POST['fecha'];
$genero       = $_POST['genero'];
$ciudad       = $_POST['ciudad'];
$intereses    = $_POST['intereses'];
$frecuencia   = $_POST['frecuencia'];
$satisfaccion = $_POST['satisfaccion'];
$comentarios  = $_POST['comentarios'];

// Preparar consulta
$sql = "INSERT INTO respuestas 
        (nombre, email, edad, fecha, genero, ciudad, intereses, frecuencia, satisfaccion, comentarios) 
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

$stmt = $conn->prepare($sql);
$stmt->bind_param(
    "ssisssssis", 
    $nombre, $email, $edad, $fecha, $genero, 
    $ciudad, $intereses, $frecuencia, $satisfaccion, $comentarios
);

if ($stmt->execute()) {
    // Redirigir a página de agradecimiento
    header("Location: gracias.html");
    exit();
} else {
    echo "❌ Error: " . $stmt->error;
}

$stmt->close();
$conn->close();
?>
