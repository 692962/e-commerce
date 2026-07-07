<?php

// print_r($_POST);


$username = $_POST['username'];
$password = $_POST['password'];
$email = $_POST['email'];
$pr = $_POST['pr'];
$Gender = $_POST['Gender'];

$id = $_GET['id'];




$update = "UPDATE users SET username='$username',password='$password',email='$email',gender='$Gender',pr='$pr' WHERE id = '$id'";


include("connect.php");

$connect -> query($update);

header("location:../admin.php");



?>