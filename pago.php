<?php
$campos = [
    'nombre'           => 'Nombre',
    'apellido'         => 'Apellido',
    'RUT'              => 'RUT',
    'direccion'        => 'Dirección',
    'estado_civil'     => 'Estado Civil',
    'numero_celular'   => 'Número de Celular',
    'correo'           => 'Correo Electrónico',
    'ingresos_promedio'=> 'Ingresos Promedio',
];

$datos = [];
foreach ($campos as $key => $label) {
    $datos[$key] = htmlspecialchars(trim($_POST[$key] ?? ''));
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Pago - Matrícula</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background: linear-gradient(180deg, #f7f1ea 0%, #ede4d8 100%);
            color: #333;
        }
        #contenedor {
            display: flex;
            min-height: 100vh;
        }
        #menu {
            width: 180px;
            background: linear-gradient(180deg, #d7e8f8 0%, #cfdff5 100%);
            min-height: 100vh;
            padding: 22px 14px;
            box-shadow: 2px 0 14px rgba(0,0,0,0.08);
            border-right: 1px solid rgba(255,255,255,0.7);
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
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
        }
        .menu-links { margin-top: 20px; }
        .menu-links a {
            display: block;
            margin-bottom: 8px;
            color: #3d3d6e;
            text-decoration: none;
            padding: 8px 10px;
            border-radius: 8px;
            background: rgba(255,255,255,0.65);
        }
        .menu-links a:hover { background: rgba(255,255,255,0.95); }
        #contenido {
            flex: 1;
            padding: 26px;
            max-width: 920px;
            margin: 0 auto;
        }
        h1 {
            font-size: 28px;
            color: #22315e;
            margin-top: 0;
            margin-bottom: 10px;
        }
        h2 {
            color: #1a237e;
            border-bottom: 1px solid #b1b1b1;
            padding-bottom: 6px;
            margin-top: 0;
        }
        .bloque {
            background-color: #eef5fb;
            padding: 20px;
            margin-bottom: 18px;
            border-radius: 10px;
            box-shadow: 0 1px 2px rgba(0,0,0,0.06);
            border: 1px solid rgba(255,255,255,0.6);
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 16px;
        }
        table th {
            background-color: #1a237e;
            color: white;
            padding: 10px 12px;
            text-align: left;
            font-weight: bold;
        }
        table td {
            padding: 10px 12px;
            border: 1px solid #d0dce8;
        }
        table tr:nth-child(even) td { background-color: #f4f8fc; }
        .alerta {
            background-color: #fff3cd;
            border: 1px solid #ffc107;
            padding: 14px;
            color: #7a5a00;
            border-radius: 8px;
            margin-bottom: 16px;
        }
        .btn {
            display: inline-block;
            background-color: #1a237e;
            color: white;
            border: none;
            padding: 11px 28px;
            cursor: pointer;
            font-size: 15px;
            border-radius: 5px;
            text-decoration: none;
            transition: background-color 0.2s ease, transform 0.15s ease;
        }
        .btn:hover {
            background-color: #283593;
            transform: translateY(-1px);
        }
        .acciones { margin-top: 10px; display: flex; gap: 12px; }
    </style>
</head>
<body>
<div id="contenedor">
    <div id="menu">
        <img src="juice.jpg" alt="Logo">
        <div class="menu-links">
            <a href="index.php">Volver al login</a>
            <a href="formulario.php">Ir al formulario</a>
            <a href="pago.php">Pago</a>
        </div>
    </div>

    <div id="contenido">
        <div class="bloque">
            <h1>Resumen de Matrícula</h1>
            <p>Revisa tus datos antes de continuar con el pago.</p>
        </div>

        <div class="bloque">
            <h2>Datos del Estudiante</h2>
            <?php if (empty(array_filter($datos))): ?>
                <div class="alerta">No se recibieron datos del formulario. <a href="formulario.php">Volver al formulario</a>.</div>
            <?php else: ?>
                <table>
                    <th>
                        <tr>
                            <th>Campo</th>
                            <th>Valor</th>
                        </tr>
                    </th>
                    <tbody>
                        <?php foreach ($campos as $key => $label): ?>
                            <tr>
                                <td><strong><?= $label ?></strong></td>
                                <td><?= $datos[$key] !== '' ? $datos[$key] : '<em style="color:#999">No ingresado</em>' ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
                <div class="acciones">
                    <a href="formulario.php" class="btn" style="background:#546e7a;">← Volver y editar</a>
                    <a href="carrera.php" class="btn">Carrera</a>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>
</body>
</html>