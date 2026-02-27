<?php
$countries = $countries ?? [];
?>
<?php if(isset($_GET['success'])):?>

<div class="alert alert-success alert-dismissible fade show" roles="alert">
<i class="bi  bi-check-circle"></i>
Operación realizada Correctamnete
<button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
<?php endif;?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>
        <i class="bi bi-flag-fill text-primary"></i>
        Países registrados
    </h2>
    <div>
    <span class="badge bg-secondary me-3">
        Total:<?= count($countries) ?>
    </span>
    <a href="index.php?action=create" class="btn btn-primary">
        <i class="bi bi-plus-circle"></i>Nuevo País
    </a>
    </div>
</div>

<div class="card shadow-sm">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Nombre</th>
                        <th class="text-center">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($countries)>0):?>
                        <?php foreach($countries as $country): ?>
                            <tr>
                                <td><?= $country['id'] ?></td>
                                <td><?=  htmlspecialchars($country['name']) ?></td>
                                <td class="text-center">
                                    <a href="index.php?action=delete&id=<?= $country['id'] ?>"
                                    class ="btn btn-sm btn-outline-danger"
                                    onclick="return confirm('¿Seguro que deseas eliminar este país?')">
                                    <i class="bi bi-trash"></i>
                                </a>

                                <a href="index.php?action=edit&id=<?= $country['id'] ?>"
                                    class ="btn btn-sm btn-outline-primary">
                                   <i class="bi bi-pencil"></i>
                                </a>
                                            
                                </td>
                            </tr>
                            <?php endforeach;?>
                            <?php else: ?>
                                <tr>
                                    <td class="text-center text muted py-4">
                                        <i class="bi bi-exclamation-circle"></i>
                                        No hay países registrados
                                    </td>
                                </tr>
                                <?php endif;?>
                </tbody>
            </table>

        </div>
    </div>
</div>