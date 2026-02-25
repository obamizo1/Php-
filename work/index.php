<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ishimwe Brian - Student Registration System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-light sticky-top">
        <div class="container">
            <a class="navbar-brand" href="index.php"><i class="fas fa-graduation-cap"></i> Student Reg</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="#home">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="#about">About</a></li>
                    <li class="nav-item"><a class="nav-link" href="#skills">Skills</a></li>
                    <li class="nav-item"><a class="nav-link" href="#contact">Contact</a></li>
                    <li class="nav-item"><a class="btn btn-login" href="login.php">Login</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero" id="home">
        <div class="container">
            <div class="hero-content">
                <h1>Hi, I'm Ishimwe Brian</h1>
                <p class="lead">Full Stack Developer | Student Registration System</p>
                <p>Building modern web applications with passion and precision</p>
                <div class="hero-buttons">
                    <a href="login.php" class="btn btn-hero me-3"><i class="fas fa-sign-in-alt"></i> Login to Dashboard</a>
                    <a href="#contact" class="btn btn-hero-outline"><i class="fas fa-envelope"></i> Contact Me</a>
                </div>
            </div>
        </div>
    </section>

    <!-- About Section -->
    <section class="about" id="about">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <div class="about-image">
                        <i class="fas fa-user-circle"></i>
                    </div>
                </div>
                <div class="col-md-6">
                    <h2>About Me</h2>
                    <p class="lead">Full Stack Developer from Kimironko</p>
                    <p>I'm a passionate developer specializing in building modern web applications. With expertise in both frontend and backend technologies, I create efficient and user-friendly solutions.</p>
                    <div class="about-info">
                        <p><i class="fas fa-map-marker-alt"></i> <strong>Location:</strong> Kimironko, Rwanda</p>
                        <p><i class="fas fa-code"></i> <strong>Specialization:</strong> Full Stack Development</p>
                        <p><i class="fas fa-project-diagram"></i> <strong>Current Project:</strong> Student Registration System</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Skills Section -->
    <section class="skills-section" id="skills">
        <div class="container">
            <div class="text-center mb-5">
                <h2>My Technical Skills</h2>
                <p class="text-muted">Technologies I work with to build amazing applications</p>
            </div>
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="skill-card">
                        <i class="fab fa-node-js"></i>
                        <h4>Node.js</h4>
                        <p>Building scalable server-side applications with JavaScript runtime</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="skill-card">
                        <i class="fab fa-php"></i>
                        <h4>PHP</h4>
                        <p>Creating dynamic web applications with server-side scripting</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="skill-card">
                        <i class="fas fa-database"></i>
                        <h4>MySQL</h4>
                        <p>Designing and managing relational databases efficiently</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="skill-card">
                        <i class="fab fa-react"></i>
                        <h4>React</h4>
                        <p>Building interactive user interfaces with modern JavaScript</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="skill-card">
                        <i class="fab fa-vuejs"></i>
                        <h4>Vue.js</h4>
                        <p>Creating progressive web applications with Vue framework</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="skill-card">
                        <i class="fab fa-bootstrap"></i>
                        <h4>Bootstrap</h4>
                        <p>Designing responsive and mobile-first web applications</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section class="contact-section" id="contact">
        <div class="container">
            <div class="text-center mb-5">
                <h2>Get In Touch</h2>
                <p class="text-muted">Feel free to reach out for collaborations or opportunities</p>
            </div>
            <div class="row justify-content-center">
                <div class="col-md-8">
                    <div class="contact-card">
                        <div class="row g-4">
                            <div class="col-md-6">
                                <div class="contact-item">
                                    <i class="fas fa-map-marker-alt"></i>
                                    <h5>Location</h5>
                                    <p>Kimironko, Kigali<br>Rwanda</p>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="contact-item">
                                    <i class="fas fa-envelope"></i>
                                    <h5>Email</h5>
                                    <p>ishimwebrian154@gmail.com</p>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="contact-item">
                                    <i class="fas fa-phone"></i>
                                    <h5>Phone</h5>
                                    <p>+250780768509</p>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="contact-item">
                                    <i class="fas fa-globe"></i>
                                    <h5>Website</h5>
                                    <p>www.ishimwebrian.com</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <div class="container">
            <div class="social-icons mb-3">
                <a href="#"><i class="fab fa-facebook"></i></a>
                <a href="#"><i class="fab fa-twitter"></i></a>
                <a href="#"><i class="fab fa-linkedin"></i></a>
                <a href="#"><i class="fab fa-github"></i></a>
                <a href="#"><i class="fab fa-instagram"></i></a>
            </div>
            <p class="mb-2"><strong>Ishimwe Brian</strong> - Full Stack Developer</p>
            <p>&copy; 2026 Student Registration System. All rights reserved.</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
