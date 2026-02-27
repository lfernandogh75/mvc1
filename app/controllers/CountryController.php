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