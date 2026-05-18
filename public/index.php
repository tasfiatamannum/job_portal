<?php
require_once __DIR__ . "/../controllers/AdminController.php";

$c = new AdminController();

$a = $_GET["action"] ?? "loginPage";

if (!method_exists($c, $a)) {
    $a = "loginPage";
}

$c->$a();
?>