<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">
    <div class="container mt-5" style="max-width: 400px"> 
        <h3>Iniciar Sesion</h3>

        <form method="post" action="index.php?accion=login">
            <div class="mb-3">
                <label class="form-label" for="usuario">Usuario:</label>
                <input class="form-control" type="text" name="usuario" required>
            </div>
     
            <div class="mb-3">
                <label class="form-label" for="clave">Clave</label>
                <input class="form-control"  type="password" name="clave" required>
            </div>

            <?php if (!empty($error)): ?>
                <div class="alert alert-danger">
                    <?php echo $error; ?>
                </div>
            <?php  endif; ?>
            <button type="submit" class="btn btn-primary" >Ingresar</button>
        </form>
    </div>
 
    
</body>
</html>