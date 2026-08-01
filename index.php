<?php
include './db.connection/db_connection.php';
$latestBlogSql = "SELECT id, slug, title, main_content, main_image, video, created_at FROM blogs ORDER BY created_at DESC LIMIT 3";
$latestBlogResult = $conn->query($latestBlogSql);
?>

<?php include 'navbar.php'; ?>


<!-- Main Hero Content Body -->
<div class="container index_section_hero_body">
    <div class="row align-items-center">

        <!-- Left Side: Text Content -->
        <div class="col-lg-6 index_section_hero_left">
            <!-- Vertical Slider Indicator -->
            <div class="index_section_slider_counter">
                <span class="active" data-slide="0">01</span>
                <span class="line"></span>
                <span data-slide="1">02</span>
                <span data-slide="2">03</span>
            </div>

            <div class="index_section_hero_text_box">
                <p class="index_section_sub_tag">PREMIUM MATERIALS. BEAUTIFUL SPACES.</p>
                <h1 class="index_section_main_heading">
                    Premium Glass,<br>
                    Plywood &amp;<br>
                    Interior Solutions
                </h1>
                <p class="index_section_description">
                    Explore a wide range of premium plywood, laminates, designer glass, hardware, doors and modular solutions from India's most trusted brands.
                </p>

                <div class="index_section_btn_group d-flex gap-3">
                    <a href="products.php" class="index_section_primary_btn">Explore Products <i class="fa-solid fa-arrow-right ms-2"></i></a>
                    <!-- <a href="#" class="index_section_secondary_btn">Get Quote</a> -->
                </div>

                <div class="index_section_trust_badges d-flex gap-4 mt-5">
                    <div class="index_section_badge_item d-flex align-items-center gap-2">
                        <i class="fa-solid fa-shield-halved"></i>
                        <div>
                            <strong>Trusted Quality</strong>
                            <span>100% Genuine Products</span>
                        </div>
                    </div>
                    <div class="index_section_badge_item d-flex align-items-center gap-2">
                        <i class="fa-solid fa-truck-fast"></i>
                        <div>
                            <strong>Fast Delivery</strong>
                            <span>On Time, Every Time</span>
                        </div>
                    </div>
                    <div class="index_section_badge_item d-flex align-items-center gap-2">
                        <i class="fa-solid fa-user-gear"></i>
                        <div>
                            <strong>Expert Support</strong>
                            <span>Guidance You Can Trust</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Side: Interior Space Image Container -->
        <div class="col-lg-6 index_section_hero_right">
            <div class="index_section_image_wrapper">
                <img src="./assets/img/3.png" alt="Interior Showroom" class="img-fluid rounded-4">
            </div>
        </div>

        <!-- Mobile Hero Arrows -->
        <div class="index_section_mobile_nav d-flex d-lg-none justify-content-between align-items-center mt-4">
            <button type="button" class="index_section_mobile_arrow" data-hero-prev aria-label="Previous slide">
                <i class="fa-solid fa-arrow-left"></i>
            </button>
            <div class="index_section_mobile_dots d-flex align-items-center gap-2">
                <button type="button" class="index_section_mobile_dot active" data-slide="0" aria-label="Slide 1"></button>
                <button type="button" class="index_section_mobile_dot" data-slide="1" aria-label="Slide 2"></button>
                <button type="button" class="index_section_mobile_dot" data-slide="2" aria-label="Slide 3"></button>
            </div>
            <button type="button" class="index_section_mobile_arrow" data-hero-next aria-label="Next slide">
                <i class="fa-solid fa-arrow-right"></i>
            </button>
        </div>

        <!-- Hero Slide Previews -->
        <!-- <div class="col-12 index_section_hero_preview mt-4">
            <div class="row g-3 g-lg-4">
                <div class="col-12 col-md-4 d-flex">
                    <button type="button" class="index_section_hero_preview_card active w-100" data-slide="0">
                        <div class="index_section_hero_preview_media">
                            <img src="./assets/img/3.png" alt="Showroom exterior preview" class="img-fluid">
                        </div>
                        <div class="index_section_hero_preview_copy">
                            <span class="index_section_hero_preview_index">01</span>
                            <h6>Premium Showroom</h6>
                            <p>Premium materials and trusted brands.</p>
                        </div>
                    </button>
                </div>
                <div class="col-12 col-md-4 d-flex">
                    <button type="button" class="index_section_hero_preview_card w-100" data-slide="1">
                        <div class="index_section_hero_preview_media">
                            <img src="./assets/img/kitchen.png" alt="Kitchen preview" class="img-fluid">
                        </div>
                        <div class="index_section_hero_preview_copy">
                            <span class="index_section_hero_preview_index">02</span>
                            <h6>Kitchen Ideas</h6>
                            <p>Warm storage and smart layouts.</p>
                        </div>
                    </button>
                </div>
                <div class="col-12 col-md-4 d-flex">
                    <button type="button" class="index_section_hero_preview_card w-100" data-slide="2">
                        <div class="index_section_hero_preview_media">
                            <img src="./assets/img/7.png" alt="Glass and hardware preview" class="img-fluid">
                        </div>
                        <div class="index_section_hero_preview_copy">
                            <span class="index_section_hero_preview_index">03</span>
                            <h6>Glass & Hardware</h6>
                            <p>Details that complete the look.</p>
                        </div>
                    </button>
                </div>
            </div>
        </div> -->

    </div>
</div>

<!-- Bottom Floating Stats Card -->
<div class="container index_section_stats_container">
    <div class="index_section_stats_card d-flex justify-content-between align-items-center">

        <div class="index_section_stat_item d-flex align-items-center gap-3">
            <div class="index_section_stat_icon"><i class="fa-solid fa-users"></i></div>
            <div>
                <h3>5000+</h3>
                <p>Happy Customers</p>
            </div>
        </div>

        <div class="index_section_stat_divider"></div>

        <div class="index_section_stat_item d-flex align-items-center gap-3">
            <div class="index_section_stat_icon"><i class="fa-solid fa-shield"></i></div>
            <div>
                <h3>50+</h3>
                <p>Premium Brands</p>
            </div>
        </div>

        <div class="index_section_stat_divider"></div>

        <div class="index_section_stat_item d-flex align-items-center gap-3">
            <div class="index_section_stat_icon"><i class="fa-solid fa-award"></i></div>
            <div>
                <h3>20+</h3>
                <p>Years Experience</p>
            </div>
        </div>

        <div class="index_section_stat_divider"></div>

        <div class="index_section_stat_item d-flex align-items-center gap-3">
            <div class="index_section_stat_icon"><i class="fa-solid fa-circle-check"></i></div>
            <div>
                <h3>100%</h3>
                <p>Quality Assurance</p>
            </div>
        </div>

    </div>
</div>



