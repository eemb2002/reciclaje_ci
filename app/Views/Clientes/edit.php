<?= $this->include('layouts/header'); ?>
<h2>Editar Cliente</h2>
<form action="<?= site_url('clientes/update/'.$cliente['id_cliente']); ?>" method="post" class="mt-3">
    <div class="mb-3">
        <label>Nombre:</label>
        <input type="text" name="nombre" class="form-control" value="<?= $cliente['nombre']; ?>" required>
    </div>
    <div class="mb-3">
        <label>Dirección:</label>
        <input type="text" name="direccion" class="form-control" value="<?= $cliente['direccion']; ?>" required>
    </div>
    <div class="mb-3">
        <label>Teléfono:</label>
        <input type="text" name="telefono" class="form-control" value="<?= $cliente['telefono']; ?>" required>
    </div>
    <button type="submit" class="btn btn-success">Actualizar</button>
    <a href="<?= site_url('clientes'); ?>" class="btn btn-secondary">Cancelar</a>
</form>

<?= $this->include('layouts/footer'); ?>
