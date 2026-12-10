<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Engineering - University of Nepal</title>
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
                        <a href="signup.php" class="btn btn-primary">Apply Now</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </header>

    <!-- Department Hero -->
    <section class="dept-hero" style="background: linear-gradient(135deg, rgba(26, 95, 122, 0.92), rgba(21, 152, 149, 0.88)), url('https://images.unsplash.com/photo-1581091226825-a6a2a5aee158?w=1600') center/cover;">
        <div class="container">
            <div class="dept-hero-content">
                <div class="breadcrumb">
                    <a href="index.php">Home</a>
                    <span>/</span>
                    <a href="index.php#departments">Departments</a>
                    <span>/</span>
                    <span>Engineering</span>
                </div>
                <h1>Engineering</h1>
                <p class="dept-tagline">Building Tomorrow's Infrastructure Today</p>
            </div>
        </div>
    </section>

    <!-- Department Overview -->
    <section class="dept-overview">
        <div class="container">
            <div class="overview-grid">
                <div class="overview-content">
                    <h2>Excellence in Engineering Education</h2>
                    <p>The Department of Engineering at University of Nepal offers comprehensive programs across Civil, Mechanical, Electrical, and Electronics Engineering disciplines, preparing students to become innovative engineers and problem solvers.</p>
                    <p>Our curriculum combines rigorous theoretical foundations with extensive hands-on laboratory experience and real-world projects, ensuring graduates are equipped to design, implement, and optimize engineering solutions that address society's most pressing challenges.</p>
                    
                    <div class="overview-stats">
                        <div class="stat-box">
                            <span class="stat-number">800+</span>
                            <span class="stat-label">Students Enrolled</span>
                        </div>
                        <div class="stat-box">
                            <span class="stat-number">45+</span>
                            <span class="stat-label">Expert Faculty</span>
                        </div>
                        <div class="stat-box">
                            <span class="stat-number">98%</span>
                            <span class="stat-label">Placement Rate</span>
                        </div>
                    </div>
                </div>
                <div class="overview-image">
                    <img src="img\engineer.jpeg" alt="Engineering Lab">
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="dept-features">
        <div class="container">
            <div class="section-header">
                <h2>Why Choose Engineering at UN</h2>
                <p>Our engineering programs are accredited by international bodies and recognized for excellence in education and research</p>
            </div>
            <div class="features-grid">
                <div class="feature-box">
                    <div class="feature-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M12 2L2 7l10 5 10-5-10-5z"></path>
                            <path d="M2 17l10 5 10-5"></path>
                            <path d="M2 12l10 5 10-5"></path>
                        </svg>
                    </div>
                    <h3>Advanced Laboratories</h3>
                    <p>State-of-the-art labs equipped with modern tools for structural, thermal, electrical, and electronics experiments</p>
                </div>
                <div class="feature-box">
                    <div class="feature-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"></path>
                            <polyline points="3.27 6.96 12 12.01 20.73 6.96"></polyline>
                            <line x1="12" y1="22.08" x2="12" y2="12"></line>
                        </svg>
                    </div>
                    <h3>Industry Collaboration</h3>
                    <p>Active partnerships with leading engineering firms for internships, projects, and placement opportunities</p>
                </div>
                <div class="feature-box">
                    <div class="feature-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <circle cx="12" cy="12" r="10"></circle>
                            <line x1="2" y1="12" x2="22" y2="12"></line>
                            <path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"></path>
                        </svg>
                    </div>
                    <h3>Global Accreditation</h3>
                    <p>Programs accredited by international engineering bodies ensuring global recognition</p>
                </div>
                <div class="feature-box">
                    <div class="feature-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
                            <polyline points="22 4 12 14.01 9 11.01"></polyline>
                        </svg>
                    </div>
                    <h3>Professional Certification</h3>
                    <p>Preparation for professional engineering licenses and industry certifications</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Programs Section -->
    <section class="dept-programs">
        <div class="container">
            <div class="section-header">
                <h2>Engineering Programs</h2>
                <p>Choose from our comprehensive engineering disciplines, each designed to prepare you for professional practice and leadership</p>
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
                    <h3>Bachelor of Civil Engineering</h3>
                    <p>Comprehensive program covering structural design, construction management, transportation engineering, and water resources management.</p>
                    
                    <div class="program-meta">
                        <div class="meta-item">
                            <span class="meta-label">Credits</span>
                            <span class="meta-value">144</span>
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
                        <li>Focus on infrastructure development and design</li>
                        <li>Surveying and construction site training</li>
                        <li>Structural analysis and seismic design</li>
                        <li>Environmental impact assessment projects</li>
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
                    <h3>Bachelor of Mechanical Engineering</h3>
                    <p>Advanced study in thermodynamics, fluid mechanics, manufacturing processes, and automotive systems engineering.</p>
                    
                    <div class="program-meta">
                        <div class="meta-item">
                            <span class="meta-label">Credits</span>
                            <span class="meta-value">144</span>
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
                        <li>Specializations in automotive and thermal systems</li>
                        <li>CAD/CAM and manufacturing technology</li>
                        <li>Robotics and automation training</li>
                        <li>Industry internships in manufacturing</li>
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
                    <h3>Bachelor of Electrical Engineering</h3>
                    <p>Comprehensive training in power systems, renewable energy, control systems, and electrical machine design.</p>
                    
                    <div class="program-meta">
                        <div class="meta-item">
                            <span class="meta-label">Credits</span>
                            <span class="meta-value">144</span>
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
                        <li>Focus on power generation and distribution</li>
                        <li>Renewable energy systems and sustainability</li>
                        <li>High voltage engineering and protection</li>
                        <li>Smart grid and power electronics</li>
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
                    <h3>Bachelor of Electronics Engineering</h3>
                    <p>Advanced program in embedded systems, VLSI design, telecommunications, and Internet of Things technology.</p>
                    
                    <div class="program-meta">
                        <div class="meta-item">
                            <span class="meta-label">Credits</span>
                            <span class="meta-value">144</span>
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
                        <li>Specialization in IoT and communication systems</li>
                        <li>Microcontroller and embedded systems design</li>
                        <li>Digital signal processing applications</li>
                        <li>VLSI design and semiconductor technology</li>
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
                    <h3>Master of Engineering</h3>
                    <p>Advanced research-oriented program with specializations in all engineering disciplines, emphasizing innovation and research.</p>
                    
                    <div class="program-meta">
                        <div class="meta-item">
                            <span class="meta-label">Credits</span>
                            <span class="meta-value">66</span>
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
                        <li>Advanced coursework in chosen specialization</li>
                        <li>Opportunities to publish research papers</li>
                        <li>Teaching and research assistantships available</li>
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
                <h2>Core Engineering Curriculum</h2>
                <p>Our comprehensive curriculum covers fundamental and advanced topics across all engineering disciplines</p>
            </div>
            <div class="curriculum-grid">
                <div class="curriculum-category">
                    <h3>Fundamental Engineering</h3>
                    <ul class="course-list">
                        <li>Engineering Mathematics</li>
                        <li>Engineering Mechanics</li>
                        <li>Engineering Graphics</li>
                        <li>Engineering Materials</li>
                        <li>Thermodynamics</li>
                        <li>Fluid Mechanics</li>
                    </ul>
                </div>
                <div class="curriculum-category">
                    <h3>Specialized Courses</h3>
                    <ul class="course-list">
                        <li>Structural Analysis and Design</li>
                        <li>Power Systems Engineering</li>
                        <li>Manufacturing Processes</li>
                        <li>Digital Electronics</li>
                        <li>Control Systems</li>
                        <li>Communication Systems</li>
                    </ul>
                </div>
                <div class="curriculum-category">
                    <h3>Advanced Topics</h3>
                    <ul class="course-list">
                        <li>Renewable Energy Systems</li>
                        <li>Earthquake Engineering</li>
                        <li>Robotics and Automation</li>
                        <li>Embedded Systems Design</li>
                        <li>Project Management</li>
                        <li>Professional Ethics</li>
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
                <p>Our engineering graduates are employed by leading companies in construction, manufacturing, energy, and technology sectors</p>
            </div>
            <div class="careers-grid">
                <div class="career-box">
                    <h3>Civil Engineer</h3>
                    <span class="salary-range">$70,000 - $120,000</span>
                    <p>Design and oversee construction of infrastructure projects including buildings, roads, and bridges</p>
                </div>
                <div class="career-box">
                    <h3>Mechanical Engineer</h3>
                    <span class="salary-range">$75,000 - $125,000</span>
                    <p>Develop mechanical systems, machinery, and manufacturing processes for various industries</p>
                </div>
                <div class="career-box">
                    <h3>Electrical Engineer</h3>
                    <span class="salary-range">$80,000 - $130,000</span>
                    <p>Design power generation, transmission, and distribution systems for utilities and industries</p>
                </div>
                <div class="career-box">
                    <h3>Electronics Engineer</h3>
                    <span class="salary-range">$75,000 - $125,000</span>
                    <p>Develop electronic devices, embedded systems, and communication technologies</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Admissions Section -->
    <section class="dept-admissions">
        <div class="container">
            <div class="admissions-content">
                <h2>Admissions Requirements</h2>
                <p>Join our community of future engineers and innovators. Review our admission requirements and start your application today.</p>
                
                <div class="requirements-grid">
                    <div class="requirement-item">
                        <h4>Undergraduate Requirements</h4>
                        <ul>
                            <li>High school diploma with science background</li>
                            <li>Minimum GPA of 3.0 in Math and Science</li>
                            <li>Physics, Chemistry, and Mathematics prerequisites</li>
                            <li>English proficiency test scores</li>
                            <li>Entrance examination</li>
                        </ul>
                    </div>
                    <div class="requirement-item">
                        <h4>Graduate Requirements</h4>
                        <ul>
                            <li>Bachelor's degree in Engineering</li>
                            <li>Minimum GPA of 3.2</li>
                            <li>GRE scores (recommended)</li>
                            <li>Three letters of recommendation</li>
                            <li>Research proposal or statement of purpose</li>
                        </ul>
                    </div>
                    <div class="requirement-item">
                        <h4>Application Deadlines</h4>
                        <ul>
                            <li>Fall Semester: July 15</li>
                            <li>Spring Semester: December 15</li>
                            <li>Entrance Exam: June 1 (Fall), November 1 (Spring)</li>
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
                    <p>Have questions about our engineering programs? Our admissions team is here to guide you through the application process.</p>
                    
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
                                <p>Engineering Department<br>University of Nepal<br>Kathmandu, Nepal</p>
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
                                <p>+977-1-1234568<br>Extension: 302<br>Mon-Fri, 9AM-5PM</p>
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
                                <p>engineering@universitynepal.edu.np<br>admissions.eng@universitynepal.edu.np</p>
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