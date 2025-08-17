<?= $this->include('layouts/header'); ?>

<div class="container mt-4">
    <h2 class="mb-4">Lista de Usuarios</h2>
    <a href="<?= site_url('usuarios/create'); ?>" class="btn btn-success mb-3">Nuevo Usuario</a>

    <table class="table table-bordered table-striped">
        <thead class="table-success">
            <tr>
                <th>ID</th>
                <th>Usuario</th>
                <th>Rol</th>
                <th>Empleado Asociado</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($usuarios)): ?>
                <?php foreach ($usuarios as $u): ?>
                    <tr>
                        <td><?= $u['id_usuario']; ?></td>
                        <td><?= $u['usuario']; ?></td>
                        <td><?= $u['rol']; ?></td>
                        <td><?= $u['empleado_nombre'] ?? 'Sin asignar'; ?></td>
                        <td>
                            <a href="<?= site_url('usuarios/edit/'.$u['id_usuario']); ?>" class="btn btn-warning btn-sm">Editar</a>
                            <a href="<?= site_url('usuarios/delete/'.$u['id_usuario']); ?>" class="btn btn-danger btn-sm" onclick="return confirm('¿Seguro que deseas eliminar este usuario?');">Eliminar</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr><td colspan="5" class="text-center">No hay usuarios registrados</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?= $this->include('layouts/footer'); ?>