<section class="index_third_section py-5">
    <div class="container-fluid px-2 px-md-4 text-center">
        <!-- Header Section -->
        <div class="index_third_section_header mb-4 mb-md-5">
            <span class="index_third_section_subtitle text-uppercase fw-semibold">SHOP BY CATEGORY</span>
            <h2 class="index_third_section_title fw-bold mt-2">Everything For Your Dream Interior</h2>
            <div class="index_third_section_divider my-3 mx-auto">
                <span class="index_third_section_diamond">◇</span>
            </div>
        </div>

        <!-- Cards Row -->
        <div class="row g-2 g-md-3 justify-content-center">

            <!-- Card 1: Plywood -->
            <div class="col-12 col-sm-6 col-md-4 col-lg-custom mb-3">
                <a href="ply-wood.php">
                <div class="index_third_section_card card h-100 border-0 shadow-sm rounded-4 overflow-hidden">
                    <div class="index_third_section_img_box position-relative">
                        <img src="./assets/img/123.png" class=" img-fluid         card-img-top object-fit-cover" alt="Plywood" style="height: 200px;">
                        <!-- <div class="index_third_section_badge_icon rounded-circle position-absolute start-50 translate-middle-x">
                            <img src="./assets/img/123.png" alt="Plywood Logo" class="img-fluid">
                        </div> -->
                    </div>
                    <div class="card-body text-center pt-4 pb-3">
                        <h5 class="index_third_section_card_title fw-bold fs-6 mb-2">Plywood</h5>
                        <a href="#" class="index_third_section_link text-decoration-none">&rarr;</a>
                    </div>
                </div>
                </a>
            </div>

            <!-- Card 2: Laminates -->
            <div class="col-12 col-sm-6 col-md-4 col-lg-custom mb-3">
                <a href="designer-laminates.php">
                <div class="index_third_section_card card h-100 border-0 shadow-sm rounded-4 overflow-hidden">
                    <div class="index_third_section_img_box position-relative">
                        <img src="./assets/img/laminatyed.png" class="card-img-top object-fit-cover" alt="Laminates">
                        <!-- <div class="index_third_section_badge_icon rounded-circle position-absolute start-50 translate-middle-x">
                            <img src="laminates_logo.png" alt="Laminates Logo" class="img-fluid">
                        </div> -->
                    </div>
                    <div class="card-body text-center pt-4 pb-3">
                        <h5 class="index_third_section_card_title fw-bold fs-6 mb-2">Laminates</h5>
                        <a href="#" class="index_third_section_link text-decoration-none">&rarr;</a>
                    </div>
                </div>
                </a>
            </div>

            <!-- Card 3: Glass -->
            <div class="col-12 col-sm-6 col-md-4 col-lg-custom mb-3">
                <a href="designer-glass.php">
                <div class="index_third_section_card card h-100 border-0 shadow-sm rounded-4 overflow-hidden">
                    <div class="index_third_section_img_box position-relative">
                        <img src="./assets/img/glass.png" class="card-img-top object-fit-cover" alt="Glass">
                        <!-- <div class="index_third_section_badge_icon rounded-circle position-absolute start-50 translate-middle-x">
                            <img src="glass_logo.png" alt="Glass Logo" class="img-fluid">
                        </div> -->
                    </div>
                    <div class="card-body text-center pt-4 pb-3">
                        <h5 class="index_third_section_card_title fw-bold fs-6 mb-2">Glass</h5>
                        <a href="#" class="index_third_section_link text-decoration-none">&rarr;</a>
                    </div>
                </div>
                </a>
            </div>

            <!-- Card 4: ACP Sheets -->
            <div class="col-12 col-sm-6 col-md-4 col-lg-custom mb-3">
                <a href="acp-sheets.php">
                <div class="index_third_section_card card h-100 border-0 shadow-sm rounded-4 overflow-hidden">
                    <div class="index_third_section_img_box position-relative">
                        <img src="./assets/img/acp.png" class="card-img-top object-fit-cover" alt="ACP Sheets">
                        <!-- <div class="index_third_section_badge_icon rounded-circle position-absolute start-50 translate-middle-x">
                            <img src="acp_logo.png" alt="ACP Sheets Logo" class="img-fluid">
                        </div> -->
                    </div>
                    <div class="card-body text-center pt-4 pb-3">
                        <h5 class="index_third_section_card_title fw-bold fs-6 mb-2">ACP Sheets</h5>
                        <a href="#" class="index_third_section_link text-decoration-none">&rarr;</a>
                    </div>
                </div>
                </a>
            </div>

            <!-- Card 5: Hardware -->
            <div class="col-12 col-sm-6 col-md-4 col-lg-custom mb-3">
                <a href="premium-hardware.php">
                <div class="index_third_section_card card h-100 border-0 shadow-sm rounded-4 overflow-hidden">
                    <div class="index_third_section_img_box position-relative">
                        <img src="./assets/img/hardware.png" class="card-img-top object-fit-cover" alt="Hardware">
                        <!-- <div class="index_third_section_badge_icon rounded-circle position-absolute start-50 translate-middle-x">
                            <img src="hardware_logo.png" alt="Hardware Logo" class="img-fluid">
                        </div> -->
                    </div>
                    <div class="card-body text-center pt-4 pb-3">
                        <h5 class="index_third_section_card_title fw-bold fs-6 mb-2">Hardware</h5>
                        <a href="#" class="index_third_section_link text-decoration-none">&rarr;</a>
                    </div>
                </div>
                </a>
            </div>

            <!-- Card 6: Doors -->
            <div class="col-12 col-sm-6 col-md-4 col-lg-custom mb-3">
                <a href="flush-doors.php">
                <div class="index_third_section_card card h-100 border-0 shadow-sm rounded-4 overflow-hidden">
                    <div class="index_third_section_img_box position-relative">
                        <img src="./assets/img/door.png" class="card-img-top object-fit-cover" alt="Doors">
                        <!-- <div class="index_third_section_badge_icon rounded-circle position-absolute start-50 translate-middle-x">
                            <img src="doors_logo.png" alt="Doors Logo" class="img-fluid">
                        </div> -->
                    </div>
                    <div class="card-body text-center pt-4 pb-3">
                        <h5 class="index_third_section_card_title fw-bold fs-6 mb-2">Doors</h5>
                        <a href="#" class="index_third_section_link text-decoration-none">&rarr;</a>
                    </div>
                </div>
                </a>
            </div>

            <!-- Card 7: Modular Kitchen -->
            <div class="col-12 col-sm-6 col-md-4 col-lg-custom mb-3">
                <a href="modular-kitchens.php">
                <div class="index_third_section_card card h-100 border-0 shadow-sm rounded-4 overflow-hidden">
                    <div class="index_third_section_img_box position-relative">
                        <img src="./assets/img/kitchern_1.png" class="card-img-top object-fit-cover" alt="Modular Kitchen">
                        <!-- <div class="index_third_section_badge_icon rounded-circle position-absolute start-50 translate-middle-x">
                            <img src="kitchen_logo.png" alt="Modular Kitchen Logo" class="img-fluid">
                        </div> -->
                    </div>
                    <div class="card-body text-center pt-4 pb-3">
                        <h5 class="index_third_section_card_title fw-bold fs-6 mb-2">Modular Kitchen</h5>
                        <a href="#" class="index_third_section_link text-decoration-none">&rarr;</a>
                    </div>
                </div>
                </a>
            </div>

            <!-- Card 8: Wardrobe Solutions -->
            <div class="col-12 col-sm-6 col-md-4 col-lg-custom mb-3">
                <a href="wardrobe-solutions.php">
                <div class="index_third_section_card card h-100 border-0 shadow-sm rounded-4 overflow-hidden">
                    <div class="index_third_section_img_box position-relative">
                        <img src="./assets/img/Wardrobe Solutions.png" class="card-img-top object-fit-cover" alt="Wardrobe Solutions">
                        <!-- <div class="index_third_section_badge_icon rounded-circle position-absolute start-50 translate-middle-x">
                            <img src="wardrobe_logo.png" alt="Wardrobe Solutions Logo" class="img-fluid">
                        </div> -->
                    </div>
                    <div class="card-body text-center pt-4 pb-3">
                        <h5 class="index_third_section_card_title fw-bold fs-6 mb-2">Wardrobe Solutions</h5>
                        <a href="#" class="index_third_section_link text-decoration-none">&rarr;</a>
                    </div>
                </div>
                </a>
            </div>

        </div>
    </div>
