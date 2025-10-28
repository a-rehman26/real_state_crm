<?php
include('config/db.php');

$response = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = trim(mysqli_real_escape_string($conn, $_POST['name']));
    $email = trim(mysqli_real_escape_string($conn, $_POST['email']));
    $message = trim(mysqli_real_escape_string($conn, $_POST['message']));

    if (empty($name) || empty($email) || empty($message)) {
        $response = "empty";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $response = "invalid_email";
    } else {
        $query = "INSERT INTO contact_messages (name, email, message) VALUES ('$name', '$email', '$message')";
        if (mysqli_query($conn, $query)) {
            $response = "success";
        } else {
            $response = "db_error";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DreamHomes Real Estate</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Custom CSS -->
    <link rel="stylesheet" href="assets/css/style.css">

    <!-- SweetAlert -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>

<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark fixed-top shadow py-3">
        <div class="container">
            <a class="navbar-brand fw-bold fs-3" href="#">🏠 DreamHomes</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
                <ul class="navbar-nav align-items-center">
                    <li class="nav-item"><a href="#home" class="nav-link px-3">Home</a></li>
                    <li class="nav-item"><a href="#services" class="nav-link px-3">Services</a></li>
                    <li class="nav-item"><a href="#choose" class="nav-link px-3">Why Choose Us</a></li>
                    <li class="nav-item"><a href="#contact" class="nav-link px-3">Contact</a></li>

                    <!-- Login/Register with buttons -->
                    <li class="nav-item ms-3">
                        <a href="./auth/login.php" class="nav-link btn btn-outline-light px-4 py-2">Login</a>
                    </li>
                    <li class="nav-item ms-2">
                        <a href="./auth/register.php" class="nav-link btn btn-dark text-black px-4 py-2">Register</a>
                    </li>

                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero -->
    <section id="home" class="hero">
        <div class="hero-overlay"></div>
        <div class="hero-content text-center">
            <h1>🏡 Find Your Dream Home</h1>
            <p>Discover, Buy, or Rent with Confidence</p>
            <a href="#contact" class="btn btn-primary mt-3">Contact Us</a>
        </div>

        <div class="property-carousel">
            <div class="property-slide">
                <div class="property-card">
                    <div class="card-header">Modern Family House</div>
                    <div class="card-body">
                        <p>3 Bed • 2 Bath • 2500 sqft</p>
                    </div>
                </div>
            </div>
            <div class="property-slide">
                <div class="property-card">
                    <div class="card-header">Luxury Villa</div>
                    <div class="card-body">
                        <p>5 Bed • 4 Bath • 5000 sqft</p>
                    </div>
                </div>
            </div>
            <div class="property-slide">
                <div class="property-card">
                    <div class="card-header">City Apartment</div>
                    <div class="card-body">
                        <p>2 Bed • 1 Bath • 1200 sqft</p>
                    </div>
                </div>
            </div>
        </div>
    </section>


    <!-- Services -->
    <section id="services" class="container py-5">
        <h2 class="section-title">Our Services</h2>
        <div class="row text-center mt-4">
            <div class="col-md-4 mb-4">
                <div class="service-card shadow-sm">
                    <h4>Buy Property</h4>
                    <p>Explore verified listings and purchase your dream property hassle-free.</p>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="service-card shadow-sm">
                    <h4>Sell Property</h4>
                    <p>Sell your property faster with our experienced agents and marketing reach.</p>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="service-card shadow-sm">
                    <h4>Rent Property</h4>
                    <p>Find the best rental homes and tenants with transparent processes.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Why Choose Us -->
    <section id="choose" class="choose py-5 bg-light text-center">
        <div class="container">
            <h2 class="section-title">Why Choose DreamHomes?</h2>
            <div class="row mt-4">
                <div class="col-md-4 mb-3">
                    <div class="choose-card shadow-sm">
                        <h5>🏡 Verified Properties</h5>
                        <p>All our listings are 100% verified for authenticity and quality assurance.</p>
                    </div>
                </div>
                <div class="col-md-4 mb-3">
                    <div class="choose-card shadow-sm">
                        <h5>🤝 Trusted Agents</h5>
                        <p>We work with only the most experienced and trusted real estate agents.</p>
                    </div>
                </div>
                <div class="col-md-4 mb-3">
                    <div class="choose-card shadow-sm">
                        <h5>📞 24/7 Support</h5>
                        <p>Our team is always ready to assist you anytime, anywhere.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact -->
    <section id="contact" class="py-5">
        <div class="container">
            <h2 class="section-title text-center mb-4">Get In Touch</h2>
            <div class="row justify-content-center">
                <div class="col-lg-6">
                    <form method="POST" class="p-4 bg-white shadow rounded">
                        <div class="mb-3">
                            <label class="form-label">Full Name</label>
                            <input type="text" name="name" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Message</label>
                            <textarea name="message" rows="4" class="form-control" required></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary w-100">Send Message</button>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="text-center text-white py-3 bg-dark">
        <p>&copy; 2025 DreamHomes Real Estate. All Rights Reserved.</p>
    </footer>

    <!-- JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="assets/js/alert.js"></script>

    <?php if ($response): ?>
        <script>
            showAlert('<?= $response ?>');
        </script>
    <?php endif; ?>

</body>

</html>