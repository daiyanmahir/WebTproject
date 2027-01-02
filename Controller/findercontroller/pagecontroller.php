<?php 
session_start();
if(isset($_GET['p'])){
$page=$_GET['p'];

if($page=="logout"){
session_unset();
session_destroy();
header("Location:../../view/adminview/login.php");
exit();
}
else if($page=="settings"){
header("Location:../../view/finderview/account-settings.php");
exit();
}
else if($page=="claim"){
  header("Location:../../view/finderview/claim-verification.php");
exit();
}
else if($page=="dashboard"){
header("Location:../../view/finderview/finder-dashboard.php");
exit();
}
else if($page=="found"){
header("Location:../../view/finderview/found-reports.php");
exit();
}
else if($page=="appointments"){
header("Location:../../view/finderview/handover-appointments.php");
exit();
}

}









