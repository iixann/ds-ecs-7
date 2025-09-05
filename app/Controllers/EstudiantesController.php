<?php

namespace App\Controllers;
use App\Models\EstudianteModel;

class EstudiantesController {

    private $model;

    public function __construct() {

        $this->model = new EstudianteModel();
    }    

    public function index() {
        $title = 'Estudiantes';
        $content = '../app/Views/Estudiantes/index.php';
        require '../app/Views/layout.php';
    } 
    
    public function crear(){
        $title = 'Crear Estudiante';
        $content = '../app/Views/Estudiantes/crear.php';
        require '../app/Views/layout.php';
    }
    
    public function guardar(){

        $this->model->Id= $_POST["id"];
        $this->model->Nombre = $_POST['nombre'];
        $this->model->Apellido = $_POST['apellido'];
        $this->model->Edad = $_POST['edad'];
        $this->model->Curso = $_POST['curso'];
        $this->model->Email = $_POST['email'];

        $this->model->guardar(); 

        header('Location: ' . BASE_URL . '/estudiantes');
        
    }
}