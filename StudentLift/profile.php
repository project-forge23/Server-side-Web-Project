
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
        <p>View and update your personal details.</p>
    </div>

    <div class="formBox">

        <div class="profileIcon">
            👤
        </div>

        <h2 class="profileName">Student Account</h2>

        <form method="POST">

            <label>Full Name</label>
            <input type="text" name="name"
                placeholder="Enter your full name" required>

            <label>Email Address</label>
            <input type="email" name="email"
                placeholder="Enter your email" required>

            <label>Phone Number</label>
            <input type="tel" name="phone"
                placeholder="Enter your phone number" required>

            <label>Account Type</label>
            <select name="is_driver">
                <option value="0">Passenger</option>
                <option value="1">Driver</option>
            </select>

            <button type="submit" class="button">
                Update Profile
            </button>

        </form>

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
