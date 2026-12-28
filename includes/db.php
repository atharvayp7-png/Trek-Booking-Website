<!-- db.php -->

<?php
$conn = mysqli_connect("localhost", "root", "", "trekdb");

if (!$conn) {
    echo "Database connection failed";
}
?>



