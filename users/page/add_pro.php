<?php

$select = "SELECT * FROM products";
$result = $connect -> query($select);
$pro = $result -> fetch_assoc();






?>
<form method="POST"  action="media/do_add_product.php" enctype="multipart/form-data">
                    <div class="form-group">
                        <label for="name" style="font-weight: bold;">Product Name</label>
                        <input type="text" class="form-control" name="name">
                    </div>  

                    <div class="form-group">
                        <label for="name" style="font-weight: bold;"> Price :</label>
                        <input type="number" class="form-control" name="price">
                    </div>

                     <div class="form-group">
                        <label for="count" style="font-weight: bold;"> Count :</label>
                        <input type="number" class="form-control" name="count">
                    </div>

                    <div class="form-group">
                        <label for="description" style="font-weight: bold;"> Description :</label>
                        <textarea class="form-control" name="descr" style="height:150px;"></textarea>
                    </div>

                    <div class="form-group">
                        <label for="image" style="font-weight: bold;"> Image :</label>
                        <input type="file" class="form-control" name="image">
                    </div>

                    <div class="form-group">
                        <label for="category" style="font-weight: bold;"> Category :</label>
                        <select class="form-control" name="category">

<?php


$select_cat = "SELECT * FROM category";
$result_cat = $connect -> query($select_cat);
while($cat = $result_cat -> fetch_assoc()){
?>
                            <option value="<?=  $cat['id']   ?>"><?=  $cat['name']   ?></option>
<?php
}
?>
                        </select>

                    <div class="form-group">
                    <label for="brand" style="font-weight: bold;"> brand :</label>
                        <select class="form-control" name="brand">
<?php


$select_brand = "SELECT * FROM brand";
$result_brand = $connect -> query($select_brand);
while($brand = $result_brand -> fetch_assoc()){
?>
                            <option value="<?=  $brand['id']   ?>"><?=  $brand['name']   ?></option>
<?php
}
?>


                        </select>
<br>
                        <input type="submit" class="form-control btn btn-success" value="Add product">