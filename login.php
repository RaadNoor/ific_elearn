<?php
include 'config.php';

if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = md5($_POST['password']); // match with DB

    $sql = "SELECT * FROM users WHERE username='$username' AND password='$password'";
    $result = $conn->query($sql);

    if ($result->num_rows == 1) {
        $_SESSION['username'] = $username;
        $_SESSION['user_id'] = $result->fetch_assoc()['id'];
        header("Location: index.php");
        exit();
    } else {
        $error = "Invalid username or password!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>IFIC Bank E-Learning Login</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="login-container">
    <!-- Logo at top center -->
    <div class="login-logo">
        <img src="assets/ific_logo.png" alt="IFIC Bank Logo">
    </div>

    <h2>IFIC e-Learning Portal</h2>

    <form method="post">
        <label>Username:</label>
        <input type="text" name="username" required>

        <label>Password:</label>
        <input type="password" name="password" required>

        <input type="submit" name="login" value="Login">
    </form>
    <?php if(isset($error)) echo "<p style='color:red'>$error</p>"; ?>

    <!-- Developed by Raad at bottom right -->
    <div class="login-footer">
        <p>Developed by Raad</p>
    </div>
</div>



</body>
</html>
