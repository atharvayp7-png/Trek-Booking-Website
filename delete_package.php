<?php
include "includes/db.php";

if (isset($_GET['id'])) {
    $id = (int)$_GET['id'];

    // Optionally delete image file from uploads
    $result = mysqli_query($conn, "SELECT image FROM newtrek WHERE id = $id");
    if ($row = mysqli_fetch_assoc($result)) {
        if (!empty($row['image'])) {
            unlink("uploads/" . $row['image']);
        }
    }

    $sql = "DELETE FROM newtrek WHERE id = $id";
    if (mysqli_query($conn, $sql)) {
        header("Location: admin.php");
        exit();
    } else {
        echo "Error deleting record: " . mysqli_error($conn);
    }
} else {
    header("Location: admin.php");
    exit();
}
?>
