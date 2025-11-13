<?php
// --- 1. Conexión a la Base de Datos ---
$servidor = "localhost";
$usuario_db = "root"; 
$clave_db = "";     
$base_de_datos = "proyecto_db3"; 

// !! IMPORTANTE !!
// Esta línea fuerza a PHP a reportar los errores de MySQL,
// que es la mala configuración que vamos a explotar.
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

$conexion = new mysqli($servidor, $usuario_db, $clave_db, $base_de_datos);

// --- 2. ¡LA VULNERABILIDAD! ---
if (!isset($_GET['id'])) {
    die("Por favor, proporciona un 'id' en la URL.");
}

$id_producto = $_GET['id']; 
// La misma vulnerabilidad de antes: concatenación directa
$sql = "SELECT * FROM productos2 WHERE id = $id_producto";

// --- 3. Ejecución ---
// En este escenario, el programador NUNCA imprimió los resultados.
// Solo ejecutó la consulta.
// PERO, si la consulta falla, el error se mostrará.
$resultado = $conexion->query($sql);

// No hay bucle 'while' ni 'echo' de los resultados.
// Solo un mensaje genérico.
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Página de Verificación</title>
    </head>
<body>
    <h3>Verificación de Producto</h3>
    <?php
        // Si la consulta NO dio error, muestra esto.
        if ($resultado && $resultado->num_rows > 0) {
            echo "<p>El producto existe en nuestro sistema.</p>";
        } else {
            echo "<p>El producto no fue encontrado.</p>";
        }
    ?>
</body>
</html>