<?php
require_once 'models/Dueno.php';

class DuenoController {
    public function index() {
        $dueno = new Dueno();
        $duenos = $dueno->getAll();
        require_once 'views/duenos/index.php';
    }

    public function crear() {
        require_once 'views/duenos/crear.php';
    }

    public function guardar() {
        if ($_POST) {
            $dueno = new Dueno();
            $dueno->save($_POST['nombre'], $_POST['telefono'], $_POST['email']);
        }
        header("Location: index.php?controller=Dueno&action=index");
    }

    public function editar() {
        if (isset($_GET['id'])) {
            $dueno = new Dueno();
            $duenoSeleccionado = $dueno->getById($_GET['id']);
            require_once 'views/duenos/editar.php';
        }
    }

    public function actualizar() {
        if ($_POST) {
            $dueno = new Dueno();
            $dueno->update($_POST['id'], $_POST['nombre'], $_POST['telefono'], $_POST['email']);
        }
        header("Location: index.php?controller=Dueno&action=index");
    }

    public function eliminar() {
        if (isset($_GET['id'])) {
            $dueno = new Dueno();
            $dueno->delete($_GET['id']);
        }
        header("Location: index.php?controller=Dueno&action=index");
    }
}