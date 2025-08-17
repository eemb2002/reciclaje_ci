<?= $this->include('layouts/header'); ?>

<div class="container mt-4">
    <h2>Agregar Pago</h2>
    <form action="<?= site_url('pagos/store'); ?>" method="post" class="mt-3">
        <div class="mb-3">
            <label>Recolección:</label>
            <select name="id_recoleccion" class="form-control" required>
                <option value="">Seleccione una Recolección</option>
                <?php foreach($recolecciones as $r): ?>
                    <option value="<?= $r['id_recoleccion']; ?>">Recolección #<?= $r['id_recoleccion']; ?> - Fecha: <?= $r['fecha']; ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="mb-3">
            <label>Monto:</label>
            <input type="number" step="0.01" name="monto" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Método de Pago:</label>
            <input type="text" name="metodo_pago" class="form-control" placeholder="Ej: Efectivo / Transferencia" required>
        </div>
        <div class="mb-3">
            <label>Fecha:</label>
            <input type="date" name="fecha" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-success">Guardar</button>
        <a href="<?= site_url('pagos'); ?>" class="btn btn-secondary">Cancelar</a>
    </form>
</div>

<?= $this->include('layouts/footer'); ?>
