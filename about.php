<?php
session_start();
require_once 'config.php';

try {
    $stmt = $pdo->query("SELECT section, content FROM about_content");
    $about_content = $stmt->fetchAll(PDO::FETCH_ASSOC);
    $content_map = array_column($about_content, 'content', 'section');
} catch (PDOException $e) {
    $error = "Database error: " . $e->getMessage();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us - CNG Testing Plant</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;700;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" integrity="sha512-z3gLpd7yknf1YoNbCzqRKc4qyor8gaKU1qmn+CShxbuBusANI9QpRohGBreCFkKxLhei6S9CQXFEbbKuqLg0DA==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
    <link rel="stylesheet" href="assets/css/style.css">







<style>
        :root {
            --accent: #00b894;
            --accent-hover: #00cec9;
            --text-dark: #1a2526;
            --bg-light: #f8fafc;
            --gradient: linear-gradient(135deg, #2c3e50, #1a3c34);
        }
        body {
            font-family: 'Roboto', sans-serif;
            color: var(--text-dark);
            background-color: var(--bg-light);
            line-height: 1.7;
        }
        /* Navbar */
        .navbar {
            background: var(--gradient) !important;
            padding: 1.5rem 0;
            box-shadow: 0 6px 16px rgba(0, 0, 0, 0.2);
            position: sticky;
            top: 0;
            z-index: 1000;
        }
        .navbar-brand {
            font-family: 'Poppins', sans-serif;
            font-size: 2.2rem;
            font-weight: 900;
            color: #ffffff !important;
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.3);
            transition: transform 0.3s ease-in-out;
        }
        .navbar-brand:hover {
            transform: scale(1.05);
        }
        .nav-link {
            font-family: 'Roboto', sans-serif;
            color: #dfe6e9 !important;
            font-weight: 500;
            font-size: 1.1rem;
            transition: color 0.3s, transform 0.3s ease-in-out;
        }
        .nav-link:hover {
            color: var(--accent-hover) !important;
            transform: translateY(-2px);
        }
        /* Hero Section */
        .hero-section {
            background: var(--gradient);
            color: #ffffff;
            padding: 100px 0;
            text-align: center;
            position: relative;
            overflow: hidden;
        }
        .hero-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(45deg, rgba(0, 184, 148, 0.2), rgba(0, 206, 201, 0.2), transparent);
            animation: wave-flow 8s linear infinite;
            z-index: 0;
        }
        .hero-section h1 {
            font-family: 'Poppins', sans-serif;
            font-size: 3.8rem;
            font-weight: 900;
            text-shadow: 0 3px 6px rgba(0, 0, 0, 0.3);
            position: relative;
            z-index: 1;
        }
        .hero-section p {
            font-size: 1.3rem;
            max-width: 700px;
            margin: 1rem auto;
            position: relative;
            z-index: 1;
        }
        .btn-custom {
            background: linear-gradient(45deg, var(--accent), var(--accent-hover));
            border: none;
            padding: 1rem 2.5rem;
            font-family: 'Poppins', sans-serif;
            font-size: 1.2rem;
            font-weight: 700;
            border-radius: 50px;
            color: #ffffff;
            transition: transform 0.4s ease-in-out, box-shadow 0.4s ease-in-out;
            position: relative;
            z-index: 1;
        }
        .btn-custom:hover {
            transform: scale(1.1);
            box-shadow: 0 8px 20px rgba(0, 200, 150, 0.4);
        }
        /* About Section */
        .about-section {
            padding: 120px 0;
            background: var(--bg-light);
        }
        h2 {
            font-family: 'Poppins', sans-serif;
            font-size: 3.5rem;
            font-weight: 900;
            margin-bottom: 3rem;
            color: var(--text-dark);
            text-align: center;
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            position: relative;
        }
        h2::after {
            content: '';
            display: block;
            width: 80px;
            height: 5px;
            background: linear-gradient(45deg, var(--accent), var(--accent-hover));
            margin: 15px auto;
            animation: pulse-line 2s ease-in-out infinite;
        }
        h3 {
            font-family: 'Poppins', sans-serif;
            font-size: 1.8rem;
            font-weight: 700;
            color: var(--text-dark);
            margin-bottom: 1rem;
        }
        p {
            font-size: 1.1rem;
            color: #4a4a4a;
            line-height: 1.8;
        }
        .about-img {
            border-radius: 20px;
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.15);
            width: 100%;
            transition: transform 0.5s cubic-bezier(0.4, 0, 0.2, 1);
        }
        .about-img:hover {
            transform: scale(1.05);
        }
        /* Feature Cards */
        .about-card {
            border: none;
            border-radius: 15px;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(12px);
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.1);
            transition: all 0.5s cubic-bezier(0.4, 0, 0.2, 1);
            border: 2px solid transparent;
            padding: 2.5rem;
            margin-bottom: 2rem;
            position: relative;
            overflow: hidden;
        }
        .about-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(45deg, transparent, rgba(0, 184, 148, 0.1), transparent);
            transition: opacity 0.5s ease-in-out;
            opacity: 0;
            z-index: 0;
        }
        .about-card:hover::before {
            opacity: 1;
        }
        .about-card:hover {
            transform: translateY(-10px) scale(1.03);
            box-shadow: 0 12px 30px rgba(0, 0, 0, 0.2);
            border-image: linear-gradient(45deg, var(--accent), var(--accent-hover)) 1;
        }
        .about-card i {
            font-size: 2.5rem;
            color: var(--accent);
            margin-bottom: 1rem;
            transition: transform 0.5s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            z-index: 1;
        }
        .about-card:hover i {
            transform: scale(1.2) rotate(10deg);
        }
        .about-card h3, .about-card p {
            position: relative;
            z-index: 1;
        }
        /* Footer */
        .footer {
            background: var(--gradient);
            color: #ffffffff;
            padding: 60px 0;
        }
        .footer a {
            color: var(--accent);
            text-decoration: none;
            margin: 0 15px;
            transition: color 0.3s, transform 0.3s ease-in-out;
        }
        .footer a:hover {
            color: #ffffff;
            transform: translateY(-2px);
        }
        .footer i {
            font-size: 1.8rem;
            margin: 0 12px;
            transition: transform 0.5s ease-in-out;
        }
        .footer i:hover {
            transform: rotate(360deg) scale(1.2);
        }

        .footer p{
            color: var(--accent);
        }
        /* Animations */
        @keyframes pulse-line {
            0% { transform: scaleX(1); }
            50% { transform: scaleX(1.2); }
            100% { transform: scaleX(1); }
        }
        @keyframes wave-flow {
            0% { background-position: 0 0; }
            100% { background-position: 200px 0; }
        }
        @keyframes fadeInScale {
            0% {
                opacity: 0;
                transform: translateY(40px) scale(0.9);
            }
            100% {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }
        .animate__animated {
            animation-duration: 1.2s;
            animation-timing-function: cubic-bezier(0.4, 0, 0.2, 1);
        }
        .scroll-animate {
            opacity: 0;
            transform: translateY(40px) scale(0.9);
            transition: opacity 1.2s cubic-bezier(0.4, 0, 0.2, 1), transform 1.2s cubic-bezier(0.4, 0, 0.2, 1);
        }
        .scroll-animate.visible {
            opacity: 1;
            transform: translateY(0) scale(1);
            animation: fadeInScale 1.2s cubic-bezier(0.4, 0, 0.2, 1);
        }
        /* Responsive Adjustments */
        @media (max-width: 768px) {
            .hero-section {
                padding: 80px 0;
            }
            .hero-section h1 {
                font-size: 2.8rem;
            }
            .hero-section p {
                font-size: 1.1rem;
            }
            .about-section {
                padding: 80px 0;
            }
            h2 {
                font-size: 2.5rem;
            }
            h3 {
                font-size: 1.5rem;
            }
            p {
                font-size: 1rem;
            }
            .about-img {
                margin-bottom: 2rem;
            }
            .navbar-brand {
                font-size: 1.5rem;
            }
            .nav-link {
                font-size: 1rem;
            }
            .btn-custom {
                padding: 0.8rem 2rem;
                font-size: 1rem;
            }
        }
    </style>











</head>
<body>
    <?php include 'header.php'; ?>

    <section class="about-section">
        <div class="container">
            <h2 class="animate__animated animate__fadeInDown">About Us</h2>
            <?php if (isset($error)) : ?>
                <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
            <?php else : ?>
                <div class="row">
                    <div class="col-lg-6 mb-4">
                        <img src="https://images.unsplash.com/photo-1581091226825-a6a2a5aee158?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="Testing Facility" class="about-img scroll-animate">
                    </div>
                    <div class="col-lg-6">
                        <div class="about-card scroll-animate">
                            <i class="fas fa-bullseye"></i>
                            <h3>Our Mission</h3>
                            <p><?php echo htmlspecialchars($content_map['mission'] ?? 'Our mission is to ensure safe and efficient CNG testing.'); ?></p>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="about-card scroll-animate">
                            <i class="fas fa-history"></i>
                            <h3>Our History</h3>
                            <p><?php echo htmlspecialchars($content_map['history'] ?? 'Established in 2015, we lead in CNG testing innovation.'); ?></p>
                        </div>
                    </div>
                    <div class="col-lg-6 mb-4">
                        <img src="https://images.unsplash.com/photo-1554475901-4538ddfbccc2?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="Lab Environment" class="about-img scroll-animate">
                    </div>
                    <div class="col-lg-12">
                        <div class="about-card scroll-animate">
                            <i class="fas fa-users"></i>
                            <h3>Our Team</h3>
                            <p><?php echo htmlspecialchars($content_map['team'] ?? 'Our certified engineers ensure top-quality results.'); ?></p>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </section>

    <?php include 'footer.php'; ?>

    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js" integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.min.js" integrity="sha384-0pUGZvbkm6XF6gxjEnlmuGrJXVbNuzT9qBBavbLwCsOGabYfZo0T0to5eqruptLy" crossorigin="anonymous"></script>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const elements = document.querySelectorAll('.scroll-animate');
            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('visible');
                        observer.unobserve(entry.target);
                    }
                });
            }, { threshold: 0.2 });
            elements.forEach(element => observer.observe(element));
        });
    </script>
</body>
</html>