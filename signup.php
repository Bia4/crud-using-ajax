<!DOCTYPE html>
<html>
<head>
    <title>Signup</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="auth-page">
    <header class="site-header">
    <nav class="navbar-custom">
        <a href="#" class="navbar-brand-custom"> EmployeeHub</a>
        <ul class="navbar-links">
            <li><a href="login.php">Login</a></li>
            <li><a href="signup.php">Register</a></li>
        </ul>
    </nav>
</header>

<div class="auth-container">
    <h2>Create Account</h2>
    <p class="auth-subtitle">Get started with your tracking system</p>

    <form action="register.php" method="POST">
        <div class="form-group">
            <label for="name">Full Name</label>
            <input type="text" id="name" name="name" placeholder="John Doe" required>
        </div>

        <div class="form-group">
            <label for="email">Email Address</label>
            <input type="email" id="email" name="email" placeholder="john@company.com" required>
        </div>

        <div class="form-group">
            <label for="password">Password</label>
            <input type="password" id="password" name="password" placeholder="Min. 8 characters with mix" required>
        </div>

        <button type="submit" class="auth-btn">Register Account</button>
    </form>

    <a href="login.php" class="auth-footer-link">Already have an account? Log In</a>
</div>

<script src="script.js"></script>
<footer class="site-footer" style="position: fixed; bottom: 0; left: 0; width: 100%;">
    <p>&copy; <?php echo date("Y"); ?> EmployeeHub. All rights reserved.</p>
</footer>
</body>
</html>