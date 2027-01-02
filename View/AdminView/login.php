<?php
session_start();
$email = $_SESSION["old_email"] ?? "";

$ee = $_COOKIE["ee"] ?? "";
$ep = $_COOKIE["ep"] ?? "";
$loginerror = $_COOKIE["loginerror"] ?? "";

if(isset($_SESSION["role"])){
  $role=$_SESSION["role"];

        if ($role == "finder") {
     
            header("Location: ../../view/finderview/finder-dashboard.php");
            exit();
        }
        else if ($role == "owner") {
            header("Location: ../../view/ownerview/ownerDashboard.php");
            exit();
        }
        else if($role=="admin"){
            header("Location: ../../view/adminview/admindashboard.php");
            exit();
        }

}

?>

<!DOCTYPE html>
<html>
<head>
    <title>Login - BackToYou</title>
    <link rel="stylesheet" href="../../assets/css/style.css">
    <link rel="stylesheet" href="../../assets/css/common.css">
    <script src="../../assets/js/login.js"></script>
</head>
<body>
  <!--Header -->
 <div id="head">
    <div id="lefthead">
        <h1 id="header"> BackToYou</h1>
        <br>
        <h5 id="subhead">LOST & FOUND BANGLADESH</h5>
     </div>

        <div id="centerhead">
        <h6 > THE COMMUNITY NOTICE BOARD BANGLADESH</h6>
        </div>

        <div id="righthead">
       
        </div>
</div>

<div class="container">
    <div class="panel">
        <h2>Login</h2>
        
        <form id="indexForm" method="POST" action="../../controller/admincontroller/logincontroller.php" >
            <label>Email</label>
            <input type="email" name="email"  value="<?php echo $email; ?>">
            <span id="errorLoginEmail" class="error-msg">Please enter your email.</span>

            <label>Password</label>
            <input type="password" name="password">
            <span id="errorLoginPassword" class="error-msg">Please enter your password.</span>

            <button type="submit">Login</button>
        </form>
        <br>
        <?php echo "<span style='color:red'>$loginerror</span>" ?>
        <br>
        <p>Don't have an account? <a href="./register.php">Register Here</a></p>
    </div>
</div>
<!-- Temporary -->
<!-- <div> Temporary Login
    <br>
    <a href="./admindashboard.php">Admin</a>
    <a href="../finderview/finder-dashboard.php">Finder</a>
    <a href="../ownerview/ownerDashboard.php">Owner</a>
</div> -->


 <!-- Footer -->
  <div id="foot">
    <p>2026 BackToYou. A little care bring things home</p>
  </div>
    
</body>
</html>