<?php
$active_page = basename($_SERVER['PHP_SELF'], ".php");
?>
<nav class="navbar navbar-expand-lg navbar-dark">
    <div class="container">
        <a class="navbar-brand animate__animated animate__fadeIn" href="index.php">CNG Testing Plant</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link animate__animated animate__fadeInRight animate__delay-0s <?php echo $active_page == 'index' ? 'active' : ''; ?>" href="index.php#home">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link animate__animated animate__fadeInRight animate__delay-0.2s <?php echo $active_page == 'about' ? 'active' : ''; ?>" href="about.php">About</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link animate__animated animate__fadeInRight animate__delay-0.4s <?php echo $active_page == 'index' && isset($_GET['section']) && $_GET['section'] == 'technologies' ? 'active' : ''; ?>" href="index.php#technologies">Technologies</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link animate__animated animate__fadeInRight animate__delay-0.6s <?php echo $active_page == 'index' && isset($_GET['section']) && $_GET['section'] == 'services' ? 'active' : ''; ?>" href="index.php#services">Services</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link animate__animated animate__fadeInRight animate__delay-0.8s <?php echo $active_page == 'gallery' ? 'active' : ''; ?>" href="gallery.php">Gallery</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link animate__animated animate__fadeInRight animate__delay-0.9s <?php echo $active_page == 'blog' ? 'active' : ''; ?>" href="blog.php">Blog</a>
                </li>
                <li class="nav-item">
                    <a  class="nav-link animate__animated animate__fadeInRight animate__delay-0.9s <?php echo $active_page == 'index' && isset($_GET['section']) && $_GET['section'] == 'contact' ? 'active' : ''; ?>" href="index.php#contact">Contact</a>
                </li>
            </ul>
        </div>
    </div>
</nav>