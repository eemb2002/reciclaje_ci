<?= $this->include('layouts/header'); ?>

<div class="container mt-4">
    <h2>Nuevo Usuario</h2>
    <form action="<?= site_url('usuarios/store'); ?>" method="post" class="mt-3">

        <div class="mb-3">
            <label>Usuario:</label>
            <input type="text" name="usuario" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Contraseña:</label>
            <input type="password" name="password" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Rol:</label>
            <select name="rol" class="form-control" required>
                <option value="admin">Administrador</option>
                <option value="empleado">Empleado</option>
            </select>
        </div>

        <div class="mb-3">
            <label>Empleado Asociado:</label>
            <select name="id_empleado" class="form-control" required>
                <option value="">Seleccione un empleado</option>
                <?php foreach ($empleados as $e): ?>
                    <option value="<?= $e['id_empleado']; ?>"><?= $e['nombre']; ?> - <?= $e['cargo']; ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <button type="submit" class="btn btn-success">Guardar</button>
        <a href="<?= site_url('usuarios'); ?>" class="btn btn-secondary">Cancelar</a>
    </form>
</div>

<?= $this->include('layouts/footer'); ?>
