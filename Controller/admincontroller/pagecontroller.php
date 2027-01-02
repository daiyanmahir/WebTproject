<?php
if(isset($_GET["p"])){
    $page=$_GET["p"];
    if($page=="dashboard"){
     header("Location:../../view/adminview/admindashboard.php");
     exit();
    }
    else if($page=="item"){
     header("Location:../../view/adminview/adminitem.php");
     exit();
    }
    else if($page=="user"){
     header("Location:../../view/adminview/adminuser.php");
     exit();
    }
    else if($page=="complaint"){
     header("Location:../../view/adminview/admincomplaint.php");
     exit();
    }

}

?>