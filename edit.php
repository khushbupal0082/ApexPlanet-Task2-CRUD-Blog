<?php
session_start();
include "db.php";

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

$id = $_GET['id'];

$result = mysqli_query($conn, "SELECT * FROM posts WHERE id=$id");
$row = mysqli_fetch_assoc($result);

if (isset($_POST['update'])) {

    $title = $_POST['title'];
    $content = $_POST['content'];

    mysqli_query($conn, "UPDATE posts SET title='$title', content='$content' WHERE id=$id");

    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Post</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="form-box">

<h2>✏️ Edit Post</h2>

<form method="POST">

<input
type="text"
name="title"
value="<?php echo $row['title']; ?>"
required>

<textarea
name="content"
required><?php echo $row['content']; ?></textarea>

<button type="submit" name="update">
💾 Update Post
</button>

</form>

<p>
<a href="index.php">⬅ Back to Dashboard</a>
</p>

</div>

</body>
</html>