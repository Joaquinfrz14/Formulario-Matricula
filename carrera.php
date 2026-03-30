<?php
$nombre   = "";
$apellido = "";
$rut      = "";
$dir      = "";
$civil    = "";
$cel      = "";
$ingresos = "";
$correo   = "";
$escuela  = "";
$carrera  = "";
$arancel  = "";
$cuotas   = "";
$aval     = "";
$errores  = [];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nombre   = $_POST['nombre']   ?? '';
    $apellido = $_POST['apellido'] ?? '';
    $rut      = $_POST['rut']      ?? '';
    $dir      = $_POST['dir']      ?? '';
    $civil    = $_POST['civil']    ?? '';
    $cel      = $_POST['cel']      ?? '';
    $ingresos = $_POST['ingresos'] ?? '';
    $correo   = $_POST['correo']   ?? '';

    $escuela = $_POST['escuela'] ?? '';
    $carrera = $_POST['carrera'] ?? '';
    $arancel = $_POST['arancel'] ?? '';
    $cuotas  = $_POST['cuotas']  ?? '';
    $aval    = $_POST['aval']    ?? '';

    if ($escuela != '' || $carrera != '') {
        if ($escuela == "") $errores[] = "Debes seleccionar una escuela.";
        if ($carrera == "") $errores[] = "Debes seleccionar una carrera.";
        if ($arancel == "") $errores[] = "El arancel no es valido.";
        if ($cuotas  == "") $errores[] = "Debes seleccionar una cantidad de cuotas.";

        if (count($errores) == 0) {
            $cuota_mensual = intval($arancel) / intval($cuotas);
            if (intval($ingresos) > 0 && ($cuota_mensual / intval($ingresos)) > 0.20) {
                if ($aval == "") $errores[] = "La cuota supera el 20% de tus ingresos. Debes ingresar un aval.";
            }
        }

        if (count($errores) == 0) {
            $cuota_final = intval($arancel) / intval($cuotas);
            ?>
            <form id="ir" action="baucher.php" method="post">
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
                <input type="hidden" name="cuota_mensual" value="<?= intval($cuota_final) ?>">
                <input type="hidden" name="aval"          value="<?= htmlspecialchars($aval) ?>">
            </form>
            <script>document.getElementById('ir').submit();</script>
            <?php
            exit;
        }
    }
}
?>
<html>
    <head>
        <title>Seleccion de Carrera</title>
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
            #contenido { flex: 1; padding: 26px; max-width: 920px; margin: 0 auto; }
            h1 { font-size: 28px; color: #22315e; margin-top: 0; margin-bottom: 10px; }
            h2 { color: #1a237e; border-bottom: 1px solid #b1b1b1; padding-bottom: 6px; margin-top: 0; }
            .bloque {
                background-color: #eef5fb;
                padding: 20px;
                margin-bottom: 18px;
                border-radius: 10px;
                box-shadow: 0 1px 2px rgba(0, 0, 0, 0.06);
                border: 1px solid rgba(255, 255, 255, 0.6);
            }
            form { display: grid; gap: 18px; }
            .form-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 16px; }
            .field-item { display: grid; gap: 6px; }
            .form-actions { text-align: right; }
            label { display: block; margin-bottom: 4px; font-weight: bold; }
            input, select {
                width: 100%;
                padding: 9px;
                margin-bottom: 12px;
                border: 1px solid #b0b0b0;
                border-radius: 5px;
                box-sizing: border-box;
                background: #fff;
                transition: border-color 0.2s ease, box-shadow 0.2s ease;
            }
            input:focus, select:focus {
                outline: none;
                border-color: #7a96d6;
                box-shadow: 0 0 0 3px rgba(122, 150, 214, 0.18);
            }
            button {
                background-color: #1a237e;
                color: white;
                border: none;
                padding: 10px 20px;
                cursor: pointer;
                font-size: 15px;
                border-radius: 5px;
                transition: background-color 0.2s ease, transform 0.15s ease;
            }
            button:hover { background-color: #283593; transform: translateY(-1px); }
            .error-list {
                background-color: #ffcdd2;
                color: #b71c1c;
                border: 1px solid #ef9a9a;
                padding: 12px;
                margin-bottom: 16px;
                border-radius: 6px;
            }
            @media (max-width: 760px) { .form-grid { grid-template-columns: 1fr; } }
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
                    <h1>Seleccion de Carrera</h1>
                    <p>Elige tu escuela, carrera y plan de pago.</p>
                </div>

                <div class="bloque">
                    <h2>Inscripcion de carrera</h2>

                    <?php if (!empty($errores)): ?>
                        <div class="error-list">
                            <ul>
                                <?php foreach ($errores as $e): ?>
                                    <li><?= htmlspecialchars($e) ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    <?php endif; ?>

                    <form action="carrera.php" method="post">
                        <input type="hidden" name="nombre"   value="<?= htmlspecialchars($nombre) ?>">
                        <input type="hidden" name="apellido" value="<?= htmlspecialchars($apellido) ?>">
                        <input type="hidden" name="rut"      value="<?= htmlspecialchars($rut) ?>">
                        <input type="hidden" name="dir"      value="<?= htmlspecialchars($dir) ?>">
                        <input type="hidden" name="civil"    value="<?= htmlspecialchars($civil) ?>">
                        <input type="hidden" name="cel"      value="<?= htmlspecialchars($cel) ?>">
                        <input type="hidden" name="ingresos" value="<?= htmlspecialchars($ingresos) ?>">
                        <input type="hidden" name="correo"   value="<?= htmlspecialchars($correo) ?>">

                        <div class="form-grid">
                            <div class="field-item">
                                <label>Escuela:</label>
                                <select id="escuela" name="escuela" onchange="filtrarCarreras()">
                                    <option value="">Selecciona una escuela</option>
                                    <option value="Ingenieria" <?= $escuela == "Ingenieria" ? 'selected' : '' ?>>Ingenieria</option>
                                    <option value="Salud"      <?= $escuela == "Salud"      ? 'selected' : '' ?>>Salud</option>
                                    <option value="Negocios"   <?= $escuela == "Negocios"   ? 'selected' : '' ?>>Negocios</option>
                                    <option value="Derecho"    <?= $escuela == "Derecho"    ? 'selected' : '' ?>>Derecho</option>
                                </select>
                            </div>

                            <div class="field-item">
                                <label>Carrera:</label>
                                <select id="carrera" name="carrera" onchange="actualizarArancel()">
                                    <option value="">Selecciona primero una escuela</option>
                                    <option value="Ingenieria Civil"       data-escuela="Ingenieria" data-arancel="3600000" <?= $carrera == "Ingenieria Civil"       ? 'selected' : '' ?>>Ingenieria Civil</option>
                                    <option value="Ingenieria Informatica" data-escuela="Ingenieria" data-arancel="3240000" <?= $carrera == "Ingenieria Informatica" ? 'selected' : '' ?>>Ingenieria Informatica</option>
                                    <option value="Ingenieria Industrial"  data-escuela="Ingenieria" data-arancel="3420000" <?= $carrera == "Ingenieria Industrial"  ? 'selected' : '' ?>>Ingenieria Industrial</option>
                                    <option value="Enfermeria"             data-escuela="Salud"      data-arancel="2880000" <?= $carrera == "Enfermeria"             ? 'selected' : '' ?>>Enfermeria</option>
                                    <option value="Kinesiologia"           data-escuela="Salud"      data-arancel="2700000" <?= $carrera == "Kinesiologia"           ? 'selected' : '' ?>>Kinesiologia</option>
                                    <option value="Nutricion y Dietetica"  data-escuela="Salud"      data-arancel="2520000" <?= $carrera == "Nutricion y Dietetica"  ? 'selected' : '' ?>>Nutricion y Dietetica</option>
                                    <option value="Administracion"         data-escuela="Negocios"   data-arancel="2520000" <?= $carrera == "Administracion"         ? 'selected' : '' ?>>Administracion de Empresas</option>
                                    <option value="Contabilidad"           data-escuela="Negocios"   data-arancel="2376000" <?= $carrera == "Contabilidad"           ? 'selected' : '' ?>>Contabilidad</option>
                                    <option value="Marketing"              data-escuela="Negocios"   data-arancel="2448000" <?= $carrera == "Marketing"              ? 'selected' : '' ?>>Marketing</option>
                                    <option value="Derecho"                data-escuela="Derecho"    data-arancel="3060000" <?= $carrera == "Derecho"                ? 'selected' : '' ?>>Derecho</option>
                                    <option value="Ciencias Politicas"     data-escuela="Derecho"    data-arancel="2880000" <?= $carrera == "Ciencias Politicas"     ? 'selected' : '' ?>>Ciencias Politicas</option>
                                </select>
                            </div>

                            <div class="field-item">
                                <label>Arancel anual ($):</label>
                                <input type="number" id="arancel" name="arancel" value="<?= htmlspecialchars($arancel) ?>" readonly>
                            </div>

                            <div class="field-item">
                                <label>Numero de cuotas:</label>
                                <select id="cuotas" name="cuotas" onchange="calcularCuota()">
                                    <option value="">Selecciona cuotas</option>
                                    <option value="3"  <?= $cuotas == "3"  ? 'selected' : '' ?>>3 cuotas</option>
                                    <option value="6"  <?= $cuotas == "6"  ? 'selected' : '' ?>>6 cuotas</option>
                                    <option value="9"  <?= $cuotas == "9"  ? 'selected' : '' ?>>9 cuotas</option>
                                    <option value="12" <?= $cuotas == "12" ? 'selected' : '' ?>>12 cuotas</option>
                                </select>
                            </div>

                            <div class="field-item">
                                <label>Cuota mensual ($):</label>
                                <input type="text" id="cuota_mensual" value="" readonly>
                            </div>

                            <div class="field-item">
                                <label>Tus ingresos mensuales ($):</label>
                                <input type="number" id="ingresos_vis" value="<?= htmlspecialchars($ingresos) ?>" readonly>
                            </div>

                            <div class="field-item" id="campo-aval" style="display:none">
                                <p>La cuota supera el 20% de tus ingresos. Debes ingresar un aval.</p>
                                <label>Nombre del aval:</label>
                                <input type="text" name="aval" maxlength="60" placeholder="Nombre completo del aval" value="<?= htmlspecialchars($aval) ?>">
                            </div>
                        </div>

                        <div class="form-actions">
                            <button type="submit">Confirmar inscripcion</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <script>
            function filtrarCarreras() {
                var escuela = document.getElementById('escuela').value;
                var sel = document.getElementById('carrera');
                for (var i = 0; i < sel.options.length; i++) {
                    var op = sel.options[i];
                    op.style.display = (op.value == "" || op.dataset.escuela == escuela) ? "" : "none";
                }
                sel.value = "";
                document.getElementById('arancel').value = "";
                document.getElementById('cuota_mensual').value = "";
                document.getElementById('campo-aval').style.display = "none";
            }

            function actualizarArancel() {
                var sel = document.getElementById('carrera');
                var op = sel.options[sel.selectedIndex];
                document.getElementById('arancel').value = op.dataset.arancel || "";
                calcularCuota();
            }

            function calcularCuota() {
                var arancel  = parseInt(document.getElementById('arancel').value);
                var cuotas   = parseInt(document.getElementById('cuotas').value);
                var ingresos = parseInt(document.getElementById('ingresos_vis').value);

                if (arancel > 0 && cuotas > 0) {
                    var cuota = parseInt(arancel / cuotas);
                    document.getElementById('cuota_mensual').value = "$" + cuota.toLocaleString('es-CL');
                    var necesitaAval = ingresos > 0 && (cuota / ingresos) > 0.20;
                    document.getElementById('campo-aval').style.display = necesitaAval ? "block" : "none";
                } else {
                    document.getElementById('cuota_mensual').value = "";
                    document.getElementById('campo-aval').style.display = "none";
                }
            }

            filtrarCarreras();
        </script>
    </body>
</html>
