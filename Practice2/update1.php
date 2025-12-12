<?php

include 'config.php';

if (isset($_POST['update'])) {

    $id    = $_POST['id'];
    $name  = $_POST['name'];
    $price = $_POST['price'];

    // Image handling
    $img_loc  = $_FILES['image']['tmp_name'];
    $img_name = $_FILES['image']['name'];
    $img_des  = "uploadimage/" . $img_name;

    move_uploaded_file($img_loc, $img_des);

    // 1️⃣ Create the update query FIRST
    $update_query = "
        UPDATE `crud`
        SET `name`='$name',
            `price`='$price',
            `image`='$img_des'
        WHERE id=$id
    ";

    // 2️⃣ THEN run the query
    mysqli_query($conn, $update_query);

    header("Location: admin_page.php");
}

?>
