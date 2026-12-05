<?php
require_once 'conexion.php';
require_once 'funciones.php';

$pdo = conectarDB();

$marca = $_GET['marca'] ?? '';
$tipo = $_GET['tipo'] ?? '';
$condicion = $_GET['condicion'] ?? '';
$precioMax = limpiarDato($_GET['precio'] ?? '');

$autos = obtenerAutosFiltrados($pdo, $marca, $tipo, $condicion, $precioMax);

$hayFiltros = $marca != '' || $tipo != '' || $condicion != '' || $precioMax != '';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vehículos - AutoMarket</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
    <header>
        <div class="logo">Auto<span>Market</span></div>
        <nav>
            <a href="index.php">Inicio</a>
            <a href="catalogo.php" class="activo">Vehículos</a>
            <a href="comparar.php">Comparar</a>
            <a href="consultar.php">Consultar</a>
            <a href="admin.php" class="btn-admin">Admin</a>
        </nav>
    </header>
    <main class="contenedor">
        <p class="ruta">Inicio / Vehículos</p>

        <div class="encabezado-catalogo">
            <h2>Catálogo de automóviles</h2>
            <span class="contador"><?php echo count($autos); ?> vehículos encontrados</span>
        </div>

        <div class="catalogo">
            <aside class="filtros">
                <div class="filtros-top">
                    <h2>Filtrar autos</h2>
                    <?php if ($hayFiltros): ?>
                        <a href="catalogo.php" class="limpiar">Limpiar</a>
                    <?php endif; ?>
                </div>

                <form action="catalogo.php" method="GET">
                    <label>Marca</label>
                    <select name="marca">
                        <option value="">Todas</option>
                        <option value="Chevrolet" <?php echo $marca == 'Chevrolet' ? 'selected' : ''; ?>>Chevrolet</option>
                        <option value="Ford" <?php echo $marca == 'Ford' ? 'selected' : ''; ?>>Ford</option>
                        <option value="Honda" <?php echo $marca == 'Honda' ? 'selected' : ''; ?>>Honda</option>
                        <option value="Hyundai" <?php echo $marca == 'Hyundai' ? 'selected' : ''; ?>>Hyundai</option>
                        <option value="Isuzu" <?php echo $marca == 'Isuzu' ? 'selected' : ''; ?>>Isuzu</option>
                        <option value="Kia" <?php echo $marca == 'Kia' ? 'selected' : ''; ?>>Kia</option>
                        <option value="Mazda" <?php echo $marca == 'Mazda' ? 'selected' : ''; ?>>Mazda</option>
                        <option value="Mitsubishi" <?php echo $marca == 'Mitsubishi' ? 'selected' : ''; ?>>Mitsubishi</option>
                        <option value="Nissan" <?php echo $marca == 'Nissan' ? 'selected' : ''; ?>>Nissan</option>
                        <option value="Suzuki" <?php echo $marca == 'Suzuki' ? 'selected' : ''; ?>>Suzuki</option>
                        <option value="Toyota" <?php echo $marca == 'Toyota' ? 'selected' : ''; ?>>Toyota</option>
                        <option value="Volkswagen" <?php echo $marca == 'Volkswagen' ? 'selected' : ''; ?>>Volkswagen</option>
                    </select>
                    <label>Tipo</label>
                    <select name="tipo">
                        <option value="">Todos</option>
                        <option value="Sedán" <?php echo $tipo == 'Sedán' ? 'selected' : ''; ?>>Sedán</option>
                        <option value="SUV" <?php echo $tipo == 'SUV' ? 'selected' : ''; ?>>SUV</option>
                        <option value="Pickup" <?php echo $tipo == 'Pickup' ? 'selected' : ''; ?>>Pickup</option>
                        <option value="Hatchback" <?php echo $tipo == 'Hatchback' ? 'selected' : ''; ?>>Hatchback</option>
                    </select>
                    <label>Condición</label>
                    <select name="condicion">
                        <option value="">Todas</option>
                        <option value="Nuevo" <?php echo $condicion == 'Nuevo' ? 'selected' : ''; ?>>Nuevo</option>
                        <option value="Usado" <?php echo $condicion == 'Usado' ? 'selected' : ''; ?>>Usado</option>
                    </select>
                    <label>Precio máximo (L)</label>
                    <input type="number" name="precio" value="<?php echo $precioMax; ?>" min="0" step="1000" placeholder="Ej. 500000">
                    <button type="submit" class="btn">Aplicar filtros</button>
                </form>
            </aside>
            <section>
                <?php if (count($autos) == 0): ?>
                    <div class="vacio">
                        <h3>No se encontraron automóviles</h3>
                        <p>Prueba cambiando los filtros para ver más vehículos.</p>
                        <a href="catalogo.php" class="btn btn-corto">Ver todos los vehículos</a>
                    </div>
                <?php else: ?>
                    <div class="tarjetas-autos">
                        <?php foreach ($autos as $auto): ?>
                            <article class="tarjeta-auto">
                                <div class="tarjeta-img">
                                    <span class="badge-estado <?php echo $auto['estado'] != 'Disponible' ? 'apartado' : ''; ?>">
                                        <?php echo $auto['estado']; ?>
                                    </span>
                                    <span class="badge-condicion"><?php echo $auto['condicion']; ?></span>
                                    <img src="<?php echo $auto['foto']; ?>" alt="<?php echo $auto['marca'] . ' ' . $auto['modelo']; ?>">
                                </div>

                                <div class="tarjeta-cuerpo">
                                    <h3><?php echo $auto['marca'] . " " . $auto['modelo']; ?></h3>
                                    <p class="tarjeta-sub"><?php echo $auto['tipo']; ?></p>
                                    <p class="tarjeta-precio">L <?php echo number_format($auto['precio'], 2); ?></p>

                                    <div class="datos-rapidos">
                                        <div class="dato-rapido">
                                            <strong>Kilometraje</strong>
                                            <span><?php echo number_format($auto['kilometraje']); ?> km</span>
                                        </div>
                                        <div class="dato-rapido">
                                            <strong>Año</strong>
                                            <span><?php echo $auto['año']; ?></span>
                                        </div>
                                    </div>
                                    <a href="detalle.php?id=<?php echo $auto['id']; ?>" class="btn">Ver detalles</a>
                                </div>
                            </article>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </section>
        </div>
    </main>
    <footer>
        <h3>AutoMarket</h3>
        <p>Encuentra el automóvil ideal para ti.</p>
        <p>© 2026 AutoMarket - Todos los derechos reservados.</p>
    </footer>
</body>
</html>