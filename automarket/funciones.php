<?php
function limpiarDato($dato){
    $dato = trim($dato);
    $dato = stripslashes($dato);
    $dato = htmlspecialchars($dato);
    return $dato;
}

function obtenerAutosDisponibles($conexion){
    $sql = "SELECT id, marca, modelo, año, tipo, condicion, kilometraje, precio, foto, estado
            FROM autos
            WHERE activo = 1 AND estado != 'Vendido'
            ORDER BY fecha_registro DESC";
    $stmt = $conexion->prepare($sql);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function obtenerAutosFiltrados($conexion, $marca, $tipo, $condicion, $precioMax){
    $sql = "SELECT id, marca, modelo, año, tipo, condicion, kilometraje, precio, foto, estado
            FROM autos
            WHERE activo = 1 AND estado != 'Vendido'";
    $parametros = [];

    if ($marca != '') {
        $sql = $sql . " AND marca = :marca";
        $parametros[':marca'] = $marca;
    }
    if ($tipo != '') {
        $sql = $sql . " AND tipo = :tipo";
        $parametros[':tipo'] = $tipo;
    }
    if ($condicion != '') {
        $sql = $sql . " AND condicion = :condicion";
        $parametros[':condicion'] = $condicion;
    }
    if ($precioMax != '') {
        $sql = $sql . " AND precio <= :precio";
        $parametros[':precio'] = $precioMax;
    }

    $sql = $sql . " ORDER BY precio ASC";
    $stmt = $conexion->prepare($sql);
    $stmt->execute($parametros);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function obtenerAutoPorId($conexion, $id){
    $sql = "SELECT * FROM autos WHERE id = :id AND activo = 1";
    $stmt = $conexion->prepare($sql);
    $stmt->execute([':id' => $id]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

function obtenerAutosAdmin($conexion){
    $sql = "SELECT id, marca, modelo, año, condicion, kilometraje, precio, foto, estado
            FROM autos
            WHERE activo = 1
            ORDER BY fecha_registro DESC";
    $stmt = $conexion->prepare($sql);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function registrarAuto($conexion, $marca, $modelo, $anio, $tipo, $transmision, $combustible, $condicion, $kilometraje, $color, $precio, $foto, $descripcion){
    $sql = "INSERT INTO autos (marca, modelo, año, tipo, transmision, combustible, condicion, kilometraje, color, precio, foto, descripcion)
            VALUES (:marca, :modelo, :anio, :tipo, :transmision, :combustible, :condicion, :kilometraje, :color, :precio, :foto, :descripcion)";
    $stmt = $conexion->prepare($sql);
    return $stmt->execute([
        ':marca' => $marca,
        ':modelo' => $modelo,
        ':anio' => $anio,
        ':tipo' => $tipo,
        ':transmision' => $transmision,
        ':combustible' => $combustible,
        ':condicion' => $condicion,
        ':kilometraje' => $kilometraje,
        ':color' => $color,
        ':precio' => $precio,
        ':foto' => $foto,
        ':descripcion' => $descripcion
    ]);
}

function actualizarAuto($conexion, $id, $marca, $modelo, $anio, $tipo, $transmision, $combustible, $condicion, $kilometraje, $color, $precio, $foto, $descripcion){
    $sql = "UPDATE autos SET marca = :marca, modelo = :modelo, año = :anio, tipo = :tipo,
            transmision = :transmision, combustible = :combustible, condicion = :condicion,
            kilometraje = :kilometraje, color = :color, precio = :precio, foto = :foto,
            descripcion = :descripcion
            WHERE id = :id";
    $stmt = $conexion->prepare($sql);
    return $stmt->execute([
        ':marca' => $marca,
        ':modelo' => $modelo,
        ':anio' => $anio,
        ':tipo' => $tipo,
        ':transmision' => $transmision,
        ':combustible' => $combustible,
        ':condicion' => $condicion,
        ':kilometraje' => $kilometraje,
        ':color' => $color,
        ':precio' => $precio,
        ':foto' => $foto,
        ':descripcion' => $descripcion,
        ':id' => $id
    ]);
}

function eliminarAutoLogico($conexion, $id){
    $stmt = $conexion->prepare("UPDATE autos SET activo = 0 WHERE id = :id");
    return $stmt->execute([':id' => $id]);
}

function cambiarEstadoAuto($conexion, $id, $estado){
    $stmt = $conexion->prepare("UPDATE autos SET estado = :estado WHERE id = :id");
    return $stmt->execute([':estado' => $estado, ':id' => $id]);
}

function obtenerResumenPanel($conexion){
    $sql = "SELECT
                COALESCE(SUM(estado = 'Disponible'), 0) AS disponibles,
                COALESCE(SUM(estado = 'Apartado'), 0) AS reservados,
                COALESCE(SUM(estado = 'Vendido'), 0) AS vendidos,
                COALESCE(SUM(condicion = 'Nuevo'), 0) AS nuevos,
                COALESCE(SUM(condicion = 'Usado'), 0) AS usados,
                COALESCE(SUM(IF(estado = 'Vendido', precio, 0)), 0) AS ganancias,
                COUNT(*) AS stock
            FROM autos
            WHERE activo = 1";
    $stmt = $conexion->prepare($sql);
    $stmt->execute();
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

function registrarSolicitud($conexion, $codigo, $autoId, $cliente, $telefono, $correo, $mensaje){
    $sql = "INSERT INTO solicitudes (codigo, auto_id, cliente, telefono, correo, mensaje)
            VALUES (:codigo, :auto_id, :cliente, :telefono, :correo, :mensaje)";
    $stmt = $conexion->prepare($sql);
    return $stmt->execute([
        ':codigo' => $codigo,
        ':auto_id' => $autoId,
        ':cliente' => $cliente,
        ':telefono' => $telefono,
        ':correo' => $correo,
        ':mensaje' => $mensaje
    ]);
}

function obtenerSolicitudPorCodigo($conexion, $codigo){
    $sql = "SELECT s.id, s.codigo, s.auto_id, s.cliente, s.telefono, s.correo, s.mensaje, s.estado, s.fecha,
                   a.marca, a.modelo, a.año, a.precio, a.foto
            FROM solicitudes s
            INNER JOIN autos a ON s.auto_id = a.id
            WHERE s.codigo = :codigo";
    $stmt = $conexion->prepare($sql);
    $stmt->execute([':codigo' => $codigo]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

function actualizarSolicitud($conexion, $codigo, $cliente, $telefono, $correo, $mensaje){
    $sql = "UPDATE solicitudes SET cliente = :cliente, telefono = :telefono, correo = :correo, mensaje = :mensaje
            WHERE codigo = :codigo";
    $stmt = $conexion->prepare($sql);
    return $stmt->execute([
        ':cliente' => $cliente,
        ':telefono' => $telefono,
        ':correo' => $correo,
        ':mensaje' => $mensaje,
        ':codigo' => $codigo
    ]);
}

function cancelarSolicitud($conexion, $codigo){
    $stmt = $conexion->prepare("DELETE FROM solicitudes WHERE codigo = :codigo");
    return $stmt->execute([':codigo' => $codigo]);
}

function obtenerSolicitudes($conexion){
    $sql = "SELECT s.id, s.codigo, s.auto_id, s.cliente, s.telefono, s.correo, s.mensaje, s.estado, s.fecha,
                   a.marca, a.modelo
            FROM solicitudes s
            INNER JOIN autos a ON s.auto_id = a.id
            ORDER BY s.fecha DESC";
    $stmt = $conexion->prepare($sql);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function cambiarEstadoSolicitud($conexion, $id, $estado){
    $stmt = $conexion->prepare("UPDATE solicitudes SET estado = :estado WHERE id = :id");
    return $stmt->execute([':estado' => $estado, ':id' => $id]);
}
?>