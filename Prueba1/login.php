<?php
// 1. Configuración de la base de datos
// (Usa el usuario 'root' y la contraseña vacía de XAMPP)
$db_host = "localhost";
$db_user = "root";
$db_pass = "";
$db_name = "proyecto_db"; // La base que creaste

// 2. Conectarse a la base de datos
$conn = new mysqli($db_host, $db_user, $db_pass, $db_name);
if ($conn->connect_error) {
    die("Conexión fallida: " . $conn->connect_error);
}

// 3. Obtener los datos del formulario (¡SIN LIMPIAR!)
$usuario = $_POST['usuario'];
$contrasena = $_POST['contrasena'];

// 4. ---- LA LÍNEA VULNERABLE ----
// Aquí se construye la consulta SQL pegando directamente
// el texto que el usuario escribió en el formulario.
$sql = "SELECT * FROM usuarios 
        WHERE username = '$usuario' 
        AND password = '$contrasena'";

echo "<b>Consulta SQL que se está ejecutando:</b><br>" . $sql . "<hr>";

// 5. Ejecutar la consulta y ver si encontró a alguien
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    // Si encontró al menos una fila, el login es exitoso
    echo "<h1>¡ACCESO CONCEDIDO!</h1>";
    echo "<h2>Bienvenido, $usuario</h2>";
} else {
    // Si no encontró filas, el login falla
    echo "<h1>ACCESO DENEGADO</h1>";
    echo "Usuario o contraseña incorrectos.";
}

$conn->close();

?>