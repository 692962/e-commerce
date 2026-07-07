<?php

session_start();

include("inc/connect.php");

?>


<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Lumino - Login</title>
	<link href="dashboard/css/bootstrap.min.css" rel="stylesheet">
	<link href="dashboard/css/datepicker3.css" rel="stylesheet">
	<link href="dashboard/css/styles.css" rel="stylesheet">
	<!--[if lt IE 9]>
	<script src="js/html5shiv.js"></script>
	<script src="js/respond.min.js"></script>
	<![endif]-->
</head>
<body>

<?php

// print_r($_POST);


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
$user = $_POST['user'];
$pass = $_POST['password'];
$email = $_POST['email'];
$gender = $_POST['gender'];
$pr = $_POST['pr'];



$select = "SELECT * FROM users WHERE username = '$user' && password = '$pass' && email = '$email' && gender = '$gender' && pr = '$pr'";
$result = $connect -> query($select);
// $data = $result -> fetch_assoc();
$num = $result -> num_rows;

if ($num > 0) {
    $_SESSION['man'] = $user;
    // $_SESSION['pr'] = $data['pr'];
    header("location:Home.php");
}


}


?>


	<div class="row">
		<div class="col-xs-10 col-xs-offset-1 col-sm-8 col-sm-offset-2 col-md-4 col-md-offset-4">
			<div class="login-panel panel panel-default">
				<div class="panel-heading">Log in</div>
				<div class="panel-body">
					<form role="form" action="<?=  $_SERVER['PHP_SELF']   ?>"  method="POST">
						<fieldset>
							<div class="form-group">
								<input class="form-control" placeholder="Username" name="user" type="text">
							</div>
							<div class="form-group">
								<input class="form-control" placeholder="Password" name="password" type="password">
							</div>
							<div class="form-group">
								<input class="form-control" placeholder="email" name="email" type="email">
							</div>
							<div class="form-group">
								<label for="gender" style="font-weight: bold;"></label>
								<select class="form-control" name="gender">

<?php


$select_gender = "SELECT * FROM gender";
$result_gender = $connect -> query($select_gender);
while($gender = $result_gender -> fetch_assoc()){
?>
                            <option value="<?=  $gender['id']   ?>"><?=  $gender['name']   ?></option>
<?php
}
?>
                        </select>
							</div>



							<div class="form-group">
								<label for="pr" style="font-weight: bold;"></label>
								<select class="form-control" name="pr">

<?php


$select_pr = "SELECT * FROM pr";
$result_pr = $connect -> query($select_pr);
while($pr= $result_pr -> fetch_assoc()){
?>
                            <option value="<?=  $pr['id']   ?>"><?=  $pr['name']   ?></option>
<?php
}
?>
                        </select>
							</div>

							
							
							
							<button type="submit" class="btn btn-primary btn-user btn-block" >Login</button>

							<br>

							<a href="Register.php">Register Here</a>

							<hr>

					</form>
				</div>
			</div>
		</div><!-- /.col-->
	</div><!-- /.row -->	
	

<script src="js/jquery-1.11.1.min.js"></script>
	<script src="js/bootstrap.min.js"></script>
</body>
</html>
