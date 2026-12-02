<?php
require_once "conexion.php";

$mensaje = "";
$es_error = false;
$nombre = "";
$precio = "";
$cantidad = "";
$imagen = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if (isset($_POST["nombre"])) {
        $nombre = trim($_POST["nombre"]);
    }
    if (isset($_POST["precio"])) {
        $precio = trim($_POST["precio"]);
    }
    if (isset($_POST["cantidad"])) {
        $cantidad = trim($_POST["cantidad"]);
    }
    if (isset($_POST["imagen"])) {
        $imagen = trim($_POST["imagen"]);
    }

    $precio_valido = is_numeric($precio) && (float)$precio >= 0;
    $cantidad_valida = filter_var($cantidad, FILTER_VALIDATE_INT) !== false && (int)$cantidad >= 0;

    if ($nombre !== "" && $precio_valido && $cantidad_valida && $imagen !== "") {
        $precio_num = (float)$precio;
        $cantidad_num = (int)$cantidad;

        $stmt = $conn->prepare("INSERT INTO frutas (nombre, precio, cantidad, imagen) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("sdis", $nombre, $precio_num, $cantidad_num, $imagen);

        if ($stmt->execute()) {
            $mensaje = "Producto \"" . $nombre . "\" guardado correctamente.";
            $nombre = "";
            $precio = "";
            $cantidad = "";
            $imagen = "";
        } else {
            $mensaje = "Error al guardar el producto en la base de datos.";
            $es_error = true;
        }
        $stmt->close();
    } else {
        $mensaje = "Por favor, rellena todos los campos con valores válidos.";
        $es_error = true;
    }
}

if ($es_error) {
    $clase_mensaje = "error";
} else {
    $clase_mensaje = "exito";
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inventario - Frutería Borrás</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
    <main class="contenedor contenedor-estrecho">
        <div class="barra-superior">
            <div class="titulo-con-logo">
                <img src="logo.jpg" alt="Frutería Borrás" class="mini-logo">
                <div>
                    <span class="sobretitulo">Frutería Borrás</span>
                    <h1>Añadir producto</h1>
                </div>
            </div>
            <div class="enlaces-arriba">
                <a href="index.html">Inicio</a>
                <a href="catalogo.php" class="enlace-destacado">Ver catálogo</a>
            </div>
        </div>

        <?php if ($mensaje !== "") { ?>
            <div class="mensaje <?php echo $clase_mensaje; ?>">
                <?php echo htmlspecialchars($mensaje); ?>
                <?php if (!$es_error) { ?>
                    <a href="catalogo.php">Ir al catálogo</a>
                <?php } ?>
            </div>
        <?php } ?>

        <form class="form-caja" method="POST" action="inventario.php">
            <div class="campo">
                <label for="nombre">Nombre</label>
                <input type="text" id="nombre" name="nombre" placeholder="Ej: Manzana" value="<?php echo htmlspecialchars($nombre); ?>" required>
            </div>

            <div class="campo">
                <label for="precio">Precio (€)</label>
                <input type="number" id="precio" name="precio" step="0.01" min="0" placeholder="Ej: 1.95" value="<?php echo htmlspecialchars($precio); ?>" required>
            </div>

            <div class="campo">
                <label for="cantidad">Cantidad</label>
                <input type="number" id="cantidad" name="cantidad" min="0" placeholder="Ej: 30" value="<?php echo htmlspecialchars($cantidad); ?>" required>
            </div>

            <div class="campo">
                <label for="imagen">URL de la imagen</label>
                <input type="text" id="imagen" name="imagen" placeholder="https://ejemplo.com/manzana.jpg" value="<?php echo htmlspecialchars($imagen); ?>" required>
            </div>

            <button type="submit" class="boton boton-ancho">Guardar</button>
        </form>
    </main>
</body>
</html>
<?php
$conn->close();
?>
