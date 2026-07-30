<?php include  'about_navbar.php'; ?>

<!-- Project First Section: Hero / Header Banner -->
<section class="   project_first_section position-relative overflow-hidden">

    <!-- Background Image Overlay Container -->
    <div class="project_first_section_bg position-absolute top-0 start-0 w-100 h-100">
        <img src="./assets/img/new 3.png" alt="Luxury Living Room Interior" class="w-100 h-100 object-fit-cover">
        <!-- Dark Gradient Overlay for perfect text contrast -->
        <div class="project_first_section_overlay position-absolute top-0 start-0 w-100 h-100"></div>
    </div>

    <div class="container px-lg-5 position-relative z-2">
        <div class="row align-items-center min-vh-50 py-5">

            <!-- Content Box -->
            <div class="col-12 col-md-8 col-lg-5 col-xl-4 text-white">

                <!-- Subtitle -->
                <span class="project_first_section_subtitle text-uppercase fw-semibold mb-2 d-block">OUR PROJECTS</span>

                <!-- Main Heading -->
                <h1 class="project_first_section_title fw-bold text-white mb-3">
                    Inspiring Spaces.<br>Real Results.
                </h1>

                <!-- Description -->
                <p class="project_first_section_desc text-light opacity-85 mb-4">
                    From modern homes to commercial spaces, we provide premium materials that bring designs to life.
                </p>

                <!-- Breadcrumb Navigation -->
                <nav aria-label="breadcrumb" class="project_first_section_breadcrumb">
                    <ol class="breadcrumb mb-0 align-items-center">
                        <li class="breadcrumb-item">
                            <a href="index.html" class="text-white text-decoration-none fw-semibold">Home</a>
                        </li>
                        <li class="breadcrumb-item active project_first_section_active_page fw-semibold" aria-current="page">
                            Projects
                        </li>
                    </ol>
                </nav>

            </div>

        </div>
    </div>

</section>




