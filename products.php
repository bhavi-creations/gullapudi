<?php include  'about_navbar.php'; ?>

<!-- First Section: About Hero Banner -->
<section class="about_first_section position-relative overflow-hidden">
  <div class="container h-100">
    <div class="row h-100 align-items-center position-relative z-2">
      <div class="col-12 col-md-8 col-lg-6 py-5">

        <!-- Subtitle -->
        <span class="about_first_section_subtitle text-uppercase fw-semibold mb-2 d-block">ABOUT US</span>

        <!-- Main Heading -->
        <h1 class="about_first_section_title text-white fw-bold mb-3">
          PREMIUM matterial<br>for beautiful space
        </h1>

        <!-- Paragraph Text -->
        <p class="about_first_section_desc text-light opacity-75 mb-4">
          For over two decades, we have been the preferred destination for premium interior materials in Kakinada and across Andhra Pradesh.
        </p>

        <!-- Breadcrumb Links -->
        <div class="about_first_section_breadcrumb d-flex align-items-center gap-2 fs-6">
          <a href="index.html" class="text-white text-decoration-none">Home</a>
          <span class="text-white opacity-50">&gt;</span>
          <span class="about_first_section_active_page fw-semibold">Products</span>
        </div>

      </div>
    </div>
  </div>

  <!-- Hero Background Image with Left Dark Gradient Overlay -->
  <div class="about_first_section_bg position-absolute top-0 end-0 h-100 w-100">
    <img src="./assets/img/new2.png" alt="Gullapudi Showroom Interior" class="w-100 h-100 object-fit-cover">
    <div class="about_first_section_overlay position-absolute top-0 start-0 w-100 h-100"></div>
  </div>
</section>

