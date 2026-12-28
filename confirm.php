<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
        include "includes/db.php";

        $id = $_GET['id'];

        $sql = "UPDATE details SET status='confirmed' WHERE id='$id'";
        mysqli_query($conn, $sql);

        header("Location: admin.php");
        exit();
        ?>
</body>
</html>