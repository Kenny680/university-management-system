<?php
session_start();
include "connection.php";

// Check if user is logged in
if (!isset($_SESSION['email'])) {
    header("Location: login.php");
    exit();
}

$success = '';
$error = '';

if (isset($_POST['save'])) {
    $code = mysqli_real_escape_string($conn, $_POST['code']);
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $credits = mysqli_real_escape_string($conn, $_POST['credits']);

    // Check if course code already exists
    $check = mysqli_query($conn, "SELECT * FROM course WHERE courseCode='$code'");
    if (mysqli_num_rows($check) > 0) {
        $error = "Course code already exists!";
    } else {
        $sql = "INSERT INTO course(courseCode, courseName, credits)
                VALUES('$code', '$name', '$credits')";
        
        if (mysqli_query($conn, $sql)) {
            $success = "Course Added Successfully!";
        } else {
            $error = "Error: " . mysqli_error($conn);
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Course - University of Nepal</title>
    <link rel="stylesheet" href="css\add_course$stud.css">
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
                        <li><a href="view_students.php">Students</a></li>
                        <li><a href="view_courses.php">Courses</a></li>
                        <li><a href="index.php#contact">Contact</a></li>
                    </ul>
                </nav>
                <div class="auth-buttons">
                    <?php if (isset($_SESSION['username'])): ?>
                        <span class="welcome">Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?></span>
                        <a href="logout.php" class="btn btn-outline">Logout</a>
                    <?php else: ?>
                        <a href="login.php" class="btn btn-outline">Login</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </header>

    <!-- Page Header -->
    <section class="page-header">
        <div class="container">
            <h1>Add New Course</h1>
            <p>Create a new course in the university curriculum</p>
        </div>
    </section>

    <!-- Main Content -->
    <section class="form-section">
        <div class="container">
            <div class="form-layout">
                <!-- Left Side - Information -->
                <div class="form-info">
                    <div class="info-card">
                        <h3> Course Management</h3>
                        <p>Add new courses to the university curriculum. Each course requires a unique course code.</p>
                    </div>

                    <div class="info-card">
                        <h3> Course Code Format</h3>
                        <ul class="info-list">
                            <li><strong>CS101:</strong> Computer Science - Introduction</li>
                            <li><strong>MATH201:</strong> Mathematics - Advanced Level</li>
                            <li><strong>ENG101:</strong> Engineering - Foundation Course</li>
                            <li><strong>BUS301:</strong> Business - Advanced Management</li>
                        </ul>
                        <p><small>Use department prefix + level number</small></p>
                    </div>

                    <div class="info-card">
                        <h3> Credit System</h3>
                        <ul class="info-list">
                            <li><strong>1-2 Credits:</strong> Lab/Workshop courses</li>
                            <li><strong>3 Credits:</strong> Standard lecture courses</li>
                            <li><strong>4 Credits:</strong> Major core courses</li>
                            <li><strong>6+ Credits:</strong> Project/Thesis work</li>
                        </ul>
                    </div>

                    <div class="info-card">
                        <h3> Popular Course Categories</h3>
                        <div class="category-grid">
                            <div class="category-item"> Computer Science</div>
                            <div class="category-item"> Engineering</div>
                            <div class="category-item"> Business</div>
                            <div class="category-item"> Sciences</div>
                            <div class="category-item"> Humanities</div>
                            <div class="category-item"> Law</div>
                        </div>
                    </div>

                    <div class="info-card stats-card">
                        <h3> Course Statistics</h3>
                        <?php
                        $total_courses = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM course"))['count'];
                        $avg_credits = mysqli_fetch_assoc(mysqli_query($conn, "SELECT AVG(credits) as avg FROM course"))['avg'];
                        ?>
                        <div class="stat-row">
                            <span>Total Courses:</span>
                            <strong><?php echo $total_courses; ?></strong>
                        </div>
                        <div class="stat-row">
                            <span>Average Credits:</span>
                            <strong><?php echo number_format($avg_credits, 1); ?></strong>
                        </div>
                    </div>
                </div>

                <!-- Right Side - Form -->
                <div class="form-container">
                    <div class="form-card">
                        <h2>Course Registration Form</h2>

                        <?php if ($success): ?>
                            <div class="alert alert-success">
                                <span class="alert-icon">✓</span>
                                <span><?php echo $success; ?></span>
                            </div>
                        <?php endif; ?>

                        <?php if ($error): ?>
                            <div class="alert alert-error">
                                <span class="alert-icon">⚠️</span>
                                <span><?php echo $error; ?></span>
                            </div>
                        <?php endif; ?>

                        <form method="POST" class="data-form">
                            <div class="form-section-title">Course Details</div>
                            
                            <div class="form-group">
                                <label for="code">Course Code <span class="required">*</span></label>
                                <input type="text" id="code" name="code" placeholder="e.g., CS101, MATH201" required pattern="[A-Z]{2,4}[0-9]{3}" title="Format: 2-4 uppercase letters followed by 3 digits">
                                <small class="form-hint">Use format: DEPT + NUMBER (e.g., CS101)</small>
                            </div>

                            <div class="form-group">
                                <label for="name">Course Name <span class="required">*</span></label>
                                <input type="text" id="name" name="name" placeholder="e.g., Introduction to Computer Science" required>
                                <small class="form-hint">Enter the full course title</small>
                            </div>

                            <div class="form-group">
                                <label for="credits">Credit <span class="required">*</span></label>
                                <input type="number" id="credits" name="credits" min="1" max="200" placeholder="120" required>
                                <small class="form-hint">Standard courses are in credits</small>
                            </div>

                            <div class="info-box">
                                <strong>ℹ️ Note:</strong> Make sure the course code is unique and follows the department naming convention. Contact the academic office if you need assistance with course codes.
                            </div>

                            <div class="form-actions">
                                <button type="submit" name="save" class="btn btn-primary">
                                    <span>Save</span> 
                                </button>
                                <button type="button" onclick="window.location.href='view_courses.php'" class="btn btn-outline">
                                    <span></span> View All Courses
                                </button>
                                <button type="button" onclick="window.location.href='index.php'" class="btn btn-secondary">
                                    <span>Back</span> 
                                </button>
                            </div>
                        </form>

                        <!-- Example Courses -->
                        <div class="example-section">
                            <h3> Example Courses</h3>
                            <div class="example-grid">
                                <div class="example-item">
                                    <strong>CS101</strong>
                                    <span>Intro to Programming</span>
                                    <span class="credits-badge">3 Credits</span>
                                </div>
                                <div class="example-item">
                                    <strong>MATH201</strong>
                                    <span>Calculus II</span>
                                    <span class="credits-badge">4 Credits</span>
                                </div>
                                <div class="example-item">
                                    <strong>ENG301</strong>
                                    <span>Structural Analysis</span>
                                    <span class="credits-badge">3 Credits</span>
                                </div>
                                <div class="example-item">
                                    <strong>BUS202</strong>
                                    <span>Marketing Management</span>
                                    <span class="credits-badge">3 Credits</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="footer-grid">
                <div class="footer-col">
                    <h4>University of Nepal</h4>
                    <p>Committed to excellence in teaching, research, and community service.</p>
                </div>
                <div class="footer-col">
                    <h4>Quick Links</h4>
                    <ul>
                        <li><a href="index.php">Home</a></li>
                        <li><a href="view_students.php">Students</a></li>
                        <li><a href="view_courses.php">Courses</a></li>
                        <li><a href="index.php#contact">Contact</a></li>
                    </ul>
                </div>
                <div class="footer-col">
                    <h4>Management</h4>
                    <ul>
                        <li><a href="add_student.php">Add Student</a></li>
                        <li><a href="add_course.php">Add Course</a></li>
                        <li><a href="enroll_student.php">Enroll Student</a></li>
                    </ul>
                </div>
                <div class="footer-col">
                    <h4>Contact</h4>
                    <p>Kathmandu, Nepal<br>info@universitynepal.edu.np</p>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; 2026 University of Nepal. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <script src="css/animations.js"></script>
</body>
</html>