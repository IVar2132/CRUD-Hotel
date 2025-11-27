<?php
// Iniciamos la sesión para poder guardar datos del usuario
session_start();

// Incluimos el archivo de conexión a la base de datos
include("conexion.php");

// Verificamos si el formulario fue enviado
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Obtenemos los valores ingresados por el usuario
    $usuario = trim($_POST['usuario']);
    $password = $_POST['password'];

    // Preparamos la consulta para buscar el usuario en la base de datos
    $sql = "SELECT * FROM usuarios WHERE usuario = :usuario";
    $stmt = $conn->prepare($sql);
    $stmt->execute(['usuario' => $usuario]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    // Verificamos si el usuario existe y la contraseña es correcta
    if ($user && password_verify($password, $user['password'])) {
        // Guardamos datos en la sesión
        $_SESSION['usuario'] = $user['usuario'];
        $_SESSION['rol'] = $user['rol'];

        // Redirigimos al listado de habitaciones
        header("Location: index.php");
        exit;
    } else {
        // Mensaje de error si las credenciales no son válidas
        $error = "Usuario o contraseña incorrectos.";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <title>Login - Hotel</title>
  <link rel="stylesheet" href="estilos.css">
</head>
<body class="page">
  <!-- Encabezado con marca -->
  <header class="header">
    <div class="container nav-container">
      <a class="brand" href="#">
        <img class="logo" src="assets/img/logo.png" alt="">
        Hotel Admin
      </a>
      <ul class="nav-list">
        <li><a class="active" href="login.php">Login</a></li>
      </ul>
    </div>
  </header>

  <!-- Contenido principal -->
  <main class="main">
    <div class="container">
      <div class="form-card">
        <h2 style="margin-top:0;">Acceso</h2>

        <!-- Mensaje de error si existe -->
        <?php if (!empty($error)) echo "<div class='msg msg-err'>{$error}</div>"; ?>

        <!-- Formulario de login -->
        <form method="post">
          <label>Usuario
            <input type="text" name="usuario" required>
          </label>
          <label>Contraseña
            <input type="password" name="password" required>
          </label>
          <div class="form-actions">
            <button class="btn btn-primary" type="submit">Ingresar</button>
            <a class="btn btn-outline" href="#">Recuperar acceso</a>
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
