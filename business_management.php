<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Business Management - University of Nepal</title>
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
    <section class="dept-hero" style="background: linear-gradient(135deg, rgba(26, 95, 122, 0.92), rgba(21, 152, 149, 0.88)), url('https://images.unsplash.com/photo-1454165804606-c3d57bc86b40?w=1600') center/cover;">
        <div class="container">
            <div class="dept-hero-content">
                <div class="breadcrumb">
                    <a href="index.php">Home</a>
                    <span>/</span>
                    <a href="index.php#departments">Departments</a>
                    <span>/</span>
                    <span>Business Management</span>
                </div>
                <h1>Business Management</h1>
                <p class="dept-tagline">Shaping Tomorrow's Business Leaders</p>
            </div>
        </div>
    </section>

    <!-- Department Overview -->
    <section class="dept-overview">
        <div class="container">
            <div class="overview-grid">
                <div class="overview-content">
                    <h2>Excellence in Business Education</h2>
                    <p>The Department of Business Management at University of Nepal offers world-class programs in MBA, BBA, and specialized business disciplines, preparing students to become innovative leaders and strategic thinkers in the global business landscape.</p>
                    <p>Our curriculum integrates cutting-edge business theory with practical application through case studies, industry projects, and internships, ensuring graduates are equipped with the skills, knowledge, and ethical foundation to excel in dynamic business environments.</p>
                    
                    <div class="overview-stats">
                        <div class="stat-box">
                            <span class="stat-number">1200+</span>
                            <span class="stat-label">Students Enrolled</span>
                        </div>
                        <div class="stat-box">
                            <span class="stat-number">60+</span>
                            <span class="stat-label">Expert Faculty</span>
                        </div>
                        <div class="stat-box">
                            <span class="stat-number">95%</span>
                            <span class="stat-label">Placement Rate</span>
                        </div>
                    </div>
                </div>
                <div class="overview-image">
                    <img src="img\business.jpeg" alt="Business Classroom">
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="dept-features">
        <div class="container">
            <div class="section-header">
                <h2>Why Choose Business Management at UN</h2>
                <p>Our business programs are internationally accredited and recognized for excellence in management education and research</p>
            </div>
            <div class="features-grid">
                <div class="feature-box">
                    <div class="feature-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                            <circle cx="9" cy="7" r="4"></circle>
                            <path d="M23 21v-2a4 4 0 0 0-3-3.87"></path>
                            <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                        </svg>
                    </div>
                    <h3>Industry Connections</h3>
                    <p>Strong partnerships with leading corporations, startups, and consulting firms for internships and career opportunities</p>
                </div>
                <div class="feature-box">
                    <div class="feature-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M12 2L2 7l10 5 10-5-10-5z"></path>
                            <path d="M2 17l10 5 10-5"></path>
                            <path d="M2 12l10 5 10-5"></path>
                        </svg>
                    </div>
                    <h3>Case-Based Learning</h3>
                    <p>Practical learning through real-world business cases, simulations, and interactive workshops</p>
                </div>
                <div class="feature-box">
                    <div class="feature-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <circle cx="12" cy="12" r="10"></circle>
                            <line x1="2" y1="12" x2="22" y2="12"></line>
                            <path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"></path>
                        </svg>
                    </div>
                    <h3>Global Perspective</h3>
                    <p>International exchange programs and global business curriculum with multinational exposure</p>
                </div>
                <div class="feature-box">
                    <div class="feature-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                            <circle cx="12" cy="7" r="4"></circle>
                        </svg>
                    </div>
                    <h3>Expert Mentorship</h3>
                    <p>Guidance from accomplished faculty and industry leaders with extensive business experience</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Programs Section -->
    <section class="dept-programs">
        <div class="container">
            <div class="section-header">
                <h2>Business Management Programs</h2>
                <p>Choose from our comprehensive business programs, each designed to develop critical thinking, leadership, and entrepreneurial skills</p>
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
                    <h3>Bachelor of Business Administration (BBA)</h3>
                    <p>Comprehensive undergraduate program covering all fundamental aspects of business including management, marketing, finance, and entrepreneurship.</p>
                    
                    <div class="program-meta">
                        <div class="meta-item">
                            <span class="meta-label">Credits</span>
                            <span class="meta-value">126</span>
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
                        <li>Foundation in all business disciplines</li>
                        <li>Specialization tracks in final year</li>
                        <li>Mandatory internship program</li>
                        <li>Business simulation projects</li>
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
                    <h3>Master of Business Administration (MBA)</h3>
                    <p>Premier graduate program developing strategic leadership and advanced management capabilities for senior business roles.</p>
                    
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
                        <li>Specializations in Finance, Marketing, HR, and Operations</li>
                        <li>Live consulting projects with companies</li>
                        <li>International study tour opportunities</li>
                        <li>Executive speaker series and networking</li>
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
                    <h3>BBA in Accounting & Finance</h3>
                    <p>Specialized program focusing on financial management, accounting principles, investment analysis, and corporate finance.</p>
                    
                    <div class="program-meta">
                        <div class="meta-item">
                            <span class="meta-label">Credits</span>
                            <span class="meta-value">126</span>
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
                        <li>CPA and CFA exam preparation</li>
                        <li>Advanced financial modeling and analysis</li>
                        <li>Corporate finance and investment banking</li>
                        <li>Internships with financial institutions</li>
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
                    <h3>BBA in Marketing Management</h3>
                    <p>Dynamic program emphasizing brand management, digital marketing, consumer behavior, and strategic marketing planning.</p>
                    
                    <div class="program-meta">
                        <div class="meta-item">
                            <span class="meta-label">Credits</span>
                            <span class="meta-value">126</span>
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
                        <li>Digital and social media marketing</li>
                        <li>Brand strategy and consumer insights</li>
                        <li>Market research and analytics</li>
                        <li>Real campaign development projects</li>
                    </ul>
                    
                    <a href="enroll_student.php" class="btn btn-primary">Apply Now</a>
                </div>

                <div class="program-card">
                    <div class="program-header">
                        <span class="program-level">Graduate</span>
                        <div class="program-duration">
                            <div>1.5 Years</div>
                            <small>3 Semesters</small>
                        </div>
                    </div>
                    <h3>Executive MBA</h3>
                    <p>Flexible program designed for working professionals seeking to advance their careers while gaining strategic business expertise.</p>
                    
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
                            <span class="meta-value">Weekend</span>
                        </div>
                    </div>
                    
                    <ul class="program-highlights">
                        <li>Weekend and evening classes</li>
                        <li>Designed for 5+ years work experience</li>
                        <li>Leadership and strategy focus</li>
                        <li>Peer learning from diverse industries</li>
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
                    <h3>BBA in Entrepreneurship</h3>
                    <p>Innovative program nurturing entrepreneurial mindset, startup development, business planning, and venture creation skills.</p>
                    
                    <div class="program-meta">
                        <div class="meta-item">
                            <span class="meta-label">Credits</span>
                            <span class="meta-value">126</span>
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
                        <li>Startup incubation support</li>
                        <li>Venture capital and funding strategies</li>
                        <li>Innovation and design thinking</li>
                        <li>Mentorship from successful entrepreneurs</li>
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
                <h2>Core Business Curriculum</h2>
                <p>Our comprehensive curriculum covers essential business disciplines and advanced specialized topics</p>
            </div>
            <div class="curriculum-grid">
                <div class="curriculum-category">
                    <h3>Foundation Courses</h3>
                    <ul class="course-list">
                        <li>Principles of Management</li>
                        <li>Business Economics</li>
                        <li>Financial Accounting</li>
                        <li>Business Statistics</li>
                        <li>Organizational Behavior</li>
                        <li>Business Communication</li>
                    </ul>
                </div>
                <div class="curriculum-category">
                    <h3>Core Business Areas</h3>
                    <ul class="course-list">
                        <li>Strategic Management</li>
                        <li>Marketing Management</li>
                        <li>Financial Management</li>
                        <li>Operations Management</li>
                        <li>Human Resource Management</li>
                        <li>Business Law and Ethics</li>
                    </ul>
                </div>
                <div class="curriculum-category">
                    <h3>Advanced Topics</h3>
                    <ul class="course-list">
                        <li>International Business</li>
                        <li>Digital Marketing and Analytics</li>
                        <li>Entrepreneurship and Innovation</li>
                        <li>Business Intelligence</li>
                        <li>Corporate Governance</li>
                        <li>Capstone Business Project</li>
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
                <p>Our business graduates are employed by leading corporations, consulting firms, startups, and international organizations</p>
            </div>
            <div class="careers-grid">
                <div class="career-box">
                    <h3>Business Analyst</h3>
                    <span class="salary-range">$65,000 - $110,000</span>
                    <p>Analyze business processes, identify improvements, and implement data-driven solutions</p>
                </div>
                <div class="career-box">
                    <h3>Marketing Manager</h3>
                    <span class="salary-range">$70,000 - $125,000</span>
                    <p>Develop marketing strategies, manage campaigns, and build brand awareness</p>
                </div>
                <div class="career-box">
                    <h3>Financial Analyst</h3>
                    <span class="salary-range">$68,000 - $115,000</span>
                    <p>Conduct financial planning, investment analysis, and corporate finance operations</p>
                </div>
                <div class="career-box">
                    <h3>Management Consultant</h3>
                    <span class="salary-range">$80,000 - $140,000</span>
                    <p>Advise organizations on strategy, operations, and organizational transformation</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Admissions Section -->
    <section class="dept-admissions">
        <div class="container">
            <div class="admissions-content">
                <h2>Admissions Requirements</h2>
                <p>Join our community of future business leaders and innovators. Review our admission requirements and start your application today.</p>
                
                <div class="requirements-grid">
                    <div class="requirement-item">
                        <h4>BBA Requirements</h4>
                        <ul>
                            <li>High school diploma or equivalent</li>
                            <li>Minimum GPA of 3.0</li>
                            <li>English proficiency test scores</li>
                            <li>Personal statement of purpose</li>
                            <li>Entrance examination</li>
                        </ul>
                    </div>
                    <div class="requirement-item">
                        <h4>MBA Requirements</h4>
                        <ul>
                            <li>Bachelor's degree in any discipline</li>
                            <li>Minimum GPA of 3.2</li>
                            <li>GMAT/GRE scores (recommended)</li>
                            <li>2+ years work experience (preferred)</li>
                            <li>Two letters of recommendation</li>
                        </ul>
                    </div>
                    <div class="requirement-item">
                        <h4>Application Deadlines</h4>
                        <ul>
                            <li>Fall Semester: July 15</li>
                            <li>Spring Semester: December 15</li>
                            <li>Executive MBA: Rolling admissions</li>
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
                    <p>Have questions about our business programs? Our admissions team is here to guide you through the application process.</p>
                    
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
                                <p>Business Management Department<br>University of Nepal<br>Kathmandu, Nepal</p>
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
                                <p>+977-1-1234569<br>Extension: 401<br>Mon-Fri, 9AM-5PM</p>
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
                                <p>business@universitynepal.edu.np<br>admissions.bba@universitynepal.edu.np</p>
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