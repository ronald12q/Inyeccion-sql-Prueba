<?php
// --- 1. Conexión a la Base de Datos ---
$servidor = "localhost";
$usuario_db = "root"; 
$clave_db = "";     
$base_de_datos = "proyecto_db2"; 

$conexion = new mysqli($servidor, $usuario_db, $clave_db, $base_de_datos);
if ($conexion->connect_error) {
    die("Conexión fallida: " . $conexion->connect_error);
}

// --- 2. ¡LA VULNERABILIDAD! ---
// Comprobamos si 'id' fue enviado en la URL
if (!isset($_GET['id'])) {
    die("Por favor, proporciona un 'id' en la URL. Ejemplo: productos_vulnerable.php?id=1");
}

// Se toma el 'id' de la URL y se concatena directamente.
$id_producto = $_GET['id']; 
$sql = "SELECT nombre, descripcion FROM productos WHERE id = $id_producto";

$resultado = $conexion->query($sql);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Producto (Vulnerable)</title>
    
    <style>
        body {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
            background-color: #f4f7f6;
            color: #333;
            margin: 0;
            padding: 20px;
        }
        .container {
            max-width: 800px;
            margin: 20px auto;
            padding: 20px;
        }
        .header-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 2px solid #eee;
            padding-bottom: 10px;
        }
        .header-bar h2 {
            color: #d9534f; /* Rojo vulnerable */
            margin: 0;
        }
        .header-bar a {
            text-decoration: none;
            background-color: #555;
            color: white;
            padding: 8px 12px;
            border-radius: 5px;
            font-size: 0.9rem;
            transition: background-color 0.2s;
        }
        .header-bar a:hover {
            background-color: #333;
        }
        
        /* --- ESTILO DE TARJETA DE PRODUCTO --- */
        .product-card {
            background-color: #ffffff;
            border: 1px solid #ddd;
            border-radius: 8px;
            margin-top: 20px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.05);
            overflow: hidden; /* Para contener los bordes */
        }
        .product-card-header {
            padding: 1.5rem;
            border-bottom: 1px solid #eee;
        }
        .product-card-header h3 {
            margin: 0;
            color: #0056b3;
        }
        .product-card-body {
            padding: 1.5rem;
            line-height: 1.6;
        }
        /* Esto es para cuando se inyectan múltiples usuarios */
        .product-card-body + .product-card-body {
            border-top: 1px dashed #ccc;
        }
        
        .product-not-found {
            text-align: center;
            padding: 2rem;
            color: #777;
        }
    </style>
</head>
<body>

    <div class="container">
        
        <div class="header-bar">
            <h2>Detalle de Producto (Vulnerable)</h2>
            <a href="index.html">‹ Volver al inicio</a>
        </div>

        <?php
        if ($resultado && $resultado->num_rows > 0) {
            // Itera sobre CUALQUIER resultado que la consulta devuelva
            while($fila = $resultado->fetch_assoc()) {
                
                // Imprimimos una "tarjeta" por cada fila devuelta
                // Si es un producto, se ve bien.
                // Si es un ataque, imprime una "tarjeta" por cada usuario robado.
                echo '<div class="product-card">';
                echo '  <div class="product-card-header">';
                // Dato 1: Nombre del Producto (o Usuario robado)
                echo '    <h3>' . htmlspecialchars($fila["nombre"]) . '</h3>';
                echo '  </div>';
                echo '  <div class="product-card-body">';
                // Dato 2: Descripción (o Clave robada)
                echo '    <p>' . htmlspecialchars($fila["descripcion"]) . '</p>';
                echo '  </div>';
                echo '</div>';
            }
        } else {
            // Producto no encontrado
            echo '<div class="product-card product-not-found">';
            echo '  <p>Producto no encontrado.</p>';
            echo '</div>';
        }
        $conexion->close();
        ?>
        
    </div>

</body>
</html>