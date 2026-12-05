<?php
require_once 'conexion.php';
require_once 'funciones.php';

$pdo = conectarDB();
$mensaje = '';
$tipoMensaje = '';

$id = (int)($_GET['id'] ?? 0);
$auto = null;

if ($id > 0) {
    $auto = obtenerAutoPorId($pdo, $id);
    if (!$auto) {
        die("El auto no existe o fue eliminado.");
    }
}

if ($_SERVER["REQUEST_METHOD"] == 'POST') {
    $marca = limpiarDato($_POST['marca'] ?? '');
    $modelo = limpiarDato($_POST['modelo'] ?? '');
    $anio = (int)($_POST['anio'] ?? 0);
    $tipo = $_POST['tipo'] ?? '';
    $transmision = $_POST['transmision'] ?? '';
    $combustible = $_POST['combustible'] ?? '';
    $condicion = $_POST['condicion'] ?? '';
    $kilometraje = (int)($_POST['kilometraje'] ?? 0);
    $color = limpiarDato($_POST['color'] ?? '');
    $precio = (float)($_POST['precio'] ?? 0);
    $descripcion = limpiarDato($_POST['descripcion'] ?? '');

    if ($condicion == 'Nuevo') {
        $kilometraje = 0;
    }

    $foto = $auto ? $auto['foto'] : 'img/sin-foto.svg';
    if (!empty($_FILES['foto']['name'])) {
        $foto = "img/" . $_FILES['foto']['name'];
        move_uploaded_file($_FILES['foto']['tmp_name'], $foto);
    }

    if (empty($marca) || empty($modelo) || empty($color) || $precio <= 0) {
        $mensaje = "Completa todos los campos obligatorios.";
        $tipoMensaje = "error";
    } elseif ($auto) {
        actualizarAuto($pdo, $id, $marca, $modelo, $anio, $tipo, $transmision, $combustible, $condicion, $kilometraje, $color, $precio, $foto, $descripcion);
        $mensaje = "El auto se actualizó correctamente.";
        $tipoMensaje = "exito";
        $auto = obtenerAutoPorId($pdo, $id);
    } else {
        registrarAuto($pdo, $marca, $modelo, $anio, $tipo, $transmision, $combustible, $condicion, $kilometraje, $color, $precio, $foto, $descripcion);
        $mensaje = "El auto se registró correctamente.";
        $tipoMensaje = "exito";
    }
}

$marca = $auto ? $auto['marca'] : '';
$modelo = $auto ? $auto['modelo'] : '';
$anio = $auto ? $auto['año'] : date("Y");
$tipo = $auto ? $auto['tipo'] : '';
$transmision = $auto ? $auto['transmision'] : '';
$combustible = $auto ? $auto['combustible'] : '';
$condicion = $auto ? $auto['condicion'] : '';
$kilometraje = $auto ? $auto['kilometraje'] : 0;
$color = $auto ? $auto['color'] : '';
$precio = $auto ? $auto['precio'] : '';
$foto = $auto ? $auto['foto'] : '';
$descripcion = $auto ? $auto['descripcion'] : '';

