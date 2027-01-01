<!DOCTYPE html>
<html>
<head>
    <title>Login - BackToYou</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="common.css">
    <script src="script.js"></script>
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
        
        <form id="indexForm">
            <label>Email</label>
            <input type="email" name="email">
            <span id="errorLoginEmail" class="error-msg">Please enter your email.</span>

            <label>Password</label>
            <input type="password" name="password">
            <span id="errorLoginPassword" class="error-msg">Please enter your password.</span>

            <button type="submit">Login</button>
        </form>
        <br>
        <p>Don't have an account? <a href="./register.php">Register Here</a></p>
    </div>
</div>
<!-- Temporary -->
<div> Temporary Login
    <br>
    <a href="../View/admindashboard.php">Admin</a>
    <a href="./finder-dashboard.php">Finder</a>
    <a href="./ownerDashboard.php">Owner</a>
</div>


 <!-- Footer -->
  <div id="foot">
    <p>2026 BackToYou. A little care bring things home</p>
  </div>
    
</body>
</html>