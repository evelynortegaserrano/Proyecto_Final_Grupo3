<?php
require_once 'conexion.php';
require_once 'funciones.php';

$pdo = conectarDB();
$mensaje = '';
$tipoMensaje = '';

if ($_SERVER["REQUEST_METHOD"] == 'POST') {
    $accion = $_POST['accion'] ?? '';
    $id = (int)($_POST['id'] ?? 0);

    if ($accion == 'estado') {
        $estado = $_POST['estado'] ?? '';
        cambiarEstadoAuto($pdo, $id, $estado);
        $mensaje = "El estado del auto se cambió a " . $estado . ".";
        $tipoMensaje = "exito";
    } elseif ($accion == 'eliminar') {
        eliminarAutoLogico($pdo, $id);
        $mensaje = "El auto fue eliminado del catálogo.";
        $tipoMensaje = "exito";
    }
}

$resumen = obtenerResumenPanel($pdo);
$autos = obtenerAutosAdmin($pdo);

$buscar = limpiarDato($_GET['buscar'] ?? '');
$filtroEstado = $_GET['estado'] ?? '';

if ($buscar != '' || $filtroEstado != '') {
    $filtrados = [];
    foreach ($autos as $auto) {
        $texto = $auto['marca'] . " " . $auto['modelo'] . " " . $auto['año'];
        $coincideTexto = $buscar == '' || stripos($texto, $buscar) !== false;
        $coincideEstado = $filtroEstado == '' || $auto['estado'] == $filtroEstado;
        if ($coincideTexto && $coincideEstado) {
            $filtrados[] = $auto;
        }
    }
    $autos = $filtrados;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel de administración - AutoMarket</title>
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

        <div class="titulo-panel">
            <div>
                <h1>Panel de administración</h1>
                <p class="subtitulo">Resumen del inventario y gestión de los autos.</p>
            </div>
            <a href="editar_auto.php" class="btn btn-corto">+ Nuevo auto</a>
        </div>

        <?php if ($mensaje != ''): ?>
            <div class="alerta <?php echo $tipoMensaje; ?>"><?php echo $mensaje; ?></div>
        <?php endif; ?>

        <section class="tarjetas">
            <article class="tarjeta">
                <span>Disponibles</span>
                <strong><?php echo $resumen['disponibles']; ?></strong>
            </article>
            <article class="tarjeta">
                <span>Reservados</span>
                <strong><?php echo $resumen['reservados']; ?></strong>
            </article>
            <article class="tarjeta">
                <span>Vendidos</span>
                <strong><?php echo $resumen['vendidos']; ?></strong>
            </article>
            <article class="tarjeta">
                <span>Usados</span>
                <strong><?php echo $resumen['usados']; ?></strong>
            </article>
            <article class="tarjeta tarjeta-dinero">
                <span>Ganancias</span>
                <strong>L <?php echo number_format($resumen['ganancias'], 2); ?></strong>
            </article>
            <article class="tarjeta">
                <span>Stock</span>
                <strong><?php echo $resumen['stock']; ?></strong>
            </article>
        </section>

        <section class="nuevos-usados">
            <p>Nuevos: <?php echo $resumen['nuevos']; ?> &nbsp;|&nbsp; Usados: <?php echo $resumen['usados']; ?></p>
            <progress value="<?php echo $resumen['nuevos']; ?>" max="<?php echo $resumen['stock']; ?>"></progress>
        </section>

        <section class="seccion">
            <h2>Autos registrados (<?php echo count($autos); ?>)</h2>

            <form action="admin.php" method="GET" class="buscador-admin">
                <input type="text" name="buscar" value="<?php echo $buscar; ?>" placeholder="Buscar por marca, modelo o año">
                <select name="estado">
                    <option value="">Todos los estados</option>
                    <option value="Disponible" <?php echo $filtroEstado == 'Disponible' ? 'selected' : ''; ?>>Disponible</option>
                    <option value="Apartado" <?php echo $filtroEstado == 'Apartado' ? 'selected' : ''; ?>>Apartado</option>
                    <option value="Vendido" <?php echo $filtroEstado == 'Vendido' ? 'selected' : ''; ?>>Vendido</option>
                </select>
                <button type="submit" class="btn btn-corto">Buscar</button>
                <a href="admin.php" class="btn btn-corto btn-claro">Limpiar</a>
            </form>

            <?php if (count($autos) == 0): ?>
                <div class="alerta error">No se encontraron autos con esa búsqueda.</div>
            <?php endif; ?>

            <div class="tabla-contenedor">
                <table class="tabla-admin">
                    <tr>
                        <th>Auto</th>
                        <th>Condición</th>
                        <th>Kilometraje</th>
                        <th>Precio</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>

                    <?php foreach ($autos as $auto): ?>
                        <tr>
                            <td>
                                <div class="auto-celda">
                                    <img src="<?php echo $auto['foto']; ?>" alt="<?php echo $auto['marca']; ?>">
                                    <div>
                                        <strong><?php echo $auto['marca'] . " " . $auto['modelo']; ?></strong>
                                        <small>Año <?php echo $auto['año']; ?></small>
                                    </div>
                                </div>
                            </td>
                            <td><?php echo $auto['condicion']; ?></td>
                            <td><?php echo number_format($auto['kilometraje']); ?> km</td>
                            <td>L <?php echo number_format($auto['precio'], 2); ?></td>
                            <td>
                                <form action="admin.php" method="POST" class="form-estado">
                                    <input type="hidden" name="accion" value="estado">
                                    <input type="hidden" name="id" value="<?php echo $auto['id']; ?>">
                                    <select name="estado">
                                        <option value="Disponible" <?php echo $auto['estado'] == 'Disponible' ? 'selected' : ''; ?>>Disponible</option>
                                        <option value="Apartado" <?php echo $auto['estado'] == 'Apartado' ? 'selected' : ''; ?>>Apartado</option>
                                        <option value="Vendido" <?php echo $auto['estado'] == 'Vendido' ? 'selected' : ''; ?>>Vendido</option>
                                    </select>
                                    <button type="submit" class="btn btn-mini">Guardar</button>
                                </form>
                            </td>
                            <td>
                                <div class="acciones-admin">
                                <a href="editar_auto.php?id=<?php echo $auto['id']; ?>" class="btn btn-mini">Editar</a>
                                <form action="admin.php" method="POST"
                                      onsubmit="return confirm('¿Seguro que quieres eliminar este auto?');">
                                    <input type="hidden" name="accion" value="eliminar">
                                    <input type="hidden" name="id" value="<?php echo $auto['id']; ?>">
                                    <button type="submit" class="btn btn-mini btn-rojo">Eliminar</button>
                                </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </table>
            </div>
        </section>
        </main>
    </div>
</body>
</html>