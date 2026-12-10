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
    $firstName = mysqli_real_escape_string($conn, $_POST['firstName']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $dob = mysqli_real_escape_string($conn, $_POST['dob']);
    $enrollDate = mysqli_real_escape_string($conn, $_POST['enrollDate']);
    $deptID = mysqli_real_escape_string($conn, $_POST['deptID']);
    $gpa = mysqli_real_escape_string($conn, $_POST['gpa']);
    $status = mysqli_real_escape_string($conn, $_POST['status']);

    $sql = "INSERT INTO student(firstName, phone, dateOfBirth, enrollmentDate, departmentID, currentGPA, academicStatus)
            VALUES('$firstName', '$phone', '$dob', '$enrollDate', '$deptID', '$gpa', '$status')";
    
    if (mysqli_query($conn, $sql)) {
        $success = "Student Added Successfully!";
    } else {
        $error = "Error: " . mysqli_error($conn);
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Student - University of Nepal</title>
    <link rel="stylesheet" href="css/add_course$stud.css">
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
            <h1>Add New Student</h1>
            <p>Register a new student to the university system</p>
        </div>
    </section>

    <!-- Main Content -->
    <section class="form-section">
        <div class="container">
            <div class="form-layout">
                <!-- Left Side - Information -->
                <div class="form-info">
                    <div class="info-card">
                        <h3> Student Registration</h3>
                        <p>Please fill out all required fields to register a new student in our system.</p>
                    </div>

                    <div class="info-card">
                        <h3> Required Information</h3>
                        <ul class="info-list">
                            <li><strong>Personal Details:</strong> Full name, date of birth, contact number</li>
                            <li><strong>Academic Info:</strong> Department, enrollment date, academic status</li>
                            <li><strong>Performance:</strong> Current GPA (0.0 - 4.0 scale)</li>
                        </ul>
                    </div>

                    <div class="info-card">
                        <h3> Academic Status Guide</h3>
                        <ul class="info-list">
                            <li><strong>Active:</strong> Currently enrolled and attending classes</li>
                            <li><strong>On Leave:</strong> Temporarily away from studies</li>
                            <li><strong>Probation:</strong> Under academic review</li>
                            <li><strong>Graduated:</strong> Completed degree requirements</li>
                        </ul>
                    </div>

                    <div class="info-card stats-card">
                        <h3> Current Statistics</h3>
                        <?php
                        $total_students = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM student"))['count'];
                        $active_students = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM student WHERE academicStatus='Active'"))['count'];
                        ?>
                        <div class="stat-row">
                            <span>Total Students:</span>
                            <strong><?php echo $total_students; ?></strong>
                        </div>
                        <div class="stat-row">
                            <span>Active Students:</span>
                            <strong><?php echo $active_students; ?></strong>
                        </div>
                    </div>
                </div>

                <!-- Right Side - Form -->
                <div class="form-container">
                    <div class="form-card">
                        <h2>Student Registration Form</h2>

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
                            <div class="form-section-title">Personal Information</div>
                            
                            <div class="form-group">
                                <label for="firstName">Full Name <span class="required">*</span></label>
                                <input type="text" id="firstName" name="firstName" placeholder="Enter student's full name" required>
                            </div>

                            <div class="form-row">
                                <div class="form-group">
                                    <label for="phone">Phone Number</label>
                                    <input type="text" id="phone" name="phone" placeholder="+977-1234567890">
                                </div>

                                <div class="form-group">
                                    <label for="dob">Date of Birth <span class="required">*</span></label>
                                    <input type="date" id="dob" name="dob" required>
                                </div>
                            </div>

                            <div class="form-section-title">Academic Information</div>

                            <div class="form-row">
                                <div class="form-group">
                                    <label for="enrollDate">Enrollment Date <span class="required">*</span></label>
                                    <input type="date" id="enrollDate" name="enrollDate" required>
                                </div>

                                <div class="form-group">
                                    <label for="deptID">Department <span class="required">*</span></label>
                                    <select id="deptID" name="deptID" required>
                                        <option value="">Select Department</option>
                                        <?php
                                        $q = mysqli_query($conn, "SELECT * FROM department ORDER BY departmentName");
                                        while ($d = mysqli_fetch_assoc($q)) {
                                            echo "<option value='{$d['departmentID']}'>{$d['departmentName']}</option>";
                                        }
                                        ?>
                                    </select>
                                </div>
                            </div>

                            <div class="form-row">
                                <div class="form-group">
                                    <label for="gpa">Current GPA</label>
                                    <input type="number" id="gpa" name="gpa" step="0.01" min="0" max="4" placeholder="0.00 - 4.00">
                                    <small class="form-hint">Enter GPA on a 4.0 scale</small>
                                </div>

                                <div class="form-group">
                                    <label for="status">Academic Status <span class="required">*</span></label>
                                    <select id="status" name="status" required>
                                        <option value="">Select Status</option>
                                        <option value="Active">Active</option>
                                        <option value="On Leave">On Leave</option>
                                        <option value="Probation">Probation</option>
                                        <option value="Graduated">Graduated</option>
                                        <option value="Suspended">Suspended</option>
                                    </select>
                                </div>
                            </div>

                            <div class="form-actions">
                                <button type="submit" name="save" class="btn btn-primary">
                                    <span>Save</span>
                                </button>
                                <button type="button" onclick="window.location.href='view_students.php'" class="btn btn-outline">
                                    <span></span> View All Students
                                </button>
                                <button type="button" onclick="window.location.href='index.php'" class="btn btn-secondary">
                                    <span>Back</span>
                                </button>
                            </div>
                        </form>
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