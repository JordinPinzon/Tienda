<?php
session_start();

if (!isset($_SESSION["nombre"])) {
    header("Location: login.php");
    exit;
}

require __DIR__ . "/conexion.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $stock = filter_var(
        $_POST["stock"] ?? "",
        FILTER_VALIDATE_INT,
        ["options" => ["min_range" => 0]]
    );
    $codigo = $_POST["codigo"] ?? "";

    if ($stock !== false && $codigo !== "") {
        $consulta = $conexion->prepare(
            "UPDATE productos SET stock = ? WHERE codigo = ?"
        );
        $consulta->execute([$stock, $codigo]);
    }

    header("Location: panel.php");
    exit;
}

$productos = $conexion->query(
    "SELECT * FROM productos ORDER BY codigo"
)->fetchAll();
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Panel · Tienda</title>
  <link rel="stylesheet" href="css/estilos.css">
</head>
<body>
  <header class="encabezado">
    <h1>Panel de la tienda</h1>
    <nav>
      <a href="http://localhost:8001">Ver tienda</a>
      <a href="salir.php">Salir</a>
    </nav>
  </header>

  <main class="caja">
    <h2>Hola, <?= htmlspecialchars($_SESSION["nombre"]) ?></h2>

    <table class="tabla">
      <tr><th></th><th>Producto</th><th>Precio</th><th>Stock</th></tr>
      <?php foreach ($productos as $p): ?>
        <tr>
          <td><?= htmlspecialchars($p["emoji"] ?? "") ?></td>
          <td><?= htmlspecialchars($p["nombre"]) ?></td>
          <td>$<?= number_format($p["precio"], 2) ?></td>
          <td>
            <form method="post">
              <input type="hidden" name="codigo" value="<?= htmlspecialchars($p["codigo"]) ?>">
              <input type="number" name="stock" min="0" required value="<?= $p["stock"] ?>">
              <button class="boton">Guardar</button>
            </form>
          </td>
        </tr>
      <?php endforeach; ?>
    </table>
  </main>
</body>
</html>