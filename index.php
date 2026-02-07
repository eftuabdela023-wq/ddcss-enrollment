<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DDCSS Enrollment System - Home</title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Roboto:wght@300;400;500&display=swap" rel="stylesheet">
    
    <style>
        /* Custom CSS Styles */
        :root {
            --primary-color: #0d47a1;
            --secondary-color: #1565c0;
            --accent-color: #ff8f00;
            --light-color: #e3f2fd;
            --dark-color: #0a2a5a;
            --success-color: #2e7d32;
            --warning-color: #ff8f00;
            --danger-color: #d32f2f;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Roboto', sans-serif;
            line-height: 1.6;
            color: #333;
            overflow-x: hidden;
        }
        
        h1, h2, h3, h4, h5, h6 {
            font-family: 'Poppins', sans-serif;
            font-weight: 600;
        }
        
        /* Navigation */
        .navbar {
            background-color: rgba(255, 255, 255, 0.95) !important;
            box-shadow: 0 2px 15px rgba(0, 0, 0, 0.1);
            padding: 15px 0;
            transition: all 0.3s ease;
        }
        
        .navbar.scrolled {
            padding: 10px 0;
            background-color: white !important;
        }
        
        .navbar-brand {
            font-weight: 700;
            font-size: 1.8rem;
            color: var(--primary-color) !important;
        }
        
        .nav-link {
            font-weight: 500;
            color: var(--dark-color) !important;
            margin: 0 10px;
            transition: color 0.3s ease;
        }
        
        .nav-link:hover {
            color: var(--primary-color) !important;
        }
        
        .btn-primary {
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            border: none;
            padding: 12px 30px;
            border-radius: 30px;
            font-weight: 500;
            transition: all 0.3s ease;
        }
        
        .btn-primary:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 20px rgba(13, 71, 161, 0.2);
        }
        
        .btn-outline-primary {
            color: var(--primary-color);
            border: 2px solid var(--primary-color);
            padding: 10px 28px;
            border-radius: 30px;
            font-weight: 500;
            transition: all 0.3s ease;
        }
        
        .btn-outline-primary:hover {
            background-color: var(--primary-color);
            color: white;
            transform: translateY(-3px);
            box-shadow: 0 10px 20px rgba(13, 71, 161, 0.2);
        }
        
        /* Hero Section with Technical Background */
        .hero-section {
            background: linear-gradient(135deg, rgba(13, 71, 161, 0.85), rgba(21, 101, 192, 0.85)),
                        url('https://images.unsplash.com/photo-1558494949-ef010cbdcc31?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=2074&q=80');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            color: white;
            padding: 150px 0 100px;
            position: relative;
            overflow: hidden;
        }
        
        .hero-content {
            position: relative;
            z-index: 2;
        }
        
        .hero-title {
            font-size: 3.5rem;
            font-weight: 700;
            margin-bottom: 20px;
            line-height: 1.2;
        }
        
        .hero-subtitle {
            font-size: 1.2rem;
            margin-bottom: 30px;
            opacity: 0.9;
            max-width: 700px;
        }
        
        .hero-image {
            position: relative;
            animation: float 3s ease-in-out infinite;
        }
        
        @keyframes float {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-20px); }
        }
        
        /* Features Section */
        .section-title {
            position: relative;
            margin-bottom: 60px;
        }
        
        .section-title h2 {
            font-size: 2.5rem;
            color: var(--dark-color);
            margin-bottom: 15px;
        }
        
        .section-title p {
            color: #666;
            font-size: 1.1rem;
            max-width: 700px;
            margin: 0 auto;
        }
        
        .feature-card {
            background: white;
            border-radius: 15px;
            padding: 40px 30px;
            text-align: center;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
            transition: all 0.3s ease;
            height: 100%;
            border: 1px solid rgba(0, 0, 0, 0.05);
        }
        
        .feature-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.12);
        }
        
        .feature-icon {
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, var(--light-color), white);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 25px;
            font-size: 32px;
            color: var(--primary-color);
            box-shadow: 0 10px 20px rgba(13, 71, 161, 0.1);
        }
        
        /* How It Works Section */
        .how-it-works {
            background-color: #f8f9fa;
        }
        
        .step-card {
            background: white;
            border-radius: 15px;
            padding: 30px;
            text-align: center;
            position: relative;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.05);
            height: 100%;
        }
        
        .step-number {
            width: 60px;
            height: 60px;
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            font-weight: 700;
            margin: 0 auto 25px;
            box-shadow: 0 10px 20px rgba(13, 71, 161, 0.2);
        }
        
        /* Statistics Section */
        .statistics {
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            color: white;
            padding: 80px 0;
        }
        
        .stat-item {
            text-align: center;
        }
        
        .stat-number {
            font-size: 3rem;
            font-weight: 700;
            margin-bottom: 10px;
        }
        
        .stat-text {
            font-size: 1.2rem;
            opacity: 0.9;
        }
        
        /* Form Sections */
        .form-section {
            display: none;
            padding: 80px 0;
            background-color: #f8f9fa;
        }
        
        .form-section.active {
            display: block;
            animation: fadeIn 0.5s ease;
        }
        
        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }
        
        .form-container {
            max-width: 500px;
            margin: 0 auto;
        }
        
        .form-card {
            background: white;
            border-radius: 15px;
            padding: 40px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
        }
        
        .form-switch {
            text-align: center;
            margin-top: 20px;
        }
        
        /* Team Section */
        .team-card {
            text-align: center;
            padding: 20px;
            border-radius: 10px;
            border: 1px solid #e0e0e0;
            transition: all 0.3s ease;
            height: 100%;
        }
        
        .team-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.1);
        }
        
        /* Footer */
        .footer {
            background-color: var(--dark-color);
            color: white;
            padding: 70px 0 30px;
        }
        
        .footer h5 {
            margin-bottom: 25px;
            position: relative;
            padding-bottom: 10px;
        }
        
        .footer h5::after {
            content: '';
            position: absolute;
            left: 0;
            bottom: 0;
            width: 50px;
            height: 3px;
            background-color: var(--accent-color);
        }
        
        .footer-links a {
            color: #bbdefb;
            text-decoration: none;
            display: block;
            margin-bottom: 10px;
            transition: color 0.3s ease;
        }
        
        .footer-links a:hover {
            color: white;
            padding-left: 5px;
        }
        
        .social-icons a {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 40px;
            height: 40px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            color: white;
            margin-right: 10px;
            transition: all 0.3s ease;
        }
        
        .social-icons a:hover {
            background: var(--primary-color);
            transform: translateY(-5px);
        }
        
        /* Animations */
        .fade-in {
            opacity: 0;
            transform: translateY(30px);
            transition: opacity 0.8s ease, transform 0.8s ease;
        }
        
        .fade-in.visible {
            opacity: 1;
            transform: translateY(0);
        }
        
        /* Custom Components */
        .gradient-text {
            background: linear-gradient(135deg, var(--primary-color), var(--accent-color));
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }
        
        .badge-custom {
            background: linear-gradient(135deg, var(--accent-color), #ffb300);
            color: white;
            padding: 8px 20px;
            border-radius: 30px;
            font-weight: 500;
            font-size: 0.9rem;
        }
        
        .card-hover-effect {
            transition: all 0.3s ease;
        }
        
        .card-hover-effect:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.12) !important;
        }
        
        /* Developer List Styles */
        .developer-list {
            list-style-type: none;
            padding-left: 0;
        }
        
        .developer-list li {
            padding: 5px 0;
            color: #bbdefb;
        }
        
        .developer-list li i {
            color: var(--accent-color);
            margin-right: 10px;
        }
        
        /* Active Navigation */
        .nav-link.active {
            color: var(--primary-color) !important;
            font-weight: 600;
        }
        
        /* Back to Home Button */
        .back-to-home {
            position: absolute;
            top: 20px;
            left: 20px;
            z-index: 1000;
        }
        
        /* Alert Messages */
        .alert {
            border-radius: 10px;
            border: none;
            margin-bottom: 20px;
        }
        
        /* Responsive Design */
        @media (max-width: 992px) {
            .hero-title {
                font-size: 2.8rem;
            }
            
            .section-title h2 {
                font-size: 2.2rem;
            }
        }
        
        @media (max-width: 768px) {
            .hero-title {
                font-size: 2.3rem;
            }
            
            .hero-subtitle {
                font-size: 1rem;
            }
            
            .section-title h2 {
                font-size: 1.8rem;
            }
            
            .stat-number {
                font-size: 2.5rem;
            }
            
            .form-card {
                padding: 30px 20px;
            }
        }
        
        @media (max-width: 576px) {
            .hero-title {
                font-size: 2rem;
            }
            
            .hero-section {
                padding: 120px 0 80px;
            }
        }
    </style>
