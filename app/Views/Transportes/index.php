<?= $this->include('layouts/header'); ?>

<div class="container mt-4">
    <h2 class="mb-4">Lista de Transportes</h2>
    <a href="<?= site_url('transportes/create'); ?>" class="btn btn-success mb-3">Agregar Transporte</a>

    <table class="table table-bordered table-striped">
        <thead class="table-success">
            <tr>
                <th>ID</th>
                <th>Placa</th>
                <th>Tipo</th>
                <th>Capacidad</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
        <?php if(!empty($transportes)): ?>
            <?php foreach($transportes as $t): ?>
            <tr>
                <td><?= $t['id_transporte']; ?></td>
                <td><?= $t['placa']; ?></td>
                <td><?= $t['tipo']; ?></td>
                <td><?= $t['capacidad']; ?></td>
                <td>
                    <a href="<?= site_url('transportes/edit/'.$t['id_transporte']); ?>" class="btn btn-warning btn-sm">Editar</a>
                    <a href="<?= site_url('transportes/delete/'.$t['id_transporte']); ?>" class="btn btn-danger btn-sm" onclick="return confirm('¿Eliminar transporte?');">Eliminar</a>
                </td>
            </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr><td colspan="5" class="text-center">No hay transportes registrados</td></tr>
        <?php endif; ?>
        </tbody>
    </table>
</div>

<?= $this->include('layouts/footer'); ?>

