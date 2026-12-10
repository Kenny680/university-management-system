<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sciences - University of Nepal</title>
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
    <section class="dept-hero" style="background: linear-gradient(135deg, rgba(26, 95, 122, 0.92), rgba(21, 152, 149, 0.88)), url('https://images.unsplash.com/photo-1532094349884-543bc11b234d?w=1600') center/cover;">
        <div class="container">
            <div class="dept-hero-content">
                <div class="breadcrumb">
                    <a href="index.php">Home</a>
                    <span>/</span>
                    <a href="index.php#departments">Departments</a>
                    <span>/</span>
                    <span>Sciences</span>
                </div>
                <h1>Sciences</h1>
                <p class="dept-tagline">Exploring Nature's Mysteries Through Scientific Inquiry</p>
            </div>
        </div>
    </section>

    <!-- Department Overview -->
    <section class="dept-overview">
        <div class="container">
            <div class="overview-grid">
                <div class="overview-content">
                    <h2>Excellence in Scientific Education</h2>
                    <p>The Department of Sciences at University of Nepal offers comprehensive programs in Physics, Chemistry, Biology, and Environmental Science, preparing students to become innovative researchers and problem solvers in the natural sciences.</p>
                    <p>Our curriculum combines rigorous theoretical foundations with extensive laboratory research and fieldwork, ensuring graduates are equipped with analytical thinking, experimental skills, and scientific methods to advance knowledge and address global challenges.</p>
                    
                    <div class="overview-stats">
                        <div class="stat-box">
                            <span class="stat-number">650+</span>
                            <span class="stat-label">Students Enrolled</span>
                        </div>
                        <div class="stat-box">
                            <span class="stat-number">40+</span>
                            <span class="stat-label">Expert Faculty</span>
                        </div>
                        <div class="stat-box">
                            <span class="stat-number">92%</span>
                            <span class="stat-label">Research Participation</span>
                        </div>
                    </div>
                </div>
                <div class="overview-image">
                    <img src="img\science.jpeg" alt="Science Lab">
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="dept-features">
        <div class="container">
            <div class="section-header">
                <h2>Why Choose Sciences at UN</h2>
                <p>Our science programs are equipped with modern laboratories and research facilities for hands-on learning</p>
            </div>
            <div class="features-grid">
                <div class="feature-box">
                    <div class="feature-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M9 11l3 3L22 4"></path>
                            <path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"></path>
                        </svg>
                    </div>
                    <h3>Advanced Laboratories</h3>
                    <p>State-of-the-art labs with modern equipment for physics, chemistry, biology, and environmental studies</p>
                </div>
                <div class="feature-box">
                    <div class="feature-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <circle cx="12" cy="12" r="10"></circle>
                            <path d="M12 16v-4"></path>
                            <path d="M12 8h.01"></path>
                        </svg>
                    </div>
                    <h3>Research Opportunities</h3>
                    <p>Undergraduate and graduate research programs with faculty mentorship and publication opportunities</p>
                </div>
                <div class="feature-box">
                    <div class="feature-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path>
                            <polyline points="9 22 9 12 15 12 15 22"></polyline>
                        </svg>
                    </div>
                    <h3>Field Studies</h3>
                    <p>Regular field trips and environmental research expeditions to diverse ecosystems</p>
                </div>
                <div class="feature-box">
                    <div class="feature-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M12 2L2 7l10 5 10-5-10-5z"></path>
                            <path d="M2 17l10 5 10-5"></path>
                            <path d="M2 12l10 5 10-5"></path>
                        </svg>
                    </div>
                    <h3>Interdisciplinary Approach</h3>
                    <p>Cross-disciplinary collaboration between physics, chemistry, biology, and environmental science</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Programs Section -->
    <section class="dept-programs">
        <div class="container">
            <div class="section-header">
                <h2>Science Programs</h2>
                <p>Choose from our comprehensive science programs designed to develop critical thinking and research skills</p>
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
                    <h3>Bachelor of Science in Physics</h3>
                    <p>Comprehensive program covering classical mechanics, quantum physics, thermodynamics, electromagnetism, and modern physics.</p>
                    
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
                        <li>Theoretical and experimental physics</li>
                        <li>Computational physics methods</li>
                        <li>Advanced laboratory experiments</li>
                        <li>Research project in final year</li>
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
                    <h3>Bachelor of Science in Chemistry</h3>
                    <p>In-depth study of organic, inorganic, physical, and analytical chemistry with extensive laboratory work.</p>
                    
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
                        <li>Synthetic and analytical chemistry</li>
                        <li>Spectroscopy and instrumentation</li>
                        <li>Industrial chemistry applications</li>
                        <li>Hands-on laboratory training</li>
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
                    <h3>Bachelor of Science in Biology</h3>
                    <p>Comprehensive program in cellular biology, genetics, ecology, microbiology, and evolutionary biology.</p>
                    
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
                        <li>Molecular and cellular biology</li>
                        <li>Biodiversity and conservation</li>
                        <li>Field ecology and research</li>
                        <li>Biotechnology applications</li>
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
                    <h3>Bachelor in Environmental Science</h3>
                    <p>Interdisciplinary program focusing on environmental systems, sustainability, conservation, and climate change.</p>
                    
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
                        <li>Environmental impact assessment</li>
                        <li>Climate science and modeling</li>
                        <li>Natural resource management</li>
                        <li>Sustainability and policy</li>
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
                    <h3>Master of Science</h3>
                    <p>Advanced research program with specializations in Physics, Chemistry, Biology, or Environmental Science.</p>
                    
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
                        <li>Advanced coursework in specialization</li>
                        <li>Conference presentation opportunities</li>
                        <li>Research and teaching assistantships</li>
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
                    <h3>Bachelor in Biotechnology</h3>
                    <p>Specialized program integrating biology, chemistry, and technology for applications in medicine and industry.</p>
                    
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
                        <li>Genetic engineering and genomics</li>
                        <li>Industrial biotechnology</li>
                        <li>Pharmaceutical biotechnology</li>
                        <li>Bioinformatics and computational biology</li>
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
                <h2>Core Science Curriculum</h2>
                <p>Our comprehensive curriculum covers fundamental and advanced topics across all scientific disciplines</p>
            </div>
            <div class="curriculum-grid">
                <div class="curriculum-category">
                    <h3>Foundation Sciences</h3>
                    <ul class="course-list">
                        <li>General Physics</li>
                        <li>General Chemistry</li>
                        <li>General Biology</li>
                        <li>Mathematics for Scientists</li>
                        <li>Scientific Method and Research</li>
                        <li>Laboratory Techniques</li>
                    </ul>
                </div>
                <div class="curriculum-category">
                    <h3>Specialized Courses</h3>
                    <ul class="course-list">
                        <li>Quantum Mechanics</li>
                        <li>Organic Chemistry</li>
                        <li>Molecular Biology</li>
                        <li>Ecology and Evolution</li>
                        <li>Environmental Chemistry</li>
                        <li>Analytical Instrumentation</li>
                    </ul>
                </div>
                <div class="curriculum-category">
                    <h3>Research & Applications</h3>
                    <ul class="course-list">
                        <li>Scientific Writing</li>
                        <li>Data Analysis and Statistics</li>
                        <li>Research Project</li>
                        <li>Industrial Applications</li>
                        <li>Ethics in Science</li>
                        <li>Capstone Research Thesis</li>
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
                <p>Our science graduates pursue careers in research, healthcare, environmental agencies, and industry</p>
            </div>
            <div class="careers-grid">
                <div class="career-box">
                    <h3>Research Scientist</h3>
                    <span class="salary-range">$65,000 - $110,000</span>
                    <p>Conduct scientific research in universities, government agencies, or private laboratories</p>
                </div>
                <div class="career-box">
                    <h3>Environmental Consultant</h3>
                    <span class="salary-range">$60,000 - $100,000</span>
                    <p>Assess environmental impact and develop sustainable solutions for organizations</p>
                </div>
                <div class="career-box">
                    <h3>Laboratory Manager</h3>
                    <span class="salary-range">$70,000 - $115,000</span>
                    <p>Oversee laboratory operations, research projects, and technical staff</p>
                </div>
                <div class="career-box">
                    <h3>Biotechnology Specialist</h3>
                    <span class="salary-range">$75,000 - $120,000</span>
                    <p>Develop biotechnology products and processes for pharmaceutical and agricultural industries</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Admissions Section -->
    <section class="dept-admissions">
        <div class="container">
            <div class="admissions-content">
                <h2>Admissions Requirements</h2>
                <p>Join our community of future scientists and researchers. Review our admission requirements and start your application today.</p>
                
                <div class="requirements-grid">
                    <div class="requirement-item">
                        <h4>Undergraduate Requirements</h4>
                        <ul>
                            <li>High school diploma with science background</li>
                            <li>Minimum GPA of 3.0 in Science subjects</li>
                            <li>Biology, Chemistry, and Physics prerequisites</li>
                            <li>Mathematics proficiency</li>
                            <li>English proficiency test scores</li>
                        </ul>
                    </div>
                    <div class="requirement-item">
                        <h4>Graduate Requirements</h4>
                        <ul>
                            <li>Bachelor's degree in relevant science field</li>
                            <li>Minimum GPA of 3.2</li>
                            <li>GRE scores (recommended)</li>
                            <li>Research experience or publications</li>
                            <li>Three letters of recommendation</li>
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
                    <p>Have questions about our science programs? Our admissions team is here to guide you through the application process.</p>
                    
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
                                <p>Sciences Department<br>University of Nepal<br>Kathmandu, Nepal</p>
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
                                <p>+977-1-1234570<br>Extension: 501<br>Mon-Fri, 9AM-5PM</p>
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
                                <p>sciences@universitynepal.edu.np<br>admissions.sci@universitynepal.edu.np</p>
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
                        <li><a href="dept_sciences.php">Sciences</a></li>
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