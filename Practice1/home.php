<?php include 'config.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Home Content</title>
    <style>form { margin: 20px 0; } table { width: 100%; border-collapse: collapse; } th, td { border: 1px solid #ddd; padding: 8px; }</style>
</head>
<body>
    <h1>Manage Home Page Content</h1>
    <a href="index.php">Back to Dashboard</a>
    
    <h2>Add/Edit Section</h2>
    <form method="POST">
        <input type="text" name="section" placeholder="Section Name (e.g., Hero, About)" required>
        <textarea name="content" placeholder="Content" required></textarea>
        <button type="submit" name="add_content">Add/Update Content</button>
    </form>
    
    <?php
    if (isset($_POST['add_content'])) {
        $section = $_POST['section'];
        $content = $_POST['content'];
        $conn->query("INSERT INTO home_content (section, content) VALUES ('$section', '$content') ON DUPLICATE KEY UPDATE content='$content'");
        header("Location: home.php");
    }
    
    if (isset($_GET['delete'])) {
        $id = $_GET['delete'];
        $conn->query("DELETE FROM home_content WHERE id=$id");
        header("Location: home.php");
    }
    
    $result = $conn->query("SELECT * FROM home_content");
    echo "<h2>Existing Sections</h2><table><tr><th>Section</th><th>Content</th><th>Actions</th></tr>";
    while ($row = $result->fetch_assoc()) {
        echo "<tr><td>{$row['section']}</td><td>" . substr($row['content'], 0, 100) . "...</td><td><a href='home.php?delete={$row['id']}'>Delete</a></td></tr>";
    }
    echo "</table>";
    ?>
</body>
</html>