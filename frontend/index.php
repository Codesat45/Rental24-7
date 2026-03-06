<?php
require_once '../backend/config.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Car Rental Agency - Premium Car Rentals</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/animations.css">
</head>
<body>
    <?php include 'includes/navbar.php'; ?>
    
    <?php if (isset($_SESSION['logout_message'])): ?>
        <div class="container mt-3">
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <strong>✅ Success!</strong> <?php echo $_SESSION['logout_message']; unset($_SESSION['logout_message']); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        </div>
    <?php endif; ?>
    
    <div class="hero-section">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <h1 class="display-4 fw-bold mb-4 neon-text">Find Your Perfect Ride</h1>
                    <p class="lead mb-4">Rent quality cars at affordable prices. Browse our wide selection of vehicles available for rent.</p>
                    <a href="available-cars.php" class="btn btn-primary btn-lg me-2 ripple">Browse Cars 🚗</a>
                    <?php if (!isLoggedIn()): ?>
                        <a href="register-customer.php" class="btn btn-outline-light btn-lg ripple">Sign Up ✨</a>
                    <?php endif; ?>
                </div>
                <div class="col-lg-6">
                    <div class="position-relative" style="height: 500px;">
                        <!-- Animated Blob Background -->
                        <div class="float" style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; z-index: 0;">
                            <svg viewBox="0 0 200 200" xmlns="http://www.w3.org/2000/svg" style="width: 100%; height: 100%;">
                                <defs>
                                    <linearGradient id="grad1" x1="0%" y1="0%" x2="100%" y2="100%">
                                        <stop offset="0%" style="stop-color:#f093fb;stop-opacity:0.8" />
                                        <stop offset="100%" style="stop-color:#f5576c;stop-opacity:0.8" />
                                    </linearGradient>
                                </defs>
                                <path fill="url(#grad1)" d="M44.7,-76.4C58.8,-69.2,71.8,-59.1,79.6,-45.8C87.4,-32.6,90,-16.3,88.5,-0.9C87,14.6,81.4,29.2,73.1,42.8C64.8,56.4,53.8,69,39.8,76.8C25.8,84.6,8.8,87.6,-7.1,87.1C-23,86.6,-37.9,82.6,-51.4,74.6C-64.9,66.6,-77,54.6,-83.8,40.1C-90.6,25.6,-92.1,8.6,-89.4,-7.4C-86.7,-23.4,-79.8,-38.4,-69.8,-50.8C-59.8,-63.2,-46.7,-73,-32.4,-79.4C-18.1,-85.8,-2.6,-88.8,11.5,-87.3C25.6,-85.8,30.6,-83.6,44.7,-76.4Z" transform="translate(100 100)" />
                            </svg>
                        </div>
                        
                        <!-- Car Carousel -->
                        <div id="carCarousel" class="carousel slide position-relative" data-bs-ride="carousel" style="z-index: 1; top: 50%; transform: translateY(-50%);">
                            <div class="carousel-inner">
                                <div class="carousel-item active">
                                    <div class="text-center p-4">
                                        <img src="https://images.unsplash.com/photo-1503376780353-7e6692767b70?w=400&h=300&fit=crop" 
                                             class="img-fluid rounded-4 shadow-lg" 
                                             alt="Porsche 911"
                                             style="max-height: 300px; object-fit: cover;">
                                        <h4 class="text-white mt-3 fw-bold">Porsche 911</h4>
                                        <p class="text-white-50">Starting at $250/day</p>
                                    </div>
                                </div>
                                <div class="carousel-item">
                                    <div class="text-center p-4">
                                        <img src="https://images.unsplash.com/photo-1617814076367-b759c7d7e738?w=400&h=300&fit=crop" 
                                             class="img-fluid rounded-4 shadow-lg" 
                                             alt="BMW X5"
                                             style="max-height: 300px; object-fit: cover;">
                                        <h4 class="text-white mt-3 fw-bold">BMW X5</h4>
                                        <p class="text-white-50">Starting at $180/day</p>
                                    </div>
                                </div>
                                <div class="carousel-item">
                                    <div class="text-center p-4">
                                        <img src="https://images.unsplash.com/photo-1560958089-b8a1929cea89?w=400&h=300&fit=crop" 
                                             class="img-fluid rounded-4 shadow-lg" 
                                             alt="Tesla Model 3"
                                             style="max-height: 300px; object-fit: cover;">
                                        <h4 class="text-white mt-3 fw-bold">Tesla Model 3</h4>
                                        <p class="text-white-50">Starting at $150/day</p>
                                    </div>
                                </div>
                                <div class="carousel-item">
                                    <div class="text-center p-4">
                                        <img src="https://images.unsplash.com/photo-1592198084033-aade902d1aae?w=400&h=300&fit=crop" 
                                             class="img-fluid rounded-4 shadow-lg" 
                                             alt="Ferrari 488"
                                             style="max-height: 300px; object-fit: cover;">
                                        <h4 class="text-white mt-3 fw-bold">Ferrari 488</h4>
                                        <p class="text-white-50">Starting at $500/day</p>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Carousel Controls -->
                            <button class="carousel-control-prev" type="button" data-bs-target="#carCarousel" data-bs-slide="prev">
                                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                <span class="visually-hidden">Previous</span>
                            </button>
                            <button class="carousel-control-next" type="button" data-bs-target="#carCarousel" data-bs-slide="next">
                                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                <span class="visually-hidden">Next</span>
                            </button>
                            
                            <!-- Carousel Indicators -->
                            <div class="carousel-indicators">
                                <button type="button" data-bs-target="#carCarousel" data-bs-slide-to="0" class="active"></button>
                                <button type="button" data-bs-target="#carCarousel" data-bs-slide-to="1"></button>
                                <button type="button" data-bs-target="#carCarousel" data-bs-slide-to="2"></button>
                                <button type="button" data-bs-target="#carCarousel" data-bs-slide-to="3"></button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="container mt-5 mb-5">
        <div class="row text-center">
            <div class="col-md-4 mb-4">
                <div class="feature-box shimmer">
                    <div class="feature-icon">🚗</div>
                    <h4>Wide Selection</h4>
                    <p>Choose from 200+ vehicles to suit your needs</p>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="feature-box shimmer">
                    <div class="feature-icon">💰</div>
                    <h4>Best Prices</h4>
                    <p>Competitive rates with transparent pricing</p>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="feature-box shimmer">
                    <div class="feature-icon">⚡</div>
                    <h4>Easy Booking</h4>
                    <p>Quick and simple online booking process</p>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Particle Effect -->
    <div class="particles" id="particles"></div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Create particles
        const particlesContainer = document.getElementById('particles');
        for (let i = 0; i < 50; i++) {
            const particle = document.createElement('div');
            particle.className = 'particle';
            particle.style.left = Math.random() * 100 + '%';
            particle.style.animationDelay = Math.random() * 15 + 's';
            particle.style.animationDuration = (Math.random() * 10 + 10) + 's';
            particlesContainer.appendChild(particle);
        }
    </script>
</body>
</html>