</section>

<!-- 4 and 5 section  -->
<!-- Fourth Section: About Us -->
<section class="index_fourth_section py-5">
    <div class="container">
        <div class="row g-4 align-items-center">

            <!-- Left Column: Store Image -->
            <div class="col-12 col-lg-5">
                <div class="index_fourth_section_img_wrapper rounded-4 overflow-hidden">
                    <img src="./assets/img/3.png" alt="Gullapudi Glass & Plywood Centre" class="img-fluid w-100 object-fit-cover">
                </div>
            </div>

            <!-- Center Column: Content & Checklists -->
            <div class="col-12 col-lg-4">
                <div class="index_fourth_section_content">
                    <span class="index_fourth_section_subtitle text-uppercase fw-semibold">ABOUT US</span>
                    <h2 class="index_fourth_section_title fw-bold my-2">Building Beautiful Spaces With Quality & Trust</h2>
                    <p class="index_fourth_section_desc text-muted mb-4">
                        Gullapudi Glass & Plywood Centre is Kakinada's most trusted destination for premium interior materials. We offer a wide range of plywood, laminates, veneers, toughened glass, hardware, doors and modular solutions to turn your spaces into beautiful experiences.
                    </p>

                    <ul class="index_fourth_section_checklist list-unstyled mb-4">
                        <li class="d-flex align-items-center mb-2">
                            <span class="index_fourth_section_check_icon me-2">✓</span>
                            <span>Wide Range of Premium Products</span>
                        </li>
                        <li class="d-flex align-items-center mb-2">
                            <span class="index_fourth_section_check_icon me-2">✓</span>
                            <span>Best Prices with Assured Quality</span>
                        </li>
                        <li class="d-flex align-items-center mb-2">
                            <span class="index_fourth_section_check_icon me-2">✓</span>
                            <span>Expert Guidance & Support</span>
                        </li>
                        <li class="d-flex align-items-center mb-2">
                            <span class="index_fourth_section_check_icon me-2">✓</span>
                            <span>Timely Delivery & Installation</span>
                        </li>
                    </ul>

                    <a href="about.php" class="btn index_fourth_section_btn px-4 py-2 rounded-2">
                        Know More About Us <span class="ms-2">&rarr;</span>
                    </a>
                </div>
            </div>

            <!-- Right Column: Mission, Vision, Value Box -->
            <div class="col-12 col-lg-3">
                <div class="index_fourth_section_info_card p-4 rounded-4">

                    <!-- Mission -->
                    <div class="d-flex align-items-start mb-4">
                        <div class="index_fourth_section_card_icon me-3">
                            <img src="./assets/img/target.png" alt="Mission" class="img-fluid">
                        </div>
                        <div>
                            <h6 class="fw-bold mb-1 " style="color: #bfa15f;">Our Mission</h6>
                            <p class="small text-muted mb-0">Deliver premium quality materials with honesty and excellence.</p>
                        </div>
                    </div>

                    <!-- Vision -->
                    <div class="d-flex align-items-start mb-4">
                        <div class="index_fourth_section_card_icon me-3">
                            <img src="./assets/img/visions.png" alt="Vision" class="img-fluid">
                        </div>
                        <div>
                            <h6 class="fw-bold mb-1" style="color: #bfa15f;">Our Vision</h6>
                            <p class="small text-muted mb-0">To be the most preferred interior solutions partner in India.</p>
                        </div>
                    </div>

                    <!-- Value -->
                    <div class="d-flex align-items-start">
                        <div class="index_fourth_section_card_icon me-3">
                            <img src="./assets/img/benefits.png" alt="Value" class="img-fluid">
                        </div>
                        <div>
                            <h6 class="fw-bold mb-1" style="color: #bfa15f;">Our Value</h6>
                            <p class="small text-muted mb-0">Quality • Trust • Innovation<br>Customer Satisfaction</p>
                        </div>
                    </div>

                </div>
            </div>

        </div>
    </div>
</section>