<!-- Project Second Section: Projects Grid & Interactive Filter -->
<section class="project_second_section py-5">
    <div class="container-fluid px-lg-5">

        <!-- Desktop Filter Pills (Hidden on Mobile) -->
        <div class="d-none d-md-flex flex-wrap justify-content-center gap-2 mb-5 project_second_section_filter_pills">
            <button class="btn project_second_section_filter_btn active" data-filter="all">All Projects</button>
            <button class="btn project_second_section_filter_btn" data-filter="residential">Residential</button>
            <button class="btn project_second_section_filter_btn" data-filter="apartments">Apartments</button>
            <button class="btn project_second_section_filter_btn" data-filter="villas">Villas</button>
            <button class="btn project_second_section_filter_btn" data-filter="commercial">Commercial</button>
            <button class="btn project_second_section_filter_btn" data-filter="office">Office</button>
            <button class="btn project_second_section_filter_btn" data-filter="hospitality">Hospitality</button>
            <button class="btn project_second_section_filter_btn" data-filter="retail">Retail</button>
            <button class="btn project_second_section_filter_btn" data-filter="materials">View by Materials</button>
        </div>

        <!-- Mobile Filter Dropdown (Visible only on Mobile) -->
        <div class="d-md-none mb-4 mx-auto" style="max-width: 320px;">
            <label for="mobileFilterSelect" class="form-label text-muted fw-semibold small mb-1">Filter Projects:</label>
            <select class="form-select project_second_section_mobile_select shadow-sm" id="mobileFilterSelect">
                <option value="all" selected>All Projects</option>
                <option value="residential">Residential</option>
                <option value="apartments">Apartments</option>
                <option value="villas">Villas</option>
                <option value="commercial">Commercial</option>
                <option value="office">Office</option>
                <option value="hospitality">Hospitality</option>
                <option value="retail">Retail</option>
                <option value="materials">View by Materials</option>
            </select>
        </div>

        <!-- Projects Grid -->
        <div class="row g-4 project_second_section_grid">

            <!-- Card 1: Residential -->
            <div class="col-12 col-sm-6 col-lg-3 project_second_section_item" data-category="residential">
                <div class="project_second_section_card h-100 bg-white rounded-3 shadow-sm border overflow-hidden">
                    <div class="project_second_section_img_wrap position-relative">
                        <img src="./assets/img/residential.png" alt="Modern Living Room" class="w-100 object-fit-cover">
                        <span class="project_second_section_badge position-absolute top-0 start-0 m-3">Residential</span>
                    </div>
                    <div class="p-3 d-flex flex-column justify-content-between">
                        <div>
                            <h5 class="project_second_section_card_title fw-bold mb-1">Modern Living Room</h5>
                            <div class="project_second_section_location text-muted mb-2 d-flex align-items-center">
                                <i class="fas fa-map-marker-alt me-1 text-gold"></i>
                                <span>Kakinada</span>
                            </div>
                            <p class="project_second_section_card_desc text-muted mb-3">
                                Elegant TV unit with wooden panels and ambient lighting.
                            </p>
                        </div>
                        <!-- <a href="#" class="project_second_section_link fw-semibold text-decoration-none">
                            View Details <span class="ms-1">&rarr;</span>
                        </a> -->
                    </div>
                </div>
            </div>

            <!-- Card 2: Villas -->
            <div class="col-12 col-sm-6 col-lg-3 project_second_section_item" data-category="villas">
                <div class="project_second_section_card h-100 bg-white rounded-3 shadow-sm border overflow-hidden">
                    <div class="project_second_section_img_wrap position-relative">
                        <img src="./assets/img/villa_interior.png" alt="Luxury Villa Interior" class="w-100 object-fit-cover">
                        <span class="project_second_section_badge position-absolute top-0 start-0 m-3">Villa</span>
                    </div>
                    <div class="p-3 d-flex flex-column justify-content-between">
                        <div>
                            <h5 class="project_second_section_card_title fw-bold mb-1">Luxury Villa Interior</h5>
                            <div class="project_second_section_location text-muted mb-2 d-flex align-items-center">
                                <i class="fas fa-map-marker-alt me-1 text-gold"></i>
                                <span>Rajahmundry</span>
                            </div>
                            <p class="project_second_section_card_desc text-muted mb-3">
                                Complete interior solution with premium plywood and laminates.
                            </p>
                        </div>
                        <!-- <a href="#" class="project_second_section_link fw-semibold text-decoration-none">
                            View Details <span class="ms-1">&rarr;</span>
                        </a> -->
                    </div>
                </div>
            </div>

            <!-- Card 3: Kitchen (Residential/Materials) -->
            <div class="col-12 col-sm-6 col-lg-3 project_second_section_item" data-category="residential materials">
                <div class="project_second_section_card h-100 bg-white rounded-3 shadow-sm border overflow-hidden">
                    <div class="project_second_section_img_wrap position-relative">
                        <img src="./assets/img/kitchen.png" alt="Modular Kitchen" class="w-100 object-fit-cover">
                        <span class="project_second_section_badge position-absolute top-0 start-0 m-3">Kitchen</span>
                    </div>
                    <div class="p-3 d-flex flex-column justify-content-between">
                        <div>
                            <h5 class="project_second_section_card_title fw-bold mb-1">Modular Kitchen</h5>
                            <div class="project_second_section_location text-muted mb-2 d-flex align-items-center">
                                <i class="fas fa-map-marker-alt me-1 text-gold"></i>
                                <span>Kakinada</span>
                            </div>
                            <p class="project_second_section_card_desc text-muted mb-3">
                                Stylish modular kitchen with high-end hardware and finishes.
                            </p>
                        </div>
                        <!-- <a href="#" class="project_second_section_link fw-semibold text-decoration-none">
                            View Details <span class="ms-1">&rarr;</span>
                        </a> -->
                    </div>
                </div>
            </div>

            <!-- Card 4: Wardrobe (Residential) -->
            <div class="col-12 col-sm-6 col-lg-3 project_second_section_item" data-category="residential">
                <div class="project_second_section_card h-100 bg-white rounded-3 shadow-sm border overflow-hidden">
                    <div class="project_second_section_img_wrap position-relative">
                        <img src="./assets/img/walk-in-warddoors.png" alt="Walk-in Wardrobe" class="w-100 object-fit-cover">
                        <span class="project_second_section_badge position-absolute top-0 start-0 m-3">Wardrobe</span>
                    </div>
                    <div class="p-3 d-flex flex-column justify-content-between">
                        <div>
                            <h5 class="project_second_section_card_title fw-bold mb-1">Walk-in Wardrobe</h5>
                            <div class="project_second_section_location text-muted mb-2 d-flex align-items-center">
                                <i class="fas fa-map-marker-alt me-1 text-gold"></i>
                                <span>Visakhapatnam</span>
                            </div>
                            <p class="project_second_section_card_desc text-muted mb-3">
                                Custom wardrobe solution with premium laminates and glass shutters.
                            </p>
                        </div>
                        <!-- <a href="#" class="project_second_section_link fw-semibold text-decoration-none">
                            View Details <span class="ms-1">&rarr;</span>
                        </a> -->
                    </div>
                </div>
            </div>

            <!-- Card 5: Commercial -->
            <div class="col-12 col-sm-6 col-lg-3 project_second_section_item" data-category="commercial">
                <div class="project_second_section_card h-100 bg-white rounded-3 shadow-sm border overflow-hidden">
                    <div class="project_second_section_img_wrap position-relative">
                        <img src="./assets/img/office-receiption.png" alt="Office Reception" class="w-100 object-fit-cover">
                        <span class="project_second_section_badge position-absolute top-0 start-0 m-3">Commercial</span>
                    </div>
                    <div class="p-3 d-flex flex-column justify-content-between">
                        <div>
                            <h5 class="project_second_section_card_title fw-bold mb-1">Office Reception</h5>
                            <div class="project_second_section_location text-muted mb-2 d-flex align-items-center">
                                <i class="fas fa-map-marker-alt me-1 text-gold"></i>
                                <span>Hyderabad</span>
                            </div>
                            <p class="project_second_section_card_desc text-muted mb-3">
                                Premium reception area with decorative panels and glass partitions.
                            </p>
                        </div>
                        <!-- <a href="#" class="project_second_section_link fw-semibold text-decoration-none">
                            View Details <span class="ms-1">&rarr;</span>
                        </a> -->
                    </div>
                </div>
            </div>

            <!-- Card 6: Office -->
            <div class="col-12 col-sm-6 col-lg-3 project_second_section_item" data-category="office commercial">
                <div class="project_second_section_card h-100 bg-white rounded-3 shadow-sm border overflow-hidden">
                    <div class="project_second_section_img_wrap position-relative">
                        <img src="./assets/img/Conference-room.png" alt="Conference Room" class="w-100 object-fit-cover">
                        <span class="project_second_section_badge position-absolute top-0 start-0 m-3">Office</span>
                    </div>
                    <div class="p-3 d-flex flex-column justify-content-between">
                        <div>
                            <h5 class="project_second_section_card_title fw-bold mb-1">Conference Room</h5>
                            <div class="project_second_section_location text-muted mb-2 d-flex align-items-center">
                                <i class="fas fa-map-marker-alt me-1 text-gold"></i>
                                <span>Vijayawada</span>
                            </div>
                            <p class="project_second_section_card_desc text-muted mb-3">
                                Modern conference room featuring plywood ceiling and acoustic panels.
                            </p>
                        </div>
                        <!-- <a href="#" class="project_second_section_link fw-semibold text-decoration-none">
                            View Details <span class="ms-1">&rarr;</span>
                        </a> -->
                    </div>
                </div>
            </div>

            <!-- Card 7: Retail -->
            <div class="col-12 col-sm-6 col-lg-3 project_second_section_item" data-category="retail commercial">
                <div class="project_second_section_card h-100 bg-white rounded-3 shadow-sm border overflow-hidden">
                    <div class="project_second_section_img_wrap position-relative">
                        <img src="./assets/img/fashion-store.png" alt="Fashion Store" class="w-100 object-fit-cover">
                        <span class="project_second_section_badge position-absolute top-0 start-0 m-3">Retail</span>
                    </div>
                    <div class="p-3 d-flex flex-column justify-content-between">
                        <div>
                            <h5 class="project_second_section_card_title fw-bold mb-1">Fashion Store</h5>
                            <div class="project_second_section_location text-muted mb-2 d-flex align-items-center">
                                <i class="fas fa-map-marker-alt me-1 text-gold"></i>
                                <span>Kakinada</span>
                            </div>
                            <p class="project_second_section_card_desc text-muted mb-3">
                                Retail space designed with laminates, glass and metal accents.
                            </p>
                        </div>
                        <!-- <a href="#" class="project_second_section_link fw-semibold text-decoration-none">
                            View Details <span class="ms-1">&rarr;</span>
                        </a> -->
                    </div>
                </div>
            </div>

            <!-- Card 8: Hospitality -->
            <div class="col-12 col-sm-6 col-lg-3 project_second_section_item" data-category="hospitality commercial">
                <div class="project_second_section_card h-100 bg-white rounded-3 shadow-sm border overflow-hidden">
                    <div class="project_second_section_img_wrap position-relative">
                        <img src="./assets/img/hotel-room-interior.png" alt="Hotel Room Interior" class="w-100 object-fit-cover">
                        <span class="project_second_section_badge position-absolute top-0 start-0 m-3">Hospitality</span>
                    </div>
                    <div class="p-3 d-flex flex-column justify-content-between">
                        <div>
                            <h5 class="project_second_section_card_title fw-bold mb-1">Hotel Room Interior</h5>
                            <div class="project_second_section_location text-muted mb-2 d-flex align-items-center">
                                <i class="fas fa-map-marker-alt me-1 text-gold"></i>
                                <span>Puri, Odisha</span>
                            </div>
                            <p class="project_second_section_card_desc text-muted mb-3">
                                Luxury hotel rooms finished with premium materials and elegant design.
                            </p>
                        </div>
                        <!-- <a href="#" class="project_second_section_link fw-semibold text-decoration-none">
                            View Details <span class="ms-1">&rarr;</span>
                        </a> -->
                    </div>
                </div>
            </div>

            <!-- Card 9: Restaurant (Hospitality) -->
            <div class="col-12 col-sm-6 col-lg-3 project_second_section_item" data-category="hospitality commercial">
                <div class="project_second_section_card h-100 bg-white rounded-3 shadow-sm border overflow-hidden">
                    <div class="project_second_section_img_wrap position-relative">
                        <img src="./assets/img/restaurant-Interior.png" alt="Restaurant Interior" class="w-100 object-fit-cover">
                        <span class="project_second_section_badge position-absolute top-0 start-0 m-3">Restaurant</span>
                    </div>
                    <div class="p-3 d-flex flex-column justify-content-between">
                        <div>
                            <h5 class="project_second_section_card_title fw-bold mb-1">Restaurant Interior</h5>
                            <div class="project_second_section_location text-muted mb-2 d-flex align-items-center">
                                <i class="fas fa-map-marker-alt me-1 text-gold"></i>
                                <span>Kakinada</span>
                            </div>
                            <p class="project_second_section_card_desc text-muted mb-3">
                                Warm and inviting ambiance with wooden panels and decorative elements.
                            </p>
                        </div>
                        <!-- <a href="#" class="project_second_section_link fw-semibold text-decoration-none">
                            View Details <span class="ms-1">&rarr;</span>
                        </a> -->
                    </div>
                </div>
            </div>

            <!-- Card 10: Apartments -->
            <div class="col-12 col-sm-6 col-lg-3 project_second_section_item" data-category="apartments residential">
                <div class="project_second_section_card h-100 bg-white rounded-3 shadow-sm border overflow-hidden">
                    <div class="project_second_section_img_wrap position-relative">
                        <img src="./assets/img/apartment-interior.png" alt="Apartment Interior" class="w-100 object-fit-cover">
                        <span class="project_second_section_badge position-absolute top-0 start-0 m-3">Apartment</span>
                    </div>
                    <div class="p-3 d-flex flex-column justify-content-between">
                        <div>
                            <h5 class="project_second_section_card_title fw-bold mb-1">Apartment Interior</h5>
                            <div class="project_second_section_location text-muted mb-2 d-flex align-items-center">
                                <i class="fas fa-map-marker-alt me-1 text-gold"></i>
                                <span>Bangalore</span>
                            </div>
                            <p class="project_second_section_card_desc text-muted mb-3">
                                Contemporary apartment with stylish plywood and laminate finishes.
                            </p>
                        </div>
                        <!-- <a href="#" class="project_second_section_link fw-semibold text-decoration-none">
                            View Details <span class="ms-1">&rarr;</span>
                        </a> -->
                    </div>
                </div>
            </div>

            <!-- Card 11: Exterior (Materials) -->
            <div class="col-12 col-sm-6 col-lg-3 project_second_section_item" data-category="materials commercial">
                <div class="project_second_section_card h-100 bg-white rounded-3 shadow-sm border overflow-hidden">
                    <div class="project_second_section_img_wrap position-relative">
                        <img src="./assets/img/ecp-elevations.png" alt="ACP Elevation" class="w-100 object-fit-cover">
                        <span class="project_second_section_badge position-absolute top-0 start-0 m-3">Exterior</span>
                    </div>
                    <div class="p-3 d-flex flex-column justify-content-between">
                        <div>
                            <h5 class="project_second_section_card_title fw-bold mb-1">ACP Elevation</h5>
                            <div class="project_second_section_location text-muted mb-2 d-flex align-items-center">
                                <i class="fas fa-map-marker-alt me-1 text-gold"></i>
                                <span>Gajuwaka, Vizag</span>
                            </div>
                            <p class="project_second_section_card_desc text-muted mb-3">
                                Durable and modern ACP cladding for a stunning exterior look.
                            </p>
                        </div>
                        <!-- <a href="#" class="project_second_section_link fw-semibold text-decoration-none">
                            View Details <span class="ms-1">&rarr;</span>
                        </a> -->
                    </div>
                </div>
            </div>

            <!-- Card 12: Doors (Materials/Residential) -->
            <div class="col-12 col-sm-6 col-lg-3 project_second_section_item" data-category="materials residential">
                <div class="project_second_section_card h-100 bg-white rounded-3 shadow-sm border overflow-hidden">
                    <div class="project_second_section_img_wrap position-relative">
                        <img src="./assets/img/flush-door-installation.png" alt="Flush Door Installation" class="w-100 object-fit-cover">
                        <span class="project_second_section_badge position-absolute top-0 start-0 m-3">Doors</span>
                    </div>
                    <div class="p-3 d-flex flex-column justify-content-between">
                        <div>
                            <h5 class="project_second_section_card_title fw-bold mb-1">Flush Door Installation</h5>
                            <div class="project_second_section_location text-muted mb-2 d-flex align-items-center">
                                <i class="fas fa-map-marker-alt me-1 text-gold"></i>
                                <span>Kakinada</span>
                            </div>
                            <p class="project_second_section_card_desc text-muted mb-3">
                                Premium flush doors with high-quality finish and durability.
                            </p>
                        </div>
                        <!-- <a href="#" class="project_second_section_link fw-semibold text-decoration-none">
                            View Details <span class="ms-1">&rarr;</span>
                        </a> -->
                    </div>
                </div>
            </div>

        </div>

    </div>
