<?php

session_start();
$studentId = (int) ($_SESSION['student_id'] ?? 0);
if ($studentId < 1) {
    header('Location: login.php');
    exit;
}


$message = "";
$connected = false;
$lift = null;

$lift_id = (int) ($_GET["lift_id"] ?? 0);

try {

    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

    require_once __DIR__ . "/../db_connect.php";


    $sql = "SELECT * FROM lifts
            WHERE lift_id = ?
            AND available_seats > 0
            AND lift_status = 'Scheduled'";

    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "i", $lift_id);
    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);
    $lift = mysqli_fetch_assoc($result);


    $students = mysqli_query(
        $conn,
        "SELECT student_id, first_name, last_name
         FROM students
         WHERE student_id = {$studentId}
         ORDER BY first_name"
    );

    $connected = true;

    if (!$lift) {
        $message = "Please select an available lift.";
    }


    if ($_SERVER["REQUEST_METHOD"] == "POST" && $lift) {

        $passenger_id = $studentId;
        $seats = (int) $_POST["seats"];
        $pickup_note = trim($_POST["pickup"]);
        $status = "Pending";

        if ($seats < 1 || $seats > $lift["available_seats"]) {

            $message = "Not enough seats available.";

        } elseif ($passenger_id == $lift["driver_id"]) {

            $message = "You cannot request your own lift.";

        } elseif (strlen($pickup_note) > 200) {

            $message = "Pickup note is too long.";

        } else {

            $sql = "INSERT INTO booking_requests
                    (lift_id, passenger_id, seats_requested,
                    pickup_note, request_status)
                    VALUES (?, ?, ?, ?, ?)";

            $stmt = mysqli_prepare($conn, $sql);

            mysqli_stmt_bind_param(
                $stmt,
                "iiiss",
                $lift_id,
                $passenger_id,
                $seats,
                $pickup_note,
                $status
            );

            if (mysqli_stmt_execute($stmt)) {

                $message = "Request sent successfully! Status: Pending.";

            } else {

                $message = "Unable to send request.";

            }
        }
    }

} catch (mysqli_sql_exception $error) {

    $connected = false;
    $message = "Database is currently unavailable.";

}

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Request a Lift - StudentLift</title>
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
            <a href="login.php">Login</a>
        </nav>
    </header>

    <div class="pageTitle">
        <h1>Request a Lift</h1>
        <p>Enter your details to request a seat.</p>
    </div>

    <div class="formBox">
        <?php if ($message != "") { ?>

            <p class="message">
                <?php echo htmlspecialchars($message); ?>
            </p>

        <?php } ?>

        <?php if ($connected && $lift) { ?>

            <h3>
                <?php echo htmlspecialchars($lift["origin"]); ?>
                to
                <?php echo htmlspecialchars($lift["destination"]); ?>
            </h3>

            <p>
                Available Seats:
                <?php echo $lift["available_seats"]; ?>
            </p>

            <p>
                Price: €
                <?php echo number_format($lift["cost_per_seat"], 2); ?>
                per seat
            </p>

        <?php } ?>

        <form method="POST">

            <label>Full Name</label>

            <select name="passenger_id" required>

                <option value="">Select Student</option>

                <?php if ($connected) { ?>

                    <?php while ($row = mysqli_fetch_assoc($students)) { ?>

                        <option value="<?php echo $row['student_id']; ?>">

                            <?php echo htmlspecialchars(
                                $row['first_name'] . " " . $row['last_name']
                            ); ?>

                        </option>

                    <?php } ?>

                <?php } ?>

            </select>

            <label>Pickup Location and Additional Information</label>

            <textarea name="pickup" rows="4" maxlength="200"
                placeholder="Enter your pickup location and any message for the driver" required></textarea>

            <label>Number of Seats</label>

            <select name="seats" required>

                <option value="">Select Number of Seats</option>

                <?php if ($connected && $lift) { ?>

                    <?php for ($i = 1; $i <= $lift["available_seats"]; $i++) { ?>

                        <option value="<?php echo $i; ?>">
                            <?php echo $i; ?> Seat(s)
                        </option>

                    <?php } ?>

                <?php } ?>

            </select>
            
            <button type="submit" class="button" <?php if (!$connected || !$lift)
                echo "disabled"; ?>>

                Send Request

            </button>

        </form>

        <p>
            <a href="viewLifts.php">Back to Available Lifts</a>
        </p>

    </div>

    <footer>
        <h3>StudentLift</h3>
        <p>Made for students, by students.</p>
        <p>Copyright 2026 StudentLift</p>
    </footer>

</body>

</html>