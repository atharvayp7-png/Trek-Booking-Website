<?php
include "includes/db.php";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $trek_name = mysqli_real_escape_string($conn, $_POST['trek_name']);
    $location = mysqli_real_escape_string($conn, $_POST['location']);
    $duration = (int)$_POST['duration'];
    $price = (int)$_POST['price'];

    $image_name = "";
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $image_name = time() . "_" . basename($_FILES['image']['name']);
        $target_dir = "uploads/";
        $target_file = $target_dir . $image_name;

        if (!move_uploaded_file($_FILES['image']['tmp_name'], $target_file)) {
            $image_name = ""; // Fallback if upload fails
        }
    }

    $sql = "INSERT INTO newtrek (`Trek Name`, `Location`, `Duration(days)`, `price`, `image`) 
            VALUES ('$trek_name', '$location', '$duration', '$price', '$image_name')";

    if (mysqli_query($conn, $sql)) {
        header("Location: admin.php");
        exit();
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>