</section>

<!-- Project Third Section: CTA Banner -->
<section class="project_third_section py-5">
    <div class="container">

        <!-- Outer Card Wrapper -->
        <div class="project_third_section_card rounded-4 overflow-hidden position-relative">

            <!-- Background Image & Gradient Overlay -->
            <div class="project_third_section_bg position-absolute top-0 end-0 w-100 h-100">
                <img src="luxury_modern_kitchen.jpg" alt="Modern Kitchen Interior" class="w-100 h-100 object-fit-cover">
                <div class="project_third_section_overlay position-absolute top-0 start-0 w-100 h-100"></div>
            </div>

            <!-- Card Content -->
            <div class="position-relative z-2 p-4 p-md-5">
                <div class="row align-items-center">

                    <div class="col-12 col-lg-5 col-xl-4 text-white">

                        <!-- Main Heading -->
                        <h2 class="project_third_section_title fw-bold text-white mb-2">
                            Let's Build Your Dream Space
                        </h2>

                        <!-- Subtitle Description -->
                        <p class="project_third_section_desc text-light opacity-85 mb-4">
                            We provide end-to-end interior material solutions with expert guidance and flawless execution.
                        </p>

                        <!-- Features Icons List -->
                        <div class="d-flex flex-wrap align-items-center gap-3 gap-sm-4 mb-4 project_third_section_features">

                            <!-- Feature 1 -->
                            <div class="d-flex align-items-center gap-2">
                                <span class="project_third_section_icon"><i class="fas fa-headset"></i></span>
                                <span class="project_third_section_feat_text fw-semibold">Expert<br>Consultation</span>
                            </div>

                            <!-- Feature 2 -->
                            <div class="d-flex align-items-center gap-2">
                                <span class="project_third_section_icon"><i class="fas fa-layer-group"></i></span>
                                <span class="project_third_section_feat_text fw-semibold">Premium<br>Materials</span>
                            </div>

                            <!-- Feature 3 -->
                            <div class="d-flex align-items-center gap-2">
                                <span class="project_third_section_icon"><i class="fas fa-shipping-fast"></i></span>
                                <span class="project_third_section_feat_text fw-semibold">On-time<br>Delivery</span>
                            </div>

                        </div>

                        <!-- CTA Action Buttons -->
                        <div class="d-flex flex-wrap align-items-center gap-3">

                            <!-- Primary Gold Button -->
                            <a href="#" class="btn project_third_section_btn_primary fw-semibold px-4 py-2 rounded-3 d-inline-flex align-items-center">
                                Start Your Project <span class="ms-2">&rarr;</span>
                            </a>

                            <!-- Secondary Outline Button -->
                            <a href="#" class="btn project_third_section_btn_outline fw-semibold px-4 py-2 rounded-3 d-inline-flex align-items-center">
                                Get Free Quote <span class="ms-2">&rarr;</span>
                            </a>

                        </div>


                    </div>
                    <div class="col-lg-7 col-xl-8 text-white">

                        <!-- <img src="./assets/img/4.png" alt="img-fluid"> -->
                    </div>

                </div>
            </div>

        </div>

    </div>
</section>

<?php include 'about_footer.php'; ?>