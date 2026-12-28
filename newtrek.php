<?php


include "includes/db.php";

$trekname = $_POST['trekname'];
$location = $_POST['location'];
$duration = $_POST['duration'];
$price    = $_POST['price'];

$sql = "INSERT INTO newtrek(`Trek Name`, `Location`, `Duration(days)`, `price`)
        VALUES ('$trekname', '$location', '$duration', '$price')";

if (mysqli_query($conn, $sql)) {
    // Go back to admin panel after insert
    header("Location: admin.php");
    exit();
} else {
    echo "Error: " . mysqli_error($conn);
}
?>