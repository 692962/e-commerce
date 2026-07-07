<?php

$id = $_GET['id'];
$select = "SELECT * FROM users WHERE id = '$id'";
$result = $connect -> query($select);
$adm = $result -> fetch_assoc();



?>

<form method="POST"  action="fun-admin/do_edit_admins.php?id=<?=  $id   ?>">
                    <div class="form-group">
                        <label for="name" style="font-weight: bold;">Admin Name :</label>
                        <input type="text" class="form-control" name="username" value="<?=  $adm['username']    ?>">
                    </div>  

                    <div class="form-group">
                        <label for="password" style="font-weight: bold;"> Password :</label>
                        <input type="number" class="form-control" name="password" value="<?=  $adm['password']    ?>">
                    </div>

                     <div class="form-group">
                        <label for="e-mail" style="font-weight: bold;"> Email :</label>
                        <input type="text" class="form-control" name="email" value="<?=  $adm['email']    ?>">
                    </div>

                    <div class="form-group">
                        <label for="pr" style="font-weight: bold;"> Pr :</label>
                        <select class="form-control" name="pr">

<?php


$select_pr = "SELECT * FROM pr";
$result_pr = $connect -> query($select_pr);
while($pr = $result_pr -> fetch_assoc()){
?>
                            <option value="<?=  $pr['id']   ?>"<?php
                            
                            
                            if ($pr['id'] === $adm['pr']) {
                                echo "selected";
                            }
                            
                            
                            
                            
                            ?>><?=  $pr['name']   ?></option>
<?php
}
?>
                        </select>

                        <br>



                    <div class="form-group">
                        <label for="Gender" style="font-weight: bold;"> Gender :</label>
                        <select class="form-control" name="Gender">

<?php


$select_gender = "SELECT * FROM gender";
$result_gender = $connect -> query($select_gender);
while($gender = $result_gender -> fetch_assoc()){
?>
                            <option value="<?=  $gender['id']   ?>"<?php
                            
                            
                            if ($gender['id'] === $adm['gender']) {
                                echo "selected";
                            }
                            
                            
                            
                            ?>><?=  $gender['name']   ?></option>
<?php
}
?>
                        </select>





                   
<br>
                        <input type="submit" class="form-control btn btn-success" value="Edit Admins">