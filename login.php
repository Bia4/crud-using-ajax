<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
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

<div class="auth-container" style="margin-top: 2rem; margin-bottom: 2rem;">
    <h2>Login</h2>
    <p class="auth-subtitle">Access your manager dashboard</p>

    <form action="authenticate.php" method="POST">
        <div class="form-group">
            <label for="email">Email Address</label>
            <input type="email" id="email" name="email" placeholder="e.g., alex@company.com" required>
        </div>

        <div class="form-group">
            <label for="password">Password</label>
            <input type="password" id="password" name="password" placeholder="••••••••" required>
        </div>

        <button type="submit" class="auth-btn">Sign In</button>
    </form>
    
    <a href="signup.php" class="auth-footer-link">Don't have an account? Create one</a>
</div>

<footer class="site-footer" style="position: fixed; bottom: 0; left: 0; width: 100%;">
    <p>&copy; <?php echo date("Y"); ?> EmployeeHub. All rights reserved.</p>
</footer>

</body>
</html>