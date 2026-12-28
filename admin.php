<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
session_start();
?>






<?php


if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: adminlogin.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" crossorigin="anonymous" />

</head>
<body>
    
    <div class="admincontainer">

        <div class="leftcont">

            <div class="headingitem">
                <i class="fas fa-mountain"></i>
                <h2 class="headinga1">AdventureTrails Admin</h2><br><br>
            </div>

            <div class="menuitem">
                <i class="fas fa-chart-line"></i>
                <h3 class="headinga5" id="headinga5">Dashboard</h3><br><br>
            </div>
            
            <div class="menuitem">
                <i class="fas fa-calendar-check"></i>
                <h3 class="headinga2" id="headinga2">Booking Requests</h3><br><br>
            </div>
        
            <div class="menuitem">
            <i class="fas fa-users"></i>
            <h3 class="headinga3" id="headinga3">Confirmed Bookings</h3><br><br>
            </div>
            
            <div class="menuitem">
            <i class="fas fa-hiking"></i>
            <h3 class="headinga4" id="headinga4">Manage Packages</h3><br><br>
            </div>
       
            <div class="homeitem">
            <i class="fas fa-home"></i><br>
            <a href="index.php" class="backtosite">Back to Site </a>
            </div>

            <a href="logout.php">
                <button class="logoutbutton">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </button>
            </a>

        </div>

            
            

        <div class="rightcont">

            <div class="dashboarddata panel" id="dashboarddata">
                <h1 class="headingd">Dashboard</h1><br>

                <?php
                    include "includes/db.php";

                    $resultConfirmed = mysqli_query($conn, "SELECT COUNT(*) AS confirmed FROM details WHERE status='confirmed'");
                    $confirmedBookings = mysqli_fetch_assoc($resultConfirmed)['confirmed'];

        
                    $resultPending = mysqli_query($conn, "SELECT COUNT(*) AS pending FROM details WHERE status='pending'");
                    $pendingBookings = mysqli_fetch_assoc($resultPending)['pending'];

                  
                    $today = date('Y-m-d');
                    $resultToday = mysqli_query($conn, "SELECT COUNT(*) AS today FROM details WHERE `Preferred Date` = '$today'");
                    $todayBookings = mysqli_fetch_assoc($resultToday)['today'];

                   
                    $resultRevenue = mysqli_query(
                        $conn,
                        "SELECT SUM(newtrek.price * details.`Number of People`) AS revenue
                        FROM details
                        JOIN newtrek
                        ON details.`Trek Name` = newtrek.`Trek Name`
                        WHERE details.status = 'confirmed'"
                    );

                    $rowRevenue = mysqli_fetch_assoc($resultRevenue);
                    $confirmedRevenue = $rowRevenue['revenue'] ?? 0;
                ?>


                <div class="overview-mainbox">

                    <div class="overview-box">
                        <div class="dashbox">
                            <i class="fas fa-check-circle"></i><br>
                            <h2 class="dashhead">Confirmed Bookings</h2>
                        </div>
                        <p class="overview-number"><?php echo $confirmedBookings; ?></p>
                    </div>

                    <div class="overview-box">
                        <div class="dashbox">
                            <i class="fas fa-hourglass-half"></i><br>
                            <h2 class="dashhead">Pending Bookings</h2>
                        </div>
                        <p class="overview-number"><?php echo $pendingBookings; ?></p>
                    </div>

                    <div class="overview-box">
                        <div class="dashbox">
                            <i class="fas fa-clock"></i><br>
                            <h2 class="dashhead">Today's Bookings</h2>
                        </div>
                        <p class="overview-number"><?php echo $todayBookings; ?></p>
                    </div>

                    <div class="overview-box">
                        <div class="dashbox">
                        <i class="fa-solid fa-indian-rupee-sign"></i>                            
                        <h2 class="dashhead">Confirmed Revenue</h2>
                        </div>
                        <p class="overview-number">
                            ₹<?php echo number_format($confirmedRevenue); ?>
                        </p>
                    </div>

                </div>

        

                <?php
                    // Redundant Recent Bookings table removed as per optimization plan
                ?>

                <h2 class="dashhead2">Detailed Trek Members</h2>

                    <?php
                    include "includes/db.php";

                    // Get distinct treks with confirmed bookings
                    $trekQuery = "
                        SELECT DISTINCT `Trek Name`
                        FROM details
                        WHERE status='confirmed'
                        ORDER BY `Trek Name` ASC
                    ";
                    $treks = mysqli_query($conn, $trekQuery);
                    ?>

                    <div class="overview-mainboxtrek">

                    <?php while ($trekRow = mysqli_fetch_assoc($treks)) : 
                        // Escape trek name for safe HTML output
                        $trekName = htmlspecialchars($trekRow['Trek Name'], ENT_QUOTES, 'UTF-8');
                        
                        // Get all confirmed details for this trek
                        $detailsQuery = "
                            SELECT *
                            FROM details
                            WHERE `Trek Name` = ?
                            AND status = 'confirmed'
                            ORDER BY `Preferred Date` ASC
                        ";

                        // Prepare statement to avoid SQL injection
                        $stmt = mysqli_prepare($conn, $detailsQuery);
                        mysqli_stmt_bind_param($stmt, "s", $trekName);
                        mysqli_stmt_execute($stmt);
                        $details = mysqli_stmt_get_result($stmt);
                    ?>

                        <div class="overview-box trek-box">
                            <h2><?php echo $trekName; ?></h2>

                            <div class="trek-table-wrapper">
                                <table class="trek-table">
                                    <thead>
                                        <tr>
                                            <th>Name</th>
                                            <th>Phone</th>
                                            <th>Email</th>
                                            <th>Date</th>
                                            <th>People</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                    <?php while ($row = mysqli_fetch_assoc($details)) : ?>
                                        <tr>
                                            <td><?php echo htmlspecialchars($row['Full Name'], ENT_QUOTES, 'UTF-8'); ?></td>
                                            <td><?php echo htmlspecialchars($row['PhoneNo'], ENT_QUOTES, 'UTF-8'); ?></td>
                                            <td><?php echo htmlspecialchars($row['Email'], ENT_QUOTES, 'UTF-8'); ?></td>
                                            <td><?php echo htmlspecialchars($row['Preferred Date'], ENT_QUOTES, 'UTF-8'); ?></td>
                                            <td><?php echo htmlspecialchars($row['Number of People'], ENT_QUOTES, 'UTF-8'); ?></td>
                                        </tr>
                                    <?php endwhile; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>

                    <?php 
                        mysqli_stmt_close($stmt);
                    endwhile; 
                    ?>

                    </div>


                
            </div>
                






                
           
            
            <div class="managebookings panel" id="managebookings">
                <h1 class="headingb">Booking Requests</h1><br>
                <?php
                include "includes/db.php";

                
                $result = mysqli_query($conn, "SELECT * FROM details WHERE status='pending' ORDER BY `Preferred Date` DESC");

                echo "<table class='admin-table'>";
                echo "<tr>
                        <th>ID</th>
                        <th>Trek</th>
                        <th>Name</th>
                        <th>Phone</th>
                        <th>Email</th>
                        <th>Date</th>
                        <th>People</th>
                        <th>Action</th>
                    </tr>";

                while ($row = mysqli_fetch_assoc($result)) {

                    echo "<tr>";
                    echo "<td>".$row['id']."</td>";
                    echo "<td>" . $row['Trek Name'] . "</td>";
                    echo "<td>" . $row['Full Name'] . "</td>";
                    echo "<td>" . $row['PhoneNo'] . "</td>";
                    echo "<td>" . $row['Email'] . "</td>";
                    echo "<td>" . $row['Preferred Date'] . "</td>";
                    echo "<td>" . $row['Number of People'] . "</td>";

                    echo "<td class='action-cell'>
                        <div class='action-buttons'>
                            <a href='confirm.php?id=" . $row['id'] . "' class='confirm' title='Confirm'>
                                <i class='fa-solid fa-check'></i>
                            </a>
                            <a href='reject.php?id=" . $row['id'] . "' class='reject' title='Reject'>
                                <i class='fa-solid fa-xmark'></i>
                            </a>
                        </div>
                    </td>";

                    echo "</tr>";
                }

                echo "</table>";
                ?>
                    
            </div>

            <div class="trekmembers panel" id="trekmembers">
                <h1 class="headingt">Confirm Bookings</h1>
                <?php
                include "includes/db.php";

               
                $resultBookings = mysqli_query($conn, "SELECT COUNT(*) AS confirmed FROM details WHERE status='confirmed'");
                $rowBookings = mysqli_fetch_assoc($resultBookings);
                $confirmedBookings = $rowBookings['confirmed'];

                $resultMembers = mysqli_query($conn, "SELECT SUM(`Number of People`) AS total_members FROM details WHERE status='confirmed'");
                $rowMembers = mysqli_fetch_assoc($resultMembers);
                $totalMembers = $rowMembers['total_members'];

                $resultActiveTreks = mysqli_query($conn, "SELECT COUNT(DISTINCT `Trek Name`) AS active_treks FROM details WHERE status='confirmed'");
                $rowActiveTreks = mysqli_fetch_assoc($resultActiveTreks);
                $activeTreks = $rowActiveTreks['active_treks'];

                ?>

                <div class="overview-mainbox">
                    <div class="overview-box">
                    <h2>Confirmed Bookings</h2>
                    <p class="overview-number"><?php echo $confirmedBookings; ?></p>
                    </div>

                    <div class="overview-box">
                    <h2>Total Members</h2>
                    <p class="overview-number"><?php echo $totalMembers; ?></p>
                    </div>

                    <div class="overview-box">
                    <h2>Active Treks</h2>
                    <p class="overview-number"><?php echo $activeTreks; ?></p>
                    </div>

                </div>

                <?php
                    include "includes/db.php";

                    $result = mysqli_query($conn, "SELECT * FROM details WHERE status='confirmed' ORDER BY `ID` ASC");

                    echo "<h2>Confirmed Bookings List</h2>";

                    echo "<table class='admin-table'>";
                    echo "<tr>
                    <th>ID</th>
                    <th>Trek</th>
                    <th>Name</th>
                    <th>Phone</th>
                    <th>Email</th>
                    <th>Date</th>
                    <th>People</th>
                    </tr>";

                    while ($row = mysqli_fetch_assoc($result)) {

                    echo "<tr>";
                    echo "<td>".$row['id']."</td>";
                    echo "<td>" . $row['Trek Name'] . "</td>";
                    echo "<td>" . $row['Full Name'] . "</td>";
                    echo "<td>" . $row['PhoneNo'] . "</td>";
                    echo "<td>" . $row['Email'] . "</td>";
                    echo "<td>" . $row['Preferred Date'] . "</td>";
                    echo "<td>" . $row['Number of People'] . "</td>";
                    echo "</tr>";
                    }

                    echo "</table>";
                    ?>
                    
                                                    
            </div>
            

            <div class="managetreks panel" id="managetreks">
    <h1 class="headingm">
        Manage Packages
        <span class="addtrek" id="addtrek">Add New Package</span>
    </h1>

    <div class="trek-cards">
        <?php
        include "includes/db.php";
        include "includes/trek_image.php";
        // Unified to use newtrek table instead of packages
        $treks = mysqli_query($conn, "SELECT * FROM newtrek ORDER BY id DESC");

        while ($row = mysqli_fetch_assoc($treks)) {
            $image_path = get_trek_image($row);
        ?>
            <div class="trek-card">
                <img src="<?php echo htmlspecialchars($image_path, ENT_QUOTES, 'UTF-8'); ?>" alt="<?php echo htmlspecialchars($row['Trek Name'], ENT_QUOTES, 'UTF-8'); ?>">

                <div class="card-content">
                    <h2><?php echo htmlspecialchars($row['Trek Name']); ?></h2>

                    <p><strong>Location:</strong> <?php echo htmlspecialchars($row['Location']); ?></p>
                    <p><strong>Duration:</strong> <?php echo htmlspecialchars($row['Duration(days)']); ?> Days</p>
                    <p><strong>Price:</strong> ₹<?php echo number_format($row['price']); ?></p>

                    <a href="delete_package.php?id=<?php echo $row['id']; ?>"
                       onclick="return confirm('Delete this trek?')"
                       class="delete-trek-link">
                        <i class="fas fa-trash"></i> Delete Trek
                    </a>
                </div>
            </div>
        <?php } ?>
    </div>
</div>


        </div>

        
    </div>

    

    <div class="modal-overlay" id="modalOverlay">
    <div class="modal-form">

        <h2>Add New Package</h2>

        <form action="add_package.php" method="post" enctype="multipart/form-data">

            Trek Image:<br>
            <input type="file" name="image" required><br><br>

            Trek Name:<br>
            <input type="text" name="trek_name" required><br><br>

            Location:<br>
            <input type="text" name="location" required><br><br>

            Duration (Days):<br>
            <input type="number" name="duration" required><br><br>

            Price (₹):<br>
            <input type="number" name="price" required><br><br>

            <div class="submitbutton">
                <button type="submit" class="modal-submit-btn">Add Trek</button>
                <button type="button" id="closeModal">Cancel</button>
            </div>

        </form>
    </div>
</div>


    <script src="assets/js/script.js"></script>

</body>
</html>












      