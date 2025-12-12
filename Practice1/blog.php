<?php include 'config.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Blog</title>
    <style>form { margin: 20px 0; } table { width: 100%; border-collapse: collapse; } th, td { border: 1px solid #ddd; padding: 8px; }</style>
</head>
<body>
    <h1>Manage Blog Posts</h1>
    <a href="index.php">Back to Dashboard</a>
    
    <h2>Add New Post</h2>
    <form method="POST">
        <input type="text" name="title" placeholder="Post Title" required>
        <textarea name="content" placeholder="Post Content" required></textarea>
        <button type="submit" name="add_post">Add Post</button>
    </form>
    
    <?php
    if (isset($_POST['add_post'])) {
        $title = $_POST['title'];
        $content = $_POST['content'];
        $conn->query("INSERT INTO blog (title, content) VALUES ('$title', '$content')");
        header("Location: blog.php");
    }
    
    if (isset($_GET['delete'])) {
        $id = $_GET['delete'];
        $conn->query("DELETE FROM blog WHERE id=$id");
        header("Location: blog.php");
    }
    
    $result = $conn->query("SELECT * FROM blog ORDER BY date_posted DESC");
    echo "<h2>Existing Posts</h2><table><tr><th>Title</th><th>Content</th><th>Date</th><th>Actions</th></tr>";
    while ($row = $result->fetch_assoc()) {
        echo "<tr><td>{$row['title']}</td><td>" . substr($row['content'], 0, 100) . "...</td><td>{$row['date_posted']}</td><td><a href='blog.php?delete={$row['id']}'>Delete</a></td></tr>";
    }
    echo "</table>";
    ?>
</body>
</html>