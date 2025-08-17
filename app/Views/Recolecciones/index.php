<?= $this->include('layouts/header'); ?>

<div class="container mt-4">
    <h2 class="mb-4">Lista de Recolecciones</h2>
    <a href="<?= site_url('recolecciones/create'); ?>" class="btn btn-success mb-3">Nueva Recolección</a>

    <table class="table table-bordered table-striped">
        <thead class="table-success">
            <tr>
                <th>ID</th>
                <th>Cliente</th>
                <th>Proveedor</th>
                <th>Empleado</th>
                <th>Material</th>
                <th>Centro</th>
                <th>Transporte</th>
                <th>Fecha</th>
                <th>Cantidad</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($recolecciones)): ?>
                <?php foreach ($recolecciones as $r): ?>
                    <tr>
                        <td><?= $r['id_recoleccion']; ?></td>
                        <td><?= $r['id_cliente']; ?></td>
                        <td><?= $r['id_proveedor']; ?></td>
                        <td><?= $r['id_empleado']; ?></td>
                        <td><?= $r['id_material']; ?></td>
                        <td><?= $r['id_centro']; ?></td>
                        <td><?= $r['id_transporte']; ?></td>
                        <td><?= $r['fecha']; ?></td>
                        <td><?= $r['cantidad']; ?></td>
                        <td>
                            <a href="<?= site_url('recolecciones/edit/'.$r['id_recoleccion']); ?>" class="btn btn-warning btn-sm">Editar</a>
                            <a href="<?= site_url('recolecciones/delete/'.$r['id_recoleccion']); ?>" class="btn btn-danger btn-sm" onclick="return confirm('¿Seguro que deseas eliminar esta recolección?');">Eliminar</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr><td colspan="7" class="text-center">No hay recolecciones registradas</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?= $this->include('layouts/footer'); ?>



