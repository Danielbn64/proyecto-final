<?php

require_once 'config/parameters.php';
require_once 'config/OracleDatabaseConfig.php';
require_once 'autoload.php';
require_once 'container.php';

session_start();

function show_error()
{
	$error = new ErrorController();
	$error->index();
	exit();
}

$method = $_SERVER['REQUEST_METHOD'];

$controller_name = $_GET['controller'] ?? $_POST['controller'] ?? controller_default;
$action = $_GET['action'] ?? $_POST['action'] ?? action_default;

if ($controller_name) {
	$name_controller = $controller_name . 'Controller';
	if (class_exists($name_controller)) {
		$container = new Container;
		$controller = $container->get($name_controller);
		if ($action && method_exists($controller, $action)) {
			$requestData = ($method === 'POST') ? json_decode(file_get_contents('php://input'), true) : [];
			$controller->$action($requestData);
		} else {
			show_error();
		}
	} else {
		show_error();
	}
} else {
	show_error();
}

require_once 'views/layout/footer.php';
