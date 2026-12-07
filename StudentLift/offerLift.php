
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

        <form method="POST">

            <label>Starting Location</label>
            <input type="text" name="start_location"
                placeholder="e.g. Naas" required>

            <label>Destination</label>
            <input type="text" name="destination"
                placeholder="e.g. TU Dublin" required>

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
            <input type="number" name="cost"
                min="0" step="0.50"
                placeholder="e.g. 5.00" required>

            <label>Additional Information</label>
            <textarea name="details" rows="4"
                placeholder="Enter any extra journey details">
            </textarea>

            <button type="submit" class="button">
                Offer Lift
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
