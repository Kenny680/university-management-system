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
$status_filter = isset($_GET['status']) ? mysqli_real_escape_string($conn, $_GET['status']) : '';
$dept_filter = isset($_GET['department']) ? mysqli_real_escape_string($conn, $_GET['department']) : '';

// Build query with filters
$where_clauses = [];
if ($search) {
    $where_clauses[] = "(s.firstName LIKE '%$search%' OR s.phone LIKE '%$search%' OR s.studentID LIKE '%$search%')";
}
if ($status_filter) {
    $where_clauses[] = "s.academicStatus = '$status_filter'";
}
if ($dept_filter) {
    $where_clauses[] = "s.departmentID = '$dept_filter'";
}

$where_sql = count($where_clauses) > 0 ? "WHERE " . implode(" AND ", $where_clauses) : "";

// $q = mysqli_query($conn, "SELECT s.*, d.departmentName 
//                         FROM student s 
//                         LEFT JOIN department d ON s.departmentID = d.departmentID 
//                         $where_sql
//                         ORDER BY s.studentID DESC");

// $q = mysqli_query($conn, "
//     SELECT s.studentID, s.firstName, s.phone, s.enrollmentDate,
//            s.currentGPA, s.academicStatus,
//            d.departmentName
//     FROM student s
//     LEFT JOIN department d 
//         ON s.departmentID = d.departmentID
//     $where_sql
//     ORDER BY s.studentID DESC
// ");

