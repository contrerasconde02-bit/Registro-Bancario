<?php
// Incluimos el archivo de conexión que creamos en el paso anterior
include 'conn.php';

$mensaje = "";

// Verificar si el formulario envió datos a través del método POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = $_POST['nombre'];
    $identificacion = $_POST['identificacion'];
    $telefono = $_POST['telefono'];

    // Validar que los campos obligatorios no estén vacíos
    if (!empty($nombre) && !empty($identificacion)) {
        // Preparar la consulta SQL para evitar inyecciones de código
        $stmt = $conn->prepare("INSERT INTO Clientes (Nombre, Identificacion, Telefono) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $nombre, $identificacion, $telefono);

        if ($stmt->execute()) {
            $mensaje = "<div style='color: green;'>¡Cliente registrado exitosamente! (Módulo 1 - 25%)</div>";
        } else {
            $mensaje = "<div style='color: red;'>Error al registrar: " . $stmt->error . "</div>";
        }
        $stmt->close();
    } else {
        $mensaje = "<div style='color: orange;'>Por favor, llena los campos obligatorios.</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Sistema de Registro Bancario</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 30px; background-color: #f4f4f9; }
        .container { max-width: 400px; background: white; padding: 20px; border-radius: 8px; box-shadow: 0px 0px 10px rgba(0,0,0,0.1); }
        input[type="text"] { width: 100%; padding: 8px; margin: 10px 0; box-sizing: border-box; }
        input[type="submit"] { background-color: #007BFF; color: white; padding: 10px; border: none; width: 100%; cursor: pointer; }
        input[type="submit"]:hover { background-color: #0056b3; }
    </style>
</head>
<body>

<div class="container">
    <h2>Evaluativo 02: Registro Bancario</h2>
    <h3>Modulo 1: Nuevos Clientes (25%)</h3>
    
    <?php echo $mensaje; ?>

    <form action="registro_cliente.php" method="POST">
        <label>Nombre Completo *</label>
        <input type="text" name="nombre" required>

        <label>Identificación (ID / Cédula) *</label>
        <input type="text" name="identificacion" required>

        <label>Teléfono</label>
        <input type="text" name="telefono">

        <input type="submit" value="Registrar Cliente">
    </form>
</div>

</body>
</html>