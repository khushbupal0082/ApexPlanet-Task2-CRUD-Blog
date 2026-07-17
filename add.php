<?php
session_start();
include "db.php";

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

if (isset($_POST['add'])) {

    $title = $_POST['title'];
    $content = $_POST['content'];

    $sql = "INSERT INTO posts(title, content)
            VALUES('$title','$content')";

    if (mysqli_query($conn,$sql)) {

        header("Location: index.php");
        exit();

    } else {

        echo "Error : ".mysqli_error($conn);

    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add New Post</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="form-box">

<h2>📝 Add New Post</h2>

<form method="POST">

<input
type="text"
name="title"
placeholder="Enter Post Title"
required>

<textarea
name="content"
placeholder="Write your post here..."
required></textarea>

<button type="submit" name="add">
➕ Publish Post
</button>

</form>

<p>
<a href="index.php">⬅ Back to Dashboard</a>
</p>

</div>

</body>
</html>