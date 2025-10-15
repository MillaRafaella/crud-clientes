<?php
// public/index.php
declare(strict_types=1);
session_start();
require_once __DIR__ . '/../app/Controllers/ClientController.php';
require_once __DIR__ . '/../app/helpers.php';

$action = $_GET['action'] ?? 'index';
$controller = new ClientController();

switch ($action) {
    case 'index':  $controller->index(); break;
    case 'create': $controller->create(); break;
    case 'store':  $controller->store(); break;
    case 'edit':   $controller->edit(); break;
    case 'update': $controller->update(); break;
    case 'delete': $controller->delete(); break;
    default: http_response_code(404); echo 'Rota não encontrada.';
}
