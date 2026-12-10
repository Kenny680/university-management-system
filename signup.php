<?php
include 'connection.php';

if (isset($_POST['signup'])) {
    $firstname = mysqli_real_escape_string($conn, $_POST['firstname']);
    $lastname  = mysqli_real_escape_string($conn, $_POST['lastname']);
    $email     = mysqli_real_escape_string($conn, $_POST['email']);
    $password  = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    // Check if passwords match
    if ($password !== $confirm_password) {
        $error = "Passwords do not match!";
    } else {
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        // Check if email already exists
        $check_user = "SELECT * FROM users WHERE email='$email'";
        $result = mysqli_query($conn, $check_user);

        if (mysqli_num_rows($result) > 0) {
            $error = "Email already exists!";
        } else {
            $sql = "INSERT INTO users (firstname, lastname, email, password)
                    VALUES ('$firstname', '$lastname', '$email', '$hashed_password')";

            if (mysqli_query($conn, $sql)) {
                $success = "Account created successfully! Redirecting to login...";
                header("refresh:2;url=login.php");
            } else {
                $error = "Error: " . mysqli_error($conn);
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up - University of Nepal</title>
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

    <!-- Signup Section -->
    <section class="auth-section">
        <div class="auth-container">
            <div class="auth-grid">
                <!-- Left Side - Image/Info -->
                <div class="auth-info">
                    <div class="auth-overlay"></div>
                    <div class="auth-content">
                        <h2>Join University of Nepal</h2>
                        <p>Create your account and start your journey towards academic excellence. Access world-class education and unlock your potential.</p>
                        <div class="auth-features">
                            <div class="feature-item">
                                <span class="feature-icon">✓</span>
                                <span>World-Class Programs</span>
                            </div>
                            <div class="feature-item">
                                <span class="feature-icon">✓</span>
                                <span>Expert Faculty</span>
                            </div>
                            <div class="feature-item">
                                <span class="feature-icon">✓</span>
                                <span>Modern Facilities</span>
                            </div>
                            <div class="feature-item">
                                <span class="feature-icon">✓</span>
                                <span>Career Support</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right Side - Signup Form -->
                <div class="auth-form-container">
                    <div class="auth-form-wrapper">
                        <h1>Create Your Account</h1>
                        <p class="auth-subtitle">Fill in your details to get started</p>

                        <?php if (isset($error)): ?>
                            <div class="alert alert-error">
                                <span class="alert-icon">⚠️</span>
                                <span><?php echo $error; ?></span>
                            </div>
                        <?php endif; ?>

                        <?php if (isset($success)): ?>
                            <div class="alert alert-success">
                                <span class="alert-icon">✓</span>
                                <span><?php echo $success; ?></span>
                            </div>
                        <?php endif; ?>

                        <form method="POST" class="auth-form">
                            <div class="form-row">
                                <div class="form-group">
                                    <label for="firstname">First Name</label>
                                    <input type="text" id="firstname" name="firstname" placeholder="Firstname" required>
                                </div>

                                <div class="form-group">
                                    <label for="lastname">Last Name</label>
                                    <input type="text" id="lastname" name="lastname" placeholder="Lastname" required>
                                </div>
                            </div>

                            <div class="form-group">
                                <label for="email">Email Address</label>
                                <input type="email" id="email" name="email" placeholder="email@example.com" required>
                            </div>

                            <div class="form-group">
                                <label for="password">Password</label>
                                <input type="password" id="password" name="password" placeholder="Create a strong password" required minlength="8">
                                <small class="form-hint">Must be at least 8 characters long</small>
                            </div>

                            <div class="form-group">
                                <label for="confirm_password">Confirm Password</label>
                                <input type="password" id="confirm_password" name="confirm_password" placeholder="Re-enter your password" required>
                            </div>

                            <div class="form-options">
                                <label class="checkbox-label">
                                    <input type="checkbox" required>
                                    <span>I agree to the <a href="#" class="inline-link">Terms & Conditions</a></span>
                                </label>
                            </div>

                            <button type="submit" name="signup" class="btn btn-primary btn-full">
                                Create Account
                            </button>
                        </form>

                        <div class="auth-divider">
                            <span>OR</span>
                        </div>

                        <div class="auth-alternative">
                            <p>Already have an account? <a href="login.php" class="auth-link">Login</a></p>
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

    <script src="animations.js"></script>
    <script>
        // Password match validation
        const password = document.getElementById('password');
        const confirmPassword = document.getElementById('confirm_password');

        confirmPassword.addEventListener('input', function() {
            if (password.value !== confirmPassword.value) {
                confirmPassword.setCustomValidity('Passwords do not match');
            } else {
                confirmPassword.setCustomValidity('');
            }
        });

        password.addEventListener('input', function() {
            if (password.value !== confirmPassword.value) {
                confirmPassword.setCustomValidity('Passwords do not match');
            } else {
                confirmPassword.setCustomValidity('');
            }
        });
    </script>
</body>
</html>