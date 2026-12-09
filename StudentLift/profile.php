<?php
session_start();
$studentId = (int) ($_SESSION['student_id'] ?? 0);
if ($studentId < 1) {
    header('Location: login.php');
    exit;
}

$student = null;
try {
    require_once __DIR__ . '/../db_connect.php';
    $stmt = mysqli_prepare($conn, 'SELECT first_name, last_name, email, phone_number, is_driver
        FROM students WHERE student_id = ?');
    mysqli_stmt_bind_param($stmt, 'i', $studentId);
    mysqli_stmt_execute($stmt);
    $student = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
} catch (mysqli_sql_exception $error) {
    error_log($error->getMessage());
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Profile - StudentLift</title>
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
            <a href="manageRequests.php">Manage Requests</a>
            <a href="logout.php">Logout</a>
        </nav>
    </header>

    <div class="pageTitle">
        <h1>My Profile</h1>
        <p>View your personal details.</p>
    </div>

    <div class="formBox">

        <h2 class="profileName">Student Account</h2>
        <?php if ($student) { ?>
            <p><strong>Name:</strong> <?= htmlspecialchars($student['first_name'] . ' ' . $student['last_name']) ?></p>
            <p><strong>Email:</strong> <?= htmlspecialchars($student['email']) ?></p>
            <p><strong>Phone:</strong> <?= htmlspecialchars($student['phone_number']) ?></p>
            <p><strong>Account type:</strong> <?= $student['is_driver'] ? 'Driver' : 'Passenger' ?></p>
        <?php } else { ?>
            <p>Profile details are unavailable.</p>
        <?php } ?>

        <div class="profileLinks">

            <a href="bookings.php">View My Bookings</a>

            <a href="manageRequests.php">Manage Requests</a>

        </div>

    </div>

    <footer>
        <h3>StudentLift</h3>
        <p>Made for students, by students.</p>
        <p>Copyright 2026 StudentLift</p>
    </footer>

</body>

</html>
