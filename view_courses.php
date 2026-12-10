<?php
session_start();
include "connection.php";

// Check if user is logged in
if (!isset($_SESSION['email'])) {
    header("Location: login.php");
    exit();
}

// Get filter parameters
$search = isset($_GET['search']) ? mysqli_real_escape_string($conn, $_GET['search']) : '';
$credit_filter = isset($_GET['credits']) ? mysqli_real_escape_string($conn, $_GET['credits']) : '';

// Build query with filters
$where_clauses = [];
if ($search) {
    $where_clauses[] = "(courseCode LIKE '%$search%' OR courseName LIKE '%$search%')";
}
if ($credit_filter) {
    if ($credit_filter == '5') {
        $where_clauses[] = "credits >= 5";
    } else {
        $where_clauses[] = "credits = '$credit_filter'";
    }
}

$where_sql = count($where_clauses) > 0 ? "WHERE " . implode(" AND ", $where_clauses) : "";

$q = mysqli_query($conn, "SELECT * FROM course $where_sql ORDER BY courseCode");

// Get statistics
$total_courses = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM course"))['count'];
$total_credits = mysqli_fetch_assoc(mysqli_query($conn, "SELECT SUM(credits) as sum FROM course"))['sum'];
$avg_credits = mysqli_fetch_assoc(mysqli_query($conn, "SELECT AVG(credits) as avg FROM course"))['avg'];
$total_enrollments = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM enrollment"))['count'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View All Courses - University of Nepal</title>
    <link rel="stylesheet" href="css/viewstd&course.css">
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
                        <li><a href="view_courses.php" class="active">Courses</a></li>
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
            <h1>All Courses</h1>
            <p>Browse and manage university course catalog</p>
        </div>
    </section>

    <!-- Statistics Cards -->
    <section class="stats-section">
        <div class="container">
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-info">
                        <h3><?php echo $total_courses; ?></h3>
                        <p>Total Courses</p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-info">
                        <h3><?php echo number_format($avg_credits, 1); ?></h3>
                        <p>Average Credits</p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-info">
                        <h3><?php echo $total_enrollments; ?></h3>
                        <p>Total Enrollments</p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-info">
                        <h3><?php echo mysqli_num_rows($q); ?></h3>
                        <p>Results Shown</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Main Content -->
    <section class="table-section">
        <div class="container">
            <div class="table-container">
                <!-- Action Bar -->
                <div class="action-bar">
                    <div class="action-left">
                        <h2>Course Catalog</h2>
                    </div>
                    <div class="action-right">
                        <a href="add_course.php" class="btn btn-primary">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <line x1="12" y1="5" x2="12" y2="19"></line>
                                <line x1="5" y1="12" x2="19" y2="12"></line>
                            </svg>
                            Add New Course
                        </a>
                    </div>
                </div>

                <!-- Filter Bar -->
                <div class="filter-bar">
                    <form method="GET" class="filter-form" id="filterForm">
                        <div class="filter-group filter-search">
                            <input type="text" name="search" placeholder="Search by course code or name..." value="<?php echo htmlspecialchars($search); ?>">
                        </div>
                        <div class="filter-group">
                            <select name="credits" onchange="document.getElementById('filterForm').submit()">
                                <option value="">All Credits</option>
                                <option value="1" <?php echo $credit_filter == '1' ? 'selected' : ''; ?>>1 Credit</option>
                                <option value="2" <?php echo $credit_filter == '2' ? 'selected' : ''; ?>>2 Credits</option>
                                <option value="3" <?php echo $credit_filter == '3' ? 'selected' : ''; ?>>3 Credits</option>
                                <option value="4" <?php echo $credit_filter == '4' ? 'selected' : ''; ?>>4 Credits</option>
                                <option value="5" <?php echo $credit_filter == '5' ? 'selected' : ''; ?>>5+ Credits</option>
                            </select>
                        </div>
                        <button type="submit" class="btn btn-outline">Filter</button>
                        <?php if ($search || $credit_filter): ?>
                            <a href="view_courses.php" class="btn btn-secondary">Clear</a>
                        <?php endif; ?>
                    </form>
                </div>

                <!-- Courses Table -->
                <div class="table-wrapper">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Course ID</th>
                                <th>Course Code</th>
                                <th>Course Name</th>
                                <th>Credits</th>
                                <th>Enrolled Students</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            if (mysqli_num_rows($q) > 0) {
                                while ($row = mysqli_fetch_assoc($q)) {
                                    // Get enrollment count for this course
                                    $enrollment_count = mysqli_fetch_assoc(
                                        mysqli_query($conn, "SELECT COUNT(*) as count FROM enrollment WHERE courseID='{$row['courseID']}' AND status='Enrolled'")
                                    )['count'];
                                    
                                    echo "<tr class='table-row'>";
                                    echo "<td><strong>#{$row['courseID']}</strong></td>";
                                    echo "<td><span class='course-code-badge'>{$row['courseCode']}</span></td>";
                                    echo "<td class='course-name-cell'>{$row['courseName']}</td>";
                                    echo "<td><span class='credit-badge'>{$row['credits']} Credits</span></td>";
                                    echo "<td><span class='enrollment-count'>{$enrollment_count} students</span></td>";
                                    echo "<td class='action-buttons'>";
                                    echo "<button class='btn-icon btn-enroll' onclick='enrollCourse({$row['courseID']})' title='Enroll Students'>";
                                    echo "<svg width='18' height='18' viewBox='0 0 24 24' fill='none' stroke='currentColor' stroke-width='2'>";
                                    echo "<path d='M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2'></path>";
                                    echo "<circle cx='8.5' cy='7' r='4'></circle>";
                                    echo "<line x1='20' y1='8' x2='20' y2='14'></line>";
                                    echo "<line x1='23' y1='11' x2='17' y2='11'></line>";
                                    echo "</svg>";
                                    echo "</button>";
                                    echo "</td>";
                                    echo "</tr>";
                                }
                            } else {
                                echo "<tr><td colspan='6' class='no-data'>No courses found matching your criteria.</td></tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                </div>

                <!-- Table Footer -->
                <div class="table-footer">
                    <div class="footer-left">
                        <p>Showing <strong><?php echo mysqli_num_rows($q); ?></strong> of <strong><?php echo $total_courses; ?></strong> courses</p>
                    </div>
                    <div class="footer-right">
                        <button onclick="window.location.href='index.php'" class="btn btn-secondary">
                            Back to Home
                        </button>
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
        // View Course Details in Modal
        function viewCourse(courseID) {
            const modal = document.getElementById('courseModal');
            const modalBody = document.getElementById('modalBody');
            
            // Show modal
            modal.style.display = 'block';
            modalBody.innerHTML = '<p class="loading">Loading course details...</p>';
            
            // Fetch course details via AJAX
            fetch('get_course_details.php?id=' + courseID)
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        modalBody.innerHTML = `
                            <div class="course-details-grid">
                                <div class="detail-row">
                                    <span class="detail-label">Course ID:</span>
                                    <span class="detail-value">#${data.course.courseID}</span>
                                </div>
                                <div class="detail-row">
                                    <span class="detail-label">Course Code:</span>
                                    <span class="detail-value">${data.course.courseCode}</span>
                                </div>
                                <div class="detail-row">
                                    <span class="detail-label">Course Name:</span>
                                    <span class="detail-value">${data.course.courseName}</span>
                                </div>
                                <div class="detail-row">
                                    <span class="detail-label">Credits:</span>
                                    <span class="detail-value">${data.course.credits} Credits</span>
                                </div>
                                <div class="detail-row">
                                    <span class="detail-label">Enrolled Students:</span>
                                    <span class="detail-value">${data.enrollmentCount} students</span>
                                </div>
                            </div>
                            <div class="modal-actions">
                                <button class="btn btn-primary" onclick="editCourse(${courseID})">Edit Course</button>
                                <button class="btn btn-outline" onclick="enrollCourse(${courseID})">Enroll Students</button>
                            </div>
                        `;
                    } else {
                        modalBody.innerHTML = '<p class="error">Error loading course details.</p>';
                    }
                })
                .catch(error => {
                    modalBody.innerHTML = '<p class="error">Error connecting to server.</p>';
                    console.error('Error:', error);
                });
        }

        // Edit Course
        function editCourse(courseID) {
            window.location.href = 'edit_course.php?id=' + courseID;
        }

        // Enroll in Course
        function enrollCourse(courseID) {
            window.location.href = 'enroll_student.php?course=' + courseID;
        }

        // Close Modal
        function closeModal() {
            document.getElementById('courseModal').style.display = 'none';
        }

        // Close modal when clicking outside
        window.onclick = function(event) {
            const modal = document.getElementById('courseModal');
            if (event.target == modal) {
                modal.style.display = 'none';
            }
        }

        // Table row animation
        document.querySelectorAll('.table-row').forEach((row, index) => {
            row.style.opacity = '0';
            row.style.transform = 'translateY(20px)';
            setTimeout(() => {
                row.style.transition = 'all 0.3s ease-out';
                row.style.opacity = '1';
                row.style.transform = 'translateY(0)';
            }, index * 50);
        });
    </script>
</body>
</html>
