<?php require __DIR__ . "/auth.php"; ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - StudentLift</title>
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
            <a href="login.php">Login</a>
            <a href="register.php">Register</a>
        </nav>
    </header>

    <div class="pageTitle">
        <h1>Create an Account</h1>
        <p>Join our StudentLift community.</p>
    </div>

    <div class="formBox">

        <form method="POST">
            <?php if ($authError !== "") { ?>
                <p role="alert"><?php echo htmlspecialchars($authError); ?></p>
            <?php } ?>

            <label>University number</label>
            <input name="university_number" maxlength="20" required>

            <label>Full Name</label>
            <input type="text" name="name"
                placeholder="Enter your full name" required>

            <label>Student Email</label>
            <input type="email" name="email"
                placeholder="Enter your email" required>

            <label>Phone Number</label>
            <input type="tel" name="phone"
                placeholder="Enter your phone number" required>

            <label>Password</label>
            <input type="password" name="password"
                placeholder="Create a password"
                minlength="8" required>

            <label>Account Type</label>
            <input name="license_plate" maxlength="20" placeholder="Registration plate (drivers)" aria-label="Registration plate">
            <select name="is_driver">
                <option value="0">Passenger</option>
                <option value="1">Driver</option>
            </select>

            <button type="submit" class="button">
                Register
            </button>

        </form>

        <p>
            Already have an account?
            <a href="login.php">Login here</a>
        </p>

    </div>

    <footer>
        <h3>StudentLift</h3>
        <p>Made for students, by students.</p>
        <p>Copyright 2026 StudentLift</p>
    </footer>

</body>

</html>
