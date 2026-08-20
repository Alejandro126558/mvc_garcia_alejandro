<?php
$controllerName = isset($_GET['controller']) ? $_GET['controller'] . 'Controller' : null;
$action = isset($_GET['action']) ? $_GET['action'] : 'index';

if (!$controllerName) {
    require_once 'views/header.php';
    ?>
    <div class="text-center my-5">
        <h1 class="display-4 fw-bold text-primary mb-3">Sistema Veterinario</h1>
        <p class="lead text-muted mb-5">Seleccione el módulo que desea administrar:</p>
        
        <div class="row justify-content-center gap-3">
            <div class="col-md-4">
                <div class="card shadow-sm border-0 p-4">
                    <h3 class="h4 mb-3">Módulo Dueños</h3>
                    <p class="text-muted">Administrar el registro de los dueños.</p>
                    <a href="index.php?controller=Dueno&action=index" class="btn btn-primary btn-lg w-100">
                        Administrar Dueños
                    </a>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card shadow-sm border-0 p-4">
                    <h3 class="h4 mb-3">Módulo Mascotas</h3>
                    <p class="text-muted">Administrar las mascotas registradas.</p>
                    <a href="index.php?controller=Mascota&action=index" class="btn btn-primary btn-lg w-100">
                        Administrar Mascotas
                    </a>
                </div>
            </div>
        </div>
    </div>
    <?php
    require_once 'views/footer.php';
    exit();
}

if (class_exists($controllerName)) {
    $controller = new $controllerName();
    if (method_exists($controller, $action)) {
        $controller->$action();
    } else {
        echo "La acción no existe.";
    }
} else {
    $fileController = 'controllers/' . $controllerName . '.php';
    if (file_exists($fileController)) {
        require_once $fileController;
        $controller = new $controllerName();
        if (method_exists($controller, $action)) {
            $controller->$action();
        } else {
            echo "La acción no existe.";
        }
    } else {
        echo "El controlador no existe.";
    }
}