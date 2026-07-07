<?php




$id = $_GET['id'];

include("inc/connect.php");

$delete = "DELETE FROM products WHERE id = '$id'";
$connect -> query($delete);


header("location:Home.php");




?>