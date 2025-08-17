<?= $this->include('layouts/header'); ?>

<h2 class="mb-4">Lista de Materiales</h2>

<a href="<?= site_url('materiales/create'); ?>" class="btn btn-success mb-3">Nuevo Material</a>

<table class="table table-bordered table-striped">
    <thead class="table-success">
        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Descripción</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody>
        <?php if (!empty($materiales)): ?>
            <?php foreach ($materiales as $m): ?>
                <tr>
                    <td><?= $m['id_material'] ?></td>
                    <td><?= $m['nombre'] ?></td>
                    <td><?= $m['descripcion'] ?></td>
                    <td>
                        <a href="<?= site_url('materiales/edit/'.$m['id_material']); ?>" class="btn btn-warning btn-sm">Editar</a>
                        <a href="<?= site_url('materiales/delete/'.$m['id_material']); ?>" class="btn btn-danger btn-sm" onclick="return confirm('¿Seguro que deseas eliminar este material?');">Eliminar</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr><td colspan="5" class="text-center">No hay materiales registrados</td></tr>
        <?php endif; ?>
    </tbody>
</table>

<?= $this->include('layouts/footer'); ?>

