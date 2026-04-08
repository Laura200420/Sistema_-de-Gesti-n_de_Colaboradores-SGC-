<?php
include 'connection.php';

$sql = "SELECT e.nombre, e.apellido,
        SUM(s.salario_reportado)/12 AS aguinaldo
        FROM empleados e
        JOIN salarios s ON e.id = s.id_empleado
        GROUP BY e.id";

$resultados = $pdo->query($sql)->fetchAll();
?>

<!DOCTYPE html>
<html>
    <head>
        <title>Aguinaldo</title>
        <link rel="stylesheet" href="styles.css">
    </head>

    <body class="container mt-5">

        <h2>Cálculo de Aguinaldo</h2>

        <a href="index.php" class="btn btn-primary">Volver</a>

        <table class="table">
            <tr>
                <th>Empleado</th>
                <th>Aguinaldo</th>
            </tr>

            <?php foreach ($resultados as $r): ?>
                <tr>
                    <td><?= $r['nombre'] . " " . $r['apellido'] ?></td>
                    <td>₡<?= number_format($r['aguinaldo'], 2) ?></td>
                </tr>
            <?php endforeach; ?>
        </table>

    </body>
</html>
