<?php
include_once "config/Database.php";
include_once "classes/Alumni.php";

if(isset($_GET['id'])) {
    $database = new Database();
    $db = $database->getConnection();
    $alumni = new Alumni($db);
    
    $alumni->delete($_GET['id']);
}
header("Location: index.php");
?>