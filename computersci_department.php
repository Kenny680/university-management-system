<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Computer Science & IT - University of Nepal</title>
    <link rel="stylesheet" href="css/index.css">
    <link rel="stylesheet" href="css/department.css">
</head>
<body>
    <!-- Header -->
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
                        <li><a href="index.php#departments">Departments</a></li>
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
                        <a href="enroll_student.php" class="btn btn-primary">Apply Now</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </header>

    <!-- Department Hero -->
    <section class="dept-hero" style="background: linear-gradient(135deg, rgba(26, 95, 122, 0.92), rgba(21, 152, 149, 0.88)), url('https://images.unsplash.com/photo-1517694712202-14dd9538aa97?w=1600') center/cover;">
        <div class="container">
            <div class="dept-hero-content">
                <div class="breadcrumb">
                    <a href="index.php">Home</a>
                    <span>/</span>
                    <a href="index.php#departments">Departments</a>
                    <span>/</span>
                    <span>Computer Science & IT</span>
                </div>
                <h1>Computer Science & Information Technology</h1>
                <p class="dept-tagline">Shaping the Future of Digital Innovation</p>
            </div>
        </div>
    </section>

    <!-- Department Overview -->
    <section class="dept-overview">
        <div class="container">
            <div class="overview-grid">
                <div class="overview-content">
                    <h2>Leading Technology Education in Nepal</h2>
                    <p>The Department of Computer Science and Information Technology at University of Nepal is dedicated to producing skilled technologists and innovators who drive digital transformation across industries.</p>
                    <p>Our comprehensive curriculum combines theoretical foundations with hands-on practical experience in software development, artificial intelligence, cybersecurity, data science, and emerging technologies.</p>
                    
                    <div class="overview-stats">
                        <div class="stat-box">
                            <span class="stat-number">500+</span>
                            <span class="stat-label">Students Enrolled</span>
                        </div>
                        <div class="stat-box">
                            <span class="stat-number">35+</span>
                            <span class="stat-label">Expert Faculty</span>
                        </div>
                        <div class="stat-box">
                            <span class="stat-number">95%</span>
                            <span class="stat-label">Placement Rate</span>
                        </div>
                    </div>
                </div>
                <div class="overview-image">
                    <img src="img\computer.jpeg" alt="Computer Science Lab">
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="dept-features">
        <div class="container">
            <div class="section-header">
                <h2>Why Choose Computer Science at UN</h2>
                <p>Our department offers world-class facilities, industry connections, and a curriculum designed to meet global standards</p>
            </div>
            <div class="features-grid">
                <div class="feature-box">
                    <div class="feature-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <rect x="2" y="3" width="20" height="14" rx="2" ry="2"></rect>
                            <line x1="8" y1="21" x2="16" y2="21"></line>
                            <line x1="12" y1="17" x2="12" y2="21"></line>
                        </svg>
                    </div>
                    <h3>State-of-the-Art Labs</h3>
                    <p>Fully equipped computer labs with latest hardware and software for hands-on learning</p>
                </div>
                <div class="feature-box">
                    <div class="feature-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                            <circle cx="9" cy="7" r="4"></circle>
                            <path d="M23 21v-2a4 4 0 0 0-3-3.87"></path>
                            <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                        </svg>
                    </div>
                    <h3>Industry Partnerships</h3>
                    <p>Collaborations with leading tech companies for internships and placement opportunities</p>
                </div>
                <div class="feature-box">
                    <div class="feature-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <circle cx="12" cy="12" r="10"></circle>
                            <polyline points="12 6 12 12 16 14"></polyline>
                        </svg>
                    </div>
                    <h3>Research Opportunities</h3>
                    <p>Active research programs in AI, machine learning, cybersecurity, and data science</p>
                </div>
                <div class="feature-box">
                    <div class="feature-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
                            <polyline points="22 4 12 14.01 9 11.01"></polyline>
                        </svg>
                    </div>
                    <h3>Industry Certifications</h3>
                    <p>Preparation for global certifications like AWS, Azure, Oracle, and Cisco</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Programs Section -->
    <section class="dept-programs">
        <div class="container">
            <div class="section-header">
                <h2>Academic Programs</h2>
                <p>Choose from our comprehensive range of undergraduate and graduate programs designed to launch your career in technology</p>
            </div>
            <div class="programs-grid">
                <div class="program-card">
                    <div class="program-header">
                        <span class="program-level">Undergraduate</span>
                        <div class="program-duration">
                            <div>4 Years</div>
                            <small>8 Semesters</small>
                        </div>
                    </div>
                    <h3>Bachelor of Science in Computer Science</h3>
                    <p>A comprehensive program covering software development, algorithms, databases, systems programming, and emerging technologies.</p>
                    
                    <div class="program-meta">
                        <div class="meta-item">
                            <span class="meta-label">Credits</span>
                            <span class="meta-value">120</span>
                        </div>
                        <div class="meta-item">
                            <span class="meta-label">Intake</span>
                            <span class="meta-value">Spring & Fall</span>
                        </div>
                        <div class="meta-item">
                            <span class="meta-label">Mode</span>
                            <span class="meta-value">Full-Time</span>
                        </div>
                    </div>
                    
                    <ul class="program-highlights">
                        <li>Specializations in AI, Cybersecurity, or Web Development</li>
                        <li>Industry internship opportunities</li>
                        <li>Capstone project with real-world applications</li>
                        <li>Access to cutting-edge research facilities</li>
                    </ul>
                    
                    <a href="enroll_student.php" class="btn btn-primary">Apply Now</a>
                </div>

                <div class="program-card">
                    <div class="program-header">
                        <span class="program-level">Undergraduate</span>
                        <div class="program-duration">
                            <div>4 Years</div>
                            <small>8 Semesters</small>
                        </div>
                    </div>
                    <h3>Bachelor of Information Technology</h3>
                    <p>Focused on practical IT skills including networking, cloud computing, IT infrastructure management, and system administration.</p>
                    
                    <div class="program-meta">
                        <div class="meta-item">
                            <span class="meta-label">Credits</span>
                            <span class="meta-value">120</span>
                        </div>
                        <div class="meta-item">
                            <span class="meta-label">Intake</span>
                            <span class="meta-value">Spring & Fall</span>
                        </div>
                        <div class="meta-item">
                            <span class="meta-label">Mode</span>
                            <span class="meta-value">Full-Time</span>
                        </div>
                    </div>
                    
                    <ul class="program-highlights">
                        <li>Focus on network administration and cloud computing</li>
                        <li>Preparation for industry certifications</li>
                        <li>Hands-on experience with enterprise systems</li>
                        <li>IT project management training</li>
                    </ul>
                    
                    <a href="enroll_student.php" class="btn btn-primary">Apply Now</a>
                </div>

                <div class="program-card">
                    <div class="program-header">
                        <span class="program-level">Graduate</span>
                        <div class="program-duration">
                            <div>2 Years</div>
                            <small>4 Semesters</small>
                        </div>
                    </div>
                    <h3>Master of Science in Computer Science</h3>
                    <p>Advanced research-oriented program in artificial intelligence, machine learning, distributed systems, and theoretical computer science.</p>
                    
                    <div class="program-meta">
                        <div class="meta-item">
                            <span class="meta-label">Credits</span>
                            <span class="meta-value">60</span>
                        </div>
                        <div class="meta-item">
                            <span class="meta-label">Intake</span>
                            <span class="meta-value">Fall</span>
                        </div>
                        <div class="meta-item">
                            <span class="meta-label">Mode</span>
                            <span class="meta-value">Full-Time</span>
                        </div>
                    </div>
                    
                    <ul class="program-highlights">
                        <li>Thesis-based research program</li>
                        <li>Advanced coursework in specialized areas</li>
                        <li>Opportunities to publish in international journals</li>
                        <li>Teaching assistantship opportunities</li>
                    </ul>
                    
                    <a href="signup.php" class="btn btn-primary">Apply Now</a>
                </div>

                <div class="program-card">
                    <div class="program-header">
                        <span class="program-level">Graduate</span>
                        <div class="program-duration">
                            <div>2 Years</div>
                            <small>4 Semesters</small>
                        </div>
                    </div>
                    <h3>Master of Information Technology</h3>
                    <p>Professional program designed for IT managers and technology leaders focusing on strategic IT management and innovation.</p>
                    
                    <div class="program-meta">
                        <div class="meta-item">
                            <span class="meta-label">Credits</span>
                            <span class="meta-value">60</span>
                        </div>
                        <div class="meta-item">
                            <span class="meta-label">Intake</span>
                            <span class="meta-value">Fall</span>
                        </div>
                        <div class="meta-item">
                            <span class="meta-label">Mode</span>
                            <span class="meta-value">Full/Part-Time</span>
                        </div>
                    </div>
                    
                    <ul class="program-highlights">
                        <li>Project-based learning approach</li>
                        <li>Focus on IT strategy and governance</li>
                        <li>Industry collaboration projects</li>
                        <li>Evening classes available for working professionals</li>
                    </ul>
                    
                    <a href="enroll_student.php" class="btn btn-primary">Apply Now</a>
                </div>
            </div>
        </div>
    </section>

    <!-- Curriculum Section -->
    <section class="dept-curriculum">
        <div class="container">
            <div class="section-header">
                <h2>Core Curriculum Areas</h2>
                <p>Our curriculum is designed to provide comprehensive knowledge across all essential areas of computer science</p>
            </div>
            <div class="curriculum-grid">
                <div class="curriculum-category">
                    <h3>Programming & Software Development</h3>
                    <ul class="course-list">
                        <li>Data Structures and Algorithms</li>
                        <li>Object-Oriented Programming</li>
                        <li>Software Engineering</li>
                        <li>Web Development</li>
                        <li>Mobile Application Development</li>
                        <li>Database Management Systems</li>
                    </ul>
                </div>
                <div class="curriculum-category">
                    <h3>Advanced Technologies</h3>
                    <ul class="course-list">
                        <li>Artificial Intelligence</li>
                        <li>Machine Learning</li>
                        <li>Deep Learning</li>
                        <li>Cloud Computing</li>
                        <li>Internet of Things</li>
                        <li>Blockchain Technology</li>
                    </ul>
                </div>
                <div class="curriculum-category">
                    <h3>Systems & Security</h3>
                    <ul class="course-list">
                        <li>Computer Networks</li>
                        <li>Operating Systems</li>
                        <li>Cybersecurity</li>
                        <li>Cryptography</li>
                        <li>Distributed Systems</li>
                        <li>Ethical Hacking</li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <!-- Career Section -->
    <section class="dept-careers">
        <div class="container">
            <div class="section-header">
                <h2>Career Opportunities</h2>
                <p>Our graduates are highly sought after by leading technology companies worldwide</p>
            </div>
            <div class="careers-grid">
                <div class="career-box">
                    <h3>Software Engineer</h3>
                    <span class="salary-range">$85,000 - $150,000</span>
                    <p>Design, develop, and maintain software applications across various platforms and technologies</p>
                </div>
                <div class="career-box">
                    <h3>Data Scientist</h3>
                    <span class="salary-range">$95,000 - $165,000</span>
                    <p>Analyze complex data sets and build predictive models to drive business decisions</p>
                </div>
                <div class="career-box">
                    <h3>Cybersecurity Analyst</h3>
                    <span class="salary-range">$80,000 - $140,000</span>
                    <p>Protect systems and networks from cyber threats and security breaches</p>
                </div>
                <div class="career-box">
                    <h3>AI/ML Engineer</h3>
                    <span class="salary-range">$100,000 - $180,000</span>
                    <p>Develop intelligent systems and implement machine learning solutions</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Admissions Section -->
    <section class="dept-admissions">
        <div class="container">
            <div class="admissions-content">
                <h2>Admissions Requirements</h2>
                <p>Join our community of innovators and technology leaders. Review our admission requirements and start your application today.</p>
                
                <div class="requirements-grid">
                    <div class="requirement-item">
                        <h4>Undergraduate Requirements</h4>
                        <ul>
                            <li>High school diploma or equivalent</li>
                            <li>Minimum GPA of 3.0</li>
                            <li>Math and Science prerequisites</li>
                            <li>English proficiency test scores</li>
                            <li>Personal statement</li>
                        </ul>
                    </div>
                    <div class="requirement-item">
                        <h4>Graduate Requirements</h4>
                        <ul>
                            <li>Bachelor's degree in related field</li>
                            <li>Minimum GPA of 3.2</li>
                            <li>GRE scores (recommended)</li>
                            <li>Letters of recommendation</li>
                            <li>Statement of purpose</li>
                        </ul>
                    </div>
                    <div class="requirement-item">
                        <h4>Application Deadlines</h4>
                        <ul>
                            <li>Fall Semester: July 15</li>
                            <li>Spring Semester: December 15</li>
                            <li>Early Decision: May 1 (Fall)</li>
                            <li>International Students: 2 months prior</li>
                            <li>Scholarship consideration: Early deadline</li>
                        </ul>
                    </div>
                </div>
                
                <div class="cta-buttons">
                    <a href="enroll_student.php" class="btn btn-primary btn-large">Start Your Application</a>
                    <a href="index.php#contact" class="btn btn-outline btn-large">Contact Admissions</a>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section class="dept-contact">
        <div class="container">
            <div class="contact-wrapper">
                <div class="contact-info">
                    <h2>Get in Touch</h2>
                    <p>Have questions about our programs? Our admissions team is here to help you every step of the way.</p>
                    
                    <div class="contact-details">
                        <div class="contact-item">
                            <div class="contact-icon">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path>
                                    <circle cx="12" cy="10" r="3"></circle>
                                </svg>
                            </div>
                            <div class="contact-text">
                                <h4>Visit Us</h4>
                                <p>Computer Science Department<br>University of Nepal<br>Kathmandu, Nepal</p>
                            </div>
                        </div>
                        
                        <div class="contact-item">
                            <div class="contact-icon">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path>
                                </svg>
                            </div>
                            <div class="contact-text">
                                <h4>Call Us</h4>
                                <p>+977-1-1234567<br>Extension: 301<br>Mon-Fri, 9AM-5PM</p>
                            </div>
                        </div>
                        
                        <div class="contact-item">
                            <div class="contact-icon">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path>
                                    <polyline points="22,6 12,13 2,6"></polyline>
                                </svg>
                            </div>
                            <div class="contact-text">
                                <h4>Email Us</h4>
                                <p>cs@universitynepal.edu.np<br>admissions.cs@universitynepal.edu.np</p>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="contact-form">
                    <h3>Send us a Message</h3>
                    <form>
                        <div class="form-group">
                            <label>Full Name</label>
                            <input type="text" required>
                        </div>
                        <div class="form-group">
                            <label>Email Address</label>
                            <input type="email" required>
                        </div>
                        <div class="form-group">
                            <label>Subject</label>
                            <input type="text" required>
                        </div>
                        <div class="form-group">
                            <label>Message</label>
                            <textarea required></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary" style="width: 100%;">Send Message</button>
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
                </div>
                <div class="footer-col">
                    <h4>Quick Links</h4>
                    <ul>
                        <li><a href="index.php">Home</a></li>
                        <li><a href="view_students.php">Students</a></li>
                        <li><a href="view_courses.php">Courses</a></li>
                    </ul>
                </div>
                <div class="footer-col">
                    <h4>Departments</h4>
                    <ul>
                        <li><a href="dept_computer_science.php">Computer Science & IT</a></li>
                        <li><a href="dept_engineering.php">Engineering</a></li>
                        <li><a href="dept_business.php">Business Management</a></li>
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

    <script>
        // Smooth scroll animation
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({ behavior: 'smooth', block: 'start' });
                }
            });
        });

        // Scroll reveal animation
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.style.opacity = '1';
                    entry.target.style.transform = 'translateY(0)';
                }
            });
        }, observerOptions);

        // Animate elements on scroll
        document.querySelectorAll('.program-card, .feature-box, .career-box, .curriculum-category').forEach(el => {
            el.style.opacity = '0';
            el.style.transform = 'translateY(30px)';
            el.style.transition = 'all 0.6s ease-out';
            observer.observe(el);
        });
    </script>
</body>
</html>