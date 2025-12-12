<?php include 'config.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Services</title>
    <style>form { margin: 20px 0; } table { width: 100%; border-collapse: collapse; } th, td { border: 1px solid #ddd; padding: 8px; }</style>
</head>
<body>
    <h1>Manage Services</h1>
    <a href="index.php">Back to Dashboard</a>
    
    <h2>Add New Service</h2>
    <form method="POST">
        <input type="text" name="title" placeholder="Service Title" required>
        <textarea name="description" placeholder="Description" required></textarea>
        <button type="submit" name="add_service">Add Service</button>
    </form>
    
    <?php
    if (isset($_POST['add_service'])) {
        $title = $_POST['title'];
        $desc = $_POST['description'];
        $conn->query("INSERT INTO services (title, description) VALUES ('$title', '$desc')");
        header("Location: services.php");
    }
    
    if (isset($_GET['delete'])) {
        $id = $_GET['delete'];
        $conn->query("DELETE FROM services WHERE id=$id");
        header("Location: services.php");
    }
    
    $result = $conn->query("SELECT * FROM services");
    echo "<h2>Existing Services</h2><table><tr><th>Title</th><th>Description</th><th>Actions</th></tr>";
    while ($row = $result->fetch_assoc()) {
        echo "<tr><td>{$row['title']}</td><td>{$row['description']}</td><td><a href='services.php?delete={$row['id']}'>Delete</a></td></tr>";
    }
    echo "</table>";
    ?>
</body>
</html>