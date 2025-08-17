<?= $this->include('layouts/header'); ?>

<h2 class="mb-4">Gestión de Centros</h2>

<a href="<?= site_url('centros/create'); ?>" class="btn btn-success mb-3">Nuevo Centro</a>

<table class="table table-bordered">
    <thead class="table-success">
        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Dirección</th>
        </tr>
    </thead>
    <tbody>
        <?php if (!empty($centros)): ?>
            <?php foreach ($centros as $c): ?>
                <tr>
                    <td><?= $c['id_centro']; ?></td>
                    <td><?= $c['nombre']; ?></td>
                    <td><?= $c['direccion']; ?></td>
                    <td>
                        <a href="<?= site_url('centros/edit/'.$c['id_centro']); ?>" class="btn btn-warning btn-sm">Editar</a>
                        <a href="<?= site_url('centros/delete/'.$c['id_centro']); ?>" class="btn btn-danger btn-sm" onclick="return confirm('¿Seguro que deseas eliminar este centro?');">Eliminar</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr><td colspan="5" class="text-center">No hay centros registrados</td></tr>
        <?php endif; ?>
    </tbody>
</table>

<?= $this->include('layouts/footer'); ?>
