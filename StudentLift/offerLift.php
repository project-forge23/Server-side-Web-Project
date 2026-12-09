<?php

session_start();
$studentId = (int) ($_SESSION['student_id'] ?? 0);
if ($studentId < 1) {
    header('Location: login.php');
    exit;
}


$message = "";
$connected = false;

try {

    require_once __DIR__ . "/../db_connect.php";

    $drivers = mysqli_query(
        $conn,
        "SELECT student_id, first_name, last_name, license_plate
         FROM students
         WHERE student_id = {$studentId} AND is_driver = 1 AND license_plate IS NOT NULL"
    );

    $origins = mysqli_query(
        $conn,
        "SELECT DISTINCT origin FROM lifts ORDER BY origin"
    );

    $destinations = mysqli_query(
        $conn,
        "SELECT DISTINCT destination FROM lifts ORDER BY destination"
    );

    $connected = true;

    if ($_SERVER["REQUEST_METHOD"] == "POST") {

        $driver_id = $studentId;
        $origin = $_POST["start_location"];
        $destination = $_POST["destination"];

        $departure_datetime = $_POST["departure_date"]
            . " " . $_POST["departure_time"] . ":00";

        $available_seats = (int) $_POST["seats"];
        $cost_per_seat = (float) $_POST["cost"];
        $notes = $_POST["details"];
        $lift_status = "Scheduled";

        $sql = "INSERT INTO lifts
            (driver_id, origin, destination, departure_datetime,
            available_seats, cost_per_seat, lift_status, notes)
            SELECT student_id, ?, ?, ?, ?, ?, ?, ?
            FROM students
            WHERE student_id = ? AND is_driver = 1";

        $stmt = mysqli_prepare($conn, $sql);

        mysqli_stmt_bind_param(
            $stmt,
            "sssidssi",
            $origin,
            $destination,
            $departure_datetime,
            $available_seats,
            $cost_per_seat,
            $lift_status,
            $notes,
            $driver_id
        );

        if (
            mysqli_stmt_execute($stmt)
            && mysqli_stmt_affected_rows($stmt) == 1
        ) {

            $message = "Lift offered successfully!";

        } else {

            $message = "Unable to save lift.";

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
    <title>Offer a Lift - StudentLift</title>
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
        <h1>Offer a Lift</h1>
        <p>Share your journey with other students.</p>
    </div>

    <div class="formBox">

        <?php if ($message != "") { ?>

            <p class="message">
                <?php echo htmlspecialchars($message); ?>
            </p>

        <?php } ?>

        <form method="POST">

            <label>Driver ID (Licence Plate)</label>

            <select name="driver_id" required>

                <option value="">Select Driver</option>

                <?php if ($connected) { ?>

                    <?php while ($row = mysqli_fetch_assoc($drivers)) { ?>

                        <option value="<?php echo $row['student_id']; ?>">

                            <?php echo htmlspecialchars(
                                $row['license_plate'] . " - " .
                                $row['first_name'] . " " .
                                $row['last_name']
                            ); ?>

                        </option>

                    <?php } ?>

                <?php } ?>

            </select>


            <label>Starting Location</label>

            <select name="start_location" required>

                <option value="">Select Starting Location</option>

                <?php if ($connected) { ?>

                    <?php while ($row = mysqli_fetch_assoc($origins)) { ?>

                        <option value="<?php echo htmlspecialchars($row['origin']); ?>">

                            <?php echo htmlspecialchars($row['origin']); ?>

                        </option>

                    <?php } ?>

                <?php } ?>

            </select>

            <label>Destination</label>

            <select name="destination" required>

                <option value="">Select Destination</option>

                <?php if ($connected) { ?>

                    <?php while ($row = mysqli_fetch_assoc($destinations)) { ?>

                        <option value="<?php echo htmlspecialchars($row['destination']); ?>">

                            <?php echo htmlspecialchars($row['destination']); ?>

                        </option>

                    <?php } ?>

                <?php } ?>

            </select>

            <label>Departure Date</label>
            <input type="date" name="departure_date" required>

            <label>Departure Time</label>
            <input type="time" name="departure_time" required>

            <label>Available Seats</label>
            <select name="seats">
                <option value="1">1 Seat</option>
                <option value="2">2 Seats</option>
                <option value="3">3 Seats</option>
                <option value="4">4 Seats</option>
            </select>

            <label>Price Per Seat (€)</label>
            <input type="number" name="cost" min="0" step="0.50" placeholder="e.g. 5.00" required>

            <label>Additional Information</label>
            <textarea name="details" rows="4" placeholder="Enter any extra journey details">
            </textarea>

            <button type="submit" class="button" <?php if (!$connected) {
                echo "disabled";
            } ?>>

                Offer a Lift

            </button>

        </form>

    </div>

    <footer>
        <h3>StudentLift</h3>
        <p>Made for students, by students.</p>
        <p>Copyright 2026 StudentLift</p>
    </footer>

</body>

</html>