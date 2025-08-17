<?= $this->include('layouts/header'); ?>

<div class="container mt-4">
    <h2>Editar Transporte</h2>
    <form method="post" action="<?= site_url('transportes/update/'.$transporte['id_transporte']); ?>">
        <div class="mb-3">
            <label for="placa" class="form-label">Placa</label>
            <input type="text" name="placa" id="placa" value="<?= $transporte['placa']; ?>" class="form-control" required>
        </div>
        <div class="mb-3">
            <label for="tipo" class="form-label">Tipo</label>
            <input type="text" name="tipo" id="tipo" value="<?= $transporte['tipo']; ?>" class="form-control" required>
        </div>
        <div class="mb-3">
            <label for="capacidad" class="form-label">Capacidad</label>
            <input type="number" step="0.01" name="capacidad" id="capacidad" value="<?= $transporte['capacidad']; ?>" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-success">Actualizar</button>
        <a href="<?= site_url('transportes'); ?>" class="btn btn-secondary">Cancelar</a>
    </form>
</div>

<?= $this->include('layouts/footer'); ?>