<!-- Fifth Section: Why Choose Us -->
<section class="index_fifth_section my-4">
    <div class="container">
        <div class="index_fifth_section_banner p-4 rounded-4 position-relative">

            <!-- Top Subtitle Badge -->
            <div class="index_fifth_section_top_tag text-center position-absolute start-50 translate-middle-x">
                <span class="index_fifth_section_tag_text">WHY CHOOSE US</span>
            </div>

            <div class="row text-center text-white pt-3 g-3">

                <!-- Item 1 -->
                <div class="col-6 col-md-4 col-lg-2 index_fifth_section_col">
                    <div class="index_fifth_section_item px-2">
                        <img src="./assets/img/premium-badge.png" alt="Premium Quality" class="index_fifth_section_icon mb-2">
                        <p class="mb-0 small fw-semibold">Premium<br>Quality Products</p>
                    </div>
                </div>

                <!-- Item 2 -->
                <div class="col-6 col-md-4 col-lg-2 index_fifth_section_col">
                    <div class="index_fifth_section_item px-2">
                        <img src="./assets/img/trust-brand.png" alt="Trusted Brand" class="index_fifth_section_icon mb-2">
                        <p class="mb-0 small fw-semibold">Trusted<br>Brand Partners</p>
                    </div>
                </div>

                <!-- Item 3 -->
                <div class="col-6 col-md-4 col-lg-2 index_fifth_section_col">
                    <div class="index_fifth_section_item px-2">
                        <img src="./assets/img/Pricing.png" alt="Competitive Pricing" class="index_fifth_section_icon mb-2">
                        <p class="mb-0 small fw-semibold">Competitive<br>Pricing</p>
                    </div>
                </div>

                <!-- Item 4 -->
                <div class="col-6 col-md-4 col-lg-2 index_fifth_section_col">
                    <div class="index_fifth_section_item px-2">
                        <img src="./assets/img/timely-delivery.png" alt="Timely Delivery" class="index_fifth_section_icon mb-2">
                        <p class="mb-0 small fw-semibold">Timely<br>Delivery</p>
                    </div>
                </div>

                <!-- Item 5 -->
                <div class="col-6 col-md-4 col-lg-2 index_fifth_section_col">
                    <div class="index_fifth_section_item px-2">
                        <img src="./assets/img/expert-consultation.png" alt="Expert Consultation" class="index_fifth_section_icon mb-2">
                        <p class="mb-0 small fw-semibold">Expert<br>Consultation</p>
                    </div>
                </div>

                <!-- Item 6 -->
                <div class="col-6 col-md-4 col-lg-2 index_fifth_section_col">
                    <div class="index_fifth_section_item px-2">
                        <img src="./assets/img/benefits.png" alt="Installation Support" class="index_fifth_section_icon mb-2">
                        <p class="mb-0 small fw-semibold">Installation<br>Support</p>
                    </div>
                </div>

            </div>
        </div>
    </div>
</section>


<!-- Sixth Section: Featured Products Carousel -->
<section class="index_six_section py-5">
    <div class="container position-relative">

        <!-- Header Section -->
        <div class="index_six_section_header text-center mb-4 mb-md-5">
            <span class="index_six_section_subtitle text-uppercase fw-semibold">FEATURED PRODUCTS</span>
            <h2 class="index_six_section_title fw-bold mt-1">Trending Interior Materials</h2>
        </div>

        <!-- Bootstrap Carousel Wrapper -->
        <div id="featuredProductsCarousel" class="carousel slide" data-bs-ride="false" data-bs-interval="false">

            <!-- Side Arrow Controls -->
            <button class="index_six_section_nav_btn index_six_section_prev_btn carousel-control-prev" type="button" data-bs-target="#featuredProductsCarousel" data-bs-slide="prev">
                <span>&larr;</span>
            </button>
            <button class="index_six_section_nav_btn index_six_section_next_btn carousel-control-next" type="button" data-bs-target="#featuredProductsCarousel" data-bs-slide="next">
                <span>&rarr;</span>
            </button>

            <!-- Carousel Inner Track -->
            <div class="carousel-inner px-md-4">

                <!-- Slide Item 1 (Active) -->
                <div class="carousel-item active">
                    <div class="row g-3 justify-content-center">

                        <div class="col-12 col-sm-6 col-md-4 col-xl-custom-5">
                            <a href="ply-wood.php">
                                <div class="index_six_section_card card h-100 border-0 shadow-sm rounded-4 overflow-hidden">
                                    <div class="index_six_section_img_box">
                                        <img src="./assets/img/plywood_12.png" class="card-img-top object-fit-cover" alt="Century Plywood">
                                    </div>
                                    <div class="card-body text-start p-3">
                                        <h5 class="index_six_section_card_title fw-bold mb-1">Century Plywood</h5>
                                        <p class="index_six_section_card_desc text-muted mb-3">Premium Quality Plywood</p>
                                        <!-- <a href="#" class="index_six_section_link text-decoration-none">View Details <span class="ms-1">&rarr;</span></a> -->
                                    </div>
                                </div>
                            </a>
                        </div>

                        <div class="col-12 col-sm-6 col-md-4 col-xl-custom-5 d-none d-sm-block">
                            <a href="decorative-panels.php">
                                <div class="index_six_section_card card h-100 border-0 shadow-sm rounded-4 overflow-hidden">
                                    <div class="index_six_section_img_box">
                                        <img src="./assets/img/glass-design_12.png" class="card-img-top object-fit-cover" alt="Decorative Glass">
                                    </div>
                                    <div class="card-body text-start p-3">
                                        <h5 class="index_six_section_card_title fw-bold mb-1">Decorative Glass</h5>
                                        <p class="index_six_section_card_desc text-muted mb-3">Toughened & Designer Glass</p>
                                        <!-- <a href="#" class="index_six_section_link text-decoration-none">View Details <span class="ms-1">&rarr;</span></a> -->
                                    </div>
                                </div>
                            </a>
                        </div>

                        <div class="col-12 col-sm-6 col-md-4 col-xl-custom-5 d-none d-md-block">
                            <a href="designer-laminates.php">
                                <div class="index_six_section_card card h-100 border-0 shadow-sm rounded-4 overflow-hidden">
                                    <div class="index_six_section_img_box">
                                        <img src="./assets/img/laminates_12.png" class="card-img-top object-fit-cover" alt="Designer Laminates">
                                    </div>
                                    <div class="card-body text-start p-3">
                                        <h5 class="index_six_section_card_title fw-bold mb-1">Designer Laminates</h5>
                                        <p class="index_six_section_card_desc text-muted mb-3">Wide Range of Laminates</p>
                                        <!-- <a href="#" class="index_six_section_link text-decoration-none">View Details <span class="ms-1">&rarr;</span></a> -->
                                    </div>
                                </div>
                            </a>
                        </div>

                        <div class="col-12 col-sm-6 col-md-4 col-xl-custom-5 d-none d-xl-block">
                            <a href="premium-hardware.php">
                                <div class="index_six_section_card card h-100 border-0 shadow-sm rounded-4 overflow-hidden">
                                    <div class="index_six_section_img_box">
                                        <img src="./assets/img/natural-veeners_12.png" class="card-img-top object-fit-cover" alt="Premium Veneers">
                                    </div>
                                    <div class="card-body text-start p-3">
                                        <h5 class="index_six_section_card_title fw-bold mb-1">Premium Veneers</h5>
                                        <p class="index_six_section_card_desc text-muted mb-3">Natural Wood Veneers</p>
                                        <!-- <a href="#" class="index_six_section_link text-decoration-none">View Details <span class="ms-1">&rarr;</span></a> -->
                                    </div>
                                </div>
                            </a>
                        </div>

                        <div class="col-12 col-sm-6 col-md-4 col-xl-custom-5 d-none d-xl-block">
                            <a href="modular-kitchens.php">
                                <div class="index_six_section_card card h-100 border-0 shadow-sm rounded-4 overflow-hidden">
                                    <div class="index_six_section_img_box">
                                        <img src="./assets/img/kitchen.png" class="card-img-top object-fit-cover" alt="Modular Kitchens">
                                    </div>
                                    <div class="card-body text-start p-3">
                                        <h5 class="index_six_section_card_title fw-bold mb-1">Modular Kitchens</h5>
                                        <p class="index_six_section_card_desc text-muted mb-3">Stylish & Functional</p>
                                        <!-- <a href="#" class="index_six_section_link text-decoration-none">View Details <span class="ms-1">&rarr;</span></a> -->
                                    </div>
                                </div>
                            </a>
                        </div>

                    </div>
                </div>

                <!-- Slide Item 2 -->
                <div class="carousel-item">
                    <div class="row g-3 justify-content-center">

                        <div class="col-12 col-sm-6 col-md-4 col-xl-custom-5">
                            <a href="decorative-panels.php">
                                <div class="index_six_section_card card h-100 border-0 shadow-sm rounded-4 overflow-hidden">
                                    <div class="index_six_section_img_box">
                                        <img src="./assets/img/decorative-panels_12.png" class="card-img-top object-fit-cover" alt="Decorative Glass">
                                    </div>
                                    <div class="card-body text-start p-3">
                                        <h5 class="index_six_section_card_title fw-bold mb-1">Decorative Glass</h5>
                                        <p class="index_six_section_card_desc text-muted mb-3">Toughened & Designer Glass</p>
                                        <!-- <a href="#" class="index_six_section_link text-decoration-none">View Details <span class="ms-1">&rarr;</span></a> -->
                                    </div>
                                </div>
                            </a>
                        </div>

                        <div class="col-12 col-sm-6 col-md-4 col-xl-custom-5 d-none d-sm-block">
                            <a href="designer-laminates.php">
                                <div class="index_six_section_card card h-100 border-0 shadow-sm rounded-4 overflow-hidden">
                                    <div class="index_six_section_img_box">
                                        <img src="./assets/img/laminates_12.png" class="card-img-top object-fit-cover" alt="Designer Laminates">
                                    </div>
                                    <div class="card-body text-start p-3">
                                        <h5 class="index_six_section_card_title fw-bold mb-1">Designer Laminates</h5>
                                        <p class="index_six_section_card_desc text-muted mb-3">Wide Range of Laminates</p>
                                        <!-- <a href="#" class="index_six_section_link text-decoration-none">View Details <span class="ms-1">&rarr;</span></a> -->
                                    </div>
                                </div>
                            </a>
                        </div>

                        <div class="col-12 col-sm-6 col-md-4 col-xl-custom-5 d-none d-md-block">
                            <a href="natural-veneers.php">
                                <div class="index_six_section_card card h-100 border-0 shadow-sm rounded-4 overflow-hidden">
                                    <div class="index_six_section_img_box">
                                        <img src="./assets/img/premium-hardware_12.png" class="card-img-top object-fit-cover" alt="Premium Veneers">
                                    </div>
                                    <div class="card-body text-start p-3">
                                        <h5 class="index_six_section_card_title fw-bold mb-1">Premium Veneers</h5>
                                        <p class="index_six_section_card_desc text-muted mb-3">Natural Wood Veneers</p>
                                        <!-- <a href="#" class="index_six_section_link text-decoration-none">View Details <span class="ms-1">&rarr;</span></a> -->
                                    </div>
                                </div>
                            </a>
                        </div>

                        <div class="col-12 col-sm-6 col-md-4 col-xl-custom-5 d-none d-xl-block">
                            <a href="modular-kitchens.php">
                                <div class="index_six_section_card card h-100 border-0 shadow-sm rounded-4 overflow-hidden">
                                    <div class="index_six_section_img_box">
                                        <img src="./assets/img/kitchern_1.png" class="card-img-top object-fit-cover" alt="Modular Kitchens">
                                    </div>
                                    <div class="card-body text-start p-3">
                                        <h5 class="index_six_section_card_title fw-bold mb-1">Modular Kitchens</h5>
                                        <p class="index_six_section_card_desc text-muted mb-3">Stylish & Functional</p>
                                        <!-- <a href="#" class="index_six_section_link text-decoration-none">View Details <span class="ms-1">&rarr;</span></a> -->
                                    </div>
                                </div>
                            </a>
                        </div>

                        <div class="col-12 col-sm-6 col-md-4 col-xl-custom-5 d-none d-xl-block">
                            <a href="ply-wood.php">
                                <div class="index_six_section_card card h-100 border-0 shadow-sm rounded-4 overflow-hidden">
                                    <div class="index_six_section_img_box">
                                        <img src="./assets/img/plywood_12.png" class="card-img-top object-fit-cover" alt="Century Plywood">
                                    </div>
                                    <div class="card-body text-start p-3">
                                        <h5 class="index_six_section_card_title fw-bold mb-1">Century Plywood</h5>
                                        <p class="index_six_section_card_desc text-muted mb-3">Premium Quality Plywood</p>
                                        <!-- <a href="#" class="index_six_section_link text-decoration-none">View Details <span class="ms-1">&rarr;</span></a> -->
                                    </div>
                                </div>
                            </a>
                        </div>

                    </div>
                </div>

            </div>
        </div>

    </div>
