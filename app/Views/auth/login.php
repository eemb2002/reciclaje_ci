<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Login - Sistema de Reciclaje</title>
    <link href="<?= base_url('bootstrap/css/bootstrap.min.css'); ?>" rel="stylesheet">
    <style>
        body {
            background-image: url('<?= base_url('images/fondo_reciclaje.jpg'); ?>');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            min-height: 100vh;
            margin: 0;
        }

        .login-bar {
            background-color: rgba(30, 109, 30, 0.9);
            padding: 15px;
            position: fixed;
            top: 0;
            width: 100%;
            z-index: 999;
        }

        .login-bar form {
            display: flex;
            align-items: right;
            justify-content: right;
            gap: 10px;
        }

        .login-bar input[type="text"],
        .login-bar input[type="password"] {
            width: 200px;
        }

        .info-container {
            margin-top: 100px;
            color: white;
            text-shadow: 1px 1px 3px black;
        }

        .info-box {
            background-color: rgba(255, 255, 255, 0.8);
            padding: 30px;
            border-radius: 10px;
            color: #333;
        }
    </style>
</head>
<body>
    <!-- Login bar superior -->
    <div class="login-bar text-white">
        <form method="POST" action="/auth/doLogin">
            <strong class="me-3">Acceder</strong>

            <input type="text" name="usuario" class="form-control" placeholder="Usuario" required>
            <input type="password" name="password" class="form-control" placeholder="Contraseña" required>
            <button class="btn btn-light text-success">Ingresar</button>

            <?php if(session()->getFlashdata('error')): ?>
                <span class="ms-3 text-warning"><?= session()->getFlashdata('error') ?></span>
            <?php endif; ?>
        </form>
    </div>

    <!-- Contenido informativo -->
    <div class="container info-container">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="info-box text-center shadow">
                    <h1 class="mb-4">Sistema de Gestión de Reciclaje</h1>
                    <p>Este sistema permite registrar y administrar las actividades de reciclaje, incluyendo materiales, centros de acopio, proveedores y transportes.</p>
                    <p class="mt-3">Inicia sesión en la parte superior para acceder al sistema.</p>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
