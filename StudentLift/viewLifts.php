<?php

$message = "";
$connected = false;

$origin = $_GET["start_location"] ?? "";
$destination = $_GET["destination"] ?? "";
$date = $_GET["departure_date"] ?? "";

try {

    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

    require_once __DIR__ . "/../db_connect.php";


    $origins = mysqli_query($conn,
        "SELECT DISTINCT origin FROM lifts ORDER BY origin");


    $destinations = mysqli_query($conn,
        "SELECT DISTINCT destination FROM lifts ORDER BY destination");


    $sql = "SELECT lifts.*, students.first_name, students.last_name
            FROM lifts
            JOIN students
            ON lifts.driver_id = students.student_id
            WHERE lifts.available_seats > 0
            AND lifts.lift_status = 'Scheduled'
            AND lifts.origin LIKE ?
            AND lifts.destination LIKE ?
            AND DATE(lifts.departure_datetime) LIKE ?
            ORDER BY lifts.departure_datetime";

    $searchOrigin = "%" . $origin . "%";
    $searchDestination = "%" . $destination . "%";
    $searchDate = "%" . $date . "%";

    $stmt = mysqli_prepare($conn, $sql);

    mysqli_stmt_bind_param($stmt, "sss",
        $searchOrigin,
        $searchDestination,
        $searchDate
    );

    mysqli_stmt_execute($stmt);

    $lifts = mysqli_stmt_get_result($stmt);

    $connected = true;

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
    <title>Find a Lift - StudentLift</title>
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
        <h1>Find a Lift</h1>
        <p>Browse available journeys and request a seat.</p>
    </div>


    <div class="searchBox">

        <form method="GET">

            <label>Starting Location</label>

            <select name="start_location">

                <option value="">All Starting Locations</option>

                <?php if ($connected) { ?>

                    <?php while ($row = mysqli_fetch_assoc($origins)) { ?>

                        <option value="<?php echo htmlspecialchars($row['origin']); ?>" <?php if ($origin == $row['origin'])
                               echo "selected"; ?>>

                            <?php echo htmlspecialchars($row['origin']); ?>

                        </option>

                    <?php } ?>

                <?php } ?>

            </select>

<label>Destination</label>

<select name="destination">

    <option value="">All Destinations</option>

    <?php if ($connected) { ?>

        <?php while ($row = mysqli_fetch_assoc($destinations)) { ?>

            <option value="<?php echo htmlspecialchars($row['destination']); ?>"
                <?php if ($destination == $row['destination']) echo "selected"; ?>>

                <?php echo htmlspecialchars($row['destination']); ?>

            </option>

        <?php } ?>

    <?php } ?>

</select>

            <label>Travel Date</label>
            <input type="date" name="departure_date" value="<?php echo htmlspecialchars($date); ?>">

            <button type="submit" class="button">
                Search Lifts
            </button>

        </form>

    </div>


        <?php if (!$connected) { ?>

            <div class="liftCard">
                <p><?php echo htmlspecialchars($message); ?></p>
            </div>

        <?php } elseif (mysqli_num_rows($lifts) == 0) { ?>

            <div class="liftCard">
                <p>No available lifts found.</p>
            </div>

        <?php } else { ?>

            <?php while ($row = mysqli_fetch_assoc($lifts)) { ?>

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
                        <?php echo date(
                            "d F Y",
                            strtotime($row["departure_datetime"])
                        ); ?>
                    </p>

                    <p><strong>Time:</strong>
                        <?php echo date(
                            "h:i A",
                            strtotime($row["departure_datetime"])
                        ); ?>
                    </p>

                    <p><strong>Available Seats:</strong>
                        <?php echo $row["available_seats"]; ?>
                    </p>

                    <p class="price">
                        €<?php echo number_format($row["cost_per_seat"], 2); ?>
                        per seat
                    </p>

                    <a href="requestLift.php?lift_id=<?php echo $row['lift_id']; ?>" class="button">
                        Request a Lift
                    </a>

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