</section>

<!-- Seventh Section: Our Brands -->
<section class="index_seven_section py-4">
    <div class="container-fluid px-md-5">

        <!-- Subtitle Badge -->
        <div class="mb-3 ps-2">
            <span class="index_seven_section_subtitle text-uppercase fw-semibold">OUR BRANDS</span>
        </div>

        <!-- Brands Carousel / Flex Box Row -->
        <div class="row g-2 g-md-3 align-items-center justify-content-between">

            <!-- Brand 1: CenturyPly -->
            <div class="col-6 col-sm-4 col-md-3 col-lg-custom-9">
                <div class="index_seven_section_brand_card bg-white rounded-3 p-3 d-flex align-items-center justify-content-center">
                    <img src="./assets/img/centuryfly.png" alt="CenturyPly" class="img-fluid index_seven_section_logo">
                </div>
            </div>

            <!-- Brand 2: Greenply -->
            <div class="col-6 col-sm-4 col-md-3 col-lg-custom-9">
                <div class="index_seven_section_brand_card bg-white rounded-3 p-3 d-flex align-items-center justify-content-center">
                    <img src="./assets/img/greenply.png" alt="Greenply" class="img-fluid index_seven_section_logo">
                </div>
            </div>

            <!-- Brand 3: Merino -->
            <div class="col-6 col-sm-4 col-md-3 col-lg-custom-9">
                <div class="index_seven_section_brand_card bg-white rounded-3 p-3 d-flex align-items-center justify-content-center">
                    <img src="./assets/img/merino.png" alt="Merino" class="img-fluid index_seven_section_logo">
                </div>
            </div>

            <!-- Brand 4: Greenlam -->
            <div class="col-6 col-sm-4 col-md-3 col-lg-custom-9">
                <div class="index_seven_section_brand_card bg-white rounded-3 p-3 d-flex align-items-center justify-content-center">
                    <img src="./assets/img/greenlam.png" alt="Greenlam" class="img-fluid index_seven_section_logo">
                </div>
            </div>

            <!-- Brand 5: AIS -->
            <div class="col-6 col-sm-4 col-md-3 col-lg-custom-9">
                <div class="index_seven_section_brand_card bg-white rounded-3 p-3 d-flex align-items-center justify-content-center">
                    <img src="./assets/img/sunmica.png" alt="AIS Glass" class="img-fluid index_seven_section_logo">
                </div>
            </div>

            <!-- Brand 6: Saint-Gobain -->
            <div class="col-6 col-sm-4 col-md-3 col-lg-custom-9">
                <div class="index_seven_section_brand_card bg-white rounded-3 p-3 d-flex align-items-center justify-content-center">
                    <img src="./assets/img/ais.png" alt="Saint-Gobain" class="img-fluid index_seven_section_logo">
                </div>
            </div>

            <!-- Brand 7: Hafele -->
            <div class="col-6 col-sm-4 col-md-3 col-lg-custom-9">
                <div class="index_seven_section_brand_card bg-white rounded-3 p-3 d-flex align-items-center justify-content-center">
                    <img src="./assets/img/ebco.png" alt="Hafele" class="img-fluid index_seven_section_logo">
                </div>
            </div>

            <!-- Brand 8: Ebco -->
            <div class="col-6 col-sm-4 col-md-3 col-lg-custom-9">
                <div class="index_seven_section_brand_card bg-white rounded-3 p-3 d-flex align-items-center justify-content-center">
                    <img src="./assets/img/godrej.png" alt="Ebco" class="img-fluid index_seven_section_logo">
                </div>
            </div>

            <!-- Brand 9: Action TESA -->
            <div class="col-6 col-sm-4 col-md-3 col-lg-custom-9">
                <div class="index_seven_section_brand_card bg-white rounded-3 p-3 d-flex align-items-center justify-content-center">
                    <img src="./assets/img/duro.png" alt="Action TESA" class="img-fluid index_seven_section_logo">
                </div>
            </div>

        </div>
    </div>
