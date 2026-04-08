<?php
include 'connection.php';

$empleados = $pdo->query("SELECT * FROM empleados")->fetchAll();
$mensaje = "";

if ($_POST) {
    $id = $_POST['empleado'];

    $stmt = $pdo->prepare("SELECT * FROM empleados WHERE id=?");
    $stmt->execute([$id]);
    $emp = $stmt->fetch();

    $inicio = new DateTime($emp['fecha_ingreso']);
    $hoy = new DateTime();

    $meses = $inicio->diff($hoy)->y * 12 + $inicio->diff($hoy)->m;
    $dias = $meses;

    $mensaje = "{$emp['nombre']} {$emp['apellido']} tiene $dias días de vacaciones.";
}
?>

<!DOCTYPE html>
<html>
    <head>
        <title>Vacaciones</title>
        <link rel="stylesheet" href="styles.css">
    </head>

    <body class="container mt-5">

        <h2>Vacaciones</h2>

        <a href="index.php" class="btn btn-primary">Volver</a>

        <form method="POST">
            <label>Empleado:</label>
            <select name="empleado" class="form-control">
                <?php foreach ($empleados as $e): ?>
                    <option value="<?= $e['id'] ?>">
                        <?= $e['nombre'] . " " . $e['apellido'] ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <button class="btn btn-success mt-3">Calcular</button>
        </form>

        <?php if ($mensaje): ?>
            <div class="alert alert-info mt-3">
                <?= $mensaje ?>
            </div>
        <?php endif; ?>

    </body>
</html>