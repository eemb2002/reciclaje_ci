<?= $this->include('layouts/header'); ?>

<h2 class="mb-4">Gestión de Proveedores</h2>

<a href="<?= site_url('proveedores/create'); ?>" class="btn btn-success mb-3">Nuevo Proveedor</a>

<table class="table table-bordered">
    <thead class="table-success">
        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Residuo</th>
            <th>Teléfono</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody>
        <?php if (!empty($proveedores)): ?>
            <?php foreach ($proveedores as $p): ?>
                <tr>
                    <td><?= $p['id_proveedor']; ?></td>
                    <td><?= $p['nombre']; ?></td>
                    <td><?= $p['tipo_residuo']; ?></td>
                    <td><?= $p['telefono']; ?></td>
                    <td>
                        <a href="<?= site_url('proveedores/edit/'.$p['id_proveedor']); ?>" class="btn btn-warning btn-sm">Editar</a>
                        <a href="<?= site_url('proveedores/delete/'.$p['id_proveedor']); ?>" class="btn btn-danger btn-sm" onclick="return confirm('¿Seguro que deseas eliminar este proveedor?');">Eliminar</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr><td colspan="5" class="text-center">No hay proveedores registrados</td></tr>
        <?php endif; ?>
    </tbody>
</table>

<?= $this->include('layouts/footer'); ?>