</section>

<!-- Eighth Section: Our Projects -->
<section class="index_eight_section py-5">
    <div class="container">

        <!-- Section Header -->
        <div class="d-flex justify-content-between align-items-end mb-4">
            <div>
                <span class="index_eight_section_subtitle text-uppercase fw-semibold">OUR PROJECTS</span>
                <h2 class="index_eight_section_title fw-bold mb-0 mt-1">Spaces We've Transformed</h2>
            </div>
            <a href="project.php" class="index_eight_section_view_all text-decoration-none fw-semibold">
                View All Projects <span class="ms-1">&rarr;</span>
            </a>
        </div>

        <!-- Projects Grid (5 Cards) -->
        <div class="row g-3">

            <!-- Project Card 1: Luxury Villa -->
            <div class="col-12 col-sm-6 col-md-4 col-lg-custom-5">
                <a href="project.php">
                <div class="index_eight_section_card position-relative rounded-4 overflow-hidden">
                    <img src="./assets/img/villa_interior.png" class=" w-100 h-100  img-fluid object-fit-cover" alt="Luxury Villa" >
                    <div class="index_eight_section_card_overlay p-3 d-flex justify-content-between align-items-end">
                        <div>
                            <h6 class="text-white fw-bold mb-0">Luxury Villa</h6>
                            <span class="index_eight_section_tag">Residential</span>
                        </div>
                        <span class="index_eight_section_arrow">&rarr;</span>
                    </div>
                </div>
                </a>
            </div>

            <!-- Project Card 2: Modern Apartment -->
            <div class="col-12 col-sm-6 col-md-4 col-lg-custom-5">
                <a href="project.php">
                <div class="index_eight_section_card position-relative rounded-4 overflow-hidden">
                    <img src="./assets/img/apartment-interior.png" class="w-100 h-100 object-fit-cover" alt="Modern Apartment">
                    <div class="index_eight_section_card_overlay p-3 d-flex justify-content-between align-items-end">
                        <div>
                            <h6 class="text-white fw-bold mb-0">Modern Apartment</h6>
                            <span class="index_eight_section_tag">Residential</span>
                        </div>
                        <span class="index_eight_section_arrow">&rarr;</span>
                    </div>
                </div>
                </a>
            </div>

            <!-- Project Card 3: Corporate Office -->
            <div class="col-12 col-sm-6 col-md-4 col-lg-custom-5">
                <a href="project.php">
                <div class="index_eight_section_card position-relative rounded-4 overflow-hidden">
                    <img src="./assets/img/office-receiption.png" class="w-100 h-100 object-fit-cover" alt="Corporate Office">
                    <div class="index_eight_section_card_overlay p-3 d-flex justify-content-between align-items-end">
                        <div>
                            <h6 class="text-white fw-bold mb-0">Corporate Office</h6>
                            <span class="index_eight_section_tag">Commercial</span>
                        </div>
                        <span class="index_eight_section_arrow">&rarr;</span>
                    </div>
                </div>
                </a>
            </div>

            <!-- Project Card 4: Hotel Interior -->
            <div class="col-12 col-sm-6 col-md-4 col-lg-custom-5">
                <a href="project.php">
                <div class="index_eight_section_card position-relative rounded-4 overflow-hidden">
                    <img src="./assets/img/hotel-room-interior.png" class="w-100 h-100 object-fit-cover" alt="Hotel Interior">
                    <div class="index_eight_section_card_overlay p-3 d-flex justify-content-between align-items-end">
                        <div>
                            <h6 class="text-white fw-bold mb-0">Hotel Interior</h6>
                            <span class="index_eight_section_tag">Hospitality</span>
                        </div>
                        <span class="index_eight_section_arrow">&rarr;</span>
                    </div>
                </div>
                </a>
            </div>

            <!-- Project Card 5: Restaurant Interior -->
            <div class="col-12 col-sm-6 col-md-4 col-lg-custom-5">
                <a href="project.php">
                <div class="index_eight_section_card position-relative rounded-4 overflow-hidden">
                    <img src="./assets/img/residential.png" class="w-100 h-100 object-fit-cover" alt="Restaurant Interior">
                    <div class="index_eight_section_card_overlay p-3 d-flex justify-content-between align-items-end">
                        <div>
                            <h6 class="text-white fw-bold mb-0">Restaurant Interior</h6>
                            <span class="index_eight_section_tag">Hospitality</span>
                        </div>
                        <span class="index_eight_section_arrow">&rarr;</span>
                    </div>
                </div>
                </a>
            </div>

        </div>
    </div>
</section>

