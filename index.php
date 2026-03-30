<?php
$mensaje = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $usuario = trim($_POST['usuario'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if ($usuario === 'joaquin' && $password === '1234') {
        header('Location: formulario.php');
        exit;
    }

    $mensaje = 'Usuario y/o contraseña incorrectos';
}
?>

<html>
<head>
  <title>Login</title>
  <style>
    body {
      background-color: #add8e6;
      font-family: Arial, sans-serif;
      text-align: center;
      padding-top: 80px;
    }

    .caja {
      background-color: white;
      width: 300px;
      margin: 0 auto;
      padding: 30px;
      border: 1px solid #999;
    }

    h1 {
      color: #1a237e;
      margin-bottom: 20px;
    }

    label {
      display: block;
      text-align: left;
      margin-bottom: 4px;
      font-weight: bold;
    }

    input {
      width: 100%;
      padding: 8px;
      margin-bottom: 14px;
      border: 1px solid #999;
      box-sizing: border-box;
    }

    button {
      background-color: #1a237e;
      color: white;
      padding: 10px 20px;
      border: none;
      cursor: pointer;
      width: 100%;
      font-size: 16px;
    }

    button:hover {
      background-color: #283593;
    }

    #mensaje {
      margin-top: 12px;
      color: red;
      font-weight: bold;
    }
  </style>
</head>
<body>
  <div class="caja">
    <h1>Iniciar Sesión</h1>
    <form method="post" action="">
      <label for="usuario">Usuario:</label>
      <input type="text" id="usuario" name="usuario" placeholder="Ingresa tu usuario" maxlength="20" required>

      <label for="password">Contraseña:</label>
      <input type="password" id="password" name="password" placeholder="Ingresa tu contraseña" maxlength="20" required>

      <button type="submit">Ingresar</button>
    </form>
    <p id="mensaje"><?= htmlspecialchars($mensaje) ?></p>
  </div>
</body>
</html>