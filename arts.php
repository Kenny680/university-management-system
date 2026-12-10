<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Arts & Humanities - University of Nepal</title>
    <link rel="stylesheet" href="css\index.css">
    <link rel="stylesheet" href="css\department.css">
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
                        <a href="signup.php" class="btn btn-primary">Apply Now</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </header>

    <!-- Department Hero -->
    <section class="dept-hero" style="background: linear-gradient(135deg, rgba(26, 95, 122, 0.92), rgba(21, 152, 149, 0.88)), url('https://images.unsplash.com/photo-1457369804613-52c61a468e7d?w=1600') center/cover;">
        <div class="container">
            <div class="dept-hero-content">
                <div class="breadcrumb">
                    <a href="index.php">Home</a>
                    <span>/</span>
                    <a href="index.php#departments">Departments</a>
                    <span>/</span>
                    <span>Arts & Humanities</span>
                </div>
                <h1>Arts & Humanities</h1>
                <p class="dept-tagline">Exploring Human Culture, Expression, and Thought</p>
            </div>
        </div>
    </section>

    <!-- Department Overview -->
    <section class="dept-overview">
        <div class="container">
            <div class="overview-grid">
                <div class="overview-content">
                    <h2>Excellence in Humanities Education</h2>
                    <p>The Department of Arts & Humanities at University of Nepal offers comprehensive programs in Literature, History, Philosophy, and Cultural Studies, preparing students to become critical thinkers, effective communicators, and culturally aware global citizens.</p>
                    <p>Our curriculum combines classical and contemporary perspectives through rigorous analysis, creative expression, and interdisciplinary study, ensuring graduates are equipped with the intellectual tools to understand human experience, cultural diversity, and social complexity.</p>
                    
                    <div class="overview-stats">
                        <div class="stat-box">
                            <span class="stat-number">550+</span>
                            <span class="stat-label">Students Enrolled</span>
                        </div>
                        <div class="stat-box">
                            <span class="stat-number">35+</span>
                            <span class="stat-label">Expert Faculty</span>
                        </div>
                        <div class="stat-box">
                            <span class="stat-number">88%</span>
                            <span class="stat-label">Graduate Success</span>
                        </div>
                    </div>
                </div>
                <div class="overview-image">
                    <img src="img\arts.jpeg" alt="Library Study">
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="dept-features">
        <div class="container">
            <div class="section-header">
                <h2>Why Choose Arts & Humanities at UN</h2>
                <p>Our programs emphasize critical thinking, cultural literacy, and effective communication skills</p>
            </div>
            <div class="features-grid">
                <div class="feature-box">
                    <div class="feature-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"></path>
                            <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"></path>
                        </svg>
                    </div>
                    <h3>Extensive Library Resources</h3>
                    <p>Access to vast collections of books, journals, archives, and digital humanities resources</p>
                </div>
                <div class="feature-box">
                    <div class="feature-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M12 20h9"></path>
                            <path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z"></path>
                        </svg>
                    </div>
                    <h3>Writing & Research</h3>
                    <p>Develop advanced writing skills and conduct original research in your field of interest</p>
                </div>
                <div class="feature-box">
                    <div class="feature-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <circle cx="12" cy="12" r="10"></circle>
                            <line x1="2" y1="12" x2="22" y2="12"></line>
                            <path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"></path>
                        </svg>
                    </div>
                    <h3>Cultural Diversity</h3>
                    <p>Study diverse cultures, literatures, and philosophical traditions from around the world</p>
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
                    <h3>Small Seminars</h3>
                    <p>Engage in intimate classroom discussions and personalized faculty mentorship</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Programs Section -->
    <section class="dept-programs">
        <div class="container">
            <div class="section-header">
                <h2>Arts & Humanities Programs</h2>
                <p>Choose from our comprehensive humanities programs designed to develop critical thinking and cultural understanding</p>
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
                    <h3>Bachelor of Arts in English Literature</h3>
                    <p>Comprehensive study of British, American, and world literature from classical to contemporary periods with focus on critical analysis.</p>
                    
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
                        <li>Literary theory and criticism</li>
                        <li>Creative writing workshops</li>
                        <li>World literature perspectives</li>
                        <li>Senior thesis project</li>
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
                    <h3>Bachelor of Arts in History</h3>
                    <p>In-depth exploration of world history, South Asian history, and historical methodologies for understanding the past.</p>
                    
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
                        <li>Ancient to modern world history</li>
                        <li>Historical research methods</li>
                        <li>Archive and primary source analysis</li>
                        <li>Public history and preservation</li>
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
                    <h3>Bachelor of Arts in Philosophy</h3>
                    <p>Critical examination of fundamental questions about knowledge, reality, ethics, and human existence through Eastern and Western traditions.</p>
                    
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
                        <li>Logic and critical reasoning</li>
                        <li>Ethics and moral philosophy</li>
                        <li>Eastern and Western philosophy</li>
                        <li>Contemporary philosophical debates</li>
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
                    <h3>Bachelor in Cultural Studies</h3>
                    <p>Interdisciplinary program examining culture, society, media, and identity through critical and theoretical frameworks.</p>
                    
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
                        <li>Media and communication studies</li>
                        <li>Gender and identity studies</li>
                        <li>Popular culture analysis</li>
                        <li>Cultural theory and methodology</li>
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
                    <h3>Master of Arts</h3>
                    <p>Advanced research program with specializations in Literature, History, Philosophy, or Cultural Studies.</p>
                    
                    <div class="program-meta">
                        <div class="meta-item">
                            <span class="meta-label">Credits</span>
                            <span class="meta-value">48</span>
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
                        <li>Advanced seminars in specialization</li>
                        <li>Conference presentation opportunities</li>
                        <li>Teaching and research assistantships</li>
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
                    <h3>Bachelor of Fine Arts</h3>
                    <p>Creative program in visual arts, performing arts, and art history with studio practice and critical theory.</p>
                    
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
                        <li>Studio art practice and technique</li>
                        <li>Art history and criticism</li>
                        <li>Exhibition and portfolio development</li>
                        <li>Contemporary art practices</li>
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
                <h2>Core Humanities Curriculum</h2>
                <p>Our comprehensive curriculum covers diverse perspectives and methodologies in the humanities</p>
            </div>
            <div class="curriculum-grid">
                <div class="curriculum-category">
                    <h3>Foundation Courses</h3>
                    <ul class="course-list">
                        <li>Introduction to Literature</li>
                        <li>World History Survey</li>
                        <li>Introduction to Philosophy</li>
                        <li>Critical Thinking and Writing</li>
                        <li>Research Methods</li>
                        <li>Cultural Theory</li>
                    </ul>
                </div>
                <div class="curriculum-category">
                    <h3>Specialized Studies</h3>
                    <ul class="course-list">
                        <li>Literary Analysis</li>
                        <li>Historical Interpretation</li>
                        <li>Philosophical Ethics</li>
                        <li>Comparative Literature</li>
                        <li>Modern Cultural Studies</li>
                        <li>Art and Aesthetics</li>
                    </ul>
                </div>
                <div class="curriculum-category">
                    <h3>Advanced Topics</h3>
                    <ul class="course-list">
                        <li>Postcolonial Studies</li>
                        <li>Digital Humanities</li>
                        <li>Gender Studies</li>
                        <li>Global Literature</li>
                        <li>Public Humanities</li>
                        <li>Senior Capstone Project</li>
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
                <p>Our humanities graduates pursue diverse careers in education, publishing, media, and public service</p>
            </div>
            <div class="careers-grid">
                <div class="career-box">
                    <h3>Content Writer/Editor</h3>
                    <span class="salary-range">$50,000 - $85,000</span>
                    <p>Create and edit content for publications, websites, and marketing materials</p>
                </div>
                <div class="career-box">
                    <h3>Teacher/Educator</h3>
                    <span class="salary-range">$45,000 - $80,000</span>
                    <p>Teach humanities subjects in schools, colleges, or educational institutions</p>
                </div>
                <div class="career-box">
                    <h3>Museum Curator</h3>
                    <span class="salary-range">$55,000 - $95,000</span>
                    <p>Manage collections, design exhibitions, and preserve cultural heritage</p>
                </div>
                <div class="career-box">
                    <h3>Cultural Analyst</h3>
                    <span class="salary-range">$60,000 - $100,000</span>
                    <p>Research and analyze cultural trends for media, marketing, and policy organizations</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Admissions Section -->
    <section class="dept-admissions">
        <div class="container">
            <div class="admissions-content">
                <h2>Admissions Requirements</h2>
                <p>Join our community of critical thinkers and cultural scholars. Review our admission requirements and start your application today.</p>
                
                <div class="requirements-grid">
                    <div class="requirement-item">
                        <h4>Undergraduate Requirements</h4>
                        <ul>
                            <li>High school diploma or equivalent</li>
                            <li>Minimum GPA of 2.8</li>
                            <li>Strong writing and reading skills</li>
                            <li>English proficiency test scores</li>
                            <li>Personal statement or essay</li>
                        </ul>
                    </div>
                    <div class="requirement-item">
                        <h4>Graduate Requirements</h4>
                        <ul>
                            <li>Bachelor's degree in humanities or related field</li>
                            <li>Minimum GPA of 3.0</li>
                            <li>Writing sample (20-30 pages)</li>
                            <li>Research proposal or statement of purpose</li>
                            <li>Three letters of recommendation</li>
                        </ul>
                    </div>
                    <div class="requirement-item">
                        <h4>Application Deadlines</h4>
                        <ul>
                            <li>Fall Semester: July 15</li>
                            <li>Spring Semester: December 15</li>
                            <li>Portfolio deadline: One month prior</li>
                            <li>International Students: 2 months prior</li>
                            <li>Scholarship applications: Early deadline</li>
                        </ul>
                    </div>
                </div>
                
                <div class="cta-buttons">
                    <a href="signup.php" class="btn btn-primary btn-large">Start Your Application</a>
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
                    <p>Have questions about our arts and humanities programs? Our admissions team is here to guide you through the application process.</p>
                    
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
                                <p>Arts & Humanities Department<br>University of Nepal<br>Kathmandu, Nepal</p>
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
                                <p>+977-1-1234571<br>Extension: 601<br>Mon-Fri, 9AM-5PM</p>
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
                                <p>arts@universitynepal.edu.np<br>admissions.arts@universitynepal.edu.np</p>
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
                        <li><a href="dept_arts_humanities.php">Arts & Humanities</a></li>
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