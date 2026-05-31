<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E-Store - Modern E-Commerce Platform</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        :root {
            --primary-color: #0d6efd;
            --secondary-color: #6c757d;
            --success-color: #198754;
            --danger-color: #dc3545;
            --warning-color: #ffc107;
            --info-color: #0dcaf0;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: Segoe UI, Tahoma, Geneva, Verdana, sans-serif;
            overflow-x: hidden;
            background: linear-gradient(135deg, #0f0c29, #302b63, #24243e);
            background-attachment: fixed;
        }

        @keyframes gradientShift {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        @keyframes slideDown {
            from { transform: translateY(-100%); opacity: 0; }
            to { transform: translateY(0); opacity: 1; }
        }

        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @keyframes slideInLeft {
            from { opacity: 0; transform: translateX(-50px); }
            to { opacity: 1; transform: translateX(0); }
        }

        @keyframes fadeInRight {
            from { opacity: 0; transform: translateX(50px); }
            to { opacity: 1; transform: translateX(0); }
        }

        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(20px); }
        }

        .navbar {
            background: rgba(13, 110, 253, 0.1) !important;
            backdrop-filter: blur(20px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            box-shadow: 0 8px 32px rgba(31, 38, 135, 0.2);
            animation: slideDown 0.6s ease-out;
        }

        .navbar-brand {
            font-weight: 800;
            font-size: 1.8rem;
            background: linear-gradient(135deg, #667eea, #764ba2, #f093fb);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            transition: all 0.3s ease;
        }

        .navbar-brand:hover { transform: scale(1.05); }
        .navbar-brand i { margin-right: 10px; }

        .nav-link {
            font-weight: 600;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            color: rgba(255, 255, 255, 0.8) !important;
            position: relative;
        }

        .nav-link::after {
            content: "";
            position: absolute;
            bottom: -5px;
            left: 0;
            width: 0;
            height: 2px;
            background: linear-gradient(90deg, #667eea, #764ba2);
            transition: width 0.4s ease;
        }

        .nav-link:hover { color: #ffffff !important; }
        .nav-link:hover::after { width: 100%; }

        .hero {
            background: linear-gradient(-45deg, #ee7752, #e73c7e, #23a6d5, #23d5ab);
            background-size: 400% 400%;
            position: relative;
            overflow: hidden;
            padding: 120px 0;
            color: white;
            min-height: 90vh;
            display: flex;
            align-items: center;
            animation: gradientShift 15s ease infinite;
        }

        .hero::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: radial-gradient(circle at 20% 50%, rgba(255, 255, 255, 0.1) 0%, transparent 50%),
                        radial-gradient(circle at 80% 80%, rgba(255, 255, 255, 0.05) 0%, transparent 50%);
            pointer-events: none;
            animation: float 6s ease-in-out infinite;
        }

        .hero-content {
            position: relative;
            z-index: 1;
            animation: fadeInUp 0.8s ease-out 0.2s both;
        }

        .hero h1 {
            font-size: 4rem;
            font-weight: 900;
            margin-bottom: 25px;
            line-height: 1.1;
            text-shadow: 0 10px 40px rgba(0, 0, 0, 0.3);
            letter-spacing: -2px;
            animation: slideInLeft 0.8s ease-out;
        }

        .hero p {
            font-size: 1.4rem;
            margin-bottom: 50px;
            opacity: 0.95;
            max-width: 600px;
            line-height: 1.8;
            animation: fadeInUp 0.8s ease-out 0.4s both;
        }

        .hero-buttons {
            display: flex;
            gap: 20px;
            flex-wrap: wrap;
            animation: fadeInUp 0.8s ease-out 0.6s both;
        }

        .btn-hero-primary {
            background: linear-gradient(135deg, #ffffff, #f0f0f0);
            color: #667eea;
            border: none;
            padding: 16px 40px;
            font-size: 1.15rem;
            font-weight: 700;
            border-radius: 50px;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            position: relative;
            overflow: hidden;
        }

        .btn-hero-primary::before {
            content: "";
            position: absolute;
            top: 50%;
            left: 50%;
            width: 0;
            height: 0;
            background: rgba(102, 126, 234, 0.1);
            border-radius: 50%;
            transform: translate(-50%, -50%);
            transition: width 0.6s, height 0.6s;
        }

        .btn-hero-primary:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.4);
        }

        .btn-hero-primary:hover::before {
            width: 300px;
            height: 300px;
        }

        .btn-hero-secondary {
            background: rgba(255, 255, 255, 0.15);
            color: white;
            border: 2px solid rgba(255, 255, 255, 0.5);
            padding: 14px 38px;
            font-size: 1.15rem;
            font-weight: 700;
            border-radius: 50px;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            backdrop-filter: blur(10px);
        }

        .btn-hero-secondary:hover {
            background: rgba(255, 255, 255, 0.25);
            border-color: rgba(255, 255, 255, 0.8);
            transform: translateY(-5px);
            box-shadow: 0 15px 40px rgba(255, 255, 255, 0.2);
        }

        .hero-illustration {
            position: relative;
            z-index: 1;
            animation: fadeInRight 0.8s ease-out 0.3s both;
        }

        .illustration-circle {
            width: 100%;
            height: 420px;
            background: rgba(255, 255, 255, 0.1);
            border: 2px solid rgba(255, 255, 255, 0.2);
            border-radius: 30px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 180px;
            backdrop-filter: blur(20px);
            box-shadow: 0 8px 32px rgba(31, 38, 135, 0.3);
            animation: float 6s ease-in-out infinite;
            color: rgba(255, 255, 255, 0.9);
        }

        .features {
            padding: 120px 0;
            background: rgba(0, 0, 0, 0.2);
            position: relative;
            overflow: hidden;
        }

        .features::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: radial-gradient(circle at 20% 50%, rgba(102, 126, 234, 0.05) 0%, transparent 50%),
                        radial-gradient(circle at 80% 80%, rgba(118, 75, 162, 0.05) 0%, transparent 50%);
            pointer-events: none;
        }

        .section-title {
            font-size: 3rem;
            font-weight: 900;
            background: linear-gradient(135deg, #667eea, #764ba2, #f093fb);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin-bottom: 80px;
            text-align: center;
            animation: fadeInUp 0.8s ease-out;
            letter-spacing: -1px;
        }

        .feature-card {
            text-align: center;
            padding: 50px 35px;
            background: rgba(255, 255, 255, 0.08);
            border: 1px solid rgba(255, 255, 255, 0.15);
            border-radius: 25px;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            height: 100%;
            backdrop-filter: blur(20px);
            box-shadow: 0 8px 32px rgba(31, 38, 135, 0.2);
            position: relative;
            overflow: hidden;
            animation: fadeInUp 0.8s ease-out backwards;
        }

        .feature-card:nth-child(1) { animation-delay: 0.1s; }
        .feature-card:nth-child(2) { animation-delay: 0.2s; }
        .feature-card:nth-child(3) { animation-delay: 0.3s; }
        .feature-card:nth-child(4) { animation-delay: 0.4s; }

        .feature-card::before {
            content: "";
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: linear-gradient(45deg, transparent, rgba(255, 255, 255, 0.1), transparent);
            transition: all 0.5s;
            pointer-events: none;
        }

        .feature-card:hover {
            transform: translateY(-15px);
            background: rgba(255, 255, 255, 0.12);
            border-color: rgba(255, 255, 255, 0.25);
            box-shadow: 0 20px 50px rgba(102, 126, 234, 0.3);
        }

        .feature-card:hover::before { top: -25%; left: -25%; }

        .feature-icon {
            font-size: 4rem;
            background: linear-gradient(135deg, #667eea, #764ba2);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin-bottom: 25px;
            transition: all 0.4s ease;
            display: inline-block;
        }

        .feature-card:hover .feature-icon {
            transform: scale(1.15) rotateY(10deg);
        }

        .feature-card h3 {
            font-size: 1.7rem;
            font-weight: 800;
            margin-bottom: 15px;
            color: #ffffff;
            letter-spacing: -0.5px;
        }

        .feature-card p {
            color: rgba(255, 255, 255, 0.8);
            line-height: 1.8;
            margin-bottom: 0;
            font-size: 1.05rem;
        }

        .cta-section {
            background: linear-gradient(135deg, rgba(102, 126, 234, 0.9), rgba(118, 75, 162, 0.9));
            backdrop-filter: blur(20px);
            padding: 100px 0;
            color: white;
            text-align: center;
            position: relative;
            overflow: hidden;
            animation: fadeInUp 0.8s ease-out;
        }

        .cta-section::before {
            content: "";
            position: absolute;
            top: -50%;
            right: -50%;
            width: 500px;
            height: 500px;
            background: radial-gradient(circle, rgba(255, 255, 255, 0.1), transparent);
            border-radius: 50%;
            animation: float 8s ease-in-out infinite;
        }

        .cta-section h2 {
            font-size: 3rem;
            font-weight: 900;
            margin-bottom: 20px;
            letter-spacing: -1px;
        }

        .cta-section p {
            font-size: 1.3rem;
            margin-bottom: 50px;
            max-width: 650px;
            margin-left: auto;
            margin-right: auto;
            opacity: 0.95;
        }

        .cta-buttons {
            display: flex;
            gap: 20px;
            justify-content: center;
            flex-wrap: wrap;
            position: relative;
            z-index: 1;
        }

        .footer {
            background: rgba(0, 0, 0, 0.4);
            backdrop-filter: blur(10px);
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            color: white;
            padding: 60px 0 20px;
        }

        .footer-section h5 {
            font-weight: 800;
            margin-bottom: 25px;
            color: #ffffff;
            font-size: 1.15rem;
            letter-spacing: -0.5px;
        }

        .footer-section a {
            color: rgba(255, 255, 255, 0.7);
            text-decoration: none;
            display: flex;
            align-items: center;
            margin-bottom: 12px;
            transition: all 0.3s ease;
            font-weight: 500;
        }

        .footer-section a:hover {
            color: #667eea;
            transform: translateX(5px);
        }

        .footer-bottom {
            text-align: center;
            margin-top: 40px;
            padding-top: 20px;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            color: rgba(255, 255, 255, 0.6);
        }

        .social-links {
            display: flex;
            gap: 15px;
            justify-content: center;
            margin-top: 20px;
            flex-wrap: wrap;
        }

        .social-links a {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 45px;
            height: 45px;
            background: rgba(102, 126, 234, 0.3);
            color: white;
            border-radius: 50%;
            text-decoration: none;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            margin-bottom: 0 !important;
            padding-left: 0 !important;
            border: 1px solid rgba(102, 126, 234, 0.5);
            font-size: 1.1rem;
        }

        .social-links a:hover {
            background: linear-gradient(135deg, #667eea, #764ba2);
            border-color: rgba(255, 255, 255, 0.3);
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(102, 126, 234, 0.3);
        }

        @media (max-width: 768px) {
            .hero { padding: 80px 0; min-height: auto; }
            .hero h1 { font-size: 2.5rem; }
            .hero p { font-size: 1.1rem; }
            .hero-buttons { flex-direction: column; }
            .btn-hero-primary, .btn-hero-secondary { width: 100%; justify-content: center; }
            .illustration-circle { height: 300px; font-size: 100px; margin-top: 40px; }
            .section-title { font-size: 2rem; }
            .feature-card { padding: 40px 25px; }
            .cta-section h2 { font-size: 2rem; }
        }

        @media (max-width: 576px) {
            .hero h1 { font-size: 2rem; }
            .navbar-brand { font-size: 1.3rem; }
            .feature-card h3 { font-size: 1.3rem; }
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-light">
        <div class="container-fluid">
            <a class="navbar-brand" href="#">
                <i class="bi bi-shop"></i>E-Store
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="#features">Features</a></li>
                    <li class="nav-item"><a class="nav-link" href="#about">About</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('login') }}">Login</a></li>
                    <li class="nav-item"><a class="nav-link btn btn-primary text-white ms-2" href="{{ route('register') }}">Register</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <section class="hero">
        <div class="container-fluid">
            <div class="row align-items-center g-5">
                <div class="col-lg-6 hero-content">
                    <h1>Welcome to E-Store</h1>
                    <p>Discover amazing products at unbeatable prices. Shop now and experience the future of online shopping with our modern platform.</p>
                    <div class="hero-buttons">
                        <a href="{{ route('register') }}" class="btn-hero-primary">
                            <i class="bi bi-person-plus"></i> Get Started
                        </a>
                        <a href="{{ route('login') }}" class="btn-hero-secondary">
                            <i class="bi bi-box-arrow-in-right"></i> Sign In
                        </a>
                    </div>
                </div>
                <div class="col-lg-6 hero-illustration d-none d-lg-block">
                    <div class="illustration-circle">
                        <i class="bi bi-bag-heart"></i>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="features" id="features">
        <div class="container">
            <h2 class="section-title">Why Choose E-Store?</h2>
            <div class="row g-4">
                <div class="col-md-6 col-lg-3">
                    <div class="feature-card">
                        <div class="feature-icon"><i class="bi bi-lightning-charge"></i></div>
                        <h3>Lightning Fast</h3>
                        <p>Optimized performance for smooth shopping experience on all devices.</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="feature-card">
                        <div class="feature-icon"><i class="bi bi-shield-check"></i></div>
                        <h3>Secure & Safe</h3>
                        <p>Your data is protected with enterprise-grade security measures.</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="feature-card">
                        <div class="feature-icon"><i class="bi bi-gift"></i></div>
                        <h3>Best Prices</h3>
                        <p>Unbeatable deals and exclusive offers on thousands of products.</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="feature-card">
                        <div class="feature-icon"><i class="bi bi-truck"></i></div>
                        <h3>Fast Shipping</h3>
                        <p>Quick and reliable delivery to your doorstep worldwide.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="cta-section">
        <div class="container">
            <h2>Ready to Shop?</h2>
            <p>Join thousands of happy customers. Create your account today and start shopping!</p>
            <div class="cta-buttons">
                <a href="{{ route('register') }}" class="btn btn-light btn-lg" style="font-weight: 600;">
                    <i class="bi bi-person-plus"></i> Create Account
                </a>
                <a href="{{ route('login') }}" class="btn btn-outline-light btn-lg" style="font-weight: 600;">
                    <i class="bi bi-box-arrow-in-right"></i> Already Registered?
                </a>
            </div>
        </div>
    </section>

    <footer class="footer">
        <div class="container">
            <div class="row g-5 mb-5">
                <div class="col-md-3">
                    <div class="footer-section">
                        <h5><i class="bi bi-shop"></i> E-Store</h5>
                        <p style="color: #aaa; margin-bottom: 0;">Your trusted online shopping destination for quality products and amazing deals.</p>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="footer-section">
                        <h5>Quick Links</h5>
                        <a href="#"><i class="bi bi-chevron-right"></i> Home</a>
                        <a href="#features"><i class="bi bi-chevron-right"></i> Features</a>
                        <a href="{{ route('login') }}"><i class="bi bi-chevron-right"></i> Login</a>
                        <a href="{{ route('register') }}"><i class="bi bi-chevron-right"></i> Register</a>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="footer-section">
                        <h5>Support</h5>
                        <a href="#"><i class="bi bi-chevron-right"></i> Contact Us</a>
                        <a href="#"><i class="bi bi-chevron-right"></i> FAQ</a>
                        <a href="#"><i class="bi bi-chevron-right"></i> Terms</a>
                        <a href="#"><i class="bi bi-chevron-right"></i> Privacy</a>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="footer-section">
                        <h5>Follow Us</h5>
                        <div class="social-links">
                            <a href="#" title="Facebook"><i class="bi bi-facebook"></i></a>
                            <a href="#" title="Twitter"><i class="bi bi-twitter"></i></a>
                            <a href="#" title="Instagram"><i class="bi bi-instagram"></i></a>
                            <a href="#" title="LinkedIn"><i class="bi bi-linkedin"></i></a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; 2024 E-Store. All rights reserved. | Designed with <i class="bi bi-heart-fill" style="color: var(--danger-color);"></i> for you.</p>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
