<?php require __DIR__ . "/auth.php"; ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - StudentLift</title>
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
        <h1>Welcome Back</h1>
        <p>Login to your StudentLift account.</p>
    </div>

    <div class="formBox">

        <form method="POST">
            <?php if ($authError !== "") { ?>
                <p role="alert"><?php echo htmlspecialchars($authError); ?></p>
            <?php } ?>

            <label>Email Address</label>
            <input type="email" name="email"
                placeholder="Enter your email" required>

            <label>Password</label>
            <input type="password" name="password"
                placeholder="Enter your password" required>

            <button type="submit" class="button">
                Login
            </button>

        </form>

        <p>
            Don't have an account?
            <a href="register.php">Register here</a>
        </p>

    </div>

    <footer>
        <h3>StudentLift</h3>
        <p>Made for students, by students.</p>
        <p>Copyright 2026 StudentLift</p>
    </footer>

</body>

</html>
