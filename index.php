<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lost & Found | Management System</title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@10.5.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --primary-blue: #0d6efd;
            --dark-blue: #0a58ca;
            --light-bg: #f8f9fa;
        }

        body {
            font-family: 'Inter', sans-serif;
            color: #333;
            overflow-x: hidden;
        }

        /* Navbar Styling */
        .navbar {
            padding: 1rem 0;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }
        
        .navbar-brand {
            font-weight: 700;
            color: var(--primary-blue);
        }

        /* Hero Section */
        .hero-section {
            background: linear-gradient(135deg, #ffffff 0%, #e9ecef 100%);
            padding: 100px 0;
            position: relative;
        }

        .hero-title {
            font-size: 3.5rem;
            font-weight: 800;
            color: #212529;
            margin-bottom: 1.5rem;
        }

        .hero-subtitle {
            font-size: 1.25rem;
            color: #6c757d;
            margin-bottom: 2.5rem;
        }

        .btn-hero {
            padding: 12px 30px;
            font-weight: 600;
            border-radius: 8px;
            transition: all 0.3s ease;
        }

        .btn-report-lost {
            background-color: var(--primary-blue);
            color: white;
            border: none;
        }

        .btn-report-found {
            background-color: white;
            color: var(--primary-blue);
            border: 2px solid var(--primary-blue);
        }

        .btn-hero:hover {
            transform: translateY(-3px);
            box-shadow: 0 5px 15px rgba(13, 110, 253, 0.3);
        }

        /* How It Works Section */
        .how-it-works {
            padding: 80px 0;
        }

        .step-card {
            border: none;
            border-radius: 15px;
            padding: 30px;
            transition: transform 0.3s ease;
            background: white;
            box-shadow: 0 10px 30px rgba(0,0,0,0.05);
            height: 100%;
        }

        .step-card:hover {
            transform: translateY(-10px);
        }

        .icon-box {
            width: 70px;
            height: 70px;
            background: rgba(13, 110, 253, 0.1);
            color: var(--primary-blue);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2rem;
            margin-bottom: 20px;
        }

        /* Footer */
        footer {
            background: #212529;
            color: #adb5bd;
            padding: 40px 0;
        }

        /* Responsive Adjustments */
        @media (max-width: 768px) {
            .hero-title { font-size: 2.5rem; }
            .hero-section { padding: 60px 0; text-align: center; }
            .btn-hero { width: 100%; margin-bottom: 10px; }
        }
    </style>
</head>
<body>

    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-light bg-white sticky-top">
        <div class="container">
            <a class="navbar-brand" href="index.php">
                <i class="bi bi-search-heart-fill me-2"></i>LF System
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-center">
                    <li class="nav-item">
                        <a class="nav-link active" href="index.php">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#search">Search Items</a>
                    </li>
                    <li class="nav-item ms-lg-3">
                        <a class="btn btn-outline-primary px-4 me-2" href="login.php">Login</a>
                    </li>
                    <li class="nav-item">
                        <a class="btn btn-primary px-4" href="register.php">Register</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <header class="hero-section">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <h1 class="hero-title">Lost & Found Management System</h1>
                    <p class="hero-subtitle">Reuniting lost belongings with their owners. Fast, secure, and easy to use for everyone.</p>
                    <div class="d-flex flex-column flex-md-row gap-3">
                        <a href="report-lost.php" class="btn btn-hero btn-report-lost">
                            <i class="bi bi-megaphone me-2"></i>Report Lost Item
                        </a>
                        <a href="report-found.php" class="btn btn-hero btn-report-found">
                            <i class="bi bi-hand-thumbs-up me-2"></i>Report Found Item
                        </a>
                    </div>
                </div>
                <div class="col-lg-6 d-none d-lg-block text-center">
                    <!-- Placeholder for an Illustration or Image -->
                    <img src="https://img.freepik.com/free-vector/searching-concept-illustration_114360-1550.jpg" alt="Search Illustration" class="img-fluid rounded shadow-sm">
                </div>
            </div>
        </div>
    </header>

    <!-- How It Works Section -->
    <section class="how-it-works">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="fw-bold">How It Works</h2>
                <p class="text-muted">Simple steps to recover or return items</p>
            </div>
            <div class="row g-4">
                <!-- Step 1 -->
                <div class="col-md-4">
                    <div class="card step-card">
                        <div class="icon-box">
                            <i class="bi bi-pencil-square"></i>
                        </div>
                        <h4>1. Post an Ad</h4>
                        <p class="text-muted">Register and provide details about the item, including photos and the location where it was lost or found.</p>
                    </div>
                </div>
                <!-- Step 2 -->
                <div class="col-md-4">
                    <div class="card step-card">
                        <div class="icon-box">
                            <i class="bi bi-search"></i>
                        </div>
                        <h4>2. Search & Match</h4>
                        <p class="text-muted">Our system matches reports automatically, or you can browse through the latest listings manually.</p>
                    </div>
                </div>
                <!-- Step 3 -->
                <div class="col-md-4">
                    <div class="card step-card">
                        <div class="icon-box">
                            <i class="bi bi-shield-check"></i>
                        </div>
                        <h4>3. Get it Back</h4>
                        <p class="text-muted">Verify ownership through our secure messaging system and arrange a safe meeting to return the item.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="text-center">
        <div class="container">
            <div class="mb-4">
                <a href="#" class="text-white me-3 text-decoration-none">Privacy Policy</a>
                <a href="#" class="text-white me-3 text-decoration-none">Terms of Service</a>
                <a href="#" class="text-white text-decoration-none">Contact Us</a>
            </div>
            <p class="mb-0">&copy; <?php echo date("Y"); ?> Lost & Found Management System. All rights reserved.</p>
        </div>
    </footer>

    <!-- Bootstrap 5 JS Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@10.5.2/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // Smooth scrolling for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                document.querySelector(this.getAttribute('href')).scrollIntoView({
                    behavior: 'smooth'
                });
            });
        });
    </script>
</body>
</html>