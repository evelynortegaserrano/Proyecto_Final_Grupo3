<?php
require_once 'conexion.php';
require_once 'funciones.php';

$pdo = conectarDB();
$mensaje = '';
$tipoMensaje = '';

$id = (int)($_GET['id'] ?? 0);
$auto = obtenerAutoPorId($pdo, $id);

if (!$auto) {
    die("El automóvil no existe o no está disponible.");
}

if ($_SERVER["REQUEST_METHOD"] == 'POST') {
    $cliente = limpiarDato($_POST['cliente'] ?? '');
    $telefono = limpiarDato($_POST['telefono'] ?? '');
    $correo = limpiarDato($_POST['correo'] ?? '');
    $mensajeCliente = limpiarDato($_POST['mensaje'] ?? '');

    if ($auto['estado'] != 'Disponible') {
        $mensaje = "Este automóvil ya no está disponible para apartar.";
        $tipoMensaje = "error";
    } elseif (!empty($cliente) && !empty($telefono)) {
        $codigo = 'AL-' . rand(1007, 9999);

        if (registrarSolicitud($pdo, $codigo, $id, $cliente, $telefono, $correo, $mensajeCliente)) {
            cambiarEstadoAuto($pdo, $id, 'Apartado');
            $mensaje = "¡Solicitud enviada! Tu código es: " . $codigo;
            $tipoMensaje = "exito";
            $auto = obtenerAutoPorId($pdo, $id);
        } else {
            $mensaje = "No se pudo registrar tu solicitud. Inténtalo nuevamente.";
            $tipoMensaje = "error";
        }
    } else {
        $mensaje = "El nombre y el teléfono son obligatorios.";
        $tipoMensaje = "error";
    }
}

$disponible = ($auto['estado'] == 'Disponible');

$marca = $auto['marca'];
$modelo = $auto['modelo'];
$anio = $auto['año'];
$tipo = $auto['tipo'];
$transmision = $auto['transmision'];
$combustible = $auto['combustible'];
$condicion = $auto['condicion'];
$color = $auto['color'];
$kilometraje = number_format($auto['kilometraje']);
$precio = $auto['precio'];
$foto = $auto['foto'];
$descripcion = $auto['descripcion'];
$estado = $auto['estado'];

$prima = (float)($_GET['prima'] ?? $precio * 0.20);
$plazo = (int)($_GET['plazo'] ?? 48);
$interes = (float)($_GET['interes'] ?? 12);

$monto = $precio - $prima;
$tasaMensual = $interes / 100 / 12;

