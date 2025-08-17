<?= $this->include('layouts/header'); ?>
<h2>Editar Proveedor</h2>
<form action="<?= site_url('proveedores/update/'.$proveedor['id_proveedor']); ?>" method="post" class="mt-3">
    <div class="mb-3">
        <label>Nombre:</label>
        <input type="text" name="nombre" class="form-control" value="<?= $proveedor['nombre']; ?>" required>
    </div>
    <div class="mb-3">
        <label>Residuo:</label>
        <input type="text" name="tipo_residuo" class="form-control" value="<?= $proveedor['tipo_residuo']; ?>" required>
    </div>
    <div class="mb-3">
        <label>Teléfono:</label>
        <input type="text" name="telefono" class="form-control" value="<?= $proveedor['telefono']; ?>" required>
    </div>
    <button type="submit" class="btn btn-success">Actualizar</button>
    <a href="<?= site_url('proveedores'); ?>" class="btn btn-secondary">Cancelar</a>
</form>

<?= $this->include('layouts/footer'); ?>
