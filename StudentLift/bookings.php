<?php

session_start();

$message = "";
$connected = false;

$passenger_id = (int) ($_SESSION["student_id"] ?? 0);

try {

    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

    require_once __DIR__ . "/../db_connect.php";

    if ($passenger_id == 0) {

        $message = "Please log in to view your bookings.";

    } else {

        $sql = "SELECT booking_requests.*, lifts.origin,
                lifts.destination, lifts.departure_datetime,
                lifts.cost_per_seat,
                students.first_name, students.last_name

                FROM booking_requests

                JOIN lifts
                ON booking_requests.lift_id = lifts.lift_id

                JOIN students
                ON lifts.driver_id = students.student_id

                WHERE booking_requests.passenger_id = ?

                ORDER BY lifts.departure_datetime";

        $stmt = mysqli_prepare($conn, $sql);

        mysqli_stmt_bind_param($stmt, "i", $passenger_id);

        mysqli_stmt_execute($stmt);

        $bookings = mysqli_stmt_get_result($stmt);

        $connected = true;
    }

} catch (mysqli_sql_exception $error) {

    $message = "Database is currently unavailable.";

}

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Bookings - StudentLift</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <header>

<div class="brand">

    <img src="images/tudlogo.jpeg" alt="TU Dublin Logo">

    <div>
        <h2>StudentLift</h2>
        <small>Blanchardstown Campus</small>
    </div>

</div>

        <nav>
            <a href="index.php">Home</a>
            <a href="viewLifts.php">Find a Lift</a>
            <a href="offerLift.php">Offer a Lift</a>
            <a href="bookings.php">My Bookings</a>
            <a href="profile.php">Profile</a>
        </nav>
    </header>

    <div class="pageTitle">
        <h1>My Bookings</h1>
        <p>View your lift requests and booking status.</p>
    </div>

    <?php if (!$connected) { ?>

    <div class="liftCard">
        <p><?php echo htmlspecialchars($message); ?></p>
    </div>

<?php } elseif (mysqli_num_rows($bookings) == 0) { ?>

    <div class="liftCard">
        <p>You have no bookings yet.</p>
    </div>

<?php } else { ?>

    <?php while ($row = mysqli_fetch_assoc($bookings)) { ?>

        <div class="liftCard">

            <h2>
                <?php echo htmlspecialchars($row["origin"]); ?>
                to
                <?php echo htmlspecialchars($row["destination"]); ?>
            </h2>

            <p><strong>Driver:</strong>
                <?php echo htmlspecialchars(
                    $row["first_name"] . " " . $row["last_name"]
                ); ?>
            </p>

            <p><strong>Date:</strong>
                <?php echo date("d F Y",
                    strtotime($row["departure_datetime"])); ?>
            </p>

            <p><strong>Time:</strong>
                <?php echo date("h:i A",
                    strtotime($row["departure_datetime"])); ?>
            </p>

            <p><strong>Seats Requested:</strong>
                <?php echo $row["seats_requested"]; ?>
            </p>

            <p><strong>Total Cost:</strong>
                €<?php echo number_format(
                    $row["seats_requested"] * $row["cost_per_seat"], 2
                ); ?>
            </p>

            <p class="status <?php echo htmlspecialchars(
                strtolower($row["request_status"])); ?>">

                <?php echo htmlspecialchars($row["request_status"]); ?>

            </p>

        </div>

    <?php } ?>

<?php } ?>


    <div class="section">
        <a href="viewLifts.php" class="button">
            Find More Lifts
        </a>
    </div>

    <footer>
        <h3>StudentLift</h3>
        <p>Made for students, by students.</p>
        <p>Copyright 2026 StudentLift</p>
    </footer>

</body>

</html>
