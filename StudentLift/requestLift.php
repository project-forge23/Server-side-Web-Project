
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

        <form method="POST">

            <label>Full Name</label>
            <input type="text" name="name"
                placeholder="Enter your name" required>

            <label>Pickup Location</label>
            <input type="text" name="pickup"
                placeholder="Enter your pickup location" required>

            <label>Number of Seats</label>
            <select name="seats">
                <option value="1">1 Seat</option>
                <option value="2">2 Seats</option>
                <option value="3">3 Seats</option>
                <option value="4">4 Seats</option>
            </select>

            <label>Message to Driver</label>
            <textarea name="message" rows="4"
                placeholder="Enter a message for the driver"></textarea>

            <button type="submit" class="button">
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
