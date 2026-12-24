<?php
session_start();

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

include 'db.php';

$result = $conn->query("SELECT * FROM posts ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Blog Management System</title>
</head>
<body>

<h1>Welcome to Blog Management System!</h1>

<h2>
Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?>!
</h2>

<p>You have successfully logged in.</p>

<a href="create_post.php">Create New Post</a>

<br><br>

<a href="logout.php">Logout</a>

<hr>

<h2>All Blog Posts</h2>

<?php
while ($row = $result->fetch_assoc()) {
    echo "<h3>" . htmlspecialchars($row['title']) . "</h3>";

    echo "<p>" . nl2br(htmlspecialchars($row['content'])) . "</p>";

    echo "<a href='edit_post.php?id=" . $row['id'] .
     "'>Edit Post</a>";
     echo "<br>";
echo "<a href='delete_post.php?id=" . $row['id'] . "'>Delete Post</a>";

    echo "<hr>";
}
?>

</body>
</html>