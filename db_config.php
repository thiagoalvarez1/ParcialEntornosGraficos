<?php
// db_config.php - Configuración de la conexión a la BDD

// Define las credenciales de la base de datos (XAMPP por defecto: root / sin password)
define('DB_SERVER', 'localhost');
define('DB_USERNAME', 'root');
define('DB_PASSWORD', '');
define('DB_NAME', 'parcial_entornos_graficos'); // El nombre de la base de datos creada

/**
 * Función que establece la conexión a la base de datos.
 * @return mysqli|null Objeto de conexión a la BDD.
 */
function connectDB()
{
    $conn = new mysqli(DB_SERVER, DB_USERNAME, DB_PASSWORD, DB_NAME);

    // Verifica la conexión
    if ($conn->connect_error) {
        die("Conexión a la base de datos fallida: " . $conn->connect_error);
    }

    return $conn;
}
?>