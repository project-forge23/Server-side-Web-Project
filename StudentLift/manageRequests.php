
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


    <div class="liftCard">

        <h2>Lift Request</h2>

        <p><strong>Passenger:</strong> Emma</p>
        <p><strong>Journey:</strong> Naas to TU Dublin</p>
        <p><strong>Date:</strong> 8 December 2026</p>
        <p><strong>Pickup Location:</strong> Naas Town Centre</p>
        <p><strong>Seats Requested:</strong> 1</p>
        <p><strong>Message:</strong> I can meet at the bus stop.</p>

        <p class="status pending">Pending</p>

        <form method="POST">

            <input type="hidden" name="booking_id" value="1">

            <button type="submit" name="status"
                value="Approved" class="button">
                Approve
            </button>

            <button type="submit" name="status"
                value="Rejected" class="rejectButton">
                Reject
            </button>

        </form>

    </div>


    <div class="liftCard">

        <h2>Lift Request</h2>

        <p><strong>Passenger:</strong> Alex</p>
        <p><strong>Journey:</strong> Naas to TU Dublin</p>
        <p><strong>Date:</strong> 8 December 2026</p>
        <p><strong>Pickup Location:</strong> Naas Main Street</p>
        <p><strong>Seats Requested:</strong> 2</p>
        <p><strong>Message:</strong> Travelling with a friend.</p>

        <p class="status pending">Pending</p>

        <form method="POST">

            <input type="hidden" name="booking_id" value="2">

            <button type="submit" name="status"
                value="Approved" class="button">
                Approve
            </button>

            <button type="submit" name="status"
                value="Rejected" class="rejectButton">
                Reject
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
