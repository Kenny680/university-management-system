<?php
session_start();
include 'connection.php';

$message = '';
$message_type = '';

if (isset($_POST['login'])) {
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE email='$email'";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) == 1) {
        $row = mysqli_fetch_assoc($result);

        if (password_verify($password, $row['password'])) {
            $_SESSION['email'] = $email;
            $_SESSION['username'] = $row['firstname'] . ' ' . $row['lastname'];
            header("Location: index.php");
            exit();
        } else {
            $error = "Invalid password!";
        }
    } else {
        $error = "Email not found!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - University of Nepal</title>
    <link rel="stylesheet" href="css/login_signup.css">
</head>
<body>
    <!-- Header Section -->
    <header class="header">
        <div class="container">
            <div class="header-content">
                <div class="logo">
                    <img src="img\logo.png" alt="University Logo">
                    <div class="logo-text">
                        <h2>University of Nepal</h2>
                        <p>Excellence in Education</p>
                    </div>
                </div>
                <nav class="nav">
                    <ul>
                        <li><a href="index.php">Home</a></li>
                        <li><a href="index.php#about">About Us</a></li>
                        <li><a href="index.php#departments">Departments</a></li>
                        <li><a href="index.php#contact">Contact</a></li>
                    </ul>
                </nav>
                <div class="auth-buttons">
                    <a href="login.php" class="btn btn-outline">Login</a>
                    <a href="signup.php" class="btn btn-primary">Sign Up</a>
                </div>
            </div>
        </div>
    </header>

    <!-- Login Section -->
    <section class="auth-section">
        <div class="auth-container">
            <div class="auth-grid">
                <!-- Left Side - Image/Info -->
                <div class="auth-info">
                    <div class="auth-overlay"></div>
                    <div class="auth-content">
                        <h2>Welcome Back!</h2>
                        <p>Log in to access your student portal, manage courses, and stay connected with the University of Nepal community.</p>
                        <div class="auth-features">
                            <div class="feature-item">
                                <span class="feature-icon">✓</span>
                                <span>Access Student Portal</span>
                            </div>
                            <div class="feature-item">
                                <span class="feature-icon">✓</span>
                                <span>Manage Your Courses</span>
                            </div>
                            <div class="feature-item">
                                <span class="feature-icon">✓</span>
                                <span>Track Your Progress</span>
                            </div>
                            <div class="feature-item">
                                <span class="feature-icon">✓</span>
                                <span>Connect with Faculty</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right Side - Login Form -->
                <div class="auth-form-container">
                    <div class="auth-form-wrapper">
                        <h1>Login to Your Account</h1>
                        <p class="auth-subtitle">Enter your credentials to access your account</p>

                        <?php if (isset($error)): ?>
                            <div class="alert alert-error">
                                <span class="alert-icon">⚠️</span>
                                <span><?php echo $error; ?></span>
                            </div>
                        <?php endif; ?>

                        <form method="POST" class="auth-form">
                            <div class="form-group">
                                <label for="email">Email Address</label>
                                <input type="email" id="email" name="email" placeholder="your.email@example.com" required>
                            </div>

                            <div class="form-group">
                                <label for="password">Password</label>
                                <input type="password" id="password" name="password" placeholder="Enter your password" required>
                            </div>

                            <div class="form-options">
                                <label class="checkbox-label">
                                    <input type="checkbox" name="remember">
                                    <span>Remember me</span>
                                </label>
                                <a href="#" class="forgot-link">Forgot Password?</a>
                            </div>

                            <button type="submit" name="login" class="btn btn-primary btn-full">
                                Login
                            </button>
                        </form>

                        <div class="auth-divider">
                            <span>OR</span>
                        </div>

                        <div class="auth-alternative">
                            <p>Don't have an account? <a href="signup.php" class="auth-link">Sign Up</a></p>
                        </div>

                        <div class="auth-footer">
                            <a href="index.php">← Back to Home</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer-minimal">
        <div class="container">
            <p>&copy; 2026 University of Nepal. All rights reserved.</p>
        </div>
    </footer>

    <script src="css/animations.js"></script>
</body>
</html>