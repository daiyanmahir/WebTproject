<?php
session_start();
require_once "../../model/adminmodel/registermodel.php";

if($_SERVER["REQUEST_METHOD"]=="POST"){
    $email = htmlspecialchars(trim($_POST["email"])) ?? "";
    $password = htmlspecialchars(trim($_POST["password"])) ?? "";

$ee = "";
$ep = "";
$error = false;


if (empty($email)) {
    $ee = "Email is required";
    $error = true;
}
elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $ee = "Invalid email format";
    $error = true;
}


if (empty($password)) {
    $ep = "Password is required";
    $error = true;
}

if ($error) {

    setcookie("ee", $ee, time() + 60, "/");
    setcookie("ep", $ep, time() + 60, "/");
     $_SESSION["old_email"] = $email;

    header("Location: ../../view/adminview/login.php");
    exit();

} else {
    
    $model = new model();

    $role = $model->loginCheck($email, $password);

    if ($role !== false) {

        $_SESSION["email"] = $email;
        $_SESSION["role"] = $role;

        if ($role == "finder") {
            unset($_SESSION["old_email"]);
            header("Location: ../../view/finderview/finder-dashboard.php");
            exit();
        }
        else if ($role == "owner") {
            unset($_SESSION["old_email"]);
            header("Location: ../../view/ownerview/ownerDashboard.php");
            exit();
        }
        else if($role == "admin"){
            unset($_SESSION["old_email"]);
            header("Location: ../../view/adminview/admindashboard.php");
            exit();
        }

    } else {
        $_SESSION["old_email"] = $email;
        setcookie("loginerror", "Invalid email or password", time() + 10, "/");

        header("Location: ../../view/adminview/login.php");
        exit();
    }
}
}


?>