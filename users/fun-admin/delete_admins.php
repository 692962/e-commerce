<?php

$id = $_GET['id'];


include("connect.php");


$delete = "DELETE FROM users WHERE id = '$id'";

$connect -> query($delete);

header("location:../admin.php");







?>