<?php
session_start();
require_once 'config.php';

try {
    $stmt = $pdo->query("SELECT id, title, content, created_at FROM blog_posts ORDER BY created_at DESC");
    $blog_posts = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $error = "Database error: " . $e->getMessage();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Blog - CNG Testing Plant</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;700;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" integrity="sha512-z3gLpd7yknf1YoNbCzqRKc4qyor8gaKU1qmn+CShxbuBusANI9QpRohGBreCFkKxLhei6S9CQXFEbbKuqLg0DA==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
    <link rel="stylesheet" href="assets/css/style.css">






<style>
        :root {
            --accent: #00b894;
            --accent-hover: #00cec9;
            --text-light: #2d3436;
            --bg-white: #f4f7fa;
        }
        body {
            font-family: 'Roboto', sans-serif;
            color: var(--text-light);
            background-color: var(--bg-white);
        }
        /* Navbar */
        .navbar {
            background: linear-gradient(90deg, #2c3e50, #1a3c34) !important;
            padding: 1.2rem 0;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            position: sticky;
            top: 0;
            z-index: 1000;
        }
        .navbar-brand {
            font-size: 1.8rem;
            font-weight: 900;
            color: #ffffff !important;
        }
        .nav-link {
            color: #dfe6e9 !important;
            font-weight: 500;
            transition: color 0.3s ease-in-out, transform 0.3s ease-in-out;
        }
        .nav-link:hover {
            color: var(--accent-hover) !important;
            transform: translateY(-2px);
        }
        /* Hero Section */
        .hero-section {
            background: linear-gradient(rgba(0, 0, 0, 0.6), rgba(0, 0, 0, 0.6)), url('https://images.unsplash.com/photo-1581094286678-33c7c7a9d8f6?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80') no-repeat center center/cover;
            color: #ffffff;
            padding: 120px 0;
            text-align: center;
            position: relative;
            background-attachment: fixed;
        }
        .hero-section h1 {
            font-size: 3.5rem;
            font-weight: 900;
            margin-bottom: 1rem;
        }
        .hero-section p {
            font-size: 1.3rem;
            font-weight: 300;
            max-width: 600px;
            margin: 0 auto 1.5rem;
        }
        .btn-hero {
            background: linear-gradient(45deg, var(--accent), var(--accent-hover));
            border: none;
            padding: 0.8rem 2rem;
            font-size: 1.1rem;
            font-weight: 600;
            border-radius: 8px;
            transition: transform 0.5s ease-in-out, box-shadow 0.5s ease-in-out;
            position: relative;
            overflow: hidden;
        }
        .btn-hero:hover {
            transform: scale(1.05);
            box-shadow: 0 8px 20px rgba(0, 200, 150, 0.4);
        }
        .btn-hero::after {
            content: '';
            position: absolute;
            width: 100%;
            height: 100%;
            background: rgba(255, 255, 255, 0.3);
            left: -100%;
            top: 0;
            transition: left 0.6s ease-in-out;
        }
        .btn-hero:hover::after {
            left: 100%;
        }
        /* Blog Section */
        .blog-section {
            padding: 80px 0;
        }
        .section-title {
            text-align: center;
            margin-bottom: 3rem;
        }
        .section-title h2 {
            font-size: 3rem;
            font-weight: 900;
            color: #1a3c34;
            position: relative;
        }
        .section-title h2::after {
            content: '';
            display: block;
            width: 60px;
            height: 4px;
            background: linear-gradient(45deg, var(--accent), var(--accent-hover));
            margin: 10px auto;
            animation: pulse-line 3s ease-in-out infinite;
        }
        .section-title p {
            font-size: 1.2rem;
            color: #666;
            max-width: 600px;
            margin: 0 auto;
        }
        .filter-bar {
            text-align: center;
            margin-bottom: 2rem;
        }
        .filter-btn {
            background: none;
            border: 2px solid var(--accent);
            color: var(--accent);
            padding: 0.5rem 1.5rem;
            margin: 0 0.5rem;
            border-radius: 8px;
            font-weight: 600;
            transition: all 0.3s ease-in-out;
        }
        .filter-btn.active, .filter-btn:hover {
            background: linear-gradient(45deg, var(--accent), var(--accent-hover));
            color: #ffffff;
            border-color: transparent;
        }
        .blog-card {
            border: none;
            border-radius: 15px;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(12px);
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.1);
            transition: transform 0.5s ease-in-out, box-shadow 0.5s ease-in-out;
            border: 2px solid transparent;
            background-clip: padding-box;
            overflow: hidden;
            position: relative;
        }
        .blog-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 12px 30px rgba(0, 0, 0, 0.2);
            border-image: linear-gradient(45deg, var(--accent), var(--accent-hover)) 1;
        }
        .blog-card img {
            width: 100%;
            height: 250px;
            object-fit: cover;
            transition: transform 0.5s ease-in-out;
        }
        .blog-card:hover img {
            transform: scale(1.1);
        }
        .blog-card .card-overlay {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            background: linear-gradient(180deg, transparent, rgba(0, 0, 0, 0.7));
            padding: 1rem;
            color: #ffffff;
        }
        .blog-card .category-badge {
            position: absolute;
            top: 15px;
            left: 15px;
            background: var(--accent);
            color: #ffffff;
            padding: 0.3rem 0.8rem;
            border-radius: 5px;
            font-size: 0.85rem;
            font-weight: 600;
        }
        .blog-card .card-body {
            padding: 1.5rem;
        }
        .blog-card .card-title {
            font-size: 1.3rem;
            font-weight: 700;
            color: var(--text-light);
            margin-bottom: 0.5rem;
        }
        .blog-card .card-text {
            font-size: 1rem;
            color: #666;
            margin-bottom: 1rem;
        }
        .blog-card .card-date {
            font-size: 0.9rem;
            color: #888;
            margin-bottom: 1rem;
        }
        .btn-custom {
            background: linear-gradient(45deg, var(--accent), var(--accent-hover));
            border: none;
            padding: 0.6rem 1.5rem;
            font-size: 1rem;
            font-weight: 600;
            border-radius: 8px;
            transition: transform 0.5s ease-in-out, box-shadow 0.5s ease-in-out;
            position: relative;
            overflow: hidden;
        }
        .btn-custom:hover {
            transform: scale(1.05);
            box-shadow: 0 8px 20px rgba(0, 200, 150, 0.4);
        }
        .btn-custom::after {
            content: '';
            position: absolute;
            width: 100%;
            height: 100%;
            background: rgba(255, 255, 255, 0.3);
            left: -100%;
            top: 0;
            transition: left 0.6s ease-in-out;
        }
        .btn-custom:hover::after {
            left: 100%;
        }
        .pagination {
            justify-content: center;
            margin-top: 2rem;
        }
        .page-link {
            border: 2px solid var(--accent);
            color: var(--accent);
            margin: 0 0.3rem;
            border-radius: 8px;
            transition: all 0.3s ease-in-out;
        }
        .page-link:hover, .page-item.active .page-link {
            background: linear-gradient(45deg, var(--accent), var(--accent-hover));
            border-color: transparent;
            color: #ffffff;
        }
        /* Footer */
        .footer {
            background: linear-gradient(135deg, #2c3e50, #1a3c34);
            color: #ffffff;
            padding: 60px 0;
        }
        .footer a {
            color: var(--accent);
            text-decoration: none;
            margin: 0 15px;
            transition: color 0.3s ease-in-out, transform 0.3s ease-in-out;
        }
        .footer a:hover {
            color: #ffffff;
            transform: translateY(-2px);
        }
        .footer i {
            font-size: 1.8rem;
            margin: 0 12px;
            transition: transform 0.3s ease-in-out;
        }
        .footer i:hover {
            transform: scale(1.2);
        }
        /* Animations */
        @keyframes pulse-line {
            0% { transform: scaleX(1); }
            50% { transform: scaleX(1.15); }
            100% { transform: scaleX(1); }
        }
        .animate__animated {
            animation-duration: 1.8s;
            animation-timing-function: ease-in-out;
        }
        .scroll-animate {
            opacity: 0;
            transform: translateY(50px);
            transition: opacity 1.8s ease-in-out, transform 1.8s ease-in-out;
        }
        .scroll-animate.visible {
            opacity: 1;
            transform: translateY(0);
        }
        /* Responsive Adjustments */
        @media (max-width: 768px) {
            .hero-section {
                padding: 80px 0;
            }
            .hero-section h1 {
                font-size: 2.5rem;
            }
            .hero-section p {
                font-size: 1.1rem;
            }
            .section-title h2 {
                font-size: 2.2rem;
            }
            .section-title p {
                font-size: 1rem;
            }
            .blog-card img {
                height: 200px;
            }
            .blog-card .card-title {
                font-size: 1.2rem;
            }
            .blog-card .card-text {
                font-size: 0.95rem;
            }
            .filter-btn {
                padding: 0.4rem 1rem;
                margin: 0.2rem;
            }
        }
    </style>










</head>

<body>
    <?php include 'header.php'; ?>

    <section class="blog-section">
        <div class="container">
            <h2 class="animate__animated animate__fadeInDown">Our Blog</h2>
            <?php if (isset($error)) : ?>
                <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
            <?php else : ?>
                <div class="row">
                    <?php foreach ($blog_posts as $post) : ?>
                        <div class="col-md-6 mb-4">
                            <div class="card about-card scroll-animate">
                                <div class="card-body">
                                    <h5 class="card-title"><?php echo htmlspecialchars($post['title']); ?></h5>
                                    <p class="card-text"><?php echo htmlspecialchars(substr($post['content'], 0, 200)) . '...'; ?></p>
                                    <p class="text-muted">Posted on <?php echo date('F j, Y', strtotime($post['created_at'])); ?></p>
                                    <a href="#" class="btn btn-custom">Read More</a>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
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