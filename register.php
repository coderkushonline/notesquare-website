<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - NoteSquare</title>
    <link rel= "stylesheet" href="style_2.css"/>

  <link rel="icon" type="image/x-icon" href="Images/favicon.jpg">
</head>
<body>
    <div class="register-container">
        <h2>Create an Account</h2>
        <p>Join NoteSquare and start sharing notes!</p>

        <!-- Display error/success -->
        <?php 
            if (isset($_GET['error'])) {
                echo "<p class='error-message' style='color:red; margin-bottom: 15px;'>". htmlspecialchars($_GET['error']) ."</p>";
            }
            if (isset($_GET['success'])) {
                echo "<p class='success-message' style='color:green; margin-bottom: 15px;'>". htmlspecialchars($_GET['success']) ."</p>";
            }
        ?>

        <form action="register_process.php" method="POST">

            <div class="input-group">
                <label>Full Name</label>
                <input type="text" name="fullname" required>
            </div>

            <div class="input-group">
                <label>Email Address</label>
                <input type="email" name="email" required>
            </div>

            <div class="input-group">
                <label>Username</label>
                <input type="text" name="username" required>
            </div>

            <div class="input-group">
                <label>Password</label>
                <input type="password" name="password" required>
            </div>

            <div class="input-group">
                <label>Confirm Password</label>
                <input type="password" name="confirm_password" required>
            </div>

            <button type="submit" class="btn">Register</button>

            <div class="login-link">
                Already have an account? <a href="login.php">Login here</a>
            </div>
        </form>
    </div>

</body>
</html>
