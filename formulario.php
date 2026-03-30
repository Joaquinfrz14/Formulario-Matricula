<?php
$nombre   = "";
$apellido = "";
$rut      = "";
$dir      = "";
$civil    = "";
$cel      = "";
$ingresos = "";
$correo   = "";
$errores  = [];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nombre   = $_POST['nombre'];
    $apellido = $_POST['apellido'];
    $rut      = $_POST['rut'];
    $dir      = $_POST['dir'];
    $civil    = $_POST['civil'];
    $cel      = $_POST['cel'];
    $ingresos = $_POST['ingresos'];
    $correo   = $_POST['correo'];

    if ($nombre == "") {
        $errores[] = "El nombre es obligatorio.";
    } elseif (strlen($nombre) > 20) {
        $errores[] = "El nombre no puede tener más de 20 caracteres.";
    }

    if ($apellido == "") {
        $errores[] = "El apellido es obligatorio.";
    } elseif (strlen($apellido) > 20) {
        $errores[] = "El apellido no puede tener más de 20 caracteres.";
    }

    if ($rut == "") {
        $errores[] = "El RUT es obligatorio.";
    } elseif (strpos($rut, '-') === false) {
        $errores[] = "El RUT debe tener guion, por ejemplo 12345678-5.";
    }

    if (strlen($dir) > 20) {
        $errores[] = "La dirección no puede tener más de 20 caracteres.";
    }

    if ($civil == "") {
        $errores[] = "Selecciona un estado civil.";
    }

    if ($cel != "") {
        $cel_limpio = str_replace(' ', '', $cel);
        if (!preg_match('/^569[0-9]{8}$/', $cel_limpio)) {
            $errores[] = "El celular debe tener el formato 569 XXXXXXXX.";
        }
    }

    if ($correo == "") {
        $errores[] = "El correo es obligatorio.";
    } elseif (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
        $errores[] = "El correo no es válido.";
    }

    if (count($errores) == 0) {
        ?>
        <form id="ir" action="carrera.php" method="post">
            <input type="hidden" name="nombre"   value="<?= htmlspecialchars($nombre) ?>">
            <input type="hidden" name="apellido" value="<?= htmlspecialchars($apellido) ?>">
            <input type="hidden" name="rut"      value="<?= htmlspecialchars($rut) ?>">
            <input type="hidden" name="dir"      value="<?= htmlspecialchars($dir) ?>">
            <input type="hidden" name="civil"    value="<?= htmlspecialchars($civil) ?>">
            <input type="hidden" name="cel"      value="<?= htmlspecialchars($cel) ?>">
            <input type="hidden" name="ingresos" value="<?= htmlspecialchars($ingresos) ?>">
            <input type="hidden" name="correo"   value="<?= htmlspecialchars($correo) ?>">
        </form>
        <script>document.getElementById('ir').submit();</script>
        <?php
        exit;
    }
}
?>
<html>
    <head>
        <title>Formulario del Estudiante</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background: linear-gradient(180deg, #f7f1ea 0%, #ede4d8 100%);
            color: #333;
        }
        #contenedor{
            display: flex;
            min-height: 100vh;
        }
        #menu{
            width: 180px;
            background: linear-gradient(180deg, #d7e8f8 0%, #cfdff5 100%);
            min-height: 100vh;
            padding: 22px 14px;
            box-shadow: 2px 0 14px rgba(0, 0, 0, 0.08);
            border-right: 1px solid rgba(255, 255, 255, 0.7);
        }
        #menu img{
            display: block;
            width: 80px;
            height: auto;
            margin: 0 auto 16px;
            border-radius: 16px;
            object-fit: cover;
            background: #ffffff;
            padding: 6px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
        }
        .menu-links{ margin-top: 20px; }
        .menu-links a{
            display: block;
            margin-bottom: 8px;
            color: #3d3d6e;
            text-decoration: none;
            padding: 8px 10px;
            border-radius: 8px;
            background: rgba(255, 255, 255, 0.65);
        }
        .menu-links a:hover{ background: rgba(255, 255, 255, 0.95); }
        .phone-prefix{
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .phone-prefix span{
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 46px;
            padding: 10px 12px;
            background: #f0f4ff;
            border: 1px solid #ced7e4;
            border-radius: 8px;
            color: #37517d;
            font-weight: bold;
        }
        .phone-prefix input{ flex: 1; margin-bottom: 0; }
        #contenido{
            flex: 1;
            padding: 26px;
            max-width: 920px;
            margin: 0 auto;
        }
        h1{ font-size: 28px; color: #22315e; margin-top: 0; margin-bottom: 10px; }
        h2{ color: #1a237e; border-bottom: 1px solid #b1b1b1; padding-bottom: 6px; margin-top: 0; }
        .bloque{
            background-color: #eef5fb;
            padding: 20px;
            margin-bottom: 18px;
            border-radius: 10px;
            box-shadow: 0 1px 2px rgba(0, 0, 0, 0.06);
            border: 1px solid rgba(255, 255, 255, 0.6);
        }
        form{ display: grid; gap: 18px; }
        .form-grid{
            display: grid;
            grid-template-columns: repeat(2, minmax(0,1fr));
            gap: 16px;
        }
        .field-item{ display: grid; gap: 6px; }
        .form-actions{ text-align: right; }
        @media (max-width: 760px) {
            .form-grid{ grid-template-columns: 1fr; }
        }
        label{ display: block; margin-bottom: 4px; font-weight: bold; }
        input, select{
            width: 100%;
            padding: 9px;
            margin-bottom: 12px;
            border: 1px solid #b0b0b0;
            border-radius: 5px;
            box-sizing: border-box;
            background: #fff;
            transition: border-color 0.2s ease, box-shadow 0.2s ease;
        }
        input:focus, select:focus{
            outline: none;
            border-color: #7a96d6;
            box-shadow: 0 0 0 3px rgba(122, 150, 214, 0.18);
        }
        button{
            background-color: #1a237e;
            color: white;
            border: none;
            padding: 10px 20px;
            cursor: pointer;
            font-size: 15px;
            border-radius: 5px;
            transition: background-color 0.2s ease, transform 0.15s ease;
        }
        button:hover{ background-color: #283593; transform: translateY(-1px); }
        .error-list{
            background-color: #ffcdd2;
            color: #b71c1c;
            border: 1px solid #ef9a9a;
            padding: 12px;
            margin-bottom: 16px;
            border-radius: 6px;
        }
    </style>
    </head>    
    <body>
        <div id="contenedor">
            <div id="menu">
                <img src="juice.jpg" alt="Logo">
                <div class="menu-links">
                    <a href="index.php">Volver al login</a>
                    <a href="formulario.php">Formulario</a>
                </div>
            </div>
            
            <div id="contenido">
                <div class="bloque">
                    <h1>Formulario del Estudiante</h1>
                    <p>Completa tus datos personales para continuar.</p>
                </div>
                <div class="bloque">
                    <h2>Datos personales</h2>

                    <?php if (!empty($errores)): ?>
                        <div class="error-list">
                            <ul>
                                <?php foreach ($errores as $e): ?>
                                    <li><?= htmlspecialchars($e) ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    <?php endif; ?>

                    <form action="formulario.php" method="post">
                        <div class="form-grid">
                            <div class="field-item">
                                <label>Nombre:</label>
                                <input type="text" name="nombre" maxlength="20" placeholder="Nombre" value="<?= htmlspecialchars($nombre) ?>">
                            </div>
                            <div class="field-item">
                                <label>Apellido:</label>
                                <input type="text" name="apellido" maxlength="20" placeholder="Apellido" value="<?= htmlspecialchars($apellido) ?>">
                            </div>
                            <div class="field-item">
                                <label>RUT:</label>
                                <input type="text" id="rut" name="rut" placeholder="12.345.678-5" maxlength="12" value="<?= htmlspecialchars($rut) ?>">
                            </div>
                            <div class="field-item">
                                <label>Dirección:</label>
                                <input type="text" name="dir" maxlength="20" placeholder="Dirección" value="<?= htmlspecialchars($dir) ?>">
                            </div>
                            <div class="field-item">
                                <label>Estado Civil:</label>
                                <select name="civil">
                                    <option value="">Selecciona</option>
                                    <option value="soltero" <?= $civil == 'soltero' ? 'selected' : '' ?>>Soltero</option>
                                    <option value="viudo"   <?= $civil == 'viudo'   ? 'selected' : '' ?>>Viudo</option>
                                    <option value="casado"  <?= $civil == 'casado'  ? 'selected' : '' ?>>Casado</option>
                                </select>
                            </div>
                            <div class="field-item">
                                <label>Celular:</label>
                                <div class="phone-prefix">
                                    <span>569 </span>
                                    <input type="text" id="cel" name="cel" maxlength="12" placeholder="569 XXXXXXXX" value="<?= htmlspecialchars($cel ?: '569 ') ?>">
                                </div>
                            </div>
                            <div class="field-item">
                                <label>Correo:</label>
                                <input type="email" name="correo" maxlength="50" placeholder="correo@ejemplo.com" value="<?= htmlspecialchars($correo) ?>">
                            </div>
                            <div class="field-item">
                                <label>Ingresos mensuales:</label>
                                <input type="number" name="ingresos" placeholder="Ingresos promedio" value="<?= htmlspecialchars($ingresos) ?>">
                            </div>
                        </div>
                        <div class="form-actions">
                            <button type="submit">Siguiente</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <script>
            var rutInput = document.getElementById('rut');
            if (rutInput) {
                rutInput.addEventListener('input', function () {
                    var v = this.value.toUpperCase().replace(/[^0-9K]/g, '');
                    if (v.length <= 1) { this.value = v; return; }
                    var dv = v.slice(-1);
                    var num = v.slice(0, -1);
                    var r = '';
                    while (num.length > 3) { r = '.' + num.slice(-3) + r; num = num.slice(0, -3); }
                    this.value = (num + r + '-' + dv).slice(0, 12);
                });
            }

            var celInput = document.getElementById('cel');
            if (celInput) {
                celInput.addEventListener('input', function () {
                    var d = this.value.replace(/\D/g, '');
                    if (!d.startsWith('569')) d = '569' + d.replace(/^569/, '');
                    if (d.length > 11) d = d.slice(0, 11);
                    this.value = '569 ' + d.slice(3);
                });
                celInput.addEventListener('keydown', function (e) {
                    if ((e.key === 'Backspace' || e.key === 'Delete') && this.selectionStart <= 4) e.preventDefault();
                });
                if (!celInput.value || celInput.value == '569 ') celInput.value = '569 ';
            }

            ['nombre', 'apellido'].forEach(function(id) {
                var el = document.querySelector('[name="' + id + '"]');
                if (el) el.addEventListener('input', function () {
                    this.value = this.value.replace(/[^A-Za-zÁÉÍÓÚÑáéíóúñ\s]/g, '').slice(0, 20);
                });
            });
        </script>
    </body>
</html>