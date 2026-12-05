<?php
require_once 'conexion.php';
require_once 'funciones.php';

$pdo = conectarDB();
$mensaje = '';
$tipoMensaje = '';
$solicitud = null;
$codigo = limpiarDato($_GET['codigo'] ?? '');

if ($_SERVER["REQUEST_METHOD"] == 'POST') {
    $accion = $_POST['accion'] ?? '';
    $codigo = limpiarDato($_POST['codigo'] ?? '');
    $actual = obtenerSolicitudPorCodigo($pdo, $codigo);

    if (!$actual || $actual['estado'] != 'Pendiente') {
        $mensaje = "Esta solicitud ya no se puede modificar.";
        $tipoMensaje = "error";
    } elseif ($accion == 'editar') {
        $cliente = limpiarDato($_POST['cliente'] ?? '');
        $telefono = limpiarDato($_POST['telefono'] ?? '');
        $correo = limpiarDato($_POST['correo'] ?? '');
        $mensajeCliente = limpiarDato($_POST['mensaje'] ?? '');

        if (!empty($cliente) && !empty($telefono)) {
            actualizarSolicitud($pdo, $codigo, $cliente, $telefono, $correo, $mensajeCliente);
            $mensaje = "Tus datos se actualizaron correctamente.";
            $tipoMensaje = "exito";
        } else {
            $mensaje = "El nombre y el teléfono son obligatorios.";
            $tipoMensaje = "error";
        }
    } elseif ($accion == 'cancelar') {
        cancelarSolicitud($pdo, $codigo);
        cambiarEstadoAuto($pdo, $actual['auto_id'], 'Disponible');
        $mensaje = "Tu solicitud " . $codigo . " fue cancelada.";
        $tipoMensaje = "exito";
        $codigo = '';
    }
}

if (!empty($codigo)) {
    $solicitud = obtenerSolicitudPorCodigo($pdo, $codigo);

    if (!$solicitud && empty($mensaje)) {
        $mensaje = "No se encontró ninguna solicitud con el código " . $codigo . ".";
        $tipoMensaje = "error";
    }
}

if ($solicitud) {
    $pendiente = ($solicitud['estado'] == 'Pendiente');
    $fecha = date("d/m/Y", strtotime($solicitud['fecha']));
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Consultar solicitud | AutoMarket</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>

    <header>
        <div class="logo">Auto<span>Market</span></div>
        <nav>
            <a href="index.php">Inicio</a>
            <a href="catalogo.php">Vehículos</a>
            <a href="comparar.php">Comparar</a>
            <a href="consultar.php" class="activo">Consultar</a>
            <a href="admin.php" class="btn-admin">Admin</a>
        </nav>
    </header>

    <main class="contenedor">
        <p class="ruta">Inicio / Consultar solicitud</p>

        <section>
            <h2>Consulta tu solicitud</h2>
            <p class="subtitulo">Escribe el código que recibiste al apartar tu automóvil para ver el estado, editar tus datos o cancelar la solicitud.</p>

            <?php if (!empty($mensaje)): ?>
                <div class="alerta <?php echo $tipoMensaje; ?>">
                    <?php echo $mensaje; ?>
                </div>
            <?php endif; ?>

            <form action="consultar.php" method="GET" class="buscador">
                <div>
                    <label>Código de solicitud</label>
                    <input type="text" name="codigo" placeholder="AL-1001" value="<?php echo $codigo; ?>" required>
                </div>
                <button type="submit" class="btn btn-corto">Consultar</button>
            </form>
        </section>

        <?php if ($solicitud): ?>

            <section class="solicitud">

                <div>
                    <img src="<?php echo $solicitud['foto']; ?>" alt="<?php echo $solicitud['marca'] . ' ' . $solicitud['modelo']; ?>">
                </div>

                <div>

                    <span class="estado <?php echo $solicitud['estado']; ?>">
                        <?php echo $solicitud['estado']; ?>
                    </span>

                    <h3><?php echo $solicitud['marca'] . " " . $solicitud['modelo']; ?></h3>
                    <p>Modelo <?php echo $solicitud['año']; ?></p>

                    <div class="precio">L. <?php echo number_format($solicitud['precio'], 2); ?></div>

                    <div class="datos">
                        <div class="dato">
                            <strong>Código</strong>
                            <span><?php echo $solicitud['codigo']; ?></span>
                        </div>
                        <div class="dato">
                            <strong>Fecha de solicitud</strong>
                            <span><?php echo $fecha; ?></span>
                        </div>
                        <div class="dato">
                            <strong>Nombre</strong>
                            <span><?php echo $solicitud['cliente']; ?></span>
                        </div>
                        <div class="dato">
                            <strong>Teléfono</strong>
                            <span><?php echo $solicitud['telefono']; ?></span>
                        </div>
                        <div class="dato">
                            <strong>Correo</strong>
                            <span><?php echo !empty($solicitud['correo']) ? $solicitud['correo'] : 'No indicado'; ?></span>
                        </div>
                        <div class="dato">
                            <strong>Auto</strong>
                            <span><a href="detalle.php?id=<?php echo $solicitud['auto_id']; ?>">Ver detalle</a></span>
                        </div>
                        <div class="dato completo">
                            <strong>Mensaje</strong>
                            <span><?php echo !empty($solicitud['mensaje']) ? $solicitud['mensaje'] : 'Sin mensaje'; ?></span>
                        </div>
                    </div>
                </div>
            </section>

            <?php if ($pendiente): ?>

                <section class="editar">

                    <h2>Editar mis datos</h2>
                    <p class="subtitulo">Puedes corregir tus datos de contacto mientras la solicitud esté pendiente.</p>

                    <form action="consultar.php" method="POST" class="form-editar">
                        <input type="hidden" name="accion" value="editar">
                        <input type="hidden" name="codigo" value="<?php echo $solicitud['codigo']; ?>">

                        <div>
                            <label>Nombre completo *</label>
                            <input type="text" name="cliente" value="<?php echo $solicitud['cliente']; ?>" required>
                        </div>

                        <div>
                            <label>Número de teléfono *</label>
                            <input type="tel" name="telefono" value="<?php echo $solicitud['telefono']; ?>" required>
                        </div>

                        <div>
                            <label>Correo electrónico</label>
                            <input type="email" name="correo" value="<?php echo $solicitud['correo']; ?>">
                        </div>

                        <div class="completo">
                            <label>Mensaje adicional</label>
                            <textarea name="mensaje" rows="4"><?php echo $solicitud['mensaje']; ?></textarea>
                        </div>

                        <div class="completo">
                            <button type="submit" class="btn btn-corto">Guardar cambios</button>
                        </div>
                    </form>

                    <form action="consultar.php" method="POST" class="acciones"
                          onsubmit="return confirm('¿Seguro que quieres cancelar esta solicitud?');">
                        <input type="hidden" name="accion" value="cancelar">
                        <input type="hidden" name="codigo" value="<?php echo $solicitud['codigo']; ?>">
                        <button type="submit" class="btn btn-corto btn-rojo">Cancelar solicitud</button>
                    </form>

                </section>
            <?php else: ?>
                <div class="aviso">
                    Esta solicitud ya fue revisada (<?php echo $solicitud['estado']; ?>), por lo que ya no se puede editar ni cancelar.
                </div>
            <?php endif; ?>
        <?php endif; ?>
    </main>
    <footer>
        <h3>AutoMarket</h3>
        <p>Encuentra el automóvil ideal para ti.</p>
        <p>© 2026 AutoMarket - Todos los derechos reservados.</p>
    </footer>
</body>
</html>