$titulo = $auto ? "Editar auto" : "Nuevo auto";
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $titulo; ?> - AutoMarket</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>

    <div class="admin-layout">

        <aside class="sidebar">
            <div class="logo">Auto<span>Market</span></div>
            <p class="sidebar-sub">Panel admin</p>

            <nav class="menu-admin">
                <p class="menu-titulo">Administración</p>
                <a href="admin.php" class="activo">Panel</a>
                <a href="solicitudes.php">Solicitudes</a>

                <p class="menu-titulo">Sitio web</p>
                <a href="index.php">Inicio</a>
                <a href="catalogo.php">Vehículos</a>
                <a href="comparar.php">Comparar</a>
                <a href="consultar.php">Consultar</a>
            </nav>
        </aside>

        <main class="contenido-admin">
        <h1><?php echo $titulo; ?></h1>
        <p class="subtitulo">Completa los datos del vehículo.</p>

        <?php if ($mensaje != ''): ?>
            <div class="alerta <?php echo $tipoMensaje; ?>"><?php echo $mensaje; ?></div>
        <?php endif; ?>

        <form action="editar_auto.php<?php echo $auto ? '?id=' . $id : ''; ?>" method="POST"
              enctype="multipart/form-data" class="form-auto">

            <div class="campos">
                <div>
                    <label>Marca</label>
                    <input type="text" name="marca" value="<?php echo $marca; ?>" maxlength="50" required>
                </div>
                <div>
                    <label>Modelo</label>
                    <input type="text" name="modelo" value="<?php echo $modelo; ?>" maxlength="50" required>
                </div>
                <div>
                    <label>Año</label>
                    <input type="number" name="anio" value="<?php echo $anio; ?>" min="1990" max="2027" required>
                </div>
                <div>
                    <label>Tipo</label>
                    <select name="tipo">
                        <option value="Sedán" <?php echo $tipo == 'Sedán' ? 'selected' : ''; ?>>Sedán</option>
                        <option value="SUV" <?php echo $tipo == 'SUV' ? 'selected' : ''; ?>>SUV</option>
                        <option value="Pickup" <?php echo $tipo == 'Pickup' ? 'selected' : ''; ?>>Pickup</option>
                        <option value="Hatchback" <?php echo $tipo == 'Hatchback' ? 'selected' : ''; ?>>Hatchback</option>
                    </select>
                </div>
                <div>
                    <label>Transmisión</label>
                    <select name="transmision">
                        <option value="Manual" <?php echo $transmision == 'Manual' ? 'selected' : ''; ?>>Manual</option>
                        <option value="Automática" <?php echo $transmision == 'Automática' ? 'selected' : ''; ?>>Automática</option>
                    </select>
                </div>
                <div>
                    <label>Combustible</label>
                    <select name="combustible">
                        <option value="Gasolina" <?php echo $combustible == 'Gasolina' ? 'selected' : ''; ?>>Gasolina</option>
                        <option value="Diésel" <?php echo $combustible == 'Diésel' ? 'selected' : ''; ?>>Diésel</option>
                    </select>
                </div>
                <div>
                    <label>Condición</label>
                    <select name="condicion">
                        <option value="Usado" <?php echo $condicion == 'Usado' ? 'selected' : ''; ?>>Usado</option>
                        <option value="Nuevo" <?php echo $condicion == 'Nuevo' ? 'selected' : ''; ?>>Nuevo</option>
                    </select>
                </div>
                <div>
                    <label>Kilometraje</label>
                    <input type="number" name="kilometraje" value="<?php echo $kilometraje; ?>" min="0" required>
                </div>
                <div>
                    <label>Color</label>
                    <input type="text" name="color" value="<?php echo $color; ?>" maxlength="30" required>
                </div>
                <div>
                    <label>Precio (L)</label>
                    <input type="number" name="precio" value="<?php echo $precio; ?>" min="1" step="0.01" required>
                </div>
                <div class="completo">
                    <label>Foto</label>
                    <?php if ($foto != ''): ?>
                        <img src="<?php echo $foto; ?>" alt="Foto actual" class="foto-actual">
                    <?php endif; ?>
                    <input type="file" name="foto" accept="image/*">
                </div>
                <div class="completo">
                    <label>Descripción</label>
                    <textarea name="descripcion" rows="4"><?php echo $descripcion; ?></textarea>
                </div>
            </div>
            <div class="botones-auto">
                <button type="submit" class="btn btn-corto"><?php echo $auto ? 'Guardar cambios' : 'Registrar auto'; ?></button>
                <a href="admin.php" class="btn btn-corto btn-claro">Volver al panel</a>
            </div>
        </form>
        </main>
    </div>
</body>
</html>