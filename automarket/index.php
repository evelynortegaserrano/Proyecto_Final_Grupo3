<?php
require_once 'conexion.php';
require_once 'funciones.php';

$pdo = conectarDB();
$autos = obtenerAutosDisponibles($pdo);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AutoMarket - Venta de autos</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
    <header>
        <div class="logo">Auto<span>Market</span></div>
        <nav>
            <a href="index.php" class="activo">Inicio</a>
            <a href="catalogo.php">Vehículos</a>
            <a href="comparar.php">Comparar</a>
            <a href="consultar.php">Consultar</a>
            <a href="admin.php" class="btn-admin">Admin</a>
        </nav>
    </header>

    <section class="portada">
        <h1>Encuentra el automóvil <span>ideal para ti</span></h1>
        <p>Autos nuevos y usados, revisados y listos para entregar. Aparta el tuyo en línea.</p>

        <form action="catalogo.php" method="GET" class="buscador-inicio">
            <select name="tipo">
                <option value="">Tipo de vehículo</option>
                <option value="Sedán">Sedán</option>
                <option value="SUV">SUV</option>
                <option value="Pickup">Pickup</option>
                <option value="Hatchback">Hatchback</option>
            </select>
            <select name="condicion">
                <option value="">Nuevo o usado</option>
                <option value="Nuevo">Nuevo</option>
                <option value="Usado">Usado</option>
            </select>
            <select name="precio">
                <option value="">Precio máximo</option>
                <option value="300000">L 300,000</option>
                <option value="500000">L 500,000</option>
                <option value="700000">L 700,000</option>
                <option value="1000000">L 1,000,000</option>
            </select>
            <button type="submit" class="btn btn-corto">Buscar</button>
        </form>
    </section>

    <main class="contenedor">

        <section class="ventajas">
            <article class="ventaja">
                <h3>Autos revisados</h3>
                <p>Cada vehículo pasa por una revisión antes de publicarse.</p>
            </article>
            <article class="ventaja">
                <h3>Calcula tu cuota</h3>
                <p>Conoce cuánto podrías pagar por tu vehículo según la prima, el plazo y la tasa de interés.</p>
            </article>
            <article class="ventaja">
                <h3>Aparta en línea</h3>
                <p>Recibe un código para consultar tu solicitud cuando quieras.</p>
            </article>
        </section>

        <section class="seccion">
            <h2>Autos destacados</h2>
            <p class="subtitulo">Los vehículos más recientes de nuestro inventario.</p>

            <div class="tarjetas-autos">
                <?php
                $contador = 0;
                foreach ($autos as $auto):
                    if ($contador == 6) {
                        break;
                    }
                    $contador++;
                ?>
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

                            <a href="detalle.php?id=<?php echo $auto['id']; ?>" class="btn">Comprar</a>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
            <div class="ver-todos">
                <a href="catalogo.php" class="btn btn-corto btn-claro">Ver todos los vehículos</a>
            </div>
        </section>
    </main>
    <footer>
        <h3>AutoMarket</h3>
        <p>Encuentra el automóvil ideal para ti.</p>
        <p>© 2026 AutoMarket - Todos los derechos reservados.</p>
    </footer>
</body>
</html>