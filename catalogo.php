<?php
require_once "conexion.php";

$mensaje = "";
$es_error = false;

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if (isset($_POST["eliminar"])) {
        $nombre_eliminar = trim($_POST["nombre_eliminar"] ?? "");
        if ($nombre_eliminar !== "") {
            $stmt = $conn->prepare("DELETE FROM frutas WHERE nombre = ?");
            $stmt->bind_param("s", $nombre_eliminar);
            $stmt->execute();

            if ($stmt->affected_rows > 0) {
                $mensaje = "Se ha eliminado \"" . $nombre_eliminar . "\" del catálogo.";
            } else {
                $mensaje = "No se encontró ninguna fruta llamada \"" . $nombre_eliminar . "\".";
                $es_error = true;
            }
            $stmt->close();
        } else {
            $mensaje = "Escribe el nombre de la fruta que quieres eliminar.";
            $es_error = true;
        }
    }

    if (isset($_POST["actualizar"])) {
        $id = (int)($_POST["id"] ?? 0);
        $cantidad_raw = $_POST["cantidad"] ?? "";
        if ($id > 0 && is_numeric($cantidad_raw) && (int)$cantidad_raw >= 0) {
            $cantidad = (int)$cantidad_raw;
            $stmt = $conn->prepare("UPDATE frutas SET cantidad = ? WHERE id = ?");
            $stmt->bind_param("ii", $cantidad, $id);
            $stmt->execute();
            $stmt->close();
            $mensaje = "Cantidad actualizada correctamente.";
        } else {
            $mensaje = "La cantidad introducida no es válida.";
            $es_error = true;
        }
    }
}

$resultado = $conn->query("SELECT id, nombre, precio, cantidad, imagen FROM frutas ORDER BY id ASC");
$total_frutas = $resultado ? $resultado->num_rows : 0;
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Catálogo - Frutería Borrás</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
    <main class="contenedor">
        <div class="titulo-pagina">
            <h1>Catálogo de frutas</h1>
            <span class="contador"><?php echo $total_frutas; ?> producto<?php echo $total_frutas === 1 ? "" : "s"; ?></span>
        </div>

        <?php if ($mensaje !== ""): ?>
            <div class="mensaje <?php echo $es_error ? "error" : "exito"; ?>">
                <?php echo htmlspecialchars($mensaje); ?>
            </div>
        <?php endif; ?>

        <div class="tabla-contenedor">
            <table>
                <thead>
                    <tr>
                        <th>Nombre</th>
                        <th>Precio</th>
                        <th>Cantidad</th>
                        <th>Imagen</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($resultado && $resultado->num_rows > 0): ?>
                        <?php while ($fila = $resultado->fetch_assoc()): ?>
                            <tr>
                                <td class="nombre-fruta"><?php echo htmlspecialchars($fila["nombre"]); ?></td>
                                <td><?php echo number_format((float)$fila["precio"], 2, ",", "."); ?> €</td>
                                <td>
                                    <form class="form-cantidad" method="POST" action="catalogo.php">
                                        <input type="hidden" name="id" value="<?php echo (int)$fila["id"]; ?>">
                                        <input type="number" name="cantidad" value="<?php echo (int)$fila["cantidad"]; ?>" min="0" required>
                                        <button type="submit" name="actualizar">Cambiar</button>
                                    </form>
                                </td>
                                <td>
                                    <img class="foto-fruta" src="<?php echo htmlspecialchars($fila["imagen"]); ?>" alt="<?php echo htmlspecialchars($fila["nombre"]); ?>">
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="4" class="vacio">
                                No hay frutas en el catálogo todavía. <a href="inventario.php">Añade la primera desde Inventario</a>.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <section class="panel-eliminar">
            <h2>Eliminar producto</h2>
            <p>Introduce el nombre exacto de la fruta que deseas dar de baja.</p>
            <form class="form-eliminar" method="POST" action="catalogo.php">
                <label for="nombre_eliminar">Nombre de la fruta:</label>
                <input type="text" id="nombre_eliminar" name="nombre_eliminar" placeholder="Ej: Manzana Golden" required>
                <button type="submit" name="eliminar">Eliminar</button>
            </form>
        </section>

        <div class="volver">
            <a href="index.html">Volver al inicio</a>
            <span>|</span>
            <a href="inventario.php">Añadir nuevo producto</a>
        </div>
    </main>
</body>
</html>
<?php
$conn->close();
?>
