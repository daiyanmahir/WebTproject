
<?php
require_once "../../model/adminmodel/registermodel.php";
session_start();
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = htmlspecialchars(trim($_POST["full_name"]) ?? "");
    $email = htmlspecialchars(trim($_POST["email"]) ?? "");
    $phone = htmlspecialchars(trim($_POST["phone"]) ?? "");
    $password = htmlspecialchars($_POST["password"]) ?? "";
    $confirm_password = htmlspecialchars($_POST["confirm_password"]) ?? "";
    $role = $_POST["role"] ?? "";

    $en = "";
    $ee = "";
    $eph = "";
    $ep = "";
    $ecp = "";
    $er = "";
    $msg = "";
    $error=false;

    $e= new model();
    $check=$e->checkEmail($email);


    if (empty($name)) {
        $en = "Name is required";
            $error=true;
    }
    else if (!preg_match("/^[a-zA-Z' ]*$/", $name)) {
        $en = "Name can contain only letters and spaces";
            $error=true;
    }
    else if(strlen($name)<3){

    }

    
    if (empty($email)) {
        $ee = "Email is required";
            $error=true;
    }
    else if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $ee = "Invalid email format";
            $error=true;
    }
    else if($check){
     $ee = "This email is already registered.";
     $error = true;
    }
    if (empty($phone)) {
        $eph = "Phone number is required";
            $error=true;
    }
    else if (!preg_match("/^01[3-9][0-9]{8}$/", $phone)) {
        $eph = "Enter a valid phone number";
            $error=true;
    }

    if (empty($password)) {
        $ep = "Password is required";
            $error=true;
    }
    else if (strlen($password) < 8) {
        $ep = "Password must be at least 8 characters";
            $error=true;
    }

 
    if (empty($confirm_password)) {
        $ecp = "Please confirm your password";
            $error=true;
    }
    else if ($password !== $confirm_password) {
        $ecp = "Passwords do not match";
            $error=true;
    }

    if (empty($role)) {
        $er = "Please select an account type";
            $error=true;
    }
    else if ($role !== "finder" && $role !== "owner") {
        $er = "Invalid account type";
            $error=true;
    }
    if ($error) {

      setcookie("en",$en,time()+10,"/");
      setcookie("ee",$ee,time()+10,"/");
      setcookie("eph",$eph,time()+10,"/");
      setcookie("ep",$ep,time()+10,"/");
      setcookie("ecp",$ecp,time()+10,"/");
      setcookie("er",$er,time()+10,"/");

      //previous values
        $_SESSION["old_name"] = $name;
        $_SESSION["old_email"] = $email;
        $_SESSION["old_phone"] = $phone;
       
      header("Location: ../../view/adminview/register.php");
      exit();

    }
    else {
     //db insert
      setcookie("en",$en,time()-10,"/");
      setcookie("ee",$ee,time()-10,"/");
      setcookie("eph",$eph,time()-10,"/");
      setcookie("ep",$ep,time()-10,"/");
      setcookie("ecp",$ecp,time()-10,"/");
      setcookie("er",$er,time()-10,"/");

$model = new model();

$result = $model->register($name,$email,$phone,$password,$role);

if ($result) {
    echo "Registration successful";
      header("Location: ../../view/adminview/login.php");
      exit();
} else {
       setcookie("msg",$msg,time()+10,"/");
       header("Location: ../../view/adminview/register.php");
      exit();

}

      
     
    }

}

?>
