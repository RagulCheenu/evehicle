<?php
include("controller.php");
$obj->delete($_GET["ID"],"addcharge");
$obj->delete($_GET["ID"],"addstate");
$obj->delete($_GET["ID"],"addpassbooking");
?>
