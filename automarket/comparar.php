<?php
require_once 'conexion.php';
require_once 'funciones.php';

$pdo = conectarDB();
$mensaje = '';

function calcularCuotaEstimada($precio){
    $monto = $precio - ($precio * 0.20);
    $plazo = 48;
    $tasaMensual = 0.12 / 12;
    return ($monto * $tasaMensual) / (1 - pow(1 + $tasaMensual, -$plazo));
}

$listaAutos = obtenerAutosDisponibles($pdo);

$a = (int)($_GET['a'] ?? 0);
$b = (int)($_GET['b'] ?? 0);
$c = (int)($_GET['c'] ?? 0);

$autos = [];

if ($a > 0 && $b > 0) {
    if ($a == $b || $a == $c || $b == $c) {
        $mensaje = "Elige automóviles diferentes para compararlos.";
    } else {
        $autos[] = obtenerAutoPorId($pdo, $a);
        $autos[] = obtenerAutoPorId($pdo, $b);
        if ($c > 0) {
            $autos[] = obtenerAutoPorId($pdo, $c);
        }
    }
}

if (count($autos) >= 2) {
    $mejorPrecio = $autos[0]['precio'];
    $menorKm = $autos[0]['kilometraje'];
    $anioMayor = $autos[0]['año'];

    foreach ($autos as $auto) {
        if ($auto['precio'] < $mejorPrecio) {
            $mejorPrecio = $auto['precio'];
        }
        if ($auto['kilometraje'] < $menorKm) {
            $menorKm = $auto['kilometraje'];
        }
        if ($auto['año'] > $anioMayor) {
            $anioMayor = $auto['año'];
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Comparar autos | AutoMarket</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>

    <header>
        <div class="logo">Auto<span>Market</span></div>
        <nav>
            <a href="index.php">Inicio</a>
            <a href="catalogo.php">Vehículos</a>
            <a href="comparar.php" class="activo">Comparar</a>
            <a href="consultar.php">Consultar</a>
            <a href="admin.php" class="btn-admin">Admin</a>
        </nav>
    </header>

    <main class="contenedor">
        <p class="ruta">Inicio / Comparar automóviles</p>

        <section>
            <h2>Compara automóviles</h2>
            <p class="subtitulo">Elige entre dos y tres automóviles para ver sus diferencias lado a lado.</p>

            <?php if (!empty($mensaje)): ?>
                <div class="alerta error"><?php echo $mensaje; ?></div>
            <?php endif; ?>

            <form action="comparar.php" method="GET" class="selector">
                <div>
                    <label>Primer automóvil *</label>
                    <select name="a" required>
                        <option value="">Selecciona un auto</option>
                        <?php foreach ($listaAutos as $opcion): ?>
                            <option value="<?php echo $opcion['id']; ?>" <?php echo ($a == $opcion['id']) ? 'selected' : ''; ?>>
                                <?php echo $opcion['marca'] . " " . $opcion['modelo'] . " " . $opcion['año']; ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div>
                    <label>Segundo automóvil *</label>
                    <select name="b" required>
                        <option value="">Selecciona un auto</option>
                        <?php foreach ($listaAutos as $opcion): ?>
                            <option value="<?php echo $opcion['id']; ?>" <?php echo ($b == $opcion['id']) ? 'selected' : ''; ?>>
                                <?php echo $opcion['marca'] . " " . $opcion['modelo'] . " " . $opcion['año']; ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div>
                    <label>Tercer automóvil (opcional)</label>
                    <select name="c">
                        <option value="">Selecciona un auto</option>
                        <?php foreach ($listaAutos as $opcion): ?>
                            <option value="<?php echo $opcion['id']; ?>" <?php echo ($c == $opcion['id']) ? 'selected' : ''; ?>>
                                <?php echo $opcion['marca'] . " " . $opcion['modelo'] . " " . $opcion['año']; ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <button type="submit" class="btn btn-corto">Comparar</button>
            </form>
        </section>

        <?php if (count($autos) >= 2): ?>

            <div class="tabla-contenedor">
                <table class="tabla-comparar">
                    <tr>
                        <th>Automóvil</th>
                        <?php foreach ($autos as $auto): ?>
                            <td>
                                <img src="<?php echo $auto['foto']; ?>" alt="<?php echo $auto['marca'] . ' ' . $auto['modelo']; ?>">
                                <span class="nombre-auto"><?php echo $auto['marca'] . " " . $auto['modelo']; ?></span>
                            </td>
                        <?php endforeach; ?>
                    </tr>
                    <tr>
                        <th>Precio</th>
                        <?php foreach ($autos as $auto): ?>
                            <td class="<?php echo ($auto['precio'] == $mejorPrecio) ? 'mejor' : ''; ?>">
                                <span class="precio">L. <?php echo number_format($auto['precio'], 2); ?></span>
                            </td>
                        <?php endforeach; ?>
                    </tr>
                    <tr>
                        <th>Cuota mensual estimada</th>
                        <?php foreach ($autos as $auto): ?>
                            <td>L. <?php echo number_format(calcularCuotaEstimada($auto['precio']), 2); ?></td>
                        <?php endforeach; ?>
                    </tr>
                    <tr>
                        <th>Año</th>
                        <?php foreach ($autos as $auto): ?>
                            <td class="<?php echo ($auto['año'] == $anioMayor) ? 'mejor' : ''; ?>"><?php echo $auto['año']; ?></td>
                        <?php endforeach; ?>
                    </tr>
                    <tr>
                        <th>Kilometraje</th>
                        <?php foreach ($autos as $auto): ?>
                            <td class="<?php echo ($auto['kilometraje'] == $menorKm) ? 'mejor' : ''; ?>"><?php echo number_format($auto['kilometraje']); ?> km</td>
                        <?php endforeach; ?>
                    </tr>
                    <tr>
                        <th>Tipo</th>
                        <?php foreach ($autos as $auto): ?>
                            <td><?php echo $auto['tipo']; ?></td>
                        <?php endforeach; ?>
                    </tr>
                    <tr>
                        <th>Condición</th>
                        <?php foreach ($autos as $auto): ?>
                            <td><?php echo $auto['condicion']; ?></td>
                        <?php endforeach; ?>
                    </tr>
                    <tr>
                        <th>Transmisión</th>
                        <?php foreach ($autos as $auto): ?>
                            <td><?php echo $auto['transmision']; ?></td>
                        <?php endforeach; ?>
                    </tr>
                    <tr>
                        <th>Combustible</th>
                        <?php foreach ($autos as $auto): ?>
                            <td><?php echo $auto['combustible']; ?></td>
                        <?php endforeach; ?>
                    </tr>
                    <tr>
                        <th>Color</th>
                        <?php foreach ($autos as $auto): ?>
                            <td><?php echo $auto['color']; ?></td>
                        <?php endforeach; ?>
                    </tr>
                    <tr>
                        <th>Estado</th>
                        <?php foreach ($autos as $auto): ?>
                            <td><?php echo $auto['estado']; ?></td>
                        <?php endforeach; ?>
                    </tr>
                    <tr>
                        <th>Más información</th>
                        <?php foreach ($autos as $auto): ?>
                            <td><a class="btn-ver" href="detalle.php?id=<?php echo $auto['id']; ?>">Ver detalle</a></td>
                        <?php endforeach; ?>
                    </tr>
                </table>
            </div>
            <p class="leyenda">
                <span>Verde</span> = mejor precio, año más reciente o menor kilometraje.<br>
                Cuota aproximada, calculada con 20% de prima, a 48 meses y 12% de interés anual.
            </p>
            <p class="otra-comparacion">
                <a href="comparar.php" class="btn btn-corto btn-claro">Hacer otra comparación</a>
            </p>
        <?php endif; ?>
    </main>
    <footer>
        <h3>AutoMarket</h3>
        <p>Encuentra el automóvil ideal para ti.</p>
        <p>© 2026 AutoMarket - Todos los derechos reservados.</p>
    </footer>
</body>
</html>