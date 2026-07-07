<?php

include("design/header.php");
include("media/connect.php");



?>


<div class="container-fluid">

   <div class="d-sm-flex align-items-center justify-content-between mb-4">
                        <h1 class="h3 mb-0 text-gray-800">Admins</h1>
                        <a href="#" class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm"><i
                        class="fas fa-download fa-sm text-white-50"></i> Generate Report</a>
   </div>


<?php

   if (!isset($_GET['login'])) {
        include("admins/all_admins.php");
   }elseif ($_GET['login'] === 'add') {
        include("admins/add_admins.php");
   }elseif ($_GET['login'] === 'edit') {
        include("admins/edit_admins.php");
   }




?>




</div>