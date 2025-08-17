<?= $this->include('layouts/header'); ?>

<div class="container mt-4">
    <h2>Agregar Recolección</h2>
    <form action="<?= site_url('recolecciones/store'); ?>" method="post" class="mt-3">
        <div class="mb-3">
            <label>ID Cliente:</label>
            <input type="number" name="id_cliente" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>ID Proveedor:</label>
            <input type="number" name="id_proveedor" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>ID Empleado:</label>
            <input type="number" name="id_empleado" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>ID Material:</label>
            <input type="number" name="id_material" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>ID Centro:</label>
            <input type="number" name="id_centro" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>ID Transporte:</label>
            <input type="number" name="id_transporte" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Fecha:</label>
            <input type="date" name="fecha" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Cantidad:</label>
            <input type="number" step="0.01" name="cantidad" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-success">Guardar</button>
        <a href="<?= site_url('recolecciones'); ?>" class="btn btn-secondary">Cancelar</a>
    </form>
</div>

<?= $this->include('layouts/footer'); ?>










