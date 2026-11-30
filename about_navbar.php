<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gullapudi Glass & Plywood Centre</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="./assets/style.css">


</head>

<body>
    <?php
    $currentPage = basename($_SERVER['PHP_SELF']);
    function is_active_about_page($page, $currentPage)
    {
        return $page === $currentPage ? 'active' : '';
    }
    ?>

    <section class="">

        <!-- Top Announcement Bar -->
        <div class="index_section_top_bar d-none d-lg-block " style="padding:15px 10px;">
            <div class="container-fluid d-flex justify-content-between align-items-center">
                <div class="index_section_top_announcements d-flex gap-4">
                    <span><i class="far fa-user text-warning me-1"></i> Expert Guidance</span> &nbsp;&nbsp;|&nbsp;&nbsp;
                    <span><i class="fas fa-shipping-fast text-warning me-1"></i> Timely Delivery</span>
                </div>
                <div class="index_section_top_contact d-flex align-items-center gap-3">
                    <span> <img src="./assets/img/email_1.png" alt="Email Us" class="img-fluid" style="width: 25px;"> Email: info@gullapudiglass.com</span>

                    <!-- <span><i class="fa-solid fa-phone me-1"></i> Call Us: +91 90594 58789</span> -->
                    <div class="index_section_social_icons d-flex gap-2 ms-2">
                        <a href="#"><i class="fa-brands fa-facebook-f text-warning"></i></a>
                        <a href="#"><i class="fa-brands fa-instagram text-warning"></i></a>
                        <a href="#"><i class="fa-brands fa-twitter text-warning"></i></a>
                        <a href="#"><i class="fa-brands fa-linkedin-in text-warning"></i></a>
                    </div>
                </div>
            </div>
        </div>

        <marquee behavior="scroll" direction="left" class="d-block d-lg-none py-1">
            <i class="fa-regular fa-star text-warning me-1"></i> Expert Guidance &nbsp;&nbsp;|&nbsp;&nbsp;
            <i class="fa-regular fa-star text-warning me-1"></i> Timely Delivery &nbsp;&nbsp;|&nbsp;&nbsp;
            <i class="fa-regular fa-star text-warning me-1"></i> Quality Assurance &nbsp;&nbsp;|&nbsp;&nbsp;
            <i class="fa-solid fa-phone text-success me-1"></i> +91 90594 58789 &nbsp;&nbsp;|&nbsp;&nbsp;
            <i class="fa-regular fa-envelope text-white me-1"></i> info@example.com &nbsp;&nbsp;|&nbsp;&nbsp;
            <a href="#" class="text-white me-1"><i class="fa-brands fa-facebook-f"></i></a>
            <a href="#" class="text-white me-1"><i class="fa-brands fa-instagram"></i></a>
            <a href="#" class="text-white me-1"><i class="fa-brands fa-twitter"></i></a>
            <a href="#" class="text-white"><i class="fa-brands fa-linkedin-in"></i></a>
        </marquee>
    </section>

    <header class="about_navbar_section sticky-top bg-white border-bottom">
        <nav class="navbar navbar-expand-lg py-2">
            <div class="container-fluid px-lg-5">

                <!-- Logo Area -->
                <a class="navbar-brand index_section_brand d-flex align-items-center gap-2" href="#">
                    <!-- <div class="index_section_logo_icon">G</div>
                    <div class="index_section_brand_text">
                        <span class="index_section_brand_title">GULLAPUDI</span>
                        <span class="index_section_brand_subtitle">GLASS & PLYWOOD CENTRE</span>
                    </div> -->
                    <img src="./assets/img/Gollapudi logo.png" alt="" style="width: 100px; height: 100px;">
                </a>

                <!-- Mobile Toggle Button -->
                <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#aboutNavbarContent" aria-controls="aboutNavbarContent" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <!-- Navigation Links & Action Buttons Wrapper -->
                <div class="collapse navbar-collapse" id="aboutNavbarContent">

                    <!-- Center Navigation Menu -->
                    <ul class="navbar-nav mx-auto mb-2 mb-lg-0 gap-lg-3 gap-xl-4 align-items-center">
                        <li class="nav-item">
                            <a class="nav-link about_navbar_section_link fw-bold text-dark <?php echo is_active_about_page('index.php', $currentPage); ?>" href="index.php">Home</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link about_navbar_section_link fw-bold text-dark <?php echo is_active_about_page('about.php', $currentPage); ?>" href="about.php">About Us</a>
                        </li>
                        <!-- <li class="nav-item dropdown">
                            <a class="nav-link about_navbar_section_link fw-bold text-dark dropdown-toggle d-flex align-items-center gap-1 <?php echo is_active_about_page('products.php', $currentPage); ?>" href="products.php" id="productsDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                Products
                            </a>
                            <ul class="dropdown-menu border-0 shadow-sm rounded-3 mt-2" aria-labelledby="productsDropdown">
                                <li><a class="dropdown-item extra-small" href="#">Plywood</a></li>
                                <li><a class="dropdown-item extra-small" href="#">Laminates</a></li>
                                <li><a class="dropdown-item extra-small" href="#">Glass</a></li>
                            </ul>
                        </li> -->


                        <li class="nav-item">
                            <a class="nav-link about_navbar_section_link fw-bold text-dark <?php echo is_active_about_page('products.php', $currentPage); ?>" href="products.php">Products</a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link about_navbar_section_link fw-bold text-dark <?php echo is_active_about_page('brands.php', $currentPage); ?>" href="brands.php">Brands</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link about_navbar_section_link fw-bold text-dark <?php echo is_active_about_page('project.php', $currentPage); ?>" href="project.php">Projects</a>
                        </li>
                        <!-- <li class="nav-item">
                            <a class="nav-link about_navbar_section_link fw-bold text-dark" href="#">Gallery</a>
                        </li> -->
                        <!-- <li class="nav-item">
                            <a class="nav-link about_navbar_section_link fw-bold text-dark <?php echo is_active_about_page('blogs.php', $currentPage); ?>" href="blogs.php">Blogs</a>
                        </li> -->
                        <li class="nav-item">
                            <a class="nav-link about_navbar_section_link fw-bold text-dark <?php echo is_active_about_page('contact.php', $currentPage); ?>" href="contact.php">Contact Us</a>
                        </li>
                    </ul>

                    <!-- Right Side Action Icons & Buttons -->
                    <div class="d-flex align-items-center gap-3 justify-content-center mt-3 mt-lg-0">

                        <!-- Round Search Icon Button -->
                        <!-- <button type="button" class="about_navbar_section_search_btn rounded-circle d-flex align-items-center justify-content-center border-0 shadow-none" aria-label="Search">
                            <i class="fas fa-search"></i>
                        </button> -->

                        <!-- Get Quote CTA Button -->
                        <!-- <a href="#" class="btn about_navbar_section_quote_btn rounded-3 fw-bold d-inline-flex align-items-center gap-2 px-3 py-2 text-white">
                            <span> 90364 56788</span>
                            <span class="about_navbar_section_btn_icon rounded-circle d-flex align-items-center justify-content-center">
                                <i class="fas fa-arrow-right"></i>
                            </span>
                        </a> -->


                        <a href="https://gullapudiglassandplywoodcenter.com/software/dashboard.php" target="_blank" class="btn about_navbar_section_quote_btn rounded-3 fw-bold d-inline-flex align-items-center gap-2 px-3 py-2 text-white">
                            <span>Admin Login </span>
                            <span class="about_navbar_section_btn_icon rounded-circle d-flex align-items-center justify-content-center">
                                <i class="fas fa-arrow-right"></i>
                            </span>
                        </a>

                        <!-- WhatsApp Icon Button -->
                        <!-- <a href="https://wa.me/919036456788" target="_blank" class="about_navbar_section_whatsapp_btn text-decoration-none d-flex align-items-center justify-content-center" aria-label="WhatsApp">
                            <i class="fab fa-whatsapp"></i>
                        </a> -->

                    </div>

                </div>

            </div>
        </nav>
    </header>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
