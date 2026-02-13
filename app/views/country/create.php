<div class="card shadow">
    <div class="card-body">
        <h4 class="mb-4">
            <i class="bi bi-globe-americas text-success"></i>
            Registrar nuevo país
        </h4>

        <form action="index.php?action=store" method="POST">
            <div class="mb-3">
                <label for="" class="form-label">Nombre del país</label>
                <input type="text" name="name" class="form-control" placeholder="EJ: Colombia">
            </div>
            <button class="btn btn-success">
                <i class="bi bi-check-circle"></i>
                Guardar
            </button>
            <a href="index.php" class="btn btn-secondary">
                <i class="bi bi-arrow-left"></i>
                Volver
            </a>
        </form>
    </div>
</div>