<?= $this->include('layouts/header'); ?>

<h2 class="mb-4">Gestión de Clientes</h2>

<a href="<?= site_url('clientes/create'); ?>" class="btn btn-success mb-3">Nuevo Cliente</a>

<table class="table table-bordered">
    <thead class="table-success">
        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Dirección</th>
            <th>Teléfono</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody>
        <?php if (!empty($clientes)): ?>
            <?php foreach ($clientes as $c): ?>
                <tr>
                    <td><?= $c['id_cliente']; ?></td>
                    <td><?= $c['nombre']; ?></td>
                    <td><?= $c['direccion']; ?></td>
                    <td><?= $c['telefono']; ?></td>
                    <td>
                        <a href="<?= site_url('clientes/edit/'.$c['id_cliente']); ?>" class="btn btn-warning btn-sm">Editar</a>
                        <a href="<?= site_url('clientes/delete/'.$c['id_cliente']); ?>" class="btn btn-danger btn-sm" onclick="return confirm('¿Seguro que deseas eliminar este cliente?');">Eliminar</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr><td colspan="5" class="text-center">No hay clientes registrados</td></tr>
        <?php endif; ?>
    </tbody>
</table>

<?= $this->include('layouts/footer'); ?>
