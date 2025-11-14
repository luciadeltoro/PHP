<?php
// Iniciar sesión
session_start();

// ------------------------------
// 1. Cabeceras de respuesta y cookies
// ------------------------------
header("Content-Type: text/html; charset=UTF-8");

// Crear cookies si no existen
if (!isset($_COOKIE["usuario"])) {
    setcookie("usuario", "Franco", time() + 3600, "/"); // 1 hora
}
if (!isset($_COOKIE["color"])) {
    setcookie("color", "azul", time() + 3600, "/");
}

// ------------------------------
// 2. Validaciones de datos (isset)
// ------------------------------
$nombre = isset($_GET['nombre']) ? $_GET['nombre'] : "Invitado";
$edad = isset($_GET['edad']) ? $_GET['edad'] : "Desconocida";

// Guardar en sesión si se envió por POST
if (isset($_POST['nombre_sesion'])) {
    $_SESSION['nombre'] = $_POST['nombre_sesion'];
}

// ------------------------------
// 3. HTML del formulario
// ------------------------------
echo "<h1>Ejemplo de variables superglobales en PHP</h1>";

echo "<h2>Datos por GET</h2>";
echo "<p>Datos para actualizar el GET<br><b>?nombre=Franco&edad=23</b></p>";

echo "<h3>Bienvenido, $nombre</h3>";
echo "<p>Edad: $edad</p>";

echo "<hr><h2>Formulario POST y subida de archivos</h2>";
echo '<form method="POST" enctype="multipart/form-data">
    <label>Nombre (POST / SESSION):</label><br>
    <input type="text" name="nombre_sesion" required><br><br>

    <label>Subí un archivo:</label><br>
    <input type="file" name="archivo"><br><br>

    <input type="submit" value="Enviar datos">
</form>';

// ------------------------------
// 4. Procesar archivo subido
// ------------------------------
if (!empty($_FILES['archivo']['name'])) {
    $nombreArchivo = $_FILES['archivo']['name'];
    $rutaTemporal = $_FILES['archivo']['tmp_name'];
    $rutaDestino = __DIR__ . "/uploads/" . $nombreArchivo;

    // Crear carpeta si no existe
    if (!file_exists(__DIR__ . "/uploads")) {
        mkdir(__DIR__ . "/uploads");
    }

    // Mover archivo
    move_uploaded_file($rutaTemporal, $rutaDestino);
    echo "<p><b>Archivo subido correctamente:</b> $nombreArchivo</p>";
}

// ------------------------------
// 5. Mostrar superglobales
// ------------------------------
$superglobales = [
    '_SERVER' => $_SERVER,
    '_ENV' => $_ENV,
    '_GET' => $_GET,
    '_POST' => $_POST,
    '_FILES' => $_FILES,
    '_COOKIE' => $_COOKIE,
    '_SESSION' => $_SESSION,
    '_REQUEST' => $_REQUEST
];

foreach ($superglobales as $nombre_var => $contenido) {
    echo "<h3>\${$nombre_var}</h3>";
    if (!empty($contenido)) {
        echo "<pre>" . htmlspecialchars(print_r($contenido, true)) . "</pre>";
    } else {
        echo "<p><em>Vacía</em></p>";
    }
}

// ------------------------------
// 6. Configuraciones del php.ini
// ------------------------------
echo "<h2>Configuraciones del php.ini</h2>";

$configs = [
    'session.cookie_lifetime',
    'session.save_path',
    'upload_max_filesize',
    'post_max_size',
    'max_execution_time'
];

echo "<ul>";
foreach ($configs as $cfg) {
    echo "<li><b>$cfg:</b> " . ini_get($cfg) . "</li>";
}
echo "</ul>";

// ------------------------------
// 7. Información adicional
// ------------------------------
echo "<h2>Información extra</h2>";
echo "<p>Versión de PHP: " . phpversion() . "</p>";
echo "<p>Archivo actual: " . __FILE__ . "</p>";
echo "<p>Servidor: " . $_SERVER['SERVER_NAME'] . "</p>";
?>
