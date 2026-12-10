<?php

session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>University of Nepal - Home</title>
    <link rel="stylesheet" href="css/index.css">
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
                    <li><a href="index.php" class="active">Home</a></li>
                    <li><a href="#about">About Us</a></li>
                    <li><a href="#departments">Departments</a></li>
                    <li><a href="#contact">Contact</a></li>
                    <li><a href="view_students.php">Students</a></li>
                    <li><a href="view_courses.php">Courses</a></li>
                </ul>
            </nav>

            <div class="auth-buttons">
                <?php
                if (isset($_SESSION['username'])) {
                    echo '<span class="welcome">Welcome, ' . htmlspecialchars($_SESSION['username']) . '</span>';
                    echo '<a href="logout.php" class="btn btn-outline">Logout</a>';
                } else {
                    echo '<a href="login.php" class="btn btn-outline">Login</a>';
                    echo '<a href="signup.php" class="btn btn-primary">Sign Up</a>';
                }
                ?>
            </div>

            <div class="mobile-menu-toggle">
                <span></span><span></span><span></span>
            </div>
        </div>
    </div>
</header>

<?php
// 🔐 LOGIN FIRST — SAFE REDIRECT (NO HEADER BREAK)
if (!isset($_SESSION['username'])) {
    echo "<script>window.location.href='login.php';</script>";
    exit();
}
?>

<!-- Hero Section -->
<section class="hero">
    <div class="hero-overlay"></div>
    <div class="hero-content">
        <h1 class="fade-in">Inspiring Discovery. Building Knowledge.</h1>
        <h2 class="fade-in-delay">Unlocking Potential.</h2>
        <p class="fade-in-delay-2">Join Nepal's Premier Institution for Higher Education</p>
        <div class="hero-buttons fade-in-delay-3">
            <a href="#about" class="btn btn-large btn-primary">Explore Programs</a>
            <a href="#contact" class="btn btn-large btn-outline-white">Reach Us</a>
        </div>
    </div>
</section>

<!-- Quick Links Section -->
<section class="quick-links">
    <div class="container">
        <div class="quick-links-grid">
            <div class="quick-link-card">
                <div class="icon">📚</div>
                <h3>Academic Programs</h3>
                <p>Explore our diverse range of undergraduate and graduate programs</p>
                <a href="view_courses.php">View Programs →</a>
            </div>
            <div class="quick-link-card">
                <div class="icon">👨‍🎓</div>
                <h3>Students</h3>
                <p>Access student records, enrollment, and academic resources</p>
                <a href="view_students.php">Student Portal →</a>
            </div>
            <div class="quick-link-card">
                <div class="icon">📝</div>
                <h3>Admissions</h3>
                <p>Start your journey with us. Apply for admission today</p>
                <a href="signup.php">Apply Now →</a>
            </div>
            <div class="quick-link-card">
                <div class="icon">🎓</div>
                <h3>Campus Life</h3>
                <p>Discover the vibrant student community and activities</p>
                <a href="#about">Learn More →</a>
            </div>
        </div>
    </div>
