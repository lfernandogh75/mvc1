app/ Lógica de la aplicación
public/único punto accesible desde el navegador 
config/ configuración
.htaccess (Hypertext Access) ajustes de configuración del servidor
a nivel de directorio sin editar la configuración global

mvc1
    app/
        |-controllers/
        |-models/
        |-views/
    config/
    public/
    .htaccess
    
    config/database.php
    public/index.php
    public/css/style.css
    app/models/Country.php
    app/controllers/ContryController.php
    layout/main.php
    app/views/country/index.php
    app/views/country/create.php

 config/database.php
```
<?php

$host="localhost";
$db="php_energy";
$user="root";
$pass="";

try{
    $pdo=new PDO(
        "mysql:host=$host;dbname=$db;charset=utf8",
        $user,
        $pass
    );
    $pdo->setAttribute(PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION);
}catch(PDOException $e){
    die("Error de conexión:" . $e->getMessage());
}


```
app/models/Country.php

```
<?php
class Country
{
    private $pdo;
    public function __construct($pdo)
    {
        $this->pdo=$pdo;
    }
    public function all()
    {
        $sql ="SELECT * FROM country";
        return $this->pdo
                    ->query($sql)
                    ->fetchAll(PDO::FETCH_ASSOC);
    }
    public function create($name)
    {
        $sql = "INSERT INTO country (name) VALUES (:name)";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute(['name'=>$name]);
    }

    public function delete($id)
    {
        $sql= "DELETE FROM country WHERE id = :id";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute(['id'=> $id]);
    }
    //Buscar país por id
    public function find($id){
        $sql = "SELECT * FROM country WHERE id = :id";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['id'=>$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
     //Metodo para modificar
     public function update($id, $name){
        $sql="UPDATE country SET name = :name WHERE id = :id";
        $stmt =$this->pdo->prepare($sql);
        return $stmt->execute(['id' => $id, 'name' => $name]);
     }
}
```
app/controllers/ContryController.php

```
<?php
require_once "../app/models/Country.php";
class CountryController
{
    private $model;
    public function __construct()
    {
         global $pdo;
         $this->model = new Country($pdo);
    }
    /**
     * Mostrar lista de países
     */
    public function index()
    {
        $countries =$this->model->all();
        $view = "../app/views/country/index.php";
        require "../app/views/layout/main.php";
        
    }
    /**
     * Mostrar formulario
     */
    public function create()
    {
        $view = "../app/views/country/create.php";
         require "../app/views/layout/main.php";
    }
    /**
     * Guardar país
     */
    public function store()
    {
        $name = $_POST['name'] ?? '';
        if(empty($name))
            {
                header("Location: index.php?success=1");
                exit;
            }
            $this->model->create($name);
            header("Location: index.php?success=1");
            exit;
    }
    public function delete(){
        $id = $_GET['id']?? null;
        if($id){
            $this->model->delete($id);
        }
        header("Location: index.php?success=1");
        exit;
    }

    public function edit(){
        $id =$_GET['id']?? null;
        if(!$id){
            header("Location: index.php");
            exit;
        }
        $country = $this->model->find($id);
          $view = "../app/views/country/edit.php";
         require "../app/views/layout/main.php";
    }

    public function update(){
        $id = $_POST['id']?? null;
        $name =$_POST['name']??null;
        if($id && $name){
            $this->model->update($id, $name);
        }
        header("Location: index.php?updated=1");
        exit;
    }

}
```
    layout/main.php
```
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Energy System</title>
 <!--    https://fonts.google.com/ -->
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
 <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">   
<link rel="stylesheet" href="css/styles.css">
</head>
<body>

<nav class="navbar navbar-dark bg-dark">
    <div class="container">
        <a href="index.php" class="navbar-brand">
        <i class="bi bi-lightning-charge-fill"></i>
        Energy System
        </a>
    </div>
</nav>

<div class="container mt-4">
    <?php require $view;?>
</div>
   <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script> 
</body>
</html>
```
public/css/style.css
```
body{
    font-family: 'Inter', sans-serif;
    background-color: rgba(240, 248, 255, 0.781);
}
.navbar-brand{
    font-weight: 600;
}
.card{
    border: none;
    border-radius: 12px;
}
.btn-primary{
    border-radius: 8px;
}
.table th{
    font-weight: 600;
}
```

app/views/country/index.php
```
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
```
app/views/country/create.php

```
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
```
app/views/country/edit.php
```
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
```