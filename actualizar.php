<?php
$host = "localhost";
$user = "root";
$pass = "dIeg03101";
$db = "encuesta_db";

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) die("Conexión fallida: " . $conn->connect_error);

// Recibir datos del formulario
$id           = intval($_POST['id']);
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

// Actualizar registro
$sql = "UPDATE respuestas 
        SET nombre=?, email=?, edad=?, fecha=?, genero=?, ciudad=?, intereses=?, frecuencia=?, satisfaccion=?, comentarios=? 
        WHERE id=?";
$stmt = $conn->prepare($sql);
$stmt->bind_param(
    "ssisssssssi", 
    $nombre, $email, $edad, $fecha, $genero, 
    $ciudad, $intereses, $frecuencia, $satisfaccion, $comentarios, $id
);

if ($stmt->execute()) {
    // Redirigir a lista.php con mensaje de éxito
    header("Location: lista.php?msg=actualizado");
    exit();
} else {
    echo "❌ Error al actualizar: " . $stmt->error;
}

$stmt->close();
$conn->close();
?>
