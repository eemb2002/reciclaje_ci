<?= $this->include('layouts/header') ?>
<h3>Editar Material</h3> 
<form action="<?= site_url('materiales/update/'.$material['id_material']); ?>" method="post" class="mt-3">
    <div class="mb-3">
        <label>Nombre:</label>
        <input type="text" name="nombre" class="form-control" value="<?= $material['nombre']; ?>" required>
    </div>
    <div class="mb-3">
        <label>Descripción:</label>
        <input type="text" name="descripcion" class="form-control" value="<?= $material['descripcion']; ?>" required>
    </div>
    <button type="submit" class="btn btn-success">Actualizar</button>
    <a href="<?= site_url('materiales'); ?>" class="btn btn-secondary">Cancelar</a>
</form>

<?= $this->include('layouts/footer'); ?>