$q = mysqli_query($conn, "
    SELECT 
        s.studentID,
        s.firstName,
        s.phone,
        s.currentGPA,
        s.academicStatus,
        s.enrollmentDate AS studentEnrollmentDate,
        d.departmentName,

        COUNT(e.courseID) AS enrolledCourses,
        MAX(e.enrollmentDate) AS lastEnrollmentDate

    FROM student s
    LEFT JOIN department d 
        ON s.departmentID = d.departmentID
    LEFT JOIN enrollment e
        ON s.studentID = e.studentID
        AND e.status = 'Enrolled'

    $where_sql
    GROUP BY s.studentID
    ORDER BY s.studentID DESC
");


if (!$q) {
    die('Query Failed: ' . mysqli_error($conn));
}


// Get statistics
$total_students = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM student"))['count'];
$active_students = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM student WHERE academicStatus='Active'"))['count'];
$avg_gpa = mysqli_fetch_assoc(mysqli_query($conn, "SELECT AVG(currentGPA) as avg FROM student WHERE currentGPA IS NOT NULL"))['avg'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View All Students - University of Nepal</title>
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
                        <li><a href="view_students.php" class="active">Students</a></li>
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
            <h1>All Students</h1>
            <p>Manage and view all registered students</p>
        </div>
    </section>

    <!-- Statistics Cards -->
    <section class="stats-section">
        <div class="container">
            <div class="stats-grid">
                <div class="stat-card">
                    <!-- <div class="stat-icon"></div> -->
                    <div class="stat-info">
                        <h3><?php echo $total_students; ?></h3>
                        <p>Total Students</p>
                    </div>
                </div>
                <div class="stat-card">
                    <!-- <div class="stat-icon"></div> -->
                    <div class="stat-info">
                        <h3><?php echo $active_students; ?></h3>
                        <p>Active Students</p>
                    </div>
                </div>
                <div class="stat-card">
                    <!-- <div class="stat-icon"></div> -->
                    <div class="stat-info">
                        <h3><?php echo number_format($avg_gpa, 2); ?></h3>
                        <p>Average GPA</p>
                    </div>
                </div>
                <div class="stat-card">
                    <!-- <div class="stat-icon"></div> -->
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
                        <h2>Student Directory</h2>
                    </div>
                    <div class="action-right">
                        <a href="add_student.php" class="btn btn-primary">
                            <span>➕</span> Add New Student
                        </a>
                    </div>
                </div>

                <!-- Filter Bar -->
                <div class="filter-bar">
                    <form method="GET" class="filter-form" id="filterForm">
                        <div class="filter-group">
                            <input type="text" name="search" placeholder="🔍 Search by name, phone, or ID..." value="<?php echo htmlspecialchars($search); ?>">
                        </div>
                        <div class="filter-group">
                            <select name="status" onchange="document.getElementById('filterForm').submit()">
                                <option value="">All Status</option>
                                <option value="Active" <?php echo $status_filter == 'Active' ? 'selected' : ''; ?>>Active</option>
                                <option value="On Leave" <?php echo $status_filter == 'On Leave' ? 'selected' : ''; ?>>On Leave</option>
                                <option value="Probation" <?php echo $status_filter == 'Probation' ? 'selected' : ''; ?>>Probation</option>
                                <option value="Graduated" <?php echo $status_filter == 'Graduated' ? 'selected' : ''; ?>>Graduated</option>
                                <option value="Suspended" <?php echo $status_filter == 'Suspended' ? 'selected' : ''; ?>>Suspended</option>
                            </select>
                        </div>
                        <div class="filter-group">
                            <select name="department" onchange="document.getElementById('filterForm').submit()">
                                <option value="">All Departments</option>
                                <?php
                                $depts = mysqli_query($conn, "SELECT * FROM department ORDER BY departmentName");
                                while ($dept = mysqli_fetch_assoc($depts)) {
                                    $selected = $dept_filter == $dept['departmentID'] ? 'selected' : '';
                                    echo "<option value='{$dept['departmentID']}' $selected>{$dept['departmentName']}</option>";
                                }
                                ?>
                            </select>
                        </div>
                        <button type="submit" class="btn btn-outline">Filter</button>
                        <?php if ($search || $status_filter || $dept_filter): ?>
                            <a href="view_students.php" class="btn btn-secondary">Clear</a>
                        <?php endif; ?>
                    </form>
                </div>

                <!-- Students Table -->
                <div class="table-wrapper">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Name</th>
                                <th>Phone</th>
                                <th>Department</th>
                                <th>GPA</th>
                                <th>Status</th>
                                <th>Enrollment Date</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            if (mysqli_num_rows($q) > 0) {
                                while ($row = mysqli_fetch_assoc($q)) {
                                    $status_class = strtolower(str_replace(' ', '-', $row['academicStatus']));
                                    // $enrollment_date = $row['enrollmentDate'] ? date('M d, Y', strtotime($row['enrollmentDate'])) : 'N/A';
                                    $enrollment_date = !empty($row['lastEnrollmentDate'])
                                        ? date('M d, Y', strtotime($row['lastEnrollmentDate']))
                                            : (
                                            !empty($row['studentEnrollmentDate'])
                                            ? date('M d, Y', strtotime($row['studentEnrollmentDate']))
                                            : 'N/A'
                                        );
                                    $gpa = $row['currentGPA'] ? number_format($row['currentGPA'], 2) : 'N/A';
                                    
                                    echo "<tr class='table-row'>";
                                    echo "<td><strong>#{$row['studentID']}</strong></td>";
                                    echo "<td class='student-name'>{$row['firstName']}</td>";
                                    echo "<td>{$row['phone']}</td>";
                                    echo "<td><span class='dept-badge'>{$row['departmentName']}</span></td>";
                                    echo "<td><span class='gpa-badge'>{$gpa}</span></td>";
                                    echo "<td><span class='status-badge status-{$status_class}'>{$row['academicStatus']}</span></td>";
                                    echo "<td>{$enrollment_date}</td>";
                                    echo "<td class='action-buttons'>
                                        <button class='btn-icon btn-enroll' onclick='window.location.href=\"enroll_student.php\"' title='Enroll Students'>
                                            <svg width='18' height='18' viewBox='0 0 24 24' fill='none' stroke='currentColor' stroke-width='2'>
                                                <path d='M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2'></path>
                                                <circle cx='8.5' cy='7' r='4'></circle>
                                                <line x1='20' y1='8' x2='20' y2='14'></line>
                                                <line x1='23' y1='11' x2='17' y2='11'></line>
                                            </svg>
                                        </button>
                                    </td>";
                                    echo "</tr>";
                                }
                            } else {
                                echo "<tr><td colspan='8' class='no-data'>No students found matching your criteria.</td></tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                </div>

                <!-- Table Footer -->
                <div class="table-footer">
                    <div class="footer-left">
                        <p>Showing <strong><?php echo mysqli_num_rows($q); ?></strong> of <strong><?php echo $total_students; ?></strong> students</p>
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
        function viewStudent(id) {
            alert('View details for Student ID: ' + id + '\n\nThis feature can be implemented to show a modal with complete student information.');
        }

        function editStudent(id) {
            // Redirect to edit page
            window.location.href = 'edit_student.php?id=' + id;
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