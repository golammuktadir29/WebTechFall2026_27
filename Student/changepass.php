
<?php

session_start();

if (!isset($_SESSION["id"])) {
    header("Location: login.php");
    exit();
}

include("db.php");

$id = $_SESSION["id"];
$message = "";

// Get student ID
$sql = "SELECT ID FROM student WHERE ID='$id'";
$result = mysqli_query($conn, $sql);
$row = mysqli_fetch_assoc($result);

if (isset($_POST["update"])) {

    $current_password = $_POST["current_password"] ?? "";
    $new_password = $_POST["new_password"] ?? "";
    $confirm_password = $_POST["confirm_password"] ?? "";

    // Compare current password with student ID
    if ($current_password != $row["ID"]) {

        $message = "Current Password Incorrect";

    }

    elseif ($new_password == "") {

        $message = "Enter New Password";

    }

    elseif ($new_password != $confirm_password) {

        $message = "New Passwords Do Not Match";

    }

    else {

        // Update only password
        $sql = "UPDATE student
                SET password='$new_password'
                WHERE ID='$id'";

        if (mysqli_query($conn, $sql)) {

            $message = "Password Updated Successfully";

        }

        else {

            $message = "Password Update Failed";

        }

    }

}

?>

<!DOCTYPE html>
<html>

<head>
    <title>Change Password</title>
</head>

<body>

<h1 align="center">Change Password</h1>

<hr>

<form method="POST" action="changepass.php">

    Current Password
    <br>

    <input type="password" name="current_password" required>

    <br><br>

    New Password
    <br>

    <input type="password" name="new_password" required>

    <br><br>

    Confirm New Password
    <br>

    <input type="password" name="confirm_password" required>

    <br><br>

    <input type="submit" name="update" value="Update">

    <a href="dashboard.php">
        <input type="button" value="Back">
    </a>

    <br><br>

    <span style="color:green;">
        <?php
        if (isset($_POST["update"])) {
            echo $message;
        }
        ?>
    </span>

</form>

<hr>

<p align="center">
    Copyright &copy;
</p>

</body>
</html>
