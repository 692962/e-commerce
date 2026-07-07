<table class="table table table-hover table-boardered text-center">
						  <thead class="thead-dark">
						    <tr>
						      <th>ID</th>
						      <th>Username</th>
						      <th>Password</th>
						      <th>E-Mail</th>
						      <th>Gender</th>
						      <th>Pr</th>
						      <th>CONTROLS</th>
						      
						    </tr>
						  </thead>
						  <tbody>
<?php

$select = "SELECT * FROM users";
$result = $connect -> query($select);
while ($adm = $result -> fetch_assoc()) {
?>



						    <tr class="alert" role="alert">
						      <th scope="row"><?=   $adm['id']   ?></th>
						      <td><?=   $adm['username']   ?></td>
						      <td><?=   $adm['password']   ?></td>
						      <td><?=   $adm['email']   ?></td>
						      <td><?php $gender_id  =  $adm['gender'];

$select_gender = "SELECT * FROM gender WHERE id = '$gender_id'";
$result_gender = $connect -> query($select_gender);							  
$gender = $result_gender -> fetch_assoc();							 
echo $gender['name'];							 
							 
							 
							 ?></td>
						      <td><?php  $pr_id  =  $adm['pr'];
							  
							 
$select_pr = "SELECT * FROM pr WHERE id = '$pr_id'";
$result_pr = $connect -> query($select_pr);							  
$pr = $result_pr -> fetch_assoc();							 
echo $pr['name'];							 
							 
							 
							 
							 
							 ?></td>
						      

							   <td>


<?php


if ($_SESSION['pr'] < '2') {

?>
	
								<a href="?login=edit&id=<?=    $adm['id']   ?>"><button class="btn btn-primary">EDIT</button></a>
								<a href="fun-admin/delete_admins.php?id=<?=    $adm['id']   ?>"><button class="btn btn-danger">DELETE</button></a>







<?php
}elseif ($_SESSION['pr'] < '3') {
?>

<a href="?login=edit&id=<?=    $adm['id']   ?>"><button class="btn btn-primary" disabled>EDIT</button></a>
<a href="fun-admin/delete_admins.php?id=<?=    $adm['id']   ?>"><button class="btn btn-danger" disabled>DELETE</button></a>



<?php
} elseif ($_SESSION['pr'] = '3') {
?>

<a href="?login=edit&id=<?=    $adm['id']   ?>"><button class="btn btn-primary">EDIT</button></a>
<a href="fun-admin/delete_admins.php?id=<?=    $adm['id']   ?>"><button class="btn btn-danger">DELETE</button></a>

<?php
}
?>



<?php
}
?>







							  </td>
					       
						    </tr>
				   
						  </tbody>
						</table>


<?php

if ($_SESSION['pr'] > '2') {
?>


<a href="?login=add"><button class="btn btn-success" disabled>Add Admins</button></a>

<?php
}else {
?>	

<a href="?login=add"><button class="btn btn-success">Add Admins</button></a>

<?php
}
?>

						




</div>