<?php
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = $_POST['title'];
    $content = $_POST['content'];

    $stmt = $conn->prepare(
        "INSERT INTO posts (title, content, created_at) VALUES (?, ?, NOW())"
    );

    $stmt->bind_param("ss", $title, $content);

    if ($stmt->execute()) {
        echo "Post created successfully!";
    } else {
        echo "Error creating post.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Create New Post</title>
</head>
<body>

<h2>Create New Post</h2>

<form method="POST">
    <label>Post Title:</label><br>
    <input type="text" name="title" required><br><br>

    <label>Post Content:</label><br>
    <textarea name="content" required></textarea><br><br>

    <button type="submit">Publish Post</button>
</form>

<br>
<a href="index.php">Back to Home</a>

</body>
</html>