<?php
session_start();
include 'db.php';

$message = "";

if (isset($_POST['login'])) {

    $username = $_POST['username'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE username = ?";
    $stmt = mysqli_prepare($conn, $sql);

    mysqli_stmt_bind_param($stmt, "s", $username);
    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);
    $user = mysqli_fetch_assoc($result);

    if ($user && password_verify($password, $user['password'])) {

        $_SESSION['username'] = $user['username'];

        header("Location: index.php");
        exit();

    } else {
        $message = "Invalid username or password!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
</head>
<body>

<h2>User Login</h2>

<form method="POST">

    <input type="text" name="username"
    placeholder="Enter username" required>
    <br><br>

    <input type="password" name="password"
    placeholder="Enter password" required>
    <br><br>

    <button type="submit" name="login">
        Login
    </button>

</form>

<p><?php echo htmlspecialchars($message); ?></p>

</body>
</html>