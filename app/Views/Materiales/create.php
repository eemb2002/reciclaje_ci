<?= $this->include('layouts/header') ?>
<div class="container mt-4"> 
<h2>Agregar Material</h2>
<form action="<?= site_url('materiales/store'); ?>" method="post" class="mt-3">
    <div class="mb-3">
        <label>Nombre:</label>
        <input type="text" name="nombre" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Descripción:</label>
        <input type="text" name="descripcion" class="form-control" required>
    </div>
    <button type="submit" class="btn btn-success">Guardar</button>
    <a href="<?= site_url('materiales'); ?>" class="btn btn-secondary">Cancelar</a>
</form>
<?= $this->include('layouts/footer') ?>

