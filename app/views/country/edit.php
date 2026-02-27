 <div class="card shadow">
    <div class="card-body">
        <h4 class="mb-4">
            <i class="bi bi-pencil-square text-primary">Editar país</i>
        </h4>

        <form action="index.php?action=update" method="POST">
            <input type="hidden" name="id" value="<?= $country['id'] ?>">
            <div class="mb-3">
                <label for="" class="form-label">Nombre del país</label>
                <input type="text" name="name" class="form-control"
                value="<?= $country['name'] ?>" require>
            </div>

            <button class="btn btn-primary">
                <i class="bi bi-check-circle"></i>
                Actualizar
            </button>
            <a href="index.php" class="btn btn-secondary">
                <i class="bi bi-arrow-left"></i>
                Volver
            </a>

        </form>
    </div>
 </div>