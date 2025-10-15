<?php

session_start();
include 'db_config.php';

$error = '';
$username_cookie = isset($_COOKIE['last_user']) ? $_COOKIE['last_user'] : '';

// Redireccion
if (isset($_SESSION['user_id'])) {
    header('Location: productos.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    $conn = connectDB();

    // Valida credenciales
    $sql = "SELECT id, password FROM usuarios WHERE username = ?";

    if ($stmt = $conn->prepare($sql)) {
        $stmt->bind_param("s", $param_username);
        $param_username = $username;

        if ($stmt->execute()) {
            $stmt->store_result();

            if ($stmt->num_rows == 1) {
                $stmt->bind_result($id, $hashed_password);

                if ($stmt->fetch()) {
                    if ($password === $hashed_password) {

                        $_SESSION['user_id'] = $id;
                        setcookie('last_user', $username, time() + (7 * 24 * 60 * 60), "/");
                        header('Location: productos.php');
                        exit;
                    } else {
                        $error = "Usuario o contraseña incorrectos.";
                    }
                }
            } else {
                $error = "Usuario o contraseña incorrectos.";
            }
        } else {
            $error = "Error interno al ejecutar la consulta.";
        }
        $stmt->close();
    }
    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Login - Parcial Entornos Gráficos</title>
    <link rel="stylesheet" href="styles.css">
</head>

<body>
    <div class="login-container">
        <h2>Acceso al Sistema</h2>

        <?php if (!empty($error)): ?>
            <p class="error-message"><?php echo $error; ?></p>
        <?php endif; ?>

        <form action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" method="post">
            <div class="form-group">
                <label for="username">Usuario:</label>
                <input type="text" name="username" id="username"
                    value="<?php echo htmlspecialchars($username_cookie); ?>" required>
            </div>
            <div class="form-group">
                <label for="password">Contraseña:</label>
                <input type="password" name="password" id="password" required>
            </div>
            <button type="submit" class="login-button">Iniciar Sesión</button>
        </form>
        <p style="text-align: center; margin-top: 15px; font-size: 0.9em;">Usuario de prueba: admin / 123456</p>
    </div>
</body>

</html>