<!-- Project Filter Section -->
<section class="project_filter_section py-5">
  <div class="container-fluid px-lg-5">
    <div class="row g-4">

      <!-- ================= SIDEBAR FILTERS ================= -->
      <div class="col-12 col-lg-3">
        <div class="project_filter_section_sidebar d-flex flex-column gap-4">

          <!-- Categories Card -->
          <div class="project_filter_section_card bg-white rounded-3 shadow-sm border overflow-hidden">
            <div class="project_filter_section_cat_header text-white px-3 py-2 fw-semibold small text-uppercase">
              CATEGORIES
            </div>
            <div class="project_filter_section_cat_list p-2">
              <button type="button" data-filter="all" class="project_filter_section_cat_item active d-flex align-items-center justify-content-between p-2 rounded-2 text-decoration-none border-0 w-100 text-start bg-transparent">
                <span class="d-flex align-items-center gap-2">
                  <i class="fas fa-layer-group text-gold"></i>
                  <span class="fw-semibold">All Products</span>
                </span>
                <i class="fas fa-chevron-right text-gold small"></i>
              </button>
              <button type="button" data-filter="plywood" class="project_filter_section_cat_item d-flex align-items-center gap-2 p-2 rounded-2 text-decoration-none text-dark border-0 w-100 bg-transparent">
                <i class="fas fa-layer-group"></i> <span>Plywood</span>
              </button>
              <button type="button" data-filter="laminates" class="project_filter_section_cat_item d-flex align-items-center gap-2 p-2 rounded-2 text-decoration-none text-dark border-0 w-100 bg-transparent">
                <i class="fas fa-square"></i> <span>Laminates</span>
              </button>
              <button type="button" data-filter="glass" class="project_filter_section_cat_item d-flex align-items-center gap-2 p-2 rounded-2 text-decoration-none text-dark border-0 w-100 bg-transparent">
                <i class="fas fa-border-all"></i> <span>Glass</span>
              </button>
              <button type="button" data-filter="acp" class="project_filter_section_cat_item d-flex align-items-center gap-2 p-2 rounded-2 text-decoration-none text-dark border-0 w-100 bg-transparent">
                <i class="fas fa-cubes"></i> <span>ACP Sheets</span>
              </button>
              <button type="button" data-filter="veneers" class="project_filter_section_cat_item d-flex align-items-center gap-2 p-2 rounded-2 text-decoration-none text-dark border-0 w-100 bg-transparent">
                <i class="fas fa-align-justify"></i> <span>Veneers</span>
              </button>
              <button type="button" data-filter="doors" class="project_filter_section_cat_item d-flex align-items-center gap-2 p-2 rounded-2 text-decoration-none text-dark border-0 w-100 bg-transparent">
                <i class="fas fa-door-open"></i> <span>Doors</span>
              </button>
              <button type="button" data-filter="hardware" class="project_filter_section_cat_item d-flex align-items-center gap-2 p-2 rounded-2 text-decoration-none text-dark border-0 w-100 bg-transparent">
                <i class="fas fa-tools"></i> <span>Hardware</span>
              </button>
              <button type="button" data-filter="kitchen" class="project_filter_section_cat_item d-flex align-items-center gap-2 p-2 rounded-2 text-decoration-none text-dark border-0 w-100 bg-transparent">
                <i class="fas fa-utensils"></i> <span>Modular Kitchen</span>
              </button>
              <button type="button" data-filter="wardrobe" class="project_filter_section_cat_item d-flex align-items-center gap-2 p-2 rounded-2 text-decoration-none text-dark border-0 w-100 bg-transparent">
                <i class="fas fa-couch"></i> <span>Wardrobe Solutions</span>
              </button>
              <button type="button" data-filter="panels" class="project_filter_section_cat_item d-flex align-items-center gap-2 p-2 rounded-2 text-decoration-none text-dark border-0 w-100 bg-transparent">
                <i class="fas fa-th-large"></i> <span>Decorative Panels</span>
              </button>
              <button type="button" data-filter="glass" class="project_filter_section_cat_item d-flex align-items-center gap-2 p-2 rounded-2 text-decoration-none text-dark border-0 w-100 bg-transparent">
                <i class="fas fa-check-square"></i> <span>Toughened Glass</span>
              </button>
            </div>
          </div>

          <!-- Filter By Card -->
          <div class="project_filter_section_card bg-white rounded-3 shadow-sm border p-3">
            <div class="fw-bold small text-uppercase text-dark mb-3">FILTER BY</div>

            <div class="project_filter_section_accordion d-flex flex-column gap-2 mb-4">
              <div class="d-flex justify-content-between align-items-center py-2 border-bottom text-secondary small fw-bold">
                <span>BRAND</span> <i class="fas fa-plus text-gold small"></i>
              </div>
              <div class="d-flex justify-content-between align-items-center py-2 border-bottom text-secondary small fw-bold">
                <span>THICKNESS</span> <i class="fas fa-plus text-gold small"></i>
              </div>
              <div class="d-flex justify-content-between align-items-center py-2 border-bottom text-secondary small fw-bold">
                <span>TYPE</span> <i class="fas fa-plus text-gold small"></i>
              </div>
              <div class="d-flex justify-content-between align-items-center py-2 border-bottom text-secondary small fw-bold">
                <span>FINISH</span> <i class="fas fa-plus text-gold small"></i>
              </div>
            </div>

            <!-- Price Range -->
            <div class="mb-4">
              <div class="fw-bold small text-uppercase text-dark mb-2">PRICE RANGE</div>
              <input type="range" class="form-range project_filter_section_range" min="500" max="5000" value="3000">
              <div class="d-flex justify-content-between small fw-bold text-secondary">
                <span>₹500</span>
                <span>₹5000+</span>
              </div>
            </div>

            <!-- Reset Filters Button -->
            <button class="btn btn-outline-secondary w-100 btn-sm rounded-2 d-flex align-items-center justify-content-between px-3 py-2 fw-semibold">
              <span>Reset Filters</span>
              <i class="fas fa-sync-alt small"></i>
            </button>
          </div>

        </div>
      </div>


      <!-- ================= MAIN PRODUCTS AREA ================= -->
      <div class="col-12 col-lg-9">

        <!-- Header Controls -->
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
          <div>
            <h2 class="project_filter_section_heading fw-bold mb-1">All Products</h2>
            <p class="text-muted small mb-0">Showing 1-12</p>
            <!-- <p class="text-muted small mb-0">Showing 1-12 of 120+ products</p> -->
          </div>

          <div class="d-flex align-items-center gap-2">
            <!-- Sort Dropdown -->
            <select class="form-select form-select-sm border-0 bg-white shadow-sm rounded-2 px-3 py-2 text-secondary fw-semibold">
              <option selected>Sort By: Popular</option>
              <option value="1">Price: Low to High</option>
              <option value="2">Price: High to Low</option>
              <option value="3">Newest First</option>
            </select>

            <!-- Grid & List View Controls -->
            <div class="btn-group shadow-sm">
              <button class="btn btn-sm project_filter_section_view_btn active">
                <i class="fas fa-th-large"></i>
              </button>
              <button class="btn btn-sm project_filter_section_view_btn bg-white text-secondary border">
                <i class="fas fa-list"></i>
              </button>
            </div>
          </div>
        </div>

        <!-- Products Grid (12 Items) -->
        <div class="row g-4">

          <!-- Card 1 -->
          <div class="col-12 col-sm-6 col-md-4 col-xl-3 project_filter_section_product_item" data-category="plywood">
            <a href="ply-wood.php">
              <div class="project_filter_section_product_card h-100 bg-white rounded-3 shadow-sm border overflow-hidden d-flex flex-column">
                <div class="project_filter_section_img_wrap position-relative">
                  <img src="./assets/img/plywood_12.png" alt="Century Plywood" class="w-100 object-fit-cover">
                  <button class="btn project_filter_section_wishlist position-absolute top-0 end-0 m-2 rounded-circle p-0">
                    <i class="far fa-heart"></i>
                  </button>
                </div>
                <div class="p-3 d-flex flex-column justify-content-between flex-grow-1">
                  <div>
                    <h6 class="fw-bold text-dark mb-1">Century Plywood</h6>
                    <p class="text-muted extra-small mb-3">Premium Quality Plywood</p>
                  </div>
                  <!-- <a href="#" class="project_filter_section_link small fw-semibold text-decoration-none">
                  View Details <span class="ms-1">&rarr;</span>
                </a> -->
                </div>
              </div>
            </a>
          </div>

          <!-- Card 2 -->
          <div class="col-12 col-sm-6 col-md-4 col-xl-3 project_filter_section_product_item" data-category="laminates">
            <a href="designer-laminates.php">

              <div class="project_filter_section_product_card h-100 bg-white rounded-3 shadow-sm border overflow-hidden d-flex flex-column">
                <div class="project_filter_section_img_wrap position-relative">
                  <img src="./assets/img/laminates_12.png" alt="Designer Laminates" class="w-100 object-fit-cover">
                  <button class="btn project_filter_section_wishlist position-absolute top-0 end-0 m-2 rounded-circle p-0">
                    <i class="far fa-heart"></i>
                  </button>
                </div>
                <div class="p-3 d-flex flex-column justify-content-between flex-grow-1">
                  <div>
                    <h6 class="fw-bold text-dark mb-1">Designer Laminates</h6>
                    <p class="text-muted extra-small mb-3">Wide Range of Laminates</p>
                  </div>
                  <!-- <a href="#" class="project_filter_section_link small fw-semibold text-decoration-none">
                  View Details <span class="ms-1">&rarr;</span>
                </a> -->
                </div>
              </div>
            </a>
          </div>

          <!-- Card 3 -->
          <div class="col-12 col-sm-6 col-md-4 col-xl-3 project_filter_section_product_item" data-category="glass">
            <a href="toughened-glass.php">

              <div class="project_filter_section_product_card h-100 bg-white rounded-3 shadow-sm border overflow-hidden d-flex flex-column">
                <div class="project_filter_section_img_wrap position-relative">
                  <img src="./assets/img/toughened-glass_12.png" alt="Toughened Glass" class="w-100 object-fit-cover">
                  <button class="btn project_filter_section_wishlist position-absolute top-0 end-0 m-2 rounded-circle p-0">
                    <i class="far fa-heart"></i>
                  </button>
                </div>
                <div class="p-3 d-flex flex-column justify-content-between flex-grow-1">
                  <div>
                    <h6 class="fw-bold text-dark mb-1">Toughened Glass</h6>
                    <p class="text-muted extra-small mb-3">Strong & Durable Glass</p>
                  </div>
                  <!-- <a href="#" class="project_filter_section_link small fw-semibold text-decoration-none">
                  View Details <span class="ms-1">&rarr;</span>
                </a> -->
                </div>
              </div>
            </a>
          </div>

          <!-- Card 4 -->
          <div class="col-12 col-sm-6 col-md-4 col-xl-3 project_filter_section_product_item" data-category="acp">
            <a href="acp-sheets.php">

              <div class="project_filter_section_product_card h-100 bg-white rounded-3 shadow-sm border overflow-hidden d-flex flex-column">
                <div class="project_filter_section_img_wrap position-relative">
                  <img src="./assets/img/acp_sheets_12.png" alt="ACP Sheets" class="w-100 object-fit-cover">
                  <button class="btn project_filter_section_wishlist position-absolute top-0 end-0 m-2 rounded-circle p-0">
                    <i class="far fa-heart"></i>
                  </button>
                </div>
                <div class="p-3 d-flex flex-column justify-content-between flex-grow-1">
                  <div>
                    <h6 class="fw-bold text-dark mb-1">ACP Sheets</h6>
                    <p class="text-muted extra-small mb-3">Aluminium Composite Panel</p>
                  </div>
                  <!-- <a href="#" class="project_filter_section_link small fw-semibold text-decoration-none">
                  View Details <span class="ms-1">&rarr;</span>
                </a> -->
                </div>
              </div>
            </a>
          </div>

          <!-- Card 5 -->
          <div class="col-12 col-sm-6 col-md-4 col-xl-3 project_filter_section_product_item" data-category="veneers">

            <a href="natural-veneers.php">
              <div class="project_filter_section_product_card h-100 bg-white rounded-3 shadow-sm border overflow-hidden d-flex flex-column">
                <div class="project_filter_section_img_wrap position-relative">
                  <img src="./assets/img/natural-veeners_12.png" alt="Natural Veneers" class="w-100 object-fit-cover">
                  <button class="btn project_filter_section_wishlist position-absolute top-0 end-0 m-2 rounded-circle p-0">
                    <i class="far fa-heart"></i>
                  </button>
                </div>
                <div class="p-3 d-flex flex-column justify-content-between flex-grow-1">
                  <div>
                    <h6 class="fw-bold text-dark mb-1">Natural Veneers</h6>
                    <p class="text-muted extra-small mb-3">Premium Wood Veneers</p>
                  </div>
                  <!-- <a href="#" class="project_filter_section_link small fw-semibold text-decoration-none">
                  View Details <span class="ms-1">&rarr;</span>
                </a> -->
                </div>
              </div>
            </a>
          </div>

          <!-- Card 6 -->
          <div class="col-12 col-sm-6 col-md-4 col-xl-3 project_filter_section_product_item" data-category="doors">
            <a href="flush-doors.php">

              <div class="project_filter_section_product_card h-100 bg-white rounded-3 shadow-sm border overflow-hidden d-flex flex-column">
                <div class="project_filter_section_img_wrap position-relative">
                  <img src="./assets/img/door.png" alt="Flush Doors" class="w-100 object-fit-cover">
                  <button class="btn project_filter_section_wishlist position-absolute top-0 end-0 m-2 rounded-circle p-0">
                    <i class="far fa-heart"></i>
                  </button>
                </div>
                <div class="p-3 d-flex flex-column justify-content-between flex-grow-1">
                  <div>
                    <h6 class="fw-bold text-dark mb-1">Flush Doors</h6>
                    <p class="text-muted extra-small mb-3">Premium Flush Doors</p>
                  </div>
                  <!-- <a href="#" class="project_filter_section_link small fw-semibold text-decoration-none">
                  View Details <span class="ms-1">&rarr;</span>
                </a> -->
                </div>
              </div>
            </a>
          </div>

          <!-- Card 7 -->
          <div class="col-12 col-sm-6 col-md-4 col-xl-3 project_filter_section_product_item" data-category="hardware">
            <a href="premium-hardware.php">
              <div class="project_filter_section_product_card h-100 bg-white rounded-3 shadow-sm border overflow-hidden d-flex flex-column">
                <div class="project_filter_section_img_wrap position-relative">
                  <img src="./assets/img/premium-hardware_12.png" alt="Premium Hardware" class="w-100 object-fit-cover">
                  <button class="btn project_filter_section_wishlist position-absolute top-0 end-0 m-2 rounded-circle p-0">
                    <i class="far fa-heart"></i>
                  </button>
                </div>
                <div class="p-3 d-flex flex-column justify-content-between flex-grow-1">
                  <div>
                    <h6 class="fw-bold text-dark mb-1">Premium Hardware</h6>
                    <p class="text-muted extra-small mb-3">Branded Hardware Fittings</p>
                  </div>
                  <!-- <a href="#" class="project_filter_section_link small fw-semibold text-decoration-none">
                  View Details <span class="ms-1">&rarr;</span>
                </a> -->
                </div>
              </div>
            </a>
          </div>

          <!-- Card 8 -->
          <div class="col-12 col-sm-6 col-md-4 col-xl-3 project_filter_section_product_item" data-category="kitchen">
            <a href="modular-kitchens.php">
              <div class="project_filter_section_product_card h-100 bg-white rounded-3 shadow-sm border overflow-hidden d-flex flex-column">
                <div class="project_filter_section_img_wrap position-relative">
                  <img src="./assets/img/modular-kitchen_12.png" alt="Modular Kitchens" class="w-100 object-fit-cover">
                  <button class="btn project_filter_section_wishlist position-absolute top-0 end-0 m-2 rounded-circle p-0">
                    <i class="far fa-heart"></i>
                  </button>
                </div>
                <div class="p-3 d-flex flex-column justify-content-between flex-grow-1">
                  <div>
                    <h6 class="fw-bold text-dark mb-1">Modular Kitchens</h6>
                    <p class="text-muted extra-small mb-3">Stylish & Functional</p>
                  </div>
                  <!-- <a href="#" class="project_filter_section_link small fw-semibold text-decoration-none">
                  View Details <span class="ms-1">&rarr;</span>
                </a> -->
                </div>
              </div>
            </a>
          </div>

          <!-- Card 9 -->
          <div class="col-12 col-sm-6 col-md-4 col-xl-3 project_filter_section_product_item" data-category="wardrobe">
            <a href="wardrobe-solutions.php">
              <div class="project_filter_section_product_card h-100 bg-white rounded-3 shadow-sm border overflow-hidden d-flex flex-column">
                <div class="project_filter_section_img_wrap position-relative">
                  <img src="./assets/img/wardrobe-solutions_12.png" alt="Wardrobe Solutions" class="w-100 object-fit-cover">
                  <button class="btn project_filter_section_wishlist position-absolute top-0 end-0 m-2 rounded-circle p-0">
                    <i class="far fa-heart"></i>
                  </button>
                </div>
                <div class="p-3 d-flex flex-column justify-content-between flex-grow-1">
                  <div>
                    <h6 class="fw-bold text-dark mb-1">Wardrobe Solutions</h6>
                    <p class="text-muted extra-small mb-3">Custom Wardrobe Designs</p>
                  </div>
                  <!-- <a href="#" class="project_filter_section_link small fw-semibold text-decoration-none">
                  View Details <span class="ms-1">&rarr;</span>
                </a> -->
                </div>
              </div>
            </a>
          </div>

          <!-- Card 10 -->
          <div class="col-12 col-sm-6 col-md-4 col-xl-3 project_filter_section_product_item" data-category="panels">

            <a href="decorative-panels.php">
              <div class="project_filter_section_product_card h-100 bg-white rounded-3 shadow-sm border overflow-hidden d-flex flex-column">
                <div class="project_filter_section_img_wrap position-relative">
                  <img src="./assets/img/decorative-panels_12.png" alt="Decorative Panels" class="w-100 object-fit-cover">
                  <button class="btn project_filter_section_wishlist position-absolute top-0 end-0 m-2 rounded-circle p-0">
                    <i class="far fa-heart"></i>
                  </button>
                </div>
                <div class="p-3 d-flex flex-column justify-content-between flex-grow-1">
                  <div>
                    <h6 class="fw-bold text-dark mb-1">Decorative Panels</h6>
                    <p class="text-muted extra-small mb-3">Stylish Wall & Ceiling Panels</p>
                  </div>
                  <!-- <a href="#" class="project_filter_section_link small fw-semibold text-decoration-none">
                  View Details <span class="ms-1">&rarr;</span>
                </a> -->
                </div>
              </div>
            </a>
          </div>

          <!-- Card 11 -->
          <div class="col-12 col-sm-6 col-md-4 col-xl-3 project_filter_section_product_item" data-category="acp">
            <a href="exterior-acp.php">
              <div class="project_filter_section_product_card h-100 bg-white rounded-3 shadow-sm border overflow-hidden d-flex flex-column">
                <div class="project_filter_section_img_wrap position-relative">
                  <img src="./assets/img/exterior-acp_12.png" alt="Exterior ACP" class="w-100 object-fit-cover">
                  <button class="btn project_filter_section_wishlist position-absolute top-0 end-0 m-2 rounded-circle p-0">
                    <i class="far fa-heart"></i>
                  </button>
                </div>
                <div class="p-3 d-flex flex-column justify-content-between flex-grow-1">
                  <div>
                    <h6 class="fw-bold text-dark mb-1">Exterior ACP</h6>
                    <p class="text-muted extra-small mb-3">Weather Resistant Panels</p>
                  </div>
                  <!-- <a href="#" class="project_filter_section_link small fw-semibold text-decoration-none">
                  View Details <span class="ms-1">&rarr;</span>
                </a> -->
                </div>
              </div>
            </a>
          </div>

          <!-- Card 12 -->
          <div class="col-12 col-sm-6 col-md-4 col-xl-3 project_filter_section_product_item" data-category="glass">
            <a href="designer-glass.php">
            <div class="project_filter_section_product_card h-100 bg-white rounded-3 shadow-sm border overflow-hidden d-flex flex-column">
              <div class="project_filter_section_img_wrap position-relative">
                <img src="./assets/img/glass-design_12.png" alt="Designer Glass" class="w-100 object-fit-cover">
                <button class="btn project_filter_section_wishlist position-absolute top-0 end-0 m-2 rounded-circle p-0">
                  <i class="far fa-heart"></i>
                </button>
              </div>
              <div class="p-3 d-flex flex-column justify-content-between flex-grow-1">
                <div>
                  <h6 class="fw-bold text-dark mb-1">Designer Glass</h6>
                  <p class="text-muted extra-small mb-3">Patterned & Etched Glass</p>
                </div>
                <!-- <a href="#" class="project_filter_section_link small fw-semibold text-decoration-none">
                  View Details <span class="ms-1">&rarr;</span>
                </a> -->
              </div>
            </div>
            </a>
          </div>

        </div>

        <!-- ================= PAGINATION ================= -->
        <!-- <div class="d-flex justify-content-center mt-5">
          <ul class="pagination project_filter_section_pagination mb-0 gap-1">
            <li class="page-item"><a class="page-link border-0 shadow-sm rounded-2 text-dark" href="#">&larr;</a></li>
            <li class="page-item"><a class="page-link border-0 shadow-sm rounded-2 active" href="#">1</a></li>
            <li class="page-item"><a class="page-link border-0 shadow-sm rounded-2 text-dark" href="#">2</a></li>
            <li class="page-item"><a class="page-link border-0 shadow-sm rounded-2 text-dark" href="#">3</a></li>
            <li class="page-item"><a class="page-link border-0 shadow-sm rounded-2 text-dark" href="#">4</a></li>
            <li class="page-item disabled"><span class="page-link border-0 bg-transparent text-muted">...</span></li>
            <li class="page-item"><a class="page-link border-0 shadow-sm rounded-2 text-dark" href="#">10</a></li>
            <li class="page-item"><a class="page-link border-0 shadow-sm rounded-2 text-dark" href="#">&rarr;</a></li>
          </ul>
        </div> -->

      </div>

    </div>
  </div>
</section>


<?php include 'about_footer.php'; ?>
