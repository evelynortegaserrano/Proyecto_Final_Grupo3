<?php
require_once 'conexion.php';
require_once 'funciones.php';

$pdo = conectarDB();
$mensaje = '';
$tipoMensaje = '';

if ($_SERVER["REQUEST_METHOD"] == 'POST') {
    $accion = $_POST['accion'] ?? '';
    $id = (int)($_POST['id'] ?? 0);
    $autoId = (int)($_POST['auto_id'] ?? 0);
    $codigo = $_POST['codigo'] ?? '';

    if ($accion == 'aceptar') {
        cambiarEstadoSolicitud($pdo, $id, 'Aceptada');
        $mensaje = "La solicitud " . $codigo . " fue aceptada.";
        $tipoMensaje = "exito";
    } elseif ($accion == 'rechazar') {
        cambiarEstadoSolicitud($pdo, $id, 'Rechazada');
        cambiarEstadoAuto($pdo, $autoId, 'Disponible');
        $mensaje = "La solicitud " . $codigo . " fue rechazada y el auto volvió a estar disponible.";
        $tipoMensaje = "exito";
    }
}

$solicitudes = obtenerSolicitudes($pdo);

$pendientes = 0;
foreach ($solicitudes as $solicitud) {
    if ($solicitud['estado'] == 'Pendiente') {
        $pendientes++;
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Solicitudes - AutoMarket</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
    <div class="admin-layout">

        <aside class="sidebar">
            <div class="logo">Auto<span>Market</span></div>
            <p class="sidebar-sub">Panel admin</p>

            <nav class="menu-admin">
                <p class="menu-titulo">Administración</p>
                <a href="admin.php">Panel</a>
                <a href="solicitudes.php" class="activo">Solicitudes</a>

                <p class="menu-titulo">Sitio web</p>
                <a href="index.php">Inicio</a>
                <a href="catalogo.php">Vehículos</a>
                <a href="comparar.php">Comparar</a>
                <a href="consultar.php">Consultar</a>
            </nav>
        </aside>

        <main class="contenido-admin">
        <h1>Solicitudes de clientes</h1>
        <p class="subtitulo">Hay <?php echo $pendientes; ?> solicitudes pendientes de revisar.</p>

        <?php if ($mensaje != ''): ?>
            <div class="alerta <?php echo $tipoMensaje; ?>"><?php echo $mensaje; ?></div>
        <?php endif; ?>

        <?php if (count($solicitudes) == 0): ?>
            <div class="aviso">Todavía no hay solicitudes registradas.</div>
        <?php else: ?>
            <div class="tabla-contenedor">
                <table class="tabla-admin">
                    <tr>
                        <th>Código</th>
                        <th>Cliente</th>
                        <th>Auto</th>
                        <th>Mensaje</th>
                        <th>Fecha</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>

                    <?php foreach ($solicitudes as $solicitud): ?>
                        <tr>
                            <td class="codigo"><strong><?php echo $solicitud['codigo']; ?></strong></td>
                            <td>
                                <?php echo $solicitud['cliente']; ?>
                                <small class="dato-extra"><?php echo $solicitud['telefono']; ?></small>
                                <small class="dato-extra"><?php echo $solicitud['correo']; ?></small>
                            </td>
                            <td><?php echo $solicitud['marca'] . " " . $solicitud['modelo']; ?></td>
                            <td><?php echo $solicitud['mensaje']; ?></td>
                            <td><?php echo date("d/m/Y", strtotime($solicitud['fecha'])); ?></td>
                            <td>
                                <span class="estado <?php echo $solicitud['estado']; ?>"><?php echo $solicitud['estado']; ?></span>
                            </td>
                            <td>
                                <?php if ($solicitud['estado'] == 'Pendiente'): ?>
                                    <div class="acciones-admin">
                                        <form action="solicitudes.php" method="POST"
                                              onsubmit="return confirm('¿Aceptar esta solicitud?');">
                                            <input type="hidden" name="accion" value="aceptar">
                                            <input type="hidden" name="id" value="<?php echo $solicitud['id']; ?>">
                                            <input type="hidden" name="codigo" value="<?php echo $solicitud['codigo']; ?>">
                                            <button type="submit" class="btn btn-mini btn-verde">Aceptar</button>
                                        </form>
                                        <form action="solicitudes.php" method="POST"
                                              onsubmit="return confirm('¿Rechazar esta solicitud?');">
                                            <input type="hidden" name="accion" value="rechazar">
                                            <input type="hidden" name="id" value="<?php echo $solicitud['id']; ?>">
                                            <input type="hidden" name="auto_id" value="<?php echo $solicitud['auto_id']; ?>">
                                            <input type="hidden" name="codigo" value="<?php echo $solicitud['codigo']; ?>">
                                            <button type="submit" class="btn btn-mini btn-rojo">Rechazar</button>
                                        </form>
                                    </div>
                                <?php else: ?>
                                    <span class="atendida">Solicitud atendida</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </table>
            </div>
        <?php endif; ?>
        </main>
    </div>
</body>
</html>