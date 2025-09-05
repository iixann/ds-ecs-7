<?php
namespace App\Models;
class EstudianteModel {
    public $Id;
    public $Nombre;
    public $Apellido;
    public $Edad;
    public $Curso;
    public $Email;

    public function guardar() {

        echo "<script>alert('Estudiante registrado correctamente');</script>";

    }
}