<!-- Ninth Section: Testimonials -->
<section class="index_nine_section py-5">
    <div class="container position-relative">

        <!-- Section Header -->
        <div class="mb-4 ps-md-4">
            <span class="index_nine_section_subtitle text-uppercase fw-semibold">TESTIMONIALS</span>
            <h2 class="index_nine_section_title fw-bold mt-1">What Our Customers Say</h2>
        </div>

        <!-- Carousel Controls (Side Arrows) -->
        <button class="index_nine_section_nav_btn index_nine_section_prev_btn carousel-control-prev" type="button" data-bs-target="#testimonialCarousel" data-bs-slide="prev">
            <span>&larr;</span>
        </button>
        <button class="index_nine_section_nav_btn index_nine_section_next_btn carousel-control-next" type="button" data-bs-target="#testimonialCarousel" data-bs-slide="next">
            <span>&rarr;</span>
        </button>

        <!-- Testimonials Slider Wrapper -->
        <div id="testimonialCarousel" class="carousel slide" data-bs-ride="false" data-bs-interval="false">
            <div class="carousel-inner px-md-4">

                <!-- Slide 1 (Active) -->
                <div class="carousel-item active">
                    <div class="row g-3 align-items-stretch">

                        <!-- Video Review Card -->
                        <div class="col-12 col-md-6 col-lg-3">
                            <div class="index_nine_section_video_card position-relative rounded-4 overflow-hidden h-100">
                                <img src="What Our Customers Say" class="w-100 h-100 object-fit-cover" alt="Customer Video Review">
                                <div class="index_nine_section_video_overlay p-3 d-flex flex-column justify-content-between">
                                    <div>
                                        <h5 class="text-white fw-bold mb-0">Customer</h5>
                                        <h5 class="text-white fw-bold">Video Review</h5>
                                    </div>
                                    <!-- Play Button -->
                                    <div class="index_nine_section_play_btn align-self-center my-auto">
                                        <span class="play_icon">&#9658;</span>
                                    </div>
                                    <div class="index_nine_section_video_badge align-self-start rounded-pill px-2 py-1">
                                        <small class="text-white">▶ 01:24</small>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Review Card 1: Ramesh Kumar -->
                        <div class="col-12 col-md-6 col-lg-3">
                            <div class="index_nine_section_review_card bg-white p-4 rounded-4 shadow-sm h-100 d-flex flex-column justify-content-between">
                                <div>
                                    <div class="d-flex justify-content-between align-items-center mb-3">
                                        <div class="index_nine_section_stars text-warning fs-6">★ ★ ★ ★ ★</div>
                                        <!-- <img src="google_logo.png" alt="Google" class="index_nine_section_google_icon"> -->
                                    </div>
                                    <p class="index_nine_section_text text-muted mb-4">
                                        Excellent collection and quality products. Staff is very cooperative and helped us choose the best materials for our home.
                                    </p>
                                </div>
                                <div class="d-flex align-items-center">
                                    <!-- <img src="user_ramesh.jpg" alt="Ramesh Kumar" class="rounded-circle me-3 index_nine_section_avatar"> -->
                                    <div>
                                        <h6 class="fw-bold mb-0 index_nine_section_user_name">Ramesh Kumar</h6>
                                        <small class="text-muted">Kakinada</small>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Review Card 2: Sneha Priya -->
                        <div class="col-12 col-md-6 col-lg-3">
                            <div class="index_nine_section_review_card bg-white p-4 rounded-4 shadow-sm h-100 d-flex flex-column justify-content-between">
                                <div>
                                    <div class="d-flex justify-content-between align-items-center mb-3">
                                        <div class="index_nine_section_stars text-warning fs-6">★ ★ ★ ★ ★</div>
                                        <!-- <img src="google_logo.png" alt="Google" class="index_nine_section_google_icon"> -->
                                    </div>
                                    <p class="index_nine_section_text text-muted mb-4">
                                        Very good experience! Wide range of products and best prices. Installation team was also professional.
                                    </p>
                                </div>
                                <div class="d-flex align-items-center">
                                    <!-- <img src="user_sneha.jpg" alt="Sneha Priya" class="rounded-circle me-3 index_nine_section_avatar"> -->
                                    <div>
                                        <h6 class="fw-bold mb-0 index_nine_section_user_name">Sneha Priya</h6>
                                        <small class="text-muted">Interior Designer</small>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Review Card 3: Vijay Varma -->
                        <div class="col-12 col-md-6 col-lg-3">
                            <div class="index_nine_section_review_card bg-white p-4 rounded-4 shadow-sm h-100 d-flex flex-column justify-content-between">
                                <div>
                                    <div class="d-flex justify-content-between align-items-center mb-3">
                                        <div class="index_nine_section_stars text-warning fs-6">★ ★ ★ ★ ★</div>
                                        <!-- <img src="google_logo.png" alt="Google" class="index_nine_section_google_icon"> -->
                                    </div>
                                    <p class="index_nine_section_text text-muted mb-4">
                                        One step solution for all interior materials. Highly recommended for quality and service.
                                    </p>
                                </div>
                                <div class="d-flex align-items-center">
                                    <!-- <img src="user_vijay.jpg" alt="Vijay Varma" class="rounded-circle me-3 index_nine_section_avatar"> -->
                                    <div>
                                        <h6 class="fw-bold mb-0 index_nine_section_user_name">Vijay Varma</h6>
                                        <small class="text-muted">Rajahmundry</small>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>

            </div>
        </div>

    </div>
</section>



