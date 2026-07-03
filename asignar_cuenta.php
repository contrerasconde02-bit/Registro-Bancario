<?php
include 'conn.php';
$mensaje = "";

// 1. Obtener los clientes para el menú desplegable
$clientes = $conn->query("SELECT ClienteID, Nombre, Identificacion FROM Clientes");

// 2. Obtener las cuentas disponibles
$cuentas = $conn->query("SELECT CuentaID, NumeroCuenta, TipoCuenta FROM Cuentas");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $cliente_id = $_POST['cliente_id'];
    $cuenta_id = $_POST['cuenta_id'];

    if (!empty($cliente_id) && !empty($cuenta_id)) {
        $stmt = $conn->prepare("INSERT INTO ClienteCuentas (ClienteID, CuentaID) VALUES (?, ?)");
        $stmt->bind_param("ii", $cliente_id, $cuenta_id);

        if ($stmt->execute()) {
            $mensaje = "<div style='color: green;'>¡Cuenta asociada al cliente correctamente! (25%)</div>";
        } else {
            $mensaje = "<div style='color: red;'>Error o vinculación ya existente.</div>";
        }
        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Asignación Bancaria</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 30px; background-color: #f4f4f9; }
        .container { max-width: 400px; background: white; padding: 20px; border-radius: 8px; box-shadow: 0px 0px 10px rgba(0,0,0,0.1); }
        select { width: 100%; padding: 8px; margin: 10px 0; }
        input[type="submit"] { background-color: #ffc107; color: black; padding: 10px; border: none; width: 100%; cursor: pointer; font-weight: bold; }
        .nav-links { margin-top: 15px; display: block; text-align: center; color: #007BFF; text-decoration: none; }
    </style>
</head>
<body>

<div class="container">
    <h2>Sistema de Registro Bancario</h2>
    <h3>Modulo 3: Acceso / Asignación (25%)</h3>
    
    <?php echo $mensaje; ?>

    <form action="asignar_cuenta.php" method="POST">
        <label>Selecciona el Cliente:</label>
        <select name="cliente_id" required>
            <?php while($row = $clientes->fetch_assoc()): ?>
                <option value="<?php echo $row['ClienteID']; ?>"><?php echo $row['Nombre'] . " (" . $row['Identificacion'] . ")"; ?></option>
            <?php endendif; ?>
        </select>

        <label>Selecciona la Cuenta:</label>
        <select name="cuenta_id" required>
            <?php while($row = $cuentas->fetch_assoc()): ?>
                <option value="<?php echo $row['CuentaID']; ?>"><?php echo $row['NumeroCuenta'] . " - " . $row['TipoCuenta']; ?></option>
            <?php endendif; ?>
        </select>

        <input type="submit" value="Asignar Cuenta a Cliente">
    </form>
    <a class="nav-links" href="vista_general.php">Ir a la Vista General (Módulo 4)</a>
</div>

</body>
</html>