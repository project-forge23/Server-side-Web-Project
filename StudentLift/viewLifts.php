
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
            <input type="text" name="start_location"
                placeholder="Where are you travelling from?">

            <label>Destination</label>
            <input type="text" name="destination"
                placeholder="Where are you travelling to?">

            <label>Travel Date</label>
            <input type="date" name="departure_date">

            <button type="submit" class="button">
                Search Lifts
            </button>

        </form>

    </div>


    <div class="liftCard">

        <h2>Naas to TU Dublin</h2>

        <p><strong>Driver:</strong> John</p>
        <p><strong>Date:</strong> 8 December 2026</p>
        <p><strong>Time:</strong> 08:00 AM</p>
        <p><strong>Available Seats:</strong> 3</p>

        <p class="price">€5.00 per seat</p>

        <a href="requestLift.php?lift_id=1" class="button">
            Request a Lift
        </a>

    </div>


    <div class="liftCard">

        <h2>Trim to TU Dublin</h2>

        <p><strong>Driver:</strong> Sarah</p>
        <p><strong>Date:</strong> 8 December 2026</p>
        <p><strong>Time:</strong> 09:00 AM</p>
        <p><strong>Available Seats:</strong> 2</p>

        <p class="price">€4.00 per seat</p>

        <a href="requestLift.php?lift_id=2" class="button">
            Request a Lift
        </a>

    </div>


    <div class="liftCard">

        <h2>Blanchardstown to TU Dublin</h2>

        <p><strong>Driver:</strong> Mark</p>
        <p><strong>Date:</strong> 9 December 2026</p>
        <p><strong>Time:</strong> 10:00 AM</p>
        <p><strong>Available Seats:</strong> 1</p>

        <p class="price">€3.00 per seat</p>

        <a href="requestLift.php?lift_id=3" class="button">
            Request a Lift
        </a>

    </div>

    <footer>
        <h3>StudentLift</h3>
        <p>Made for students, by students.</p>
        <p>Copyright 2026 StudentLift</p>
    </footer>

</body>

</html>