<!-- Tenth Section: Blog & CTA Banner -->
<section class="index_ten_section py-5">
    <div class="container">
        <div class="row g-4 align-items-stretch">

            <!-- Left Side: Blog Articles Section -->
            <div class="col-12 col-xl-7 d-flex flex-column justify-content-between">

                <!-- Header Section -->
                <div class="d-flex justify-content-between align-items-end mb-3">
                    <div>
                        <span class="index_ten_section_subtitle text-uppercase fw-semibold">FROM OUR BLOG</span>
                        <h2 class="index_ten_section_title fw-bold mb-0 mt-1">Latest Articles & Ideas</h2>
                    </div>
                    <a href="blogs.php" class="index_ten_section_view_all text-decoration-none fw-semibold">
                        View All Blogs <span class="ms-1">&rarr;</span>
                    </a>
                </div>

                <!-- Blog Cards Grid -->
                <div class="row g-3">
                    <?php if ($latestBlogResult && $latestBlogResult->num_rows > 0): ?>
                        <?php while ($blog = $latestBlogResult->fetch_assoc()): ?>
                            <?php
                            $imagePath = !empty($blog['video'])
                                ? "./admin/uploads/videos/" . htmlspecialchars($blog['video'])
                                : (!empty($blog['main_image']) ? "./admin/uploads/photos/" . htmlspecialchars($blog['main_image']) : "./assets/img/4.png");
                            $blogLink = !empty($blog['slug']) ? urlencode($blog['slug']) : $blog['id'];
                            $finalBlogUrl = "fullblog.php?id=" . $blogLink;
                            $blogDate = !empty($blog['created_at']) ? date("d M, Y", strtotime($blog['created_at'])) : '';
                            $blogPreview = substr(trim(strip_tags(html_entity_decode($blog['main_content']))), 0, 90);
                            ?>
                            <div class="col-12 col-sm-4">
                                <div class="index_ten_section_card card h-100 border-0 shadow-sm rounded-4 overflow-hidden">
                                    <div class="index_ten_section_img_box">
                                        <?php if (!empty($blog['video'])): ?>
                                            <video class="main-video img-fluid w-100" controls>
                                                <source src="<?php echo $imagePath; ?>" type="video/mp4">
                                                Your browser does not support the video tag.
                                            </video>
                                        <?php else: ?>
                                            <img src="<?php echo $imagePath; ?>" class="card-img-top object-fit-cover" alt="<?php echo htmlspecialchars($blog['title']); ?>">
                                        <?php endif; ?>
                                    </div>
                                    <div class="card-body p-3 d-flex flex-column justify-content-between">
                                        <div>
                                            <small class="index_ten_section_date text-muted d-block mb-1"><?php echo htmlspecialchars($blogDate); ?></small>
                                            <h6 class="index_ten_section_card_title fw-bold mb-3"><?php echo htmlspecialchars($blog['title']); ?></h6>
                                            <p class="index_ten_section_desc text-muted small mb-0"><?php echo htmlspecialchars($blogPreview); ?>...</p>
                                        </div>
                                        <a href="<?php echo $finalBlogUrl; ?>" class="index_ten_section_link text-decoration-none fw-semibold">Read More <span class="ms-1">&rarr;</span></a>
                                    </div>
                                </div>
                            </div>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <div class="col-12">
                            <div class="alert alert-light border mb-0">No blog posts found.</div>
                        </div>
                    <?php endif; ?>

                </div>
            </div>

            <!-- Right Side: Planning Interior CTA Banner -->
            <div class="col-12 col-xl-5">
                <div class="index_ten_section_cta_banner rounded-4 p-4 p-md-5 h-100 position-relative overflow-hidden d-flex flex-column justify-content-center">

                    <div class="index_ten_section_cta_content position-relative z-1">
                        <h2 class="index_ten_section_cta_title text-white fw-bold mb-3">Planning Your Dream Interior?</h2>
                        <p class="index_ten_section_cta_desc text-light opacity-75 mb-4">
                            Let's help you choose the perfect materials for your home or commercial project.
                        </p>

                        <div class="d-flex flex-wrap gap-3">
                            <a href="#" class="btn index_ten_section_btn_gold px-4 py-2 rounded-2 fw-semibold">
                                Book Consultation
                            </a>
                            <a href="#" class="btn index_ten_section_btn_outline px-4 py-2 rounded-2 fw-semibold">
                                Get Quote
                            </a>
                        </div>
                    </div>

                    <!-- Plant Image Background Overlay -->
                    <img src="plant_bg.png" alt="Plant Decoration" class="index_ten_section_plant_img position-absolute">
                </div>
            </div>

        </div>
    </div>
</section>

<!-- Eleventh Section: Store Info Bar & Map -->
<section class="index_eleven_section pb-5">
    <div class="container">
        <div class="row g-0 rounded-4 overflow-hidden border bg-white shadow-sm">

            <!-- Left Side: Store Information Grid -->
            <div class="col-12 col-lg-8 p-4 p-md-4">
                <div class="row g-4 align-items-center">

                    <!-- Visit Our Store -->
                    <!-- <div class="col-12 col-sm-6 col-md-3">
                        <div class=" align-items-start">
                            <div class="index_eleven_section_icon me-3">
                                <img src="./assets/img/location.png" alt="Location" class="img-fluid">
                            </div>
                            <div>
                                <h6 class="index_eleven_section_label text-uppercase fw-bold mb-1">VISIT OUR STORE</h6>
                                <p class="index_eleven_section_text text-muted mb-0">
                                    Door No: 2-7-18/1, Near RTC Complex,
                                    Main Road, Kakinada - 533001,<br>
                                    Andhra Pradesh, India
                                </p>
                            </div>
                        </div>
                    </div> -->

                    <!-- Call Us -->
                    <div class="col-12 col-sm-6 col-md-4">
                        <div class=" align-items-start">
                            <div class="index_eleven_section_icon me-3">
                                <img src="./assets/img/phone.png" alt="Call Us" class="img-fluid">
                            </div>
                            <div class="mt-2">
                                <h6 class="index_eleven_section_label text-uppercase fw-bold mb-1">CALL US</h6>
                                <p class="index_eleven_section_text text-muted mb-0">
                                    +91 90854 56789<br>
                                    +91 94844 12345
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Email Us -->
                    <div class="col-12 col-sm-6 col-md-4">
                        <div class=" align-items-start">
                            <div class="index_eleven_section_icon me-3">
                                <img src="./assets/img/email.png" alt="Email Us" class="img-fluid">
                            </div>
                            <div class="mt-2">
                                <h6 class="index_eleven_section_label text-uppercase fw-bold mb-1">EMAIL US</h6>
                                <p class="index_eleven_section_text text-muted mb-0">
                                    info@gullapudiglass.com<br>
                                    sales@gullapudiglass.com
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Working Hours -->
                    <div class="col-12 col-sm-6 col-md-4">
                        <div class="align-items-start">
                            <div class="index_eleven_section_icon me-3">
                                <img src="./assets/img/working-time.png" alt="Working Hours" class="img-fluid">
                            </div>
                            <div class="mt-2">
                                <h6 class="index_eleven_section_label text-uppercase fw-bold mb-1">WORKING HOURS</h6>
                                <p class="index_eleven_section_text text-muted mb-0">
                                    Mon - Sat: 9:00 AM - 9:00 PM<br>
                                    Sunday: Close
                                </p>
                            </div>
                        </div>
                    </div>

                </div>
            </div>


            
            <!-- Right Side: Interactive Google Map Container -->
            <div class="col-12 col-lg-4 position-relative min-vh-25">
               <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d7633.083808143748!2d82.231996!3d16.947874400000003!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3a3827e14e85c86f%3A0xe4eef40b4f89d304!2sGullapudi%20Glass%20%26%20Plywood%20Centre!5e0!3m2!1sen!2sin!4v1785413391312!5m2!1sen!2sin" width="600" height="150" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="strict-origin-when-cross-origin"></iframe>

                <!-- Custom Map Location Overlay Badge -->
                <div class="index_eleven_section_map_badge position-absolute bg-white rounded-3 shadow-sm px-3 py-2 d-flex align-items-center">
                    <span class="index_eleven_section_pin_icon me-2">📍</span>
                    <div>
                        <h6 class="fw-bold mb-0 index_eleven_section_badge_title">Gullapudi Glass &</h6>
                        <small class="text-muted d-block">Plywood Centre</small>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>


</section>

<?php include 'footer.php'; ?>
