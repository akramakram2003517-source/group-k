<?php
session_start();

/* AUTO LOGIN FIX */
if (isset($_SESSION['email'])) {
    header("Location: dashboard.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login | Hivision</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="main">
    <div class="form">
        <h2>Login Here</h2>

        <?php
        if (isset($_SESSION['error'])) {
            echo "<p style='color:red'>" . $_SESSION['error'] . "</p>";
            unset($_SESSION['error']);
        }
        ?>

        <form action="login_action.php" method="POST">
            <input type="email" name="email" placeholder="Enter Email Here" required>
            <input type="password" name="password" placeholder="Enter Password Here" required>
            <button class="btnn" type="submit">Login</button>

            <p class="link">
                Don't have an account?<br>
                <a href="register.php">Register</a>
            </p>
        </form>
    </div>
</div>

</body>
</html>
