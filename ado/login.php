<?php
session_start();
include 'config.php';

if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM admin_login WHERE username='$username' AND password='$password'";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) == 1) {
        $_SESSION['admin'] = $username;
        header("Location: dashboard.php");
        exit();
    } else {
        $error = "Invalid credentials!";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin Login</title>
<style>
body {
  font-family: Arial, sans-serif;
  background: linear-gradient(135deg, #6a11cb 0%, #2575fc 100%);
  display: flex; justify-content: center; align-items: center; height: 100vh;
}
.login-box {
  background: #fff; padding: 30px; border-radius: 10px;
  box-shadow: 0 0 15px rgba(0,0,0,0.2);
  width: 320px;
}
.login-box h2 {
  text-align: center; margin-bottom: 20px;
}
input[type=text], input[type=password] {
  width: 100%; padding: 10px; margin: 10px 0;
  border: 1px solid #ccc; border-radius: 5px;
}
button {
  width: 100%; padding: 10px; background: #2575fc;
  border: none; color: white; font-weight: bold; border-radius: 5px;
  cursor: pointer;
}
.error { color: red; text-align: center; }
</style>
</head>
<body>
<div class="login-box">
  <h2>Admin Login</h2>
  <form method="post">
    <input type="text" name="username" placeholder="Username" required>
    <input type="password" name="password" placeholder="Password" required>
    <?php if (isset($error)) echo "<div class='error'>$error</div>"; ?>
    <button type="submit" name="login">Login</button>
  </form>
</div>
</body>
</html>
