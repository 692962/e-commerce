<?php




// echo "<pre>";

// print_r($_POST);
// print_r($_FILES);

// exit()
$name = $_POST['name'];
$price = $_POST['price'];
$count = $_POST['count'];
$descr = $_POST['descr'];
// $image = $_POST['image'];
$category = $_POST['category'];
$brand = $_POST['brand'];



$image_name = $_FILES['image']['name'];
$tmp_name = $_FILES['image']['tmp_name'];
$size_name = $_FILES['image']['size'];

$exp = explode("." , $image_name);
$ext = $exp[1];
print_r($ext);


$allow_ext = ['jpg' , 'png' , 'jpeg' , 'gif' , 'bmb'];

if (!in_array($ext , $allow_ext)) {
    echo "image type error";
    exit();
}


if( $size_name > 3000000 ){

echo "this file is too large";
exit();

}

$new_img_name = time() . rand(1 , 1000000) . $image_name;


move_uploaded_file($tmp_name , "../img/$new_img_name");

include("connect.php");



$insert= "INSERT INTO products(name, price, image, cat, brand, count, descr) VALUES ('$name','$price','$new_img_name','$category','$brand','$count','$descr')";

$connect -> query($insert);

header("location:../products.php");


?>