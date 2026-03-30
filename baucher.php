<?php
$nombre        = $_POST['nombre']        ?? '';
$apellido      = $_POST['apellido']      ?? '';
$rut           = $_POST['rut']           ?? '';
$dir           = $_POST['dir']           ?? '';
$civil         = $_POST['civil']         ?? '';
$cel           = $_POST['cel']           ?? '';
$ingresos      = $_POST['ingresos']      ?? '';
$correo        = $_POST['correo']        ?? '';
$escuela       = $_POST['escuela']       ?? '';
$carrera       = $_POST['carrera']       ?? '';
$arancel       = $_POST['arancel']       ?? '';
$cuotas        = $_POST['cuotas']        ?? '';
$cuota_mensual = $_POST['cuota_mensual'] ?? '';
$aval          = $_POST['aval']          ?? '';
$fecha         = date('d/m/Y H:i');
?>
<html>
    <head>
        <title>Baucher de Matricula</title>
        <style>
            body {
                font-family: Arial, sans-serif;
                margin: 0;
                padding: 0;
                background: linear-gradient(180deg, #f7f1ea 0%, #ede4d8 100%);
                color: #333;
            }
            #contenedor { display: flex; min-height: 100vh; }
            #menu {
                width: 180px;
                background: linear-gradient(180deg, #d7e8f8 0%, #cfdff5 100%);
                min-height: 100vh;
                padding: 22px 14px;
                box-shadow: 2px 0 14px rgba(0, 0, 0, 0.08);
                border-right: 1px solid rgba(255, 255, 255, 0.7);
            }
            #menu img {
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
            .menu-links { margin-top: 20px; }
            .menu-links a {
                display: block;
                margin-bottom: 8px;
                color: #3d3d6e;
                text-decoration: none;
                padding: 8px 10px;
                border-radius: 8px;
                background: rgba(255, 255, 255, 0.65);
            }
            .menu-links a:hover { background: rgba(255, 255, 255, 0.95); }
            #contenido { flex: 1; padding: 26px; max-width: 860px; margin: 0 auto; }
            h1 { font-size: 26px; color: #22315e; margin-top: 0; margin-bottom: 6px; }
            h2 { color: #1a237e; border-bottom: 1px solid #b1b1b1; padding-bottom: 6px; margin-top: 0; font-size: 16px; }
            .bloque {
                background-color: #eef5fb;
                padding: 20px;
                margin-bottom: 18px;
                border-radius: 10px;
                box-shadow: 0 1px 2px rgba(0, 0, 0, 0.06);
                border: 1px solid rgba(255, 255, 255, 0.6);
            }
            table { width: 100%; border-collapse: collapse; font-size: 14px; }
            td { padding: 8px 10px; border-bottom: 1px solid #d6e4f0; vertical-align: top; }
            td:first-child { font-weight: bold; color: #444; width: 40%; }
            tr:last-child td { border-bottom: none; }
            .aviso {
                background: #fff3cd;
                border: 1px solid #ffc107;
                border-radius: 6px;
                padding: 10px 14px;
                font-size: 13px;
                color: #6d4c00;
                margin-top: 10px;
            }
            .acciones { display: flex; gap: 10px; margin-top: 4px; }
            button, .btn-volver {
                background-color: #1a237e;
                color: white;
                border: none;
                padding: 9px 18px;
                cursor: pointer;
                font-size: 14px;
                border-radius: 5px;
                text-decoration: none;
                display: inline-block;
                transition: background-color 0.2s ease;
            }
            button:hover, .btn-volver:hover { background-color: #283593; }
            .btn-volver { background-color: #546e7a; }
            .btn-volver:hover { background-color: #37474f; }
            .nota { font-size: 12px; color: #888; margin-top: 8px; }
            @media print {
                body { background: #fff; }
                #menu { display: none; }
                .acciones { display: none; }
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
                    <a href="carrera.php">Carrera</a>
                </div>
            </div>

            <div id="contenido">
                <div class="bloque">
                    <h1>Comprobante de Matricula</h1>
                </div>

                <div class="bloque">
                    <h2>Datos del Estudiante</h2>
                    <table>
                        <tr><td>Nombre</td>            <td><?= htmlspecialchars($nombre . ' ' . $apellido) ?></td></tr>
                        <tr><td>RUT</td>               <td><?= htmlspecialchars($rut) ?></td></tr>
                        <tr><td>Correo</td>             <td><?= htmlspecialchars($correo) ?></td></tr>
                        <tr><td>Celular</td>            <td><?= htmlspecialchars($cel) ?></td></tr>
                        <tr><td>Direccion</td>          <td><?= htmlspecialchars($dir) ?></td></tr>
                        <tr><td>Estado civil</td>       <td><?= htmlspecialchars($civil) ?></td></tr>
                        <tr><td>Ingresos mensuales</td> <td>$<?= number_format($ingresos, 0, ',', '.') ?></td></tr>
                    </table>
                </div>

                <div class="bloque">
                    <h2>Carrera y Pago</h2>
                    <table>
                        <tr><td>Escuela</td>          <td><?= htmlspecialchars($escuela) ?></td></tr>
                        <tr><td>Carrera</td>          <td><?= htmlspecialchars($carrera) ?></td></tr>
                        <tr><td>Arancel anual</td>    <td>$<?= number_format($arancel, 0, ',', '.') ?></td></tr>
                        <tr><td>Numero de cuotas</td> <td><?= htmlspecialchars($cuotas) ?> cuotas</td></tr>
                        <tr><td>Cuota mensual</td>    <td>$<?= number_format($cuota_mensual, 0, ',', '.') ?></td></tr>
                    </table>

                    <?php if ($aval != ""): ?>
                        <div class="aviso">
                            <strong>Aval requerido:</strong> La cuota supera el 20% de los ingresos.<br>
                            Nombre del aval: <strong><?= htmlspecialchars($aval) ?></strong>
                        </div>
                    <?php endif; ?>
                </div>

                <div class="bloque">
                    <form action="pdf.php" method="post" target="_blank">
                        <input type="hidden" name="nombre"        value="<?= htmlspecialchars($nombre) ?>">
                        <input type="hidden" name="apellido"      value="<?= htmlspecialchars($apellido) ?>">
                        <input type="hidden" name="rut"           value="<?= htmlspecialchars($rut) ?>">
                        <input type="hidden" name="dir"           value="<?= htmlspecialchars($dir) ?>">
                        <input type="hidden" name="civil"         value="<?= htmlspecialchars($civil) ?>">
                        <input type="hidden" name="cel"           value="<?= htmlspecialchars($cel) ?>">
                        <input type="hidden" name="ingresos"      value="<?= htmlspecialchars($ingresos) ?>">
                        <input type="hidden" name="correo"        value="<?= htmlspecialchars($correo) ?>">
                        <input type="hidden" name="escuela"       value="<?= htmlspecialchars($escuela) ?>">
                        <input type="hidden" name="carrera"       value="<?= htmlspecialchars($carrera) ?>">
                        <input type="hidden" name="arancel"       value="<?= htmlspecialchars($arancel) ?>">
                        <input type="hidden" name="cuotas"        value="<?= htmlspecialchars($cuotas) ?>">
                        <input type="hidden" name="cuota_mensual" value="<?= htmlspecialchars($cuota_mensual) ?>">
                        <input type="hidden" name="aval"          value="<?= htmlspecialchars($aval) ?>">
                        <div class="acciones">
                            <a href="formulario.php" class="btn-volver">Volver al inicio</a>
                            <button type="submit">Imprimir PDF</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </body>
</html>
