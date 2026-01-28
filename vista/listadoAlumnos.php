<?php require_once __DIR__ . '/layout/header.php'; ?>

<div class="container mt-5">

    <h2>Listado de alumnos</h2>

    <table class="table table-bordered table-striped">  
        <thead class="table-dark">
            <tr>
                <th>Cédula</th>
                <th>Nombres</th>
                <th>Apellidos</th>
                <th>Correo</th>
                <th>Teléfono</th>
                <th>Fecha Nacimiento</th>
            </tr>
        </thead>

        <tbody>
            <?php foreach($alumnos as $a): ?>
                <tr>
                    <td><?= $a["cedula"] ?></td>
                    <td><?= $a['nombres'] ?></td>
                    <td><?= $a['apellidos'] ?></td>
                    <td><?= $a['correo'] ?></td>
                    <td><?= $a['telefono'] ?></td>
                    <td><?= $a['fechaNacimiento'] ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php require_once __DIR__ . '/layout/footer.php'; ?>
