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

// Verificamos si el formulario fue enviado
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Obtenemos y limpiamos los valores ingresados
    $numero = trim($_POST['numero_habitacion']);
    $tipo   = trim($_POST['tipo']);
    $estado = trim($_POST['estado']);
    $precio = $_POST['precio_base'];

    // Validación básica: campos requeridos y precio numérico
    if ($numero && $tipo && is_numeric($precio)) {
        // Preparamos la consulta con parámetros para evitar SQL Injection
        $sql = "INSERT INTO Habitacion (numero_habitacion, tipo, estado, precio_base)
                VALUES (:numero, :tipo, :estado, :precio)";
        $stmt = $conn->prepare($sql);

        try {
            // Ejecutamos la consulta con los valores
            $stmt->execute([
                'numero' => $numero,
                'tipo'   => $tipo,
                'estado' => $estado,
                'precio' => $precio
            ]);

            // Redirigimos al listado con mensaje de éxito
            header("Location: index.php?msg=Habitación creada");
            exit;
        } catch (PDOException $e) {
            // Mensaje de error si falla la inserción
            $error = "Error al crear la habitación.";
        }
    } else {
        // Mensaje de error si faltan datos o precio inválido
        $error = "Completa número, tipo y precio válido.";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <title>Nueva Habitación - Hotel</title>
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
        <li><a href="index.php">Habitaciones</a></li>
        <li><a class="active" href="create.php">Nueva</a></li>
        <li><a href="logout.php">Salir (<?= htmlspecialchars($_SESSION['usuario']) ?>)</a></li>
      </ul>
    </div>
  </header>

  <!-- Contenido principal -->
  <main class="main">
    <div class="container">
      <div class="form-card">
        <h2 style="margin-top:0;">Nueva Habitación</h2>

        <!-- Mensaje de error si existe -->
        <?php if (!empty($error)) echo "<div class='msg msg-err'>{$error}</div>"; ?>

        <!-- Formulario de creación -->
        <form method="post">
          <label>Número
            <input type="text" name="numero_habitacion" required>
          </label>
          <label>Tipo
            <input type="text" name="tipo" required>
          </label>
          <label>Estado
            <select name="estado" required>
              <option value="Disponible">Disponible</option>
              <option value="Ocupada">Ocupada</option>
              <option value="Mantenimiento">Mantenimiento</option>
            </select>
          </label>
          <label>Precio base
            <input type="number" step="0.01" min="0" name="precio_base" required>
          </label>
          <div class="form-actions">
            <button class="btn btn-primary" type="submit">Guardar</button>
            <a class="btn btn-outline" href="index.php">Cancelar</a>
          </div>
        </form>
      </div>
    </div>
  </main>

  <!-- Pie de página -->
  <footer class="footer">
    <div class="container footer-copy">© Hotel Admin</div>
  </footer>
</body>
</html>
