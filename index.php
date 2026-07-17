<?php
session_start();
include "db.php";

if(!isset($_SESSION['username']))
{
    header("Location: login.php");
    exit();
}

$result = mysqli_query($conn, "SELECT * FROM posts ORDER BY id DESC");

$totalPosts = mysqli_num_rows(mysqli_query($conn,"SELECT * FROM posts"));
?>


<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

<div class="dashboard-header">

    <div>
        <h1>📝 CRUD Blog</h1>
        <p>Manage your blog posts easily</p>
    </div>

    <div class="dashboard-right">

        <div class="welcome-card">
            👋 Welcome,
            <strong><?php echo $_SESSION['username']; ?></strong>
        </div>

        <div class="stats">
            <div class="stat-card">
                <h2><?php echo $totalPosts; ?></h2>
                <p>Total Posts</p>
            </div>
        </div>

    </div>

</div>

<br>

<div class="top-buttons">

<a href="add.php" class="btn add">
➕ Add New Post
</a>

<a href="logout.php" class="btn logout">
🚪 Logout
</a>

</div>

<hr><br>

<h2>All Posts</h2>

<table>
<tr>
    <th>ID</th>
    <th>Title</th>
    <th>Content</th>
    <th>Date</th>
    <th>Action</th>
</tr>

<?php
while($row = mysqli_fetch_assoc($result))
{
?>

<tr>

<td><?php echo $row['id']; ?></td>

<td><?php echo $row['title']; ?></td>

<td><?php echo $row['content']; ?></td>

<td><?php echo $row['created_at']; ?></td>

<td>

<a class="btn edit"
href="edit.php?id=<?php echo $row['id']; ?>">
✏ Edit
</a>

<a class="btn delete"
onclick="return confirm('Are you sure you want to delete this post?')"
href="delete.php?id=<?php echo $row['id']; ?>">
🗑 Delete
</a>

</td>

</tr>

<?php
}
?>

</table>

</div>

</body>
</html>