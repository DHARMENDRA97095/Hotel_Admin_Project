<?php

include 'config.php';

if(isset($_POST['upload'])){

    $NAME = $_POST['name'];
    $PRICE = $_POST['price'];

    $img_loc  = $_FILES['image']['tmp_name'];
    $img_name = $_FILES['image']['name'];
    $img_des  = "uploadimage/" . $img_name;

    move_uploaded_file($img_loc, $img_des);

    // FIXED SQL QUERY
    mysqli_query($conn, 
        "INSERT INTO crud (`name`, `price`, `image`) 
         VALUES ('$NAME', '$PRICE', '$img_des')"
    );

    header('location:admin_page.php');
}

?>
