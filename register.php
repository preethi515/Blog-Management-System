<?php
include 'db.php';

$message = "";

if (isset($_POST['register'])) {
    $username = $_POST['username'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $sql = "INSERT INTO users (username, password)
            VALUES (?, ?)";

    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "ss", $username, $password);

    if (mysqli_stmt_execute($stmt)) {
        $message = "Registration successful!";
    } else {
        $message = "Registration failed!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Register</title>
</head>
<body>

<h2>Create Account</h2>

<form method="POST">
    <input type="text" name="username"
           placeholder="Enter username" required><br><br>

    <input type="password" name="password"
           placeholder="Enter password" required><br><br>

    <button type="submit" name="register">
        Register
    </button>
</form>

<p><?php echo htmlspecialchars($message); ?></p>

</body>
</html>