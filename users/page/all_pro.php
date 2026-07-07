<table class="table table table-hover table-boardered text-center">
						  <thead class="thead-dark">
						    <tr>
						      <th>ID</th>
						      <th>NAME</th>
						      <th>PRICE</th>
						      <th>IMAGE</th>
						      <th>CATEGORY</th>
						      <th>COUNT</th>
						      <th>BRAND</th>
						      <th>DESCRIPTIOM</th>
						      <th>CONTROLS</th>
						      
						    </tr>
						  </thead>
						  <tbody>
<?php
$select = "SELECT * FROM products";
$result = $connect -> query($select);
while ($pro = $result -> fetch_assoc()) {
?>





						    <tr class="alert" role="alert">
						      <th scope="row"><?=   $pro['id']   ?></th>
						      <td><?=   $pro['name']   ?></td>
						      <td><?=   $pro['price']   ?></td>
						      <td><img src="img/<?=  $pro['image']   ?>" style="width:150px;height:150px"></td>
						      <td><?php   $cat_id = $pro['cat'];
                              
$select_cat = "SELECT * FROM category WHERE id = '$cat_id'";
$result_cat = $connect -> query($select_cat);
$cat = $result_cat -> fetch_assoc();
echo $cat['name'];
                              
                              
                              ?></td>
						      <td><?=   $pro['count']   ?></td>
						      <td><?php   $brand_id = $pro['brand'];
                              
$select_brand = "SELECT * FROM brand WHERE id = '$brand_id'";
$result_brand = $connect -> query($select_brand);
$brand = $result_brand -> fetch_assoc();
echo $brand['name'];
                              
                              
                              
                              ?></td>
						      <td><?=   $pro['descr']   ?></td>

							   <td>



<a href="?action=edit&id=<?=  $pro['id']   ?>"><button class="btn btn-primary">EDIT</button></a>
<a href="media/delete_pro.php?id=<?=  $pro['id']   ?>"><button class="btn btn-danger">DELETE</button></a>









								

							  </td>
						       
						    </tr>
<?php
}
?>					   
						  </tbody>
						</table>

						<a href="?action=add"><button class="btn btn-success">Add Products</button></a>



                        