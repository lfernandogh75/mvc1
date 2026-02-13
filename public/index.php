<?php
require_once "../config/database.php";
require_once "../app/controllers/CountryController.php";

$controller = new CountryController();
$action=$_GET['action']??'index';
switch($action){
    case 'create':
        $controller->create();
        break;
    case 'store':
        $controller->store();
        break;
    default:
        $controller->index();
}