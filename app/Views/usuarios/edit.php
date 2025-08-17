<?= $this->include('layouts/header'); ?>

<div class="container mt-4">
    <h2>Editar Usuario</h2>
    <form action="<?= site_url('usuarios/update/'.$usuario['id_usuario']); ?>" method="post" class="mt-3">

        <div class="mb-3">
            <label>Usuario:</label>
            <input type="text" name="usuario" class="form-control" value="<?= $usuario['usuario']; ?>" required>
        </div>

        <div class="mb-3">
            <label>Nueva Contraseña (opcional):</label>
            <input type="password" name="password" class="form-control">
            <small>Déjelo vacío si no desea cambiarla</small>
        </div>

        <div class="mb-3">
            <label>Rol:</label>
            <select name="rol" class="form-control" required>
                <option value="admin" <?= $usuario['rol'] == 'admin' ? 'selected' : ''; ?>>Administrador</option>
                <option value="empleado" <?= $usuario['rol'] == 'empleado' ? 'selected' : ''; ?>>Empleado</option>
            </select>
        </div>

        <div class="mb-3">
            <label>Empleado Asociado:</label>
            <select name="id_empleado" class="form-control" required>
                <?php foreach ($empleados as $e): ?>
                    <option value="<?= $e['id_empleado']; ?>" <?= $e['id_empleado'] == $usuario['id_empleado'] ? 'selected' : ''; ?>>
                        <?= $e['nombre']; ?> - <?= $e['cargo']; ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <button type="submit" class="btn btn-success">Actualizar</button>
        <a href="<?= site_url('usuarios'); ?>" class="btn btn-secondary">Cancelar</a>
    </form>
</div>

<?= $this->include('layouts/footer'); ?>

