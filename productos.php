<?php

session_start();
include 'db_config.php';

// Verifica que exista sesión activa, sino redirigir a login
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$products = [];
$conn = connectDB();

// Consulta SQL para mostrar todos los productos en la tabla HTML
$sql = "SELECT id, nombre, precio FROM productos ORDER BY id";
$result = $conn->query($sql);

if ($result) {
    while ($row = $result->fetch_assoc()) {
        $products[] = $row;
    }
    $result->free();
} else {
    die("Error al obtener productos: " . $conn->error);
}

$conn->close();

?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Productos - Parcial Entornos Gráficos</title>
    <link rel="stylesheet" href="styles.css">
</head>

<body>
    <div class="products-container">
        <a href="logout.php" class="logout-link">Cerrar Sesión</a>

        <h2>Catálogo de Productos</h2>
        <p>¡Hola! Estos son los productos disponibles:</p>

        <?php if (count($products) > 0): ?>
            <table class="products-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nombre</th>
                        <th>Precio</th>
                        <th>Favorito</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($products as $product): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($product['id']); ?></td>
                            <td><?php echo htmlspecialchars($product['nombre']); ?></td>
                            <td>$<?php echo number_format($product['precio'], 2, '.', ','); ?></td>
                            <td><button>⭐ Añadir</button></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p>No hay productos disponibles. Verifica la base de datos.</p>
        <?php endif; ?>
    </div>
</body>

</html>