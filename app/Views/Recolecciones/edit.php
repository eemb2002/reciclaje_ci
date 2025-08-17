<?= $this->include('layouts/header'); ?>

<div class="container mt-4">
    <h2>Editar Recolección</h2>
    <form action="<?= site_url('recolecciones/update/'.$recoleccion['id_recoleccion']); ?>" method="post" class="mt-3">
        <div class="mb-3">
            <label>ID Cliente:</label>
            <input type="number" name="id_cliente" class="form-control" value="<?= $recoleccion['id_cliente']; ?>" required>
        </div>
        <div class="mb-3">
            <label>ID Proveedor:</label>
            <input type="number" name="id_proveedor" class="form-control" value="<?= $recoleccion['id_proveedor']; ?>" required>
        </div>
        <div class="mb-3">
            <label>ID Empleado:</label>
            <input type="number" name="id_empleado" class="form-control" value="<?= $recoleccion['id_empleado']; ?>" required>
        </div>
        <div class="mb-3">
            <label>ID Material:</label>
            <input type="number" name="id_material" class="form-control" value="<?= $recoleccion['id_material']; ?>" required>
        </div>
        <div class="mb-3">
            <label>ID Centro:</label>
            <input type="number" name="id_centro" class="form-control" value="<?= $recoleccion['id_centro']; ?>" required>
        </div>
        <div class="mb-3">
            <label>ID Transporte:</label>
            <input type="number" name="id_transporte" class="form-control" value="<?= $recoleccion['id_transporte']; ?>" required>
        </div>
        <div class="mb-3">
            <label>Fecha:</label>
            <input type="date" name="fecha" class="form-control" value="<?= $recoleccion['fecha']; ?>" required>
        </div>
        <div class="mb-3">
            <label>Cantidad:</label>
            <input type="number" step="0.01" name="cantidad" class="form-control" value="<?= $recoleccion['cantidad']; ?>" required>
        </div>
        <button type="submit" class="btn btn-success">Actualizar</button>
        <a href="<?= site_url('recolecciones'); ?>" class="btn btn-secondary">Cancelar</a>
    </form>
</div>

<?= $this->include('layouts/footer'); ?>





