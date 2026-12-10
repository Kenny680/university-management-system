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

if (isset($_POST['enroll'])) {
    $studentID = mysqli_real_escape_string($conn, $_POST['studentID']);
    $courseID = mysqli_real_escape_string($conn, $_POST['courseID']);
    $semester = mysqli_real_escape_string($conn, $_POST['semester']);
    $year = mysqli_real_escape_string($conn, $_POST['year']);

    // Check if student is already enrolled in this course
    $check = mysqli_query($conn, "SELECT * FROM enrollment WHERE studentID='$studentID' AND courseID='$courseID'");
    
    if (mysqli_num_rows($check) > 0) {
        $error = "Student is already enrolled in this course!";
    } else {
    $sql = "INSERT INTO enrollment(studentID, courseID, enrollmentDate, semester, year, status)
                VALUES('$studentID', '$courseID', NOW(), '$semester', '$year', 'Enrolled')";
        
        if (mysqli_query($conn, $sql)) {
            $success = "Enrollment Successful!";
            
            // Get student and course names for success message
            $student = mysqli_fetch_assoc(mysqli_query($conn, "SELECT firstName FROM student WHERE studentID='$studentID'"));
            $course = mysqli_fetch_assoc(mysqli_query($conn, "SELECT courseName FROM course WHERE courseID='$courseID'"));
            $success .= " " . $student['firstName'] . " has been enrolled in " . $course['courseName'] . ".";
        } else {
            $error = "Error: " . mysqli_error($conn);
        }
    }
}

