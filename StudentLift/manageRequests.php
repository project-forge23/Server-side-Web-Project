<?php

session_start();

$message = "";
$connected = false;
$transaction = false;

$driver_id = (int) ($_SESSION["student_id"] ?? 0);

if (empty($_SESSION["request_token"])) {
    $_SESSION["request_token"] = bin2hex(random_bytes(32));
}

try {

    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

    require_once __DIR__ . "/../db_connect.php";

    if ($driver_id == 0) {

        $message = "Please log in to manage requests.";

    } else {

        if ($_SERVER["REQUEST_METHOD"] == "POST") {

            $booking_id = (int) $_POST["booking_id"];
            $status = $_POST["status"];

            if (
                !hash_equals(
                    $_SESSION["request_token"],
                    $_POST["request_token"] ?? ""
                )
            ) {

                $message = "Invalid request.";

            } elseif ($status == "Approved" || $status == "Rejected") {

                mysqli_begin_transaction($conn);
                $transaction = true;


                $sql = "SELECT booking_requests.*, lifts.available_seats,
                        lifts.lift_status
                        FROM booking_requests
                        JOIN lifts
                        ON booking_requests.lift_id = lifts.lift_id
                        WHERE booking_id = ?
                        AND lifts.driver_id = ?
                        AND request_status = 'Pending'
                        FOR UPDATE";

                $stmt = mysqli_prepare($conn, $sql);

                mysqli_stmt_bind_param(
                    $stmt,
                    "ii",
                    $booking_id,
                    $driver_id
                );

                mysqli_stmt_execute($stmt);

                $result = mysqli_stmt_get_result($stmt);
                $booking = mysqli_fetch_assoc($result);

                if (!$booking) {

                    $message = "Request is no longer available.";

                } elseif (
                    $status == "Approved" &&
                    ($booking["seats_requested"] < 1 ||
                        $booking["seats_requested"] > $booking["available_seats"] ||
                        $booking["lift_status"] != "Scheduled")
                ) {

                    $message = "Not enough seats or lift unavailable.";

                } else {


                    if ($status == "Approved") {

                        $remaining = $booking["available_seats"]
                            - $booking["seats_requested"];

                        $lift_status = "Scheduled";

                        if ($remaining == 0) {
                            $lift_status = "Full";
                        }

                        $sql = "UPDATE lifts
                                SET available_seats = ?,
                                lift_status = ?
                                WHERE lift_id = ?";

                        $stmt = mysqli_prepare($conn, $sql);

                        mysqli_stmt_bind_param(
                            $stmt,
                            "isi",
                            $remaining,
                            $lift_status,
                            $booking["lift_id"]
                        );

                        mysqli_stmt_execute($stmt);
                    }


                    $sql = "UPDATE booking_requests
                            SET request_status = ?
                            WHERE booking_id = ?";

                    $stmt = mysqli_prepare($conn, $sql);

                    mysqli_stmt_bind_param(
                        $stmt,
                        "si",
                        $status,
                        $booking_id
                    );

                    mysqli_stmt_execute($stmt);

                    $message = "Request " . strtolower($status)
                        . " successfully!";
                }

                mysqli_commit($conn);
                $transaction = false;
            }
        }

        $sql = "SELECT booking_requests.*, lifts.origin,
                lifts.destination, lifts.departure_datetime,
                students.first_name, students.last_name

                FROM booking_requests

                JOIN lifts
                ON booking_requests.lift_id = lifts.lift_id

                JOIN students
                ON booking_requests.passenger_id = students.student_id

                WHERE lifts.driver_id = ?

                ORDER BY booking_requests.booking_id DESC";

        $stmt = mysqli_prepare($conn, $sql);

        mysqli_stmt_bind_param($stmt, "i", $driver_id);

        mysqli_stmt_execute($stmt);

        $requests = mysqli_stmt_get_result($stmt);

        $connected = true;
    }

} catch (mysqli_sql_exception $error) {

    if ($transaction) {
        mysqli_rollback($conn);
    }

    $connected = false;
    $message = "Database is currently unavailable.";

}

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Requests - StudentLift</title>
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
            <a href="manageRequests.php">Manage Requests</a>
            <a href="profile.php">Profile</a>
        </nav>
    </header>

    <div class="pageTitle">
        <h1>Manage Requests</h1>
        <p>View and manage requests from passengers.</p>
    </div>

    <?php if ($message != "") { ?>

        <div class="liftCard">
            <p class="message">
                <?php echo htmlspecialchars($message); ?>
            </p>
        </div>

    <?php } ?>

    <?php if ($connected) { ?>

        <?php if (mysqli_num_rows($requests) == 0) { ?>

            <div class="liftCard">
                <p>No booking requests found.</p>
            </div>

        <?php } ?>

        <?php while ($row = mysqli_fetch_assoc($requests)) { ?>

            <div class="liftCard">

                <h2>Lift Request</h2>

                <p><strong>Passenger:</strong>
                    <?php echo htmlspecialchars(
                        $row["first_name"] . " " . $row["last_name"]
                    ); ?>
                </p>

                <p><strong>Journey:</strong>
                    <?php echo htmlspecialchars($row["origin"]); ?>
                    to
                    <?php echo htmlspecialchars($row["destination"]); ?>
                </p>

                <p><strong>Date:</strong>
                    <?php echo date(
                        "d F Y",
                        strtotime($row["departure_datetime"])
                    ); ?>
                </p>

                <p><strong>Pickup Information:</strong>
                    <?php echo htmlspecialchars($row["pickup_note"] ?? ""); ?>
                </p>

                <p><strong>Seats Requested:</strong>
                    <?php echo $row["seats_requested"]; ?>
                </p>

                <p class="status <?php echo htmlspecialchars(
                    strtolower($row["request_status"])
                ); ?>">

                    <?php echo htmlspecialchars($row["request_status"]); ?>

                </p>

                <?php if ($row["request_status"] == "Pending") { ?>

                    <form method="POST">

                        <input type="hidden" name="booking_id" value="<?php echo $row['booking_id']; ?>">

                        <input type="hidden" name="request_token" value="<?php echo $_SESSION['request_token']; ?>">

                        <button type="submit" name="status" value="Approved" class="button">
                            Approve
                        </button>

                        <button type="submit" name="status" value="Rejected" class="rejectButton">
                            Reject
                        </button>

                    </form>

                <?php } ?>

            </div>

        <?php } ?>

    <?php } ?>




    <footer>
        <h3>StudentLift</h3>
        <p>Made for students, by students.</p>
        <p>Copyright 2026 StudentLift</p>
    </footer>

</body>

</html>