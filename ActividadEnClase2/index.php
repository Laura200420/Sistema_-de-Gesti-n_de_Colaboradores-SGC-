<?php
include 'connection.php';

$sql = "SELECT * FROM empleados";
$stmt = $pdo->query($sql);
$empleados = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html>
    <head>
        <title>SGC - Empleados</title>
        <link rel="stylesheet" href="styles.css">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    </head>

    <body class="container mt-5">

        <h2>Sistema de Gestión de Colaboradores</h2>

        <a href="calculoaguinaldo.php" class="btn btn-success mb-3">Aguinaldo</a>
        <a href="vacaciones.php" class="btn btn-warning mb-3">Vacaciones</a>

        <div class="search-box">
            <input type="text" id="buscador" class="form-control" placeholder="Buscar empleado...">
        </div>

        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Apellido</th>
                    <th>Fecha</th>
                    <th>Departamento</th>
                    <th>Estado</th>
                </tr>
            </thead>

            <tbody id="tablaEmpleados">
                <?php foreach ($empleados as $emp): ?>
                    <tr>
                        <td><?= $emp['id'] ?></td>
                        <td class="nombre"><?= $emp['nombre'] ?></td>
                        <td><?= $emp['apellido'] ?></td>
                        <td><?= $emp['fecha_ingreso'] ?></td>
                        <td class="departamento"><?= $emp['departamento'] ?></td>

                        <td>
                            <span class="badge-activo">Activo</span>
                        </td>

                      
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <script>
            document.getElementById("buscador").addEventListener("keyup", function () {
                let filtro = this.value.toLowerCase();
                let filas = document.querySelectorAll("#tablaEmpleados tr");

                filas.forEach(fila => {
                    let nombre = fila.querySelector(".nombre").textContent.toLowerCase();
                    let depto = fila.querySelector(".departamento").textContent.toLowerCase();

                    if (nombre.includes(filtro) || depto.includes(filtro)) {
                        fila.style.display = "";
                    } else {
                        fila.style.display = "none";
                    }
                });
            });
        </script>

    </body>
</html>