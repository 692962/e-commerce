<?php

include("connect.php");

?>
<div id="slides-shop" class="cover-slides">
        <ul class="slides-container">
<?php

$select = "SELECT * FROM products ORDER BY count DESC LIMIT 3";
$result = $connect -> query($select);
while ($row = $result -> fetch_assoc()) {
?>




            <li class="text-center">
                <img src="img/<?=   $row['image']   ?>" alt="">
                <div class="container">
                    <div class="row">
                        <div class="col-md-12">
                            <h1><?=  $row['name']   ?></h1>
                            <p><?=  $row['descr']   ?></p>
                            <p><a class="btn hvr-hover" href="cart.php?id=<?=  $row['id']   ?>">GET IT NOW</a></p>
                        </div>
                    </div>
                </div>
            </li>


<?php
}
?>
        </ul>
        <div class="slides-navigation">
            <a href="#" class="next"><i class="fa fa-angle-right" aria-hidden="true"></i></a>
            <a href="#" class="prev"><i class="fa fa-angle-left" aria-hidden="true"></i></a>
        </div>
    </div>