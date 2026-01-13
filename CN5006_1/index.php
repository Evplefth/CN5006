<?php
session_start();

if (isset($_SESSION['username'])) {
    header("Location: dashboard.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hellenic International Tech University - Home</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/leaflet.css">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <!-- Navigation --> 
    <nav class="navbar navbar-expand-lg navbar-dark sticky-top">
        <div class="container">
            <a class="navbar-brand" href="index.html">
                <i class="fas fa-graduation-cap"></i> Hellenic International Tech University
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link active" href="index.html">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#about">About</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#programs">Programs</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#contact">Contact</a>
                    </li>
                    <li class="nav-item">
                        <a href="login.php" class="btn btn-login">Login</a>
                    </li>
                    <li class="nav-item">
                        <a href="register.php" class="btn btn-register">Register</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero-section">
        <div class="container">
            <h1>Welcome to Hellenic International Tech University</h1>
            <p>Empowering minds, shaping futures through excellence in education</p>
            <a href="#about" class="btn btn-light btn-lg me-3">Learn More</a>
            <a href="register.php" class="btn btn-register btn-lg">Apply Now</a>
        </div>
    </section>

    <!-- Stats Section -->
    <section class="stats-section">
        <div class="container">
            <div class="row">
                <div class="col-md-3 col-6">
                    <div class="stat-item">
                        <span class="stat-number">10,000+</span>
                        <span class="stat-label">Students</span>
                    </div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="stat-item">
                        <span class="stat-number">250+</span>
                        <span class="stat-label">Faculty</span>
                    </div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="stat-item">
                        <span class="stat-number">20+</span>
                        <span class="stat-label">Programs</span>
                    </div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="stat-item">
                        <span class="stat-number">95%</span>
                        <span class="stat-label">Job Placement</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="features-section" id="programs">
        <div class="container">
            <h2 class="text-center mb-5" style="color: var(--primary-color); font-weight: 700;">Why Choose Us?</h2>
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="feature-card">
                        <i class="fas fa-book-reader feature-icon"></i>
                        <h3>Quality Education</h3>
                        <p>World-class curriculum designed by industry experts to prepare you for the future.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-card">
                        <i class="fas fa-users feature-icon"></i>
                        <h3>Expert Faculty</h3>
                        <p>Learn from experienced professors and industry professionals dedicated to your success.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-card">
                        <i class="fas fa-laptop-code feature-icon"></i>
                        <h3>Modern Facilities</h3>
                        <p>State-of-the-art labs, libraries, and learning spaces equipped with latest technology.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- About Section -->
    <section class="about-section" id="about">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <h2>About Hellenic International Tech University</h2>
                    <p class="lead">Welcome to Hellenic International Tech University!
                    Our university provides modern facilities, innovative academic programs, and a vibrant community that supports all students.
                    Explore the campus map to discover important locations and register to access our university services.
                    </p>
                    <a href="register.php" class="btn btn-primary btn-lg mt-3">Join Our Community</a>
                </div>
                <div class="col-md-6">
                    <img src="images/college-building.jpg" 
                         alt="Hellenic International Tech University Campus Building" class="img-fluid rounded shadow">
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <div class="container">
            <div class="row">
                <div class="col-md-4 mb-4">
                    <h5><i class="fas fa-graduation-cap"></i> Hellenic International Tech University</h5>
                    <p>Building tomorrow's leaders today through excellence in education and innovation.</p>
                    <div class="social-icons mt-3">
                        <a href="#"><i class="fab fa-facebook"></i></a>
                        <a href="#"><i class="fab fa-twitter"></i></a>
                        <a href="#"><i class="fab fa-instagram"></i></a>
                        <a href="#"><i class="fab fa-linkedin"></i></a>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <h5>Quick Links</h5>
                    <div class="footer-links">
                        <a href="#about">About Us</a>
                        <a href="#programs">Programs</a>
                        <a href="login.php">Student Portal</a>
                        <a href="#contact">Contact</a>
                    </div>
                </div>
                <div class="col-md-4 mb-4" id="contact">
                    <h5>Contact Info</h5>
                    <p><i class="fas fa-map-marker-alt"></i> 123 University Ave, Athens, TC 12345</p>
                    <p><i class="fas fa-phone"></i> +30 210 123-4567</p>
                    <p><i class="fas fa-envelope"></i> info@hellenictech.edu</p>
                </div>
            </div>
            
            <!-- Map Section -->
            <div class="row mt-4">
                <div class="col-12">
                    <h5 class="mb-3">Find Us</h5>
                    <div id="map"></div>
                </div>
            </div>
            
            <hr style="background-color: rgba(255,255,255,0.3);">
            <div class="text-center pt-3">
                <p>&copy; 2024 Hellenic International Tech University. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <!--Map Script-->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/leaflet.js"></script>
    <script>
        
        var map = L.map('map').setView([37.9838, 23.7275], 13);
        
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: 'Â© OpenStreetMap contributors'
        }).addTo(map);
        
       
        var marker = L.marker([37.9838, 23.7275]).addTo(map);
        
        
        marker.bindPopup("<b>Hellenic International Tech University</b><br>123 University Ave<br>Athens, Greece").openPopup();
    </script>
</body>
</html>