<?php
require_once 'models/Mascota.php';
require_once 'models/Dueno.php';

class MascotaController {
    public function index() {
        $mascota = new Mascota();
        $mascotas = $mascota->getAll();
        require_once 'views/mascotas/index.php';
    }

    public function crear() {
        $dueno = new Dueno();
        $duenos = $dueno->getAll();
        require_once 'views/mascotas/crear.php';
    }

    public function guardar() {
        if ($_POST) {
            $mascota = new Mascota();
            $mascota->save($_POST['nombre'], $_POST['especie'], $_POST['raza'], $_POST['dueno_id']);
        }
        header("Location: index.php?controller=Mascota&action=index");
    }

    public function editar() {
        if (isset($_GET['id'])) {
            $mascota = new Mascota();
            $mascotaSeleccionada = $mascota->getById($_GET['id']);
            $dueno = new Dueno();
            $duenos = $dueno->getAll();
            require_once 'views/mascotas/editar.php';
        }
    }

    public function actualizar() {
        if ($_POST) {
            $mascota = new Mascota();
            $mascota->update($_POST['id'], $_POST['nombre'], $_POST['especie'], $_POST['raza'], $_POST['dueno_id']);
        }
        header("Location: index.php?controller=Mascota&action=index");
    }

    public function eliminar() {
        if (isset($_GET['id'])) {
            $mascota = new Mascota();
            $mascota->delete($_GET['id']);
        }
        header("Location: index.php?controller=Mascota&action=index");
    }
}