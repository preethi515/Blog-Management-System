<?php
include 'db.php';

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

$stmt = $conn->prepare("SELECT * FROM posts WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();

$result = $stmt->get_result();
$post = $result->fetch_assoc();

if (!$post) {
    die("Post not found!");
}

if (isset($_POST['update'])) {

    $title = $_POST['title'];
    $content = $_POST['content'];

    $stmt = $conn->prepare(
        "UPDATE posts SET title = ?, content = ? WHERE id = ?"
    );

    $stmt->bind_param("ssi", $title, $content, $id);

    if ($stmt->execute()) {
        header("Location: index.php");
        exit();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Post</title>
</head>
<body>

<h2>Edit Blog Post</h2>

<form method="POST">

    <label>Post Title:</label><br>
    <input type="text" name="title"
    value="<?php echo htmlspecialchars($post['title']); ?>"
    required><br><br>

    <label>Post Content:</label><br>
    <textarea name="content" required><?php
    echo htmlspecialchars($post['content']);
    ?></textarea><br><br>

    <button type="submit" name="update">
        Update Post
    </button>

</form>

</body>
</html>