</head>
<body>
    <!-- Navigation Bar -->
    <nav class="navbar navbar-expand-lg navbar-light fixed-top">
        <div class="container">
            <a class="navbar-brand" href="#" onclick="showHome()">
                <i class="fas fa-graduation-cap me-2"></i>
                DDCSS Enrollment
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link active" href="#" onclick="showHome()">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#" onclick="showSection('features')">Features</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#" onclick="showSection('how-it-works')">How It Works</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#" onclick="showSection('team')">Developers</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#" onclick="showSection('contact')">Contact</a>
                    </li>
                    <li class="nav-item ms-2">
                        <a href="#" class="btn btn-outline-primary" onclick="showLoginForm()">Login</a>
                    </li>
                    <li class="nav-item ms-2">
                        <a href="#" class="btn btn-primary" onclick="showRegisterForm()">Register</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Back to Home Button (Visible only on form pages) -->
    <div class="back-to-home" style="display: none;">
        <a href="#" class="btn btn-outline-primary" onclick="showHome()">
            <i class="fas fa-arrow-left me-2"></i> Back to Home
        </a>
    </div>

    <!-- Main Content Area -->
    <div id="main-content">
        <!-- Hero Section -->
        <section id="home" class="hero-section">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-lg-6 hero-content fade-in">
                        <span class="badge-custom mb-3">Digital Transformation</span>
                        <h1 class="hero-title">Dire Dawa Comprehensive Secondary School Online Enrollment System</h1>
                        <p class="hero-subtitle">Streamline your student enrollment process with our comprehensive digital platform. Experience faster, easier, and more efficient enrollment management for students, parents, and administrators.</p>
                        <div class="d-flex flex-wrap gap-3 mt-4">
                            <a href="#" class="btn btn-primary btn-lg" onclick="showStudentRegistrationForm()">
                                <i class="fas fa-user-plus me-2"></i> Student Registration
                            </a>
                            <a href="#" class="btn btn-outline-light btn-lg" onclick="showSection('features')">
                                <i class="fas fa-play-circle me-2"></i> Learn More
                            </a>
                        </div>
                        <div class="row mt-5 pt-3">
                            <div class="col-md-4">
                                <div class="d-flex align-items-center">
                                    <div class="bg-white rounded-circle p-3 me-3">
                                        <i class="fas fa-check text-primary fs-4"></i>
                                    </div>
                                    <div>
                                        <h5 class="mb-0">100% Digital</h5>
                                        <p class="mb-0 text-white-50">Paperless Process</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="d-flex align-items-center">
                                    <div class="bg-white rounded-circle p-3 me-3">
                                        <i class="fas fa-clock text-primary fs-4"></i>
                                    </div>
                                    <div>
                                        <h5 class="mb-0">24/7 Access</h5>
                                        <p class="mb-0 text-white-50">Anytime, Anywhere</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="d-flex align-items-center">
                                    <div class="bg-white rounded-circle p-3 me-3">
                                        <i class="fas fa-shield-alt text-primary fs-4"></i>
                                    </div>
                                    <div>
                                        <h5 class="mb-0">Secure</h5>
                                        <p class="mb-0 text-white-50">Data Protection</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6 hero-image fade-in">
                        <img src="https://cdn-icons-png.flaticon.com/512/3135/3135715.png" alt="Enrollment System" class="img-fluid">
                    </div>
                </div>
            </div>
        </section>

        <!-- Features Section -->
        <section id="features" class="py-5" style="display: none;">
            <div class="container">
                <div class="section-title text-center fade-in">
                    <h2>Powerful Features for All Stakeholders</h2>
                    <p>Our comprehensive enrollment system is designed to meet the needs of students, parents, and school administrators</p>
                </div>
                
                <div class="row g-4">
                    <div class="col-lg-4 col-md-6 fade-in">
                        <div class="feature-card card-hover-effect">
                            <div class="feature-icon">
                                <i class="fas fa-user-graduate"></i>
                            </div>
                            <h4 class="mb-3">Student Portal</h4>
                            <p class="text-muted">Students can easily register, submit applications, upload documents, and track their enrollment status in real-time.</p>
                            <ul class="list-unstyled text-start mt-3">
                                <li class="mb-2"><i class="fas fa-check-circle text-success me-2"></i> Online Registration</li>
                                <li class="mb-2"><i class="fas fa-check-circle text-success me-2"></i> Document Upload</li>
                                <li class="mb-2"><i class="fas fa-check-circle text-success me-2"></i> Application Tracking</li>
                                <li><i class="fas fa-check-circle text-success me-2"></i> Status Updates</li>
                            </ul>
                        </div>
                    </div>
                    
                    <div class="col-lg-4 col-md-6 fade-in">
                        <div class="feature-card card-hover-effect">
                            <div class="feature-icon">
                                <i class="fas fa-user-tie"></i>
                            </div>
                            <h4 class="mb-3">Administrator Panel</h4>
                            <p class="text-muted">School administrators can efficiently manage applications, verify documents, and generate comprehensive reports.</p>
                            <ul class="list-unstyled text-start mt-3">
                                <li class="mb-2"><i class="fas fa-check-circle text-success me-2"></i> Application Review</li>
                                <li class="mb-2"><i class="fas fa-check-circle text-success me-2"></i> Document Verification</li>
                                <li class="mb-2"><i class="fas fa-check-circle text-success me-2"></i> Report Generation</li>
                                <li><i class="fas fa-check-circle text-success me-2"></i> User Management</li>
                            </ul>
                        </div>
                    </div>
                    
                    <div class="col-lg-4 col-md-6 fade-in">
                        <div class="feature-card card-hover-effect">
                            <div class="feature-icon">
                                <i class="fas fa-chart-line"></i>
                            </div>
                            <h4 class="mb-3">Registrar Dashboard</h4>
                            <p class="text-muted">Registrars have full control over final approvals, class assignments, and enrollment statistics.</p>
                            <ul class="list-unstyled text-start mt-3">
                                <li class="mb-2"><i class="fas fa-check-circle text-success me-2"></i> Final Approval Authority</li>
                                <li class="mb-2"><i class="fas fa-check-circle text-success me-2"></i> Class Assignment</li>
                                <li class="mb-2"><i class="fas fa-check-circle text-success me-2"></i> Enrollment Analytics</li>
                                <li><i class="fas fa-check-circle text-success me-2"></i> Class List Generation</li>
                            </ul>
                        </div>
                    </div>
                </div>
                
                <div class="row mt-5 fade-in">
                    <div class="col-lg-12">
                        <div class="card border-0 bg-light">
                            <div class="card-body p-5">
                                <div class="row align-items-center">
                                    <div class="col-md-8">
                                        <h3 class="mb-3">Ready to Transform Your Enrollment Process?</h3>
                                        <p class="mb-0">Join hundreds of satisfied users who have streamlined their school enrollment with our system.</p>
                                    </div>
                                    <div class="col-md-4 text-md-end">
                                        <a href="#" class="btn btn-primary btn-lg" onclick="showStudentRegistrationForm()">
                                            <i class="fas fa-rocket me-2"></i> Get Started Now
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- How It Works Section -->
        <section id="how-it-works" class="how-it-works py-5" style="display: none;">
            <div class="container">
                <div class="section-title text-center fade-in">
                    <h2>Simple 4-Step Enrollment Process</h2>
                    <p>Our streamlined process makes enrollment quick and hassle-free for everyone involved</p>
                </div>
                
                <div class="row g-4">
                    <div class="col-lg-3 col-md-6 fade-in">
                        <div class="step-card">
                            <div class="step-number">1</div>
                            <h4 class="mb-3">Register Account</h4>
                            <p class="text-muted">Create your student or parent account with basic information and email verification.</p>
                            <div class="mt-4">
                                <i class="fas fa-user-plus fa-2x text-primary"></i>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-lg-3 col-md-6 fade-in">
                        <div class="step-card">
                            <div class="step-number">2</div>
                            <h4 class="mb-3">Fill Application</h4>
                            <p class="text-muted">Complete the online enrollment form with student details and academic information.</p>
                            <div class="mt-4">
                                <i class="fas fa-file-alt fa-2x text-primary"></i>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-lg-3 col-md-6 fade-in">
                        <div class="step-card">
                            <div class="step-number">3</div>
                            <h4 class="mb-3">Upload Documents</h4>
                            <p class="text-muted">Submit required documents like birth certificate, report cards, and identification.</p>
                            <div class="mt-4">
                                <i class="fas fa-upload fa-2x text-primary"></i>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-lg-3 col-md-6 fade-in">
                        <div class="step-card">
                            <div class="step-number">4</div>
                            <h4 class="mb-3">Track & Enroll</h4>
                            <p class="text-muted">Monitor application status and receive enrollment confirmation upon approval.</p>
                            <div class="mt-4">
                                <i class="fas fa-check-circle fa-2x text-primary"></i>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="text-center mt-5 fade-in">
                    <a href="#" class="btn btn-primary btn-lg px-5" onclick="showStudentRegistrationForm()">
                        <i class="fas fa-play me-2"></i> Start the Process
                    </a>
                </div>
            </div>
        </section>

        <!-- Statistics Section -->
        <section class="statistics fade-in" style="display: none;">
            <div class="container">
                <div class="row text-center">
                    <div class="col-lg-3 col-md-6 mb-5 mb-lg-0">
                        <div class="stat-item">
                            <div class="stat-number" data-count="1500">0</div>
                            <div class="stat-text">Students Enrolled</div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 mb-5 mb-lg-0">
                        <div class="stat-item">
                            <div class="stat-number" data-count="98">0</div>
                            <div class="stat-text">Success Rate</div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 mb-5 mb-md-0">
                        <div class="stat-item">
                            <div class="stat-number" data-count="75">0</div>
                            <div class="stat-text">Time Saved (%)</div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6">
                        <div class="stat-item">
                            <div class="stat-number" data-count="24">0</div>
                            <div class="stat-text">Hours Support</div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Developers Team Section -->
        <section id="team" class="py-5 bg-light" style="display: none;">
            <div class="container">
                <div class="section-title text-center fade-in">
                    <h2>Meet Our Development Team</h2>
                    <p>Information Technology Students of Haramaya University, Dire Dawa Center</p>
                </div>
                
                <div class="row g-4">
                    <div class="col-lg-3 col-md-6 fade-in">
                        <div class="team-card card-hover-effect">
                            <h4 class="mt-3">Mechael Jebril Ahmed</h4>
                            <p class="text-primary mb-2">Lead Developer</p>
                            <p class="text-muted small">Full-stack developer specializing in Laravel and database design</p>
                            <div class="mt-3">
                                <a href="mailto:mechaeljebril@gmail.com" class="text-primary mx-2">
                                    <i class="fas fa-envelope"></i>
                                </a>
                                <a href="https://github.com" class="text-primary mx-2" target="_blank">
                                    <i class="fab fa-github"></i>
                                </a>
                                <a href="https://linkedin.com" class="text-primary mx-2" target="_blank">
                                    <i class="fab fa-linkedin"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-lg-3 col-md-6 fade-in">
                        <div class="team-card card-hover-effect">
                            <h4 class="mt-3">Fuad Abdala Golobo</h4>
                            <p class="text-primary mb-2">Frontend Developer</p>
                            <p class="text-muted small">UI/UX specialist with expertise in HTML, CSS, and JavaScript</p>
                            <div class="mt-3">
                                <a href="#" class="text-primary mx-2">
                                    <i class="fas fa-envelope"></i>
                                </a>
                                <a href="https://github.com" class="text-primary mx-2" target="_blank">
                                    <i class="fab fa-github"></i>
                                </a>
                                <a href="https://linkedin.com" class="text-primary mx-2" target="_blank">
                                    <i class="fab fa-linkedin"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-lg-3 col-md-6 fade-in">
                        <div class="team-card card-hover-effect">
                            <h4 class="mt-3">Fandesh Shankor Rashid</h4>
                            <p class="text-primary mb-2">Database Specialist</p>
                            <p class="text-muted small">Database architect with expertise in MySQL optimization and security</p>
                            <div class="mt-3">
                                <a href="#" class="text-primary mx-2">
                                    <i class="fas fa-envelope"></i>
                                </a>
                                <a href="https://github.com" class="text-primary mx-2" target="_blank">
                                    <i class="fab fa-github"></i>
                                </a>
                                <a href="https://linkedin.com" class="text-primary mx-2" target="_blank">
                                    <i class="fab fa-linkedin"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-lg-3 col-md-6 fade-in">
                        <div class="team-card card-hover-effect">
                            <h4 class="mt-3">Ahmed Abdela Adem</h4>
                            <p class="text-primary mb-2">System Analyst</p>
                            <p class="text-muted small">Requirements analysis and system testing specialist</p>
                            <div class="mt-3">
                                <a href="#" class="text-primary mx-2">
                                    <i class="fas fa-envelope"></i>
                                </a>
                                <a href="https://github.com" class="text-primary mx-2" target="_blank">
                                    <i class="fab fa-github"></i>
                                </a>
                                <a href="https://linkedin.com" class="text-primary mx-2" target="_blank">
                                    <i class="fab fa-linkedin"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="row mt-5 fade-in">
                    <div class="col-lg-12">
                        <div class="card border-primary">
                            <div class="card-body text-center p-5">
                                <i class="fas fa-university fa-3x text-primary mb-4"></i>
                                <h3 class="mb-3">Haramaya University</h3>
                                <p class="lead mb-4">Dire Dawa Center - Information Technology Department</p>
                                <p class="text-muted">This project was developed as part of our final year project in Information Technology, focusing on modern web technologies and software engineering principles to solve real-world educational challenges.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Contact Section -->
        <section id="contact" class="py-5" style="display: none;">
            <div class="container">
                <div class="section-title text-center fade-in">
                    <h2>Contact Us</h2>
                    <p>Get in touch with us for any questions or support</p>
                </div>
                
                <div class="row">
                    <div class="col-lg-8 mx-auto fade-in">
                        <div class="card border-0 shadow">
                            <div class="card-body p-5">
                                <div class="row">
                                    <div class="col-md-4 mb-4">
                                        <div class="text-center">
                                            <div class="bg-primary text-white rounded-circle p-3 mb-3 d-inline-flex">
                                                <i class="fas fa-map-marker-alt fa-2x"></i>
                                            </div>
                                            <h5>Our Location</h5>
                                            <p class="text-muted mb-0">Dire Dawa, Ethiopia</p>
                                        </div>
                                    </div>
                                    
                                    <div class="col-md-4 mb-4">
                                        <div class="text-center">
                                            <div class="bg-primary text-white rounded-circle p-3 mb-3 d-inline-flex">
                                                <i class="fas fa-phone fa-2x"></i>
                                            </div>
                                            <h5>Phone Number</h5>
                                            <p class="text-muted mb-0">+251 902 899 046</p>
                                        </div>
                                    </div>
                                    
                                    <div class="col-md-4 mb-4">
                                        <div class="text-center">
                                            <div class="bg-primary text-white rounded-circle p-3 mb-3 d-inline-flex">
                                                <i class="fas fa-envelope fa-2x"></i>
                                            </div>
                                            <h5>Email Address</h5>
                                            <p class="text-muted mb-0">mechaeljebril@gmail.com</p>
                                        </div>
                                    </div>
                                </div>
                                
                                <form id="contactForm" action="process_contact.php" method="POST" class="mt-4">
                                    <div class="row">
                                        <div class="col-md-6 mb-3">
                                            <input type="text" name="name" class="form-control" placeholder="Your Name" required>
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <input type="email" name="email" class="form-control" placeholder="Your Email" required>
                                        </div>
                                    </div>
                                    <div class="mb-3">
                                        <input type="text" name="subject" class="form-control" placeholder="Subject" required>
                                    </div>
                                    <div class="mb-3">
                                        <textarea class="form-control" name="message" rows="5" placeholder="Your Message" required></textarea>
                                    </div>
                                    <div class="text-center">
                                        <button type="submit" class="btn btn-primary px-5">
                                            <i class="fas fa-paper-plane me-2"></i> Send Message
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>

    <!-- Form Sections (Hidden by default) -->
    
    <!-- Login Form -->
    <section id="login-form" class="form-section">
        <div class="container">
            <div class="form-container">
                <div class="form-card">
                    <h2 class="text-center mb-4">Login to Your Account</h2>
                    <div id="loginMessage" class="alert" style="display: none;"></div>
                    <form id="loginForm" action="process_login.php" method="POST">
                        <div class="mb-3">
                            <label for="loginEmail" class="form-label">Email Address</label>
                            <input type="email" name="email" class="form-control" id="loginEmail" placeholder="Enter your email" required>
                        </div>
                        <div class="mb-3">
                            <label for="loginPassword" class="form-label">Password</label>
                            <input type="password" name="password" class="form-control" id="loginPassword" placeholder="Enter your password" required>
                        </div>
                        <div class="mb-3 form-check">
                            <input type="checkbox" class="form-check-input" id="rememberMe" name="remember">
                            <label class="form-check-label" for="rememberMe">Remember me</label>
                        </div>
                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary btn-lg">Login</button>
                        </div>
                        <div class="form-switch">
                            <p class="mt-3">Don't have an account? <a href="#" onclick="showRegisterForm()" class="text-primary">Register here</a></p>
                            <p><a href="#" onclick="showForgotPassword()" class="text-primary">Forgot your password?</a></p>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <!-- Registration Form -->
    <section id="register-form" class="form-section">
        <div class="container">
            <div class="form-container">
                <div class="form-card">
                    <h2 class="text-center mb-4">Create New Account</h2>
                    <div id="registerMessage" class="alert" style="display: none;"></div>
                    <form id="registerForm" action="process_register.php" method="POST">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="firstName" class="form-label">First Name</label>
                                <input type="text" name="first_name" class="form-control" id="firstName" placeholder="Enter first name" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="lastName" class="form-label">Last Name</label>
                                <input type="text" name="last_name" class="form-control" id="lastName" placeholder="Enter last name" required>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="registerEmail" class="form-label">Email Address</label>
                            <input type="email" name="email" class="form-control" id="registerEmail" placeholder="Enter your email" required>
                        </div>
                        <div class="mb-3">
                            <label for="phone" class="form-label">Phone Number</label>
                            <input type="tel" name="phone" class="form-control" id="phone" placeholder="Enter your phone number" required>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="registerPassword" class="form-label">Password</label>
                                <input type="password" name="password" class="form-control" id="registerPassword" placeholder="Create password" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="confirmPassword" class="form-label">Confirm Password</label>
                                <input type="password" name="confirm_password" class="form-control" id="confirmPassword" placeholder="Confirm password" required>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="userType" class="form-label">Account Type</label>
                            <select class="form-select" name="user_type" id="userType" required>
                                <option value="">Select account type</option>
                                <option value="student">Student</option>
                                <option value="parent">Parent/Guardian</option>
                                <option value="staff">School Staff</option>
                            </select>
                        </div>
                        <div class="mb-3 form-check">
                            <input type="checkbox" class="form-check-input" name="terms" id="terms" required>
                            <label class="form-check-label" for="terms">I agree to the <a href="#" onclick="showTerms()" class="text-primary">Terms and Conditions</a></label>
                        </div>
                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary btn-lg">Create Account</button>
                        </div>
                        <div class="form-switch">
                            <p class="mt-3">Already have an account? <a href="#" onclick="showLoginForm()" class="text-primary">Login here</a></p>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <!-- Student Registration Form -->
    <section id="student-registration-form" class="form-section">
        <div class="container">
            <div class="form-container">
                <div class="form-card">
                    <h2 class="text-center mb-4">Student Registration Form</h2>
                    <div id="studentMessage" class="alert" style="display: none;"></div>
                    <form id="studentForm" action="process_student.php" method="POST" enctype="multipart/form-data">
                        <h5 class="mb-3">Student Information</h5>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="studentFirstName" class="form-label">First Name</label>
                                <input type="text" name="first_name" class="form-control" id="studentFirstName" placeholder="Enter student's first name" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="studentLastName" class="form-label">Last Name</label>
                                <input type="text" name="last_name" class="form-control" id="studentLastName" placeholder="Enter student's last name" required>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="dob" class="form-label">Date of Birth</label>
                                <input type="date" name="dob" class="form-control" id="dob" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="gender" class="form-label">Gender</label>
                                <select class="form-select" name="gender" id="gender" required>
                                    <option value="">Select gender</option>
                                    <option value="male">Male</option>
                                    <option value="female">Female</option>
                                </select>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="studentEmail" class="form-label">Email Address</label>
                            <input type="email" name="email" class="form-control" id="studentEmail" placeholder="Enter student's email" required>
                        </div>
                        <div class="mb-3">
                            <label for="studentPhone" class="form-label">Phone Number</label>
                            <input type="tel" name="phone" class="form-control" id="studentPhone" placeholder="Enter student's phone number">
                        </div>
                        
                        <h5 class="mb-3 mt-4">Academic Information</h5>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="grade" class="form-label">Grade Applying For</label>
                                <select class="form-select" name="grade" id="grade" required>
                                    <option value="">Select grade</option>
                                    <option value="9">Grade 9</option>
                                    <option value="10">Grade 10</option>
                                    <option value="11">Grade 11</option>
                                    <option value="12">Grade 12</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="previousSchool" class="form-label">Previous School</label>
                                <input type="text" name="previous_school" class="form-control" id="previousSchool" placeholder="Name of previous school" required>
                            </div>
                        </div>
                        
                        <h5 class="mb-3 mt-4">Parent/Guardian Information</h5>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="parentName" class="form-label">Parent/Guardian Name</label>
                                <input type="text" name="parent_name" class="form-control" id="parentName" placeholder="Full name" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="parentPhone" class="form-label">Parent Phone Number</label>
                                <input type="tel" name="parent_phone" class="form-control" id="parentPhone" placeholder="Phone number" required>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="parentEmail" class="form-label">Parent Email Address</label>
                            <input type="email" name="parent_email" class="form-control" id="parentEmail" placeholder="Email address">
                        </div>
                        
                        <div class="mb-3">
                            <label for="address" class="form-label">Home Address</label>
                            <textarea class="form-control" name="address" id="address" rows="3" placeholder="Full home address" required></textarea>
                        </div>
                        
                        <div class="mb-3">
                            <label for="documents" class="form-label">Upload Documents</label>
                            <input type="file" name="documents[]" class="form-control" id="documents" multiple accept=".pdf,.jpg,.jpeg,.png">
                            <small class="text-muted">Upload birth certificate, report cards, and ID (PDF, JPG, PNG)</small>
                        </div>
                        
                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary btn-lg">Submit Registration</button>
                        </div>
                        <div class="form-switch">
                            <p class="mt-3">Need help? <a href="#" onclick="showSection('contact')" class="text-primary">Contact us</a></p>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer" id="footer">
        <div class="container">
            <div class="row">
                <div class="col-lg-4 mb-4">
                    <h5>
                        <i class="fas fa-graduation-cap me-2"></i>
                        DDCSS Enrollment System
                    </h5>
                    <p class="mt-3">A comprehensive web-based solution for Dire Dawa Comprehensive Secondary School to digitize and streamline the student enrollment process.</p>
                    <div class="social-icons mt-4">
                        <a href="https://facebook.com/DDCSSEnrollment" target="_blank"><i class="fab fa-facebook-f"></i></a>
                        <a href="https://twitter.com/DDCSSEnroll" target="_blank"><i class="fab fa-twitter"></i></a>
                        <a href="https://linkedin.com/company/ddcss-enrollment" target="_blank"><i class="fab fa-linkedin-in"></i></a>
                        <a href="https://instagram.com/ddcssenrollment" target="_blank"><i class="fab fa-instagram"></i></a>
                        <a href="https://github.com/ddcss-enrollment" target="_blank"><i class="fab fa-github"></i></a>
                    </div>
                </div>
                
                <div class="col-lg-2 col-md-6 mb-4">
                    <h5>Quick Links</h5>
                    <div class="footer-links">
                        <a href="#" onclick="showHome()">Home</a>
                        <a href="#" onclick="showSection('features')">Features</a>
                        <a href="#" onclick="showSection('how-it-works')">How It Works</a>
                        <a href="#" onclick="showSection('team')">Developers</a>
                        <a href="#" onclick="showSection('contact')">Contact</a>
                    </div>
                </div>
                
                <div class="col-lg-3 col-md-6 mb-4">
                    <h5>Development Team</h5>
                    <ul class="developer-list">
                        <li><i class="fas fa-user"></i> Mechael Jebril Ahmed</li>
                        <li><i class="fas fa-user"></i> Fuad Abdala Golobo</li>
                        <li><i class="fas fa-user"></i> Fandesh Shankor Rashid</li>
                        <li><i class="fas fa-user"></i> Ahmed Abdela Adem</li>
                    </ul>
                    <p class="mt-3 text-white-50 small">Information Technology Students<br>Haramaya University, Dire Dawa Center</p>
                </div>
                
                <div class="col-lg-3 mb-4">
                    <h5>Contact Info</h5>
                    <p><i class="fas fa-map-marker-alt me-2"></i> Dire Dawa, Ethiopia</p>
                    <p><i class="fas fa-phone me-2"></i> +251 902 899 046</p>
                    <p><i class="fas fa-envelope me-2"></i> mechaeljebril@gmail.com</p>
                    <p><i class="fas fa-globe me-2"></i> www.ddcss-enrollment.edu.et</p>
                </div>
            </div>
            
            <hr class="my-4" style="border-color: rgba(255,255,255,0.1);">
            
            <div class="row">
                <div class="col-md-6">
                    <p>&copy; 2024 DDCSS Enrollment System. All rights reserved.</p>
                </div>
                <div class="col-md-6 text-md-end">
                    <p>Developed by Information Technology Students, Haramaya University Dire Dawa Center</p>
                </div>
            </div>
        </div>
    </footer>

    <!-- Bootstrap JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // Page State Management
        let currentSection = 'home';
        
        // Initialize page
        document.addEventListener('DOMContentLoaded', function() {
            showHome();
            fadeInOnScroll();
            
            // Set up form submissions with AJAX
            setupFormHandlers();
            
            // Initialize counters
            startCounterOnScroll();
            
            // Check for URL parameters
            checkUrlParams();
        });
        
        // Check URL parameters for actions
        function checkUrlParams() {
            const urlParams = new URLSearchParams(window.location.search);
            const action = urlParams.get('action');
            const status = urlParams.get('status');
            const message = urlParams.get('message');
            
            if (action === 'login') showLoginForm();
            if (action === 'register') showRegisterForm();
            if (action === 'student') showStudentRegistrationForm();
            
            if (status && message) {
                showMessage(decodeURIComponent(message), status);
            }
        }
        
        // Show Home Page
        function showHome() {
            hideAllSections();
            document.getElementById('home').style.display = 'block';
            document.querySelector('.back-to-home').style.display = 'none';
            document.getElementById('footer').style.display = 'block';
            currentSection = 'home';
            updateActiveNav('home');
            fadeInOnScroll();
            updateBrowserURL('home');
        }
        
        // Show Specific Section
        function showSection(sectionId) {
            hideAllSections();
            document.getElementById(sectionId).style.display = 'block';
            document.querySelector('.back-to-home').style.display = 'block';
            document.getElementById('footer').style.display = 'block';
            currentSection = sectionId;
            updateActiveNav(sectionId);
            fadeInOnScroll();
            updateBrowserURL(sectionId);
            
            // Scroll to top
            window.scrollTo({top: 0, behavior: 'smooth'});
        }
        
        // Show Login Form
        function showLoginForm() {
            hideAllSections();
            document.getElementById('login-form').classList.add('active');
            document.querySelector('.back-to-home').style.display = 'block';
            document.getElementById('footer').style.display = 'none';
            currentSection = 'login-form';
            updateActiveNav('login');
            updateBrowserURL('login');
            window.scrollTo({top: 0, behavior: 'smooth'});
        }
        
        // Show Registration Form
        function showRegisterForm() {
            hideAllSections();
            document.getElementById('register-form').classList.add('active');
            document.querySelector('.back-to-home').style.display = 'block';
            document.getElementById('footer').style.display = 'none';
            currentSection = 'register-form';
            updateActiveNav('register');
            updateBrowserURL('register');
            window.scrollTo({top: 0, behavior: 'smooth'});
        }
        
        // Show Student Registration Form
        function showStudentRegistrationForm() {
            hideAllSections();
            document.getElementById('student-registration-form').classList.add('active');
            document.querySelector('.back-to-home').style.display = 'block';
            document.getElementById('footer').style.display = 'none';
            currentSection = 'student-registration-form';
            updateActiveNav('register');
            updateBrowserURL('student');
            window.scrollTo({top: 0, behavior: 'smooth'});
        }
        
        // Show Forgot Password
        function showForgotPassword() {
            alert('Password reset feature coming soon!');
        }
        
        // Show Terms and Conditions
        function showTerms() {
            alert('Terms and Conditions will be displayed here.');
        }
        
        // Hide all sections
        function hideAllSections() {
            // Hide main sections
            const mainSections = ['home', 'features', 'how-it-works', 'team', 'contact'];
            mainSections.forEach(id => {
                const element = document.getElementById(id);
                if (element) element.style.display = 'none';
            });
            
            // Hide form sections
            const formSections = ['login-form', 'register-form', 'student-registration-form'];
            formSections.forEach(id => {
                const element = document.getElementById(id);
                if (element) element.classList.remove('active');
            });
        }
        
        // Update active navigation
        function updateActiveNav(activeId) {
            const navLinks = document.querySelectorAll('.nav-link');
            navLinks.forEach(link => {
                link.classList.remove('active');
                if (link.textContent.toLowerCase().includes(activeId.toLowerCase())) {
                    link.classList.add('active');
                }
            });
            
            // Special cases
            if (activeId === 'home') {
                document.querySelector('.nav-link[onclick="showHome()"]').classList.add('active');
            }
        }
        
        // Update browser URL without reload
        function updateBrowserURL(page) {
            const url = new URL(window.location);
            url.searchParams.set('page', page);
            window.history.pushState({}, '', url);
        }
        
        // Setup form handlers with AJAX
        function setupFormHandlers() {
            // Login form
            document.getElementById('loginForm').addEventListener('submit', async function(e) {
                e.preventDefault();
                const formData = new FormData(this);
                
                try {
                    const response = await fetch('process_login.php', {
                        method: 'POST',
                        body: formData
                    });
                    
                    const result = await response.json();
                    
                    if (result.success) {
                        showMessage(result.message, 'success');
                        setTimeout(() => {
                            // Redirect to dashboard or home
                            showHome();
                        }, 2000);
                    } else {
                        showMessage(result.message, 'danger');
                    }
                } catch (error) {
                    showMessage('Network error. Please try again.', 'danger');
                }
            });
            
            // Registration form
            document.getElementById('registerForm').addEventListener('submit', async function(e) {
                e.preventDefault();
                const password = document.getElementById('registerPassword').value;
                const confirmPassword = document.getElementById('confirmPassword').value;
                
                if (password !== confirmPassword) {
                    showMessage('Passwords do not match!', 'danger');
                    return;
                }
                
                const formData = new FormData(this);
                
                try {
                    const response = await fetch('process_register.php', {
                        method: 'POST',
                        body: formData
                    });
                    
                    const result = await response.json();
                    
                    if (result.success) {
                        showMessage(result.message, 'success');
                        setTimeout(() => {
                            showLoginForm();
                        }, 2000);
                    } else {
                        showMessage(result.message, 'danger');
                    }
                } catch (error) {
                    showMessage('Network error. Please try again.', 'danger');
                }
            });
            
            // Student registration form
            document.getElementById('studentForm').addEventListener('submit', async function(e) {
                e.preventDefault();
                const formData = new FormData(this);
                
                try {
                    const response = await fetch('process_student.php', {
                        method: 'POST',
                        body: formData
                    });
                    
                    const result = await response.json();
                    
                    if (result.success) {
                        showMessage(result.message, 'success');
                        setTimeout(() => {
                            showHome();
                        }, 2000);
                    } else {
                        showMessage(result.message, 'danger');
                    }
                } catch (error) {
                    showMessage('Network error. Please try again.', 'danger');
                }
            });
            
            // Contact form
            document.getElementById('contactForm').addEventListener('submit', async function(e) {
                e.preventDefault();
                const formData = new FormData(this);
                
                try {
                    const response = await fetch('process_contact.php', {
                        method: 'POST',
                        body: formData
                    });
                    
                    const result = await response.json();
                    
                    if (result.success) {
                        showMessage(result.message, 'success');
                        this.reset();
                    } else {
                        showMessage(result.message, 'danger');
                    }
                } catch (error) {
                    showMessage('Network error. Please try again.', 'danger');
                }
            });
        }
        
        // Show message function
        function showMessage(message, type) {
            const alertTypes = {
                'success': 'alert-success',
                'danger': 'alert-danger',
                'warning': 'alert-warning',
                'info': 'alert-info'
            };
            
            // Clear existing messages
            document.querySelectorAll('.alert').forEach(alert => {
                alert.style.display = 'none';
                alert.className = 'alert';
            });
            
            // Show message in current form
            let messageDiv;
            if (currentSection === 'login-form') {
                messageDiv = document.getElementById('loginMessage');
            } else if (currentSection === 'register-form') {
                messageDiv = document.getElementById('registerMessage');
            } else if (currentSection === 'student-registration-form') {
                messageDiv = document.getElementById('studentMessage');
            } else {
                // Create temporary alert
                const tempAlert = document.createElement('div');
                tempAlert.className = `alert ${alertTypes[type] || 'alert-info'} fixed-top mx-auto mt-5`;
                tempAlert.style.maxWidth = '500px';
                tempAlert.style.left = '50%';
                tempAlert.style.transform = 'translateX(-50%)';
                tempAlert.style.zIndex = '9999';
                tempAlert.innerHTML = `
                    <div class="d-flex justify-content-between align-items-center">
                        <span>${message}</span>
                        <button type="button" class="btn-close" onclick="this.parentElement.parentElement.remove()"></button>
                    </div>
                `;
                document.body.appendChild(tempAlert);
                setTimeout(() => tempAlert.remove(), 5000);
                return;
            }
            
            messageDiv.className = `alert ${alertTypes[type] || 'alert-info'}`;
            messageDiv.innerHTML = message;
            messageDiv.style.display = 'block';
            
            // Auto-hide after 5 seconds
            setTimeout(() => {
                messageDiv.style.display = 'none';
            }, 5000);
        }
        
        // Navbar scroll effect
        window.addEventListener('scroll', function() {
            const navbar = document.querySelector('.navbar');
            if (window.scrollY > 50) {
                navbar.classList.add('scrolled');
            } else {
                navbar.classList.remove('scrolled');
            }
            
            fadeInOnScroll();
        });
        
        // Fade-in animation on scroll
        const fadeElements = document.querySelectorAll('.fade-in');
        
        const fadeInOnScroll = function() {
            fadeElements.forEach(element => {
                const elementTop = element.getBoundingClientRect().top;
                const elementVisible = 150;
                
                if (elementTop < window.innerHeight - elementVisible) {
                    element.classList.add('visible');
                }
            });
        };
        
        window.addEventListener('scroll', fadeInOnScroll);
        
        // Animated counter for statistics
        const counters = document.querySelectorAll('.stat-number');
        const speed = 200;
        
        const animateCounter = function() {
            counters.forEach(counter => {
                const target = +counter.getAttribute('data-count');
                const count = +counter.innerText;
                const increment = target / speed;
                
                if (count < target) {
                    counter.innerText = Math.ceil(count + increment);
                    setTimeout(animateCounter, 1);
                } else {
                    counter.innerText = target;
                }
            });
        };
        
        // Start counter when statistics section is visible
        const statisticsSection = document.querySelector('.statistics');
        
        const startCounterOnScroll = function() {
            if (!statisticsSection) return;
            
            const sectionTop = statisticsSection.getBoundingClientRect().top;
            if (sectionTop < window.innerHeight - 100) {
                animateCounter();
                window.removeEventListener('scroll', startCounterOnScroll);
            }
        };
        
        window.addEventListener('scroll', startCounterOnScroll);
    </script>
</body>
</html>