if ($monto <= 0) {
    $cuota = 0;
} elseif ($tasaMensual == 0) {
    $cuota = $monto / $plazo;
} else {
    $cuota = ($monto * $tasaMensual) / (1 - pow(1 + $tasaMensual, -$plazo));
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $marca . " " . $modelo; ?> | AutoMarket</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>

    <header>
        <div class="logo">Auto<span>Market</span></div>
        <nav>
            <a href="index.php">Inicio</a>
            <a href="catalogo.php">Vehículos</a>
            <a href="comparar.php">Comparar</a>
            <a href="consultar.php">Consultar</a>
            <a href="admin.php" class="btn-admin">Admin</a>
        </nav>
    </header>

    <main class="contenedor">

        <p class="ruta">Inicio / Vehículos / Detalles del automóvil</p>

        <section class="detalle">

            <div class="imagen">
                <img src="<?php echo $foto; ?>" alt="<?php echo $marca . ' ' . $modelo; ?>">
            </div>

            <div class="informacion">

                <span class="estado <?php echo !$disponible ? 'no-disponible' : ''; ?>">
                    <?php echo $estado; ?>
                </span>

                <h1><?php echo $marca . " " . $modelo; ?></h1>
                <p>Modelo <?php echo $anio; ?></p>

                <div class="precio">L. <?php echo number_format($precio, 2); ?></div>
                <div class="caracteristicas">
                    <div class="caracteristica">
                        <strong>Tipo</strong>
                        <span><?php echo $tipo; ?></span>
                    </div>
                    <div class="caracteristica">
                        <strong>Transmisión</strong>
                        <span><?php echo $transmision; ?></span>
                    </div>
                    <div class="caracteristica">
                        <strong>Combustible</strong>
                        <span><?php echo $combustible; ?></span>
                    </div>
                    <div class="caracteristica">
                        <strong>Condición</strong>
                        <span><?php echo $condicion; ?></span>
                    </div>
                    <div class="caracteristica">
                        <strong>Color</strong>
                        <span><?php echo $color; ?></span>
                    </div>
                    <div class="caracteristica">
                        <strong>Kilometraje</strong>
                        <span><?php echo $kilometraje; ?> km</span>
                    </div>
                </div>
                <h3>Descripción del automóvil</h3>
                <p class="descripcion"><?php echo $descripcion; ?></p>
            </div>
        </section>

        <section class="seccion" id="calculadora">

            <h2>Calculadora de cuotas</h2>
            <p class="subtitulo">Calcula cuánto pagarías mensualmente por este automóvil.</p>

            <div class="calculadora">

                <form action="detalle.php#calculadora" method="GET">
                    <input type="hidden" name="id" value="<?php echo $id; ?>">

                    <label>Precio del automóvil</label>
                    <input type="text" value="L. <?php echo number_format($precio, 2); ?>" readonly>

                    <label>Prima inicial (L.)</label>
                    <input type="number" name="prima" value="<?php echo $prima; ?>" min="0" max="<?php echo $precio; ?>" step="0.01" required>

                    <label>Plazo de financiamiento</label>
                    <select name="plazo">
                        <option value="12" <?php echo ($plazo == 12) ? 'selected' : ''; ?>>12 meses</option>
                        <option value="24" <?php echo ($plazo == 24) ? 'selected' : ''; ?>>24 meses</option>
                        <option value="36" <?php echo ($plazo == 36) ? 'selected' : ''; ?>>36 meses</option>
                        <option value="48" <?php echo ($plazo == 48) ? 'selected' : ''; ?>>48 meses</option>
                        <option value="60" <?php echo ($plazo == 60) ? 'selected' : ''; ?>>60 meses</option>
                    </select>

                    <label>Tasa de interés anual (%)</label>
                    <input type="number" name="interes" value="<?php echo $interes; ?>" min="0" max="100" step="0.1" required>

                    <button type="submit" class="btn">Calcular cuotas</button>
                </form>

                <div class="resultado">
                    <p>CUOTA MENSUAL ESTIMADA</p>
                    <h3>L. <?php echo number_format($cuota, 2); ?></h3>
                    <hr>
                    <p><span>Monto a financiar</span><strong>L. <?php echo number_format($monto, 2); ?></strong></p>
                    <p><span>Prima inicial</span><strong>L. <?php echo number_format($prima, 2); ?></strong></p>
                    <p><span>Plazo</span><strong><?php echo $plazo; ?> meses</strong></p>
                    <small>Cálculo aproximado. La cuota final puede variar según el banco.</small>
                </div>

            </div>

        </section>

        <section class="seccion" id="apartado">
            <h2>¿Te interesa este automóvil?</h2>
            <p class="subtitulo">Completa tus datos para enviar una solicitud de apartado.</p>
            <?php if (!empty($mensaje)): ?>
                <div class="alerta <?php echo $tipoMensaje; ?>">
                    <?php echo $mensaje; ?>
                </div>
            <?php endif; ?>

            <?php if ($disponible): ?>
                <form action="detalle.php?id=<?php echo $id; ?>#apartado" method="POST" class="form-apartado">
                    <div>
                        <label>Nombre completo *</label>
                        <input type="text" name="cliente" placeholder="Ingresa tu nombre" maxlength="100" required>
                    </div>
                    <div>
                        <label>Número de teléfono *</label>
                        <input type="tel" name="telefono" placeholder="9999-9999" maxlength="20" required>
                    </div>
                    <div>
                        <label>Correo electrónico</label>
                        <input type="email" name="correo" placeholder="ejemplo@gmail.com" maxlength="100">
                    </div>
                    <div class="completo">
                        <label>Mensaje adicional</label>
                        <textarea name="mensaje" rows="4" placeholder="Estoy interesado en este automóvil..."></textarea>
                    </div>
                    <div class="completo">
                        <button type="submit" class="btn">Solicitar apartado</button>
                    </div>
                </form>
            <?php else: ?>
                <div class="alerta error">
                    Este automóvil no está disponible para nuevas solicitudes de apartado.
                </div>
            <?php endif; ?>
        </section>
    </main>
    <footer>
        <h3>AutoMarket</h3>
        <p>Encuentra el automóvil ideal para ti.</p>
        <p>© 2026 AutoMarket - Todos los derechos reservados.</p>
    </footer>
</body>
</html>