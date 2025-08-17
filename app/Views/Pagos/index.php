<?= $this->include('layouts/header'); ?>

<div class="container mt-4">
    <h2 class="mb-4">Lista de Pagos</h2>
    <a href="<?= site_url('pagos/create'); ?>" class="btn btn-success mb-3">Nuevo Pago</a>

    <table class="table table-bordered table-striped">
        <thead class="table-success">
            <tr>
                <th>ID Pago</th>
                <th>Cliente</th>
                <th>Proveedor</th>
                <th>Material</th>
                <th>Fecha Recolección</th>
                <th>Monto</th>
                <th>Método Pago</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($pagos)): ?>
                <?php foreach ($pagos as $p): ?>
                    <tr>
                        <td><?= $p['id_pago']; ?></td>
                        <td><?= $p['cliente_nombre'] ?? 'Sin asignar'; ?></td>
                        <td><?= $p['proveedor_nombre'] ?? 'Sin asignar'; ?></td>
                        <td><?= $p['material_nombre'] ?? 'Sin asignar'; ?></td>
                        <td><?= $p['fecha_recoleccion'] ?? 'Sin fecha'; ?></td>
                        <td><?= $p['monto']; ?></td>
                        <td><?= $p['metodo_pago']; ?></td>
                        <td>
                            <a href="<?= site_url('pagos/edit/'.$p['id_pago']); ?>" class="btn btn-warning btn-sm">Editar</a>
                            <a href="<?= site_url('pagos/delete/'.$p['id_pago']); ?>" class="btn btn-danger btn-sm" onclick="return confirm('¿Seguro que deseas eliminar este pago?');">Eliminar</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr><td colspan="9" class="text-center">No hay pagos registrados</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?= $this->include('layouts/footer'); ?>


