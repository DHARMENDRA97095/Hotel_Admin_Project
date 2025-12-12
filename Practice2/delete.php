<?php
include 'config.php';
$id = $_GET['id'];

mysqli_query($conn, "DELETE FROM `crud` WHERE id = $id");

header('location:admin_page.php');
?>