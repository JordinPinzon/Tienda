<?php
session_start();
require __DIR__ . "/conexion.php";

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $correo = trim($_POST["correo"] ?? "");
    $clave = $_POST["clave"] ?? "";

    $consulta = $conexion->prepare("SELECT nombre, clave FROM usuarios WHERE correo = ?");
    $consulta->execute([$correo]);
    $usuario = $consulta->fetch();

    if ($usuario && password_verify($clave, $usuario["clave"])) {
        session_regenerate_id(true);
        $_SESSION["nombre"] = $usuario["nombre"];

        header("Location: panel.php");
        exit;
    }

    $error = "Correo o contraseña incorrectos";
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Iniciar sesión · Tienda</title>
  <link rel="stylesheet" href="css/estilos.css">
</head>
<body>
  <main class="caja">
    <h2>Iniciar sesión</h2>
    <form method="post">
      <input name="correo" type="email" placeholder="Correo" required>
      <input name="clave" type="password" placeholder="Contraseña" required>
      <button class="boton">Entrar</button>
    </form>
    <p class="error"><?= htmlspecialchars($error) ?></p>
    <a href="registro.php">Crear una cuenta</a>
  </main>
</body>
</html>