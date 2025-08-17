<?= $this->include('layouts/header'); ?>
<h2>Editar Centro</h2>
<form action="<?= site_url('centros/update/'.$centro['id_centro']); ?>" method="post" class="mt-3">
    <div class="mb-3">
        <label>Nombre:</label>
        <input type="text" name="nombre" class="form-control" value="<?= $centro['nombre']; ?>" required>
    </div>
    <div class="mb-3">
        <label>Dirección:</label>
        <input type="text" name="direccion" class="form-control" value="<?= $centro['direccion']; ?>" required>
    </div>
    <button type="submit" class="btn btn-success">Actualizar</button>
    <a href="<?= site_url('centros'); ?>" class="btn btn-secondary">Cancelar</a>
</form>

<?= $this->include('layouts/footer'); ?>
