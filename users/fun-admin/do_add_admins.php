<?php


// echo "<pre>";
// print_r($_POST);




$name = $_POST['name'];
$password = $_POST['password'];
$email = $_POST['email'];
$gender = $_POST['gender'];
$pr = $_POST['pr'];


include("connect.php");

$insert = "INSERT INTO users( username, password, email, gender, pr) VALUES ('$name','$password','$email','$gender','$pr')";

$connect -> query($insert);

header("location:../admin.php");



?>