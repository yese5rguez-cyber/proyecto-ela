<?php
include 'conexion.php';

$nombre = $_POST['nombre'];
$correo = $_POST['correo'];
$password = password_hash($_POST['password'], PASSWORD_DEFAULT);

$sql = "INSERT INTO usuarios (nombre, correo, password) VALUES (?, ?, ?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("sss", $nombre, $correo, $password);

if ($stmt->execute()) {
  echo "<script>alert('Registro exitoso, ahora puedes iniciar sesión');window.location='../login.html';</script>";
} else {
  echo "<script>alert('Error: el correo ya está registrado');window.location='../register.html';</script>";
}
$stmt->close();
$conn->close();
?>
