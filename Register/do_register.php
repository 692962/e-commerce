<?php



// print_r($_POST);


$user = $_POST['user'];
$password = $_POST['password'];
$email = $_POST['email'];
$gender = $_POST['gender'];
$pr = $_POST['pr'];


include("../inc/connect.php");

$insert = "INSERT INTO users( username, password, email, gender, pr) VALUES ('$user','$password','$email','$gender','$pr')";

$result = $connect -> query($insert);

if ($result) {

    
    echo "Registered Successfully!";
}



?>