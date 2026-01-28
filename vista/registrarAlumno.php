<?php require_once __DIR__ . '/layout/header.php'; ?>

<div class="container mt-5">
    <h2>Registro de alumnos</h2>

    <?php if(isset($_GET['ok'])): ?>
        <div class="alert alert-success">Datos guardados con éxito</div>
    <?php endif; ?>


    <?php if(!empty($mensaje)): ?>
        <div class="alert alert-success"><?= $mensaje ?></div>
    <?php endif; ?>

    <?php if(!empty($error)): ?>
        <div class="alert alert-danger"><?= $error ?></div>
    <?php endif; ?>


    <form action="index.php?accion=guardarAlumno" method="POST">

        <div class="mb-3">
            <label>Cédula</label>
            <input type="text" name="cedula" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Nombres</label>
            <input type="text" name="nombres" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Apellidos</label>
            <input type="text" name="apellidos" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Correo</label>
            <input type="email" name="correo" class="form-control">
        </div>

        <div class="mb-3">
            <label>Teléfono</label>
            <input type="text" name="telefono" class="form-control">
        </div>

        <div class="mb-3">
            <label>Fecha de nacimiento</label>
            <input type="date" name="fechaNacimiento" class="form-control">
        </div>

        <button class="btn btn-primary">Guardar</button>
    </form>
</div>

<?php require_once __DIR__ . '/layout/footer.php'; ?>