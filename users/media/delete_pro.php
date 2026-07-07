<?php


$id = $_GET['id'];


include("connect.php");



$delete = "DELETE FROM products WHERE id = '$id'";

$connect -> query($delete);


header("location:../products.php");







?>