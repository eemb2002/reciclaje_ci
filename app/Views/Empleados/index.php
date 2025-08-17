<?= $this->include('layouts/header'); ?>

<h2 class="mb-4">Gestión de Empleados</h2>

<a href="<?= site_url('empleados/create'); ?>" class="btn btn-success mb-3">Nuevo Empelado</a>

<table class="table table-bordered">
    <thead class="table-success">
        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Cargo</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody>
        <?php if (!empty($empleados)): ?>
            <?php foreach ($empleados as $e): ?>
                <tr>
                    <td><?= $e['id_empleado']; ?></td>
                    <td><?= $e['nombre']; ?></td>
                    <td><?= $e['cargo']; ?></td>
                    <td>
                        <a href="<?= site_url('empleados/edit/'.$e['id_empleado']); ?>" class="btn btn-warning btn-sm">Editar</a>
                        <a href="<?= site_url('empleados/delete/'.$e['id_empleado']); ?>" class="btn btn-danger btn-sm" onclick="return confirm('¿Seguro que deseas eliminar este empleado?');">Eliminar</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr><td colspan="5" class="text-center">No hay empleados registrados</td></tr>
        <?php endif; ?>
    </tbody>
</table>

<?= $this->include('layouts/footer'); ?>