// Get statistics
$total_enrollments = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM enrollment"))['count'];
$active_enrollments = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM enrollment WHERE status='Enrolled'"))['count'];
$total_students = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM student"))['count'];
$total_courses = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM course"))['count'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Enroll Student - University of Nepal</title>
    <link rel="stylesheet" href="css/enrollstud.css">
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
            <h1>Student Enrollment</h1>
            <p>Enroll students in courses for the current semester</p>
        </div>
    </section>

    <!-- Main Content -->
    <section class="form-section">
        <div class="container">
            <div class="form-layout">
                <!-- Left Side - Information -->
                <div class="form-info">
                    <div class="info-card">
                        <h3> Enrollment Process</h3>
                        <p>Select a student and the course they wish to enroll in. The system will automatically set the enrollment date and status.</p>
                    </div>

                    <div class="info-card">
                        <h3> Enrollment Guidelines</h3>
                        <ul class="info-list">
                            <li><strong>Prerequisites:</strong> Check if student meets course requirements</li>
                            <li><strong>Credit Limit:</strong> Students can take up to 18 credits per semester</li>
                            <li><strong>GPA Requirement:</strong> Minimum 2.0 GPA for enrollment</li>
                            <li><strong>Schedule:</strong> Verify no time conflicts with other courses</li>
                        </ul>
                    </div>

                    <div class="info-card">
                        <h3> Academic Calendar</h3>
                        <ul class="info-list">
                            <li><strong>Spring Semester:</strong> January - May</li>
                            <li><strong>Fall Semester:</strong> August - December</li>
                            <li><strong>Summer Session:</strong> June - July</li>
                        </ul>
                    </div>

                    <div class="info-card">
                        <h3> Enrollment Status</h3>
                        <ul class="info-list">
                            <li><strong>Enrolled:</strong> Currently taking the course</li>
                            <li><strong>Completed:</strong> Finished with grade assigned</li>
                            <li><strong>Dropped:</strong> Withdrawn from course</li>
                            <li><strong>Incomplete:</strong> Extended time to complete</li>
                        </ul>
                    </div>

                    <div class="info-card stats-card">
                        <h3> Current Statistics</h3>
                        <div class="stat-row">
                            <span>Total Enrollments:</span>
                            <strong><?php echo $total_enrollments; ?></strong>
                        </div>
                        <div class="stat-row">
                            <span>Active Enrollments:</span>
                            <strong><?php echo $active_enrollments; ?></strong>
                        </div>
                        <div class="stat-row">
                            <span>Available Students:</span>
                            <strong><?php echo $total_students; ?></strong>
                        </div>
                        <div class="stat-row">
                            <span>Available Courses:</span>
                            <strong><?php echo $total_courses; ?></strong>
                        </div>
                    </div>
                </div>

                <!-- Right Side - Form and Lists -->
                <div class="form-container">
                    <div class="form-card">
                        <h2>Course Enrollment Form</h2>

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

                        <form method="POST" class="data-form" id="enrollmentForm">
                            <div class="form-section-title">Enrollment Details</div>
                            
                            <div class="form-group">
                                <label for="studentID">Select Student <span class="required">*</span></label>
                                <select id="studentID" name="studentID" required onchange="loadStudentDetails(this.value)">
                                    <option value="">-- Choose a Student --</option>
                                    <?php
                                    $s = mysqli_query($conn, "SELECT s.*, d.departmentName FROM student s 
                                                              LEFT JOIN department d ON s.departmentID = d.departmentID 
                                                              WHERE s.academicStatus='Active'
                                                              ORDER BY s.firstName");
                                    while ($row = mysqli_fetch_assoc($s)) {
                                        $enrolled_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM enrollment WHERE studentID='{$row['studentID']}' AND status='Enrolled'"))['count'];
                                        echo "<option value='{$row['studentID']}' data-dept='{$row['departmentName']}' data-gpa='{$row['currentGPA']}' data-enrolled='{$enrolled_count}'>";
                                        echo $row['firstName'] . " (ID: {$row['studentID']})";
                                        echo "</option>";
                                    }
                                    ?>
                                </select>
                            </div>

                            <!-- Student Details Display -->
                            <div id="studentDetails" class="student-details" style="display: none;">
                                <div class="detail-grid">
                                    <div class="detail-item">
                                        <span class="detail-label">Department:</span>
                                        <span class="detail-value" id="studentDept">-</span>
                                    </div>
                                    <div class="detail-item">
                                        <span class="detail-label">Current GPA:</span>
                                        <span class="detail-value" id="studentGPA">-</span>
                                    </div>
                                    <div class="detail-item">
                                        <span class="detail-label">Enrolled Courses:</span>
                                        <span class="detail-value" id="studentEnrolled">-</span>
                                    </div>
                                </div>
                            </div>

                            <div class="form-group">
                                <label for="courseID">Select Course <span class="required">*</span></label>
                                <select id="courseID" name="courseID" required onchange="loadCourseDetails(this.value)">
                                    <option value="">-- Choose a Course --</option>
                                    <?php
                                    $c = mysqli_query($conn, "SELECT * FROM course ORDER BY courseCode");
                                    while ($row = mysqli_fetch_assoc($c)) {
                                        $enrolled_in_course = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM enrollment WHERE courseID='{$row['courseID']}' AND status='Enrolled'"))['count'];
                                        echo "<option value='{$row['courseID']}' data-code='{$row['courseCode']}' data-credits='{$row['credits']}' data-enrolled='{$enrolled_in_course}'>";
                                        echo $row['courseCode'] . " - " . $row['courseName'];
                                        echo "</option>";
                                    }
                                    ?>
                                </select>
                            </div>

                            <!-- Course Details Display -->
                            <div id="courseDetails" class="course-details" style="display: none;">
                                <div class="detail-grid">
                                    <div class="detail-item">
                                        <span class="detail-label">Course Code:</span>
                                        <span class="detail-value" id="courseCode">-</span>
                                    </div>
                                    <div class="detail-item">
                                        <span class="detail-label">Credits:</span>
                                        <span class="detail-value" id="courseCredits">-</span>
                                    </div>
                                    <div class="detail-item">
                                        <span class="detail-label">Students Enrolled:</span>
                                        <span class="detail-value" id="courseEnrolled">-</span>
                                    </div>
                                </div>
                            </div>

                            <div class="form-row">
                                <div class="form-group">
                                    <label for="semester">Semester</label>
                                    <select id="semester" name="semester">
                                        <option value="Spring">Spring</option>
                                        <option value="Fall" selected>Fall</option>
                                        <option value="Summer">Summer</option>
                                    </select>
                                </div>

                                <div class="form-group">
                                    <label for="year">Year</label>
                                    <input type="number" id="year" name="year" value="<?php echo date('Y'); ?>" min="2020" max="2030">
                                </div>
                            </div>

                            <div class="info-box">
                                <strong>ℹ️ Important:</strong> Ensure the student meets all prerequisites and credit requirements before enrolling. Contact the academic office for special enrollment requests.
                            </div>

                            <div class="form-actions">
                                <button type="submit" name="enroll" class="btn btn-primary">
                                    <span>Enroll</span>
                                </button>
                                <button type="button" onclick="window.location.href='view_students.php'" class="btn btn-outline">
                                    <span></span> View Students
                                </button>
                                <button type="button" onclick="window.location.href='index.php'" class="btn btn-secondary">
                                    <span>Back</span>
                                </button>
                            </div>
                        </form>
                    </div>

                    <!-- Recent Enrollments -->
                    <div class="recent-section">
                        <h3> Recent Enrollments</h3>
                        <div class="recent-list">
                            <?php
                            $recent = mysqli_query($conn, "SELECT e.*, s.firstName, c.courseCode, c.courseName 
                                                          FROM enrollment e 
                                                          JOIN student s ON e.studentID = s.studentID 
                                                          JOIN course c ON e.courseID = c.courseID 
                                                          ORDER BY e.enrollmentDate DESC 
                                                          LIMIT 5");
                            
                            if (mysqli_num_rows($recent) > 0) {
                                while ($row = mysqli_fetch_assoc($recent)) {
                                    $date = date('M d, Y', strtotime($row['enrollmentDate']));
                                    echo "<div class='recent-item'>";
                                    echo "<div class='recent-header'>";
                                    echo "<strong>{$row['firstName']}</strong>";
                                    echo "<span class='status-badge status-{$row['status']}'>{$row['status']}</span>";
                                    echo "</div>";
                                    echo "<div class='recent-course'>{$row['courseCode']} - {$row['courseName']}</div>";
                                    echo "<div class='recent-date'>{$date}</div>";
                                    echo "</div>";
                                }
                            } else {
                                echo "<p class='no-data'>No enrollments yet.</p>";
                            }
                            ?>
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
    <script>
        function loadStudentDetails(studentID) {
            const select = document.getElementById('studentID');
            const option = select.options[select.selectedIndex];
            const detailsDiv = document.getElementById('studentDetails');
            
            if (studentID) {
                const dept = option.getAttribute('data-dept');
                const gpa = option.getAttribute('data-gpa');
                const enrolled = option.getAttribute('data-enrolled');
                
                document.getElementById('studentDept').textContent = dept || 'N/A';
                document.getElementById('studentGPA').textContent = gpa ? parseFloat(gpa).toFixed(2) : 'N/A';
                document.getElementById('studentEnrolled').textContent = enrolled + ' courses';
                
                detailsDiv.style.display = 'block';
                detailsDiv.style.animation = 'fadeIn 0.3s ease-out';
            } else {
                detailsDiv.style.display = 'none';
            }
        }
        
        function loadCourseDetails(courseID) {
            const select = document.getElementById('courseID');
            const option = select.options[select.selectedIndex];
            const detailsDiv = document.getElementById('courseDetails');
            
            if (courseID) {
                const code = option.getAttribute('data-code');
                const credits = option.getAttribute('data-credits');
                const enrolled = option.getAttribute('data-enrolled');
                
                document.getElementById('courseCode').textContent = code || 'N/A';
                document.getElementById('courseCredits').textContent = credits + ' credits';
                document.getElementById('courseEnrolled').textContent = enrolled + ' students';
                
                detailsDiv.style.display = 'block';
                detailsDiv.style.animation = 'fadeIn 0.3s ease-out';
            } else {
                detailsDiv.style.display = 'none';
            }
        }
    </script>
</body>
</html>
