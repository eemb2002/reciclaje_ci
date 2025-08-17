<?= $this->include('layouts/header'); ?>
<h2>Editar Empelado</h2>
<form action="<?= site_url('empleados/update/'.$empleado['id_empleado']); ?>" method="post" class="mt-3">
    <div class="mb-3">
        <label>Nombre:</label>
        <input type="text" name="nombre" class="form-control" value="<?= $empleado['nombre']; ?>" required>
    </div>
    <div class="mb-3">
        <label>Cargo:</label>
        <input type="text" name="cargo" class="form-control" value="<?= $empleado['cargo']; ?>" required>
    </div>
    <button type="submit" class="btn btn-success">Actualizar</button>
    <a href="<?= site_url('empleados'); ?>" class="btn btn-secondary">Cancelar</a>
</form>

<?= $this->include('layouts/footer'); ?>
