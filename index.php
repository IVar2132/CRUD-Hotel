<?php
// Iniciamos la sesión para verificar si el usuario está logueado
session_start();

// Si no hay sesión activa, redirigimos al login
if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit;
}

// Incluimos la conexión a la base de datos
include("conexion.php");

// Preparamos la consulta para obtener todas las habitaciones
$sql = "SELECT * FROM Habitacion ORDER BY numero_habitacion ASC";
$stmt = $conn->prepare($sql);
$stmt->execute();
$habitaciones = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Capturamos mensajes enviados por otras páginas (create, update, delete)
$msg = $_GET['msg'] ?? null;
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <title>Listado de Habitaciones - Hotel</title>
  <link rel="stylesheet" href="estilos.css">
</head>
<body class="page">
  <!-- Encabezado con navegación -->
  <header class="header">
    <div class="container nav-container">
      <a class="brand" href="#">
        <img class="logo" src="assets/img/logo.png" alt="">
        Hotel Admin
      </a>
      <ul class="nav-list">
        <li><a class="active" href="index.php">Habitaciones</a></li>
        <li><a href="create.php">Nueva</a></li>
        <li><a href="logout.php">Salir (<?= htmlspecialchars($_SESSION['usuario']) ?>)</a></li>
      </ul>
    </div>
  </header>

  <!-- Contenido principal -->
  <main class="main">
    <div class="container">
      <h2>Listado de Habitaciones</h2>

      <!-- Mensajes de éxito o error -->
      <?php if ($msg): ?>
        <div class="msg msg-ok"><?= htmlspecialchars($msg) ?></div>
      <?php endif; ?>

      <!-- Grid de habitaciones -->
      <div class="card-grid">
        <?php foreach ($habitaciones as $h): ?>
          <div class="card">
            <!-- Número de habitación -->
            <h3>Habitación <?= htmlspecialchars($h['numero_habitacion']) ?></h3>

            <!-- Tipo y estado -->
            <p><strong>Tipo:</strong> <?= htmlspecialchars($h['tipo']) ?></p>
            <p><strong>Estado:</strong> <?= htmlspecialchars($h['estado']) ?></p>

            <!-- Precio -->
            <p><strong>Precio base:</strong> $<?= htmlspecialchars($h['precio_base']) ?></p>

            <!-- Acciones CRUD -->
            <div class="card-actions">
              <a class="btn btn-outline" href="update.php?id=<?= (int)$h['habitacion_id'] ?>">Editar</a>
              <a class="btn btn-danger" href="delete.php?id=<?= (int)$h['habitacion_id'] ?>"
                 onclick="return confirm('¿Seguro que deseas eliminar esta habitación?');">
                 Borrar
              </a>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </main>

  <!-- Pie de página -->
  <footer class="footer">
    <div class="container footer-copy">© Hotel Admin</div>
  </footer>
</body>
</html>
