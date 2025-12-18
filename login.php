<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - NoteSquare</title>
    <link rel="stylesheet" href="style_2.css"/>
    
  <link rel="icon" type="image/x-icon" href="Images/favicon.jpg">
</head>
<body>
    <div class="login-container">
        <h2>Welcome Back</h2>
        <p>Login to your NoteSquare account</p>

        <form action="login_process.php" method="POST">

            <div class="input-group">
                <label>Email or Username</label>
                <input type="text" name="identifier" required>
            </div>

            <div class="input-group">
                <label>Password</label>
                <input type="password" name="password" required>
            </div>
            <!-- Display error -->
            <?php 
                    if (isset($_GET['error'])) {
                        echo "<p class='error-message' style='color:red;'>". $_GET['error'] ."</p>";
                    }
                    if (isset($_GET['success'])) {
                        echo "<p class='success-message' style='color:red;'>". $_GET['success'] ."</p>";
                    }
            ?>
            <button type="submit" class="btn">Login</button>

            <div class="additional-links">
                <p><a href="forgot_password.php">Forgot Password?</a></p>
                <p>Don't have an account? <a href="register.php">Register</a></p>
            </div>
        </form>
    </div>

</body>
</html>
