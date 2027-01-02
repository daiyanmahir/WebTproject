<?php
session_start();
$en = $_COOKIE["en"] ?? "";
$ee = $_COOKIE["ee"] ?? "";
$eph = $_COOKIE["eph"] ?? "";
$ep = $_COOKIE["ep"] ?? "";
$ecp = $_COOKIE["ecp"] ?? "";
$er = $_COOKIE["er"] ?? "";
$msg = $_COOKIE["msg"] ?? "";

$name = $_SESSION["old_name"] ?? "";
$email = $_SESSION["old_email"] ?? "";
$phone = $_SESSION["old_phone"] ?? "";

unset($_SESSION["old_name"], $_SESSION["old_email"], $_SESSION["old_phone"]);


?>

<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - BackToYou</title>

    <link rel="stylesheet" href="../../assets/css/style.css">
    <link rel="stylesheet" href="../../assets/css/common.css">
    <script src="../../assets/js/register.js"></script>
</head>

<body>

    <!--Heading part -->
    <div id="head">
        <div id="lefthead">
            <h1 id="header"> BackToYou</h1>
            <br>
            <h5 id="subhead">LOST & FOUND BANGLADESH</h5>
        </div>

        <div id="centerhead">
            <h6> THE COMMUNITY NOTICE BOARD BANGLADESH</h6>
        </div>
    </div>


    <div class="container">
        <div class="panel">
            <h2 style="text-align: center;">Create an Account</h2>
            <form action="../../controller/admincontroller/registercontroller.php" method="POST" onsubmit="return validateForm()">
                <label>Full Name</label>
                <input type="text" name="full_name" id="full_name" value="<?php echo htmlspecialchars($name); ?>">
                <?php echo "<span style='color:red'>$en</span>" ?>
                <span style='color:red' id="nameError"></span>

                <label>Email Address</label>
                <input type="email" name="email" id="email" value="<?php echo htmlspecialchars($email); ?>">
                <?php echo "<span style='color:red'>$ee</span>" ?>
                <span style='color:red' id="emailError"></span>

                <label>Phone Number</label>
                <input type="tel" name="phone" id="phone" value="<?php echo htmlspecialchars($phone); ?>">
                <?php echo "<span style='color:red'>$eph</span>" ?>
                <span style='color:red' id="phoneError"></span>

                <label>Password</label>
                <input type="password" name="password" id="password">
                <?php echo "<span style='color:red'>$ep</span>" ?>
                <span style='color:red' id="passwordError"></span>

                <label>Confirm Password</label>
                <input type="password" name="confirm_password" id="confirm_password">
                <?php echo "<span style='color:red'>$ecp</span>" ?>
                <span style='color:red' id="confirmPasswordError"></span>

                <label>Account Type</label>
                <select name="role" id="role">
                    <option value="">Select Role</option>
                    <option value="finder">Finder</option>
                    <option value="owner">Owner</option>
                </select>
                <?php echo "<span style='color:red'>$er</span>" ?>
                <span style='color:red' id="roleError"></span>
                <br>
                <br>
                <button type="submit">Create Account</button>
            </form>
            <br>
            <?php echo "<span style='color:red'>$msg</span>";
            ?>
            <br>
            <p>Already have an account? <a href="login.php">Login Here</a></p>
        </div>
    </div>

    <footer>
        <p>BackToYou - Lost and Found Platform</p>
    </footer>

</body>

</html>