</section>

    <!-- About Section -->
    <section id="about" class="about">
        <div class="container">
            <div class="about-grid">
                <div class="about-image">
                    <img src="img\univerrsity.jpeg" alt="Campus Building">
                </div>
                <div class="about-content">
                    <h2>About University of Nepal</h2>
                    <p>Founded with a vision to provide world-class education, the University of Nepal stands as a beacon of academic excellence in the region. We are committed to nurturing future leaders, innovators, and scholars who will shape tomorrow's world.</p>
                    <p>Our state-of-the-art facilities, distinguished faculty, and comprehensive curriculum create an environment where students can thrive academically, personally, and professionally.</p>
                    <div class="stats">
                        <div class="stat-item">
                            <h3>5000+</h3>
                            <p>Students</p>
                        </div>
                        <div class="stat-item">
                            <h3>200+</h3>
                            <p>Faculty Members</p>
                        </div>
                        <div class="stat-item">
                            <h3>50+</h3>
                            <p>Programs</p>
                        </div>
                        <div class="stat-item">
                            <h3>95%</h3>
                            <p>Placement Rate</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Departments Section -->
    <section id="departments" class="departments">
        <div class="container">
            <h2 class="section-title">Our Departments</h2>
            <p class="section-subtitle">Explore our world-class academic departments</p>
            <div class="departments-grid">
                <div class="department-card">
                    <div class="dept-icon">💻</div>
                    <h3>Computer Science & IT</h3>
                    <p>Leading programs in software engineering, AI, and data science</p>
                    <a href="computersci_department.php" class="dept-link">View Programs →</a>
                </div>
                <div class="department-card">
                    <div class="dept-icon">⚙️</div>
                    <h3>Engineering</h3>
                    <p>Civil, Mechanical, Electrical, and Electronics Engineering</p>
                    <a href="engineering_department.php" class="dept-link">View Programs →</a>
                </div>
                <div class="department-card">
                    <div class="dept-icon">💼</div>
                    <h3>Business Management</h3>
                    <p>MBA, BBA, and specialized business programs</p>
                    <a href="business_management.php" class="dept-link">View Programs →</a>
                </div>
                <div class="department-card">
                    <div class="dept-icon">🔬</div>
                    <h3>Sciences</h3>
                    <p>Physics, Chemistry, Biology, and Environmental Science</p>
                    <a href="science.php" class="dept-link">View Programs →</a>
                </div>
                <div class="department-card">
                    <div class="dept-icon">📖</div>
                    <h3>Arts & Humanities</h3>
                    <p>Literature, History, Philosophy, and Cultural Studies</p>
                    <a href="arts.php" class="dept-link">View Programs →</a>
                </div>
                <div class="department-card">
                    <div class="dept-icon">⚖️</div>
                    <h3>Law & Governance</h3>
                    <p>Comprehensive legal education and public administration</p>
                    <a href="law.php" class="dept-link">View Programs →</a>
                </div>
            </div>
        </div>
    </section>

    <!-- Student Management Section - UPDATED WITH IMAGES -->
    <section class="management">
        <div class="container">
            <h2 class="section-title">Student Management Portal</h2>
            <div class="management-grid">
                <a href="add_student.php" class="management-card card-add-student">
                    <div class="card-background"></div>
                    <div class="card-overlay"></div>
                    <div class="card-content">
                        <h3>Add Student</h3>
                        <p>Register new students to the system</p>
                    </div>
                </a>
                <a href="view_students.php" class="management-card card-view-students">
                    <div class="card-background"></div>
                    <div class="card-overlay"></div>
                    <div class="card-content">
                        <h3>View Students</h3>
                        <p>Browse all registered students</p>
                    </div>
                </a>
                <a href="add_course.php" class="management-card card-add-course">
                    <div class="card-background"></div>
                    <div class="card-overlay"></div>
                    <div class="card-content">
                        <h3>Add Course</h3>
                        <p>Create new courses and programs</p>
                    </div>
                </a>
                <a href="view_courses.php" class="management-card card-view-courses">
                    <div class="card-background"></div>
                    <div class="card-overlay"></div>
                    <div class="card-content">
                        <h3>View Courses</h3>
                        <p>Browse all available courses</p>
                    </div>
                </a>
                <a href="enroll_student.php" class="management-card card-enroll">
                    <div class="card-background"></div>
                    <div class="card-overlay"></div>
                    <div class="card-content">
                        <h3>Enroll Students</h3>
                        <p>Enroll students in courses</p>
                    </div>
                </a>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section id="contact" class="contact">
        <div class="container">
            <h2 class="section-title">Contact Us</h2>
            <div class="contact-grid">
                <div class="contact-info">
                    <h3>Get in Touch</h3>
                    <p>We'd love to hear from you. Our team is always here to help.</p>
                    <div class="contact-item">
                        <strong>📍 Address:</strong>
                        <p>Kathmandu, Nepal<br></p>
                    </div>
                    <div class="contact-item">
                        <strong>📞 Phone:</strong>
                        <p>+977-0123456<br>+977-0123654</p>
                    </div>
                    <div class="contact-item">
                        <strong>✉️ Email:</strong>
                        <p>info@universitynepal.edu.np<br>admissions@universitynepal.edu.np</p>
                    </div>
                    <div class="contact-item">
                        <strong>🕐 Office Hours:</strong>
                        <p>Sunday - Friday: 9:00 AM - 5:00 PM<br>Saturday: Closed</p>
                    </div>
                </div>
                <div class="contact-form">
                    <form>
                        <div class="form-group">
                            <input type="text" placeholder="Your Name" required>
                        </div>
                        <div class="form-group">
                            <input type="email" placeholder="Your Email" required>
                        </div>
                        <div class="form-group">
                            <input type="text" placeholder="Subject">
                        </div>
                        <div class="form-group">
                            <textarea rows="5" placeholder="Your Message" required></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary">Send Message</button>
                    </form>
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
                    <div class="social-links">
                        <a href="#" title="Facebook">F</a>
                        <a href="#" title="Twitter">T</a>
                        <a href="#" title="LinkedIn">LI</a>
                        <a href="#" title="Instagram">IG</a>
                    </div>
                </div>
                <div class="footer-col">
                    <h4>Quick Links</h4>
                    <ul>
                        <li><a href="#about">About Us</a></li>
                        <li><a href="#departments">Departments</a></li>
                        <li><a href="view_courses.php">Courses</a></li>
                        <li><a href="#contact">Contact</a></li>
                    </ul>
                </div>
                <div class="footer-col">
                    <h4>Admissions</h4>
                    <ul>
                        <li><a href="signup.php">Apply Now</a></li>
                        <li><a href="#">Admission Requirements</a></li>
                        <li><a href="#">Scholarships</a></li>
                        <li><a href="#">Tuition & Fees</a></li>
                    </ul>
                </div>
                <div class="footer-col">
                    <h4>Resources</h4>
                    <ul>
                        <li><a href="view_students.php">Student Portal</a></li>
                        <li><a href="#">Library</a></li>
                        <li><a href="#">Campus Map</a></li>
                        <li><a href="#">Career Services</a></li>
                    </ul>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; 2026 University of Nepal. All rights reserved.</p>
                <div class="footer-links">
                    <a href="#">Privacy Policy</a>
                    <a href="#">Terms of Service</a>
                    <a href="#">Accessibility</a>
                </div>
            </div>
        </div>
    </footer>

    <script src="css/animations.js"></script>
</body>
</html>

