<?php
session_start();
include 'conexion.php';

$correo = $_POST['correo'];
$password = $_POST['password'];

$sql = "SELECT * FROM usuarios WHERE correo = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $correo);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
  $row = $result->fetch_assoc();
  if (password_verify($password, $row['password'])) {
    $_SESSION['nombre'] = $row['nombre'];
    header("Location: ../index.html");
    exit();
  } else {
    echo "<script>alert('Contraseña incorrecta');window.location='../login.html';</script>";
  }
} else {
  echo "<script>alert('Usuario no encontrado');window.location='../login.html';</script>";
}

$stmt->close();
$conn->close();
?>
