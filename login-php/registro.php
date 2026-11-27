<?php
require __DIR__ . "/conexion.php";

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nombre = trim($_POST["nombre"] ?? "");
    $correo = trim($_POST["correo"] ?? "");
    $clave = $_POST["clave"] ?? "";

    if ($nombre === "" || !filter_var($correo, FILTER_VALIDATE_EMAIL)) {
        $error = "Ingresa tu nombre y un correo válido";
    } elseif (strlen($clave) < 6) {
        $error = "La contraseña debe tener al menos 6 caracteres";
    } else {
        $consulta = $conexion->prepare(
            "INSERT INTO usuarios (nombre, correo, clave) VALUES (?, ?, ?)
             ON CONFLICT(correo) DO NOTHING"
        );
        $consulta->execute([$nombre, $correo, password_hash($clave, PASSWORD_DEFAULT)]);

        if ($consulta->rowCount() === 0) {
            $error = "Ese correo ya está registrado";
        } else {
            header("Location: login.php");
            exit;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Crear cuenta · Tienda</title>
  <link rel="stylesheet" href="css/estilos.css">
</head>
<body>
  <main class="caja">
    <h2>Crear cuenta</h2>
    <form method="post">
      <input name="nombre" placeholder="Nombre" required>
      <input name="correo" type="email" placeholder="Correo" required>
      <input name="clave" type="password" placeholder="Contraseña (mínimo 6)" required>
      <button class="boton">Crear cuenta</button>
    </form>
    <p class="error"><?= htmlspecialchars($error) ?></p>
    <a href="login.php">Ya tengo cuenta</a>
  </main>
</body>
</html>