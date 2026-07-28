<?php include  'about_navbar.php'; ?>

<!-- ===================================================
     CONTACT FIRST SECTION (Hero Banner)
=================================================== -->
<section class="about_first_section position-relative overflow-hidden">
    <div class="container h-100">
        <div class="row h-100 align-items-center position-relative z-2">
            <div class="col-12 col-md-8 col-lg-6 py-5">

                <!-- Subtitle -->
                <span class="about_first_section_subtitle text-uppercase fw-semibold mb-2 d-block">BRANDS US</span>

                <!-- Main Heading -->
                <h1 class="about_first_section_title text-white fw-bold mb-3">
                  Lorem ipsum 
                </h1>

                <!-- Paragraph Text -->
                <p class="about_first_section_desc text-light opacity-75 mb-4">
                 dolor sit, amet consectetur adipisicing elit. Cumque accusantium quas iusto optio voluptate error nihil consequatur laudantium quo assumenda quis modi, harum facere, dicta vel soluta, nesciunt natus non!
                </p>

                <!-- Breadcrumb Links -->
                <div class="about_first_section_breadcrumb d-flex align-items-center gap-2 fs-6">
                    <a href="index.html" class="text-white text-decoration-none">Home</a>
                    <span class="text-white opacity-50">&gt;</span>
                    <span class="about_first_section_active_page fw-semibold">Brands</span>
                </div>

                <!-- 3 Feature Badges with Dividers -->
                <div class="d-flex align-items-center gap-3 gap-md-4 pt-4 contact_first_section_features">

                    <!-- Feature 1 -->
                    <div class="d-flex align-items-center gap-2">
                        <span class="contact_first_section_icon"><i class="far fa-user"></i></span>
                        <span class="contact_first_section_feat_text fw-bold">Expert Guidance</span>
                    </div>

                    <div class="contact_first_section_divider"></div>

                    <!-- Feature 2 -->
                    <div class="d-flex align-items-center gap-2">
                        <span class="contact_first_section_icon"><i class="fas fa-shield-alt"></i></span>
                        <span class="contact_first_section_feat_text fw-bold">Quality Assurance</span>
                    </div>

                    <div class="contact_first_section_divider"></div>

                    <!-- Feature 3 -->
                    <div class="d-flex align-items-center gap-2">
                        <span class="contact_first_section_icon"><i class="fas fa-headset"></i></span>
                        <span class="contact_first_section_feat_text fw-bold">Quick Response</span>
                    </div>

                </div>

            </div>
        </div>
    </div>

    <!-- Hero Background Image with Left Dark Gradient Overlay -->
    <div class="about_first_section_bg position-absolute top-0 end-0 h-100 w-100">
        <img src="./assets/img/4.png" alt="Gullapudi Showroom Interior" class="w-100 h-100 object-fit-cover">
        <div class="about_first_section_overlay position-absolute top-0 start-0 w-100 h-100"></div>
    </div>
</section>



<!-- ===================================================
     BRANDS SECOND SECTION (Filter Tabs & Brand Grid)
=================================================== -->
<section class="brands_second_section py-5">
  <div class="container py-lg-3">
    
    <!-- Title Area -->
    <div class="text-center mb-4">
      <span class="brands_second_section_subtitle text-uppercase fw-bold text-gold d-block mb-1">Our Partner Brands</span>
      <h2 class="brands_second_section_heading fw-bold mb-2">Brands We Deal With</h2>
      <div class="brands_second_section_line_dec mx-auto mb-4"></div>
      
      <!-- Category Filter Tabs -->
      <div class="d-none d-md-flex flex-wrap justify-content-center align-items-center gap-2 gap-md-3 brands_second_section_filter_wrapper">
        <button class="brands_second_section_filter_btn active" data-filter="all">All Brands</button>
        <button class="brands_second_section_filter_btn" data-filter="plywood">Plywood</button>
        <button class="brands_second_section_filter_btn" data-filter="laminates">Laminates</button>
        <button class="brands_second_section_filter_btn" data-filter="glass">Glass</button>
        <button class="brands_second_section_filter_btn" data-filter="hardware">Hardware</button>
        <button class="brands_second_section_filter_btn" data-filter="panels">Panels</button>
        <button class="brands_second_section_filter_btn" data-filter="acp">ACP & Sheets</button>
        <button class="brands_second_section_filter_btn" data-filter="doors">Doors</button>
        <button class="brands_second_section_filter_btn" data-filter="modular">Modular Solutions</button>
      </div>

      <button type="button" class="btn brands_second_section_mobile_filter_btn d-md-none mt-3" data-bs-toggle="modal" data-bs-target="#brandsMobileFilterModal">
        Filter Brands
      </button>
    </div>

    <!-- Brands Grid -->
    <div class="row g-3 g-md-4 pt-3" id="brandsContainer">
      
      <!-- 1. CenturyPly -->
      <div class="col-6 col-md-4 col-lg-2 brand_item" data-category="plywood">
        <div class="brands_second_section_card bg-white rounded-4 p-3 text-center h-100 d-flex flex-column align-items-center justify-content-between shadow-sm border">
          <div class="brands_second_section_logo_box mb-2">
            <img src="./assets/img/centuryfly.png" alt="CenturyPly" class="img-fluid">
          </div>
          <div>
            <h6 class="brands_second_section_title fw-bold mb-1">CenturyPly</h6>
            <p class="brands_second_section_category text-muted small mb-2">Premium Plywood</p>
            <!-- <a href="#" class="brands_second_section_link text-gold fw-bold text-decoration-none extra-small">View Products <i class="fas fa-arrow-right ms-1"></i></a> -->
          </div>
        </div>
      </div>

      <!-- 2. Greenply -->
      <div class="col-6 col-md-4 col-lg-2 brand_item" data-category="plywood">
        <div class="brands_second_section_card bg-white rounded-4 p-3 text-center h-100 d-flex flex-column align-items-center justify-content-between shadow-sm border">
          <div class="brands_second_section_logo_box mb-2">
            <img src="./assets/img/greenply.png" alt="Greenply" class="img-fluid">
          </div>
          <div>
            <h6 class="brands_second_section_title fw-bold mb-1">Greenply</h6>
            <p class="brands_second_section_category text-muted small mb-2">Plywood & Veneers</p>
            <!-- <a href="#" class="brands_second_section_link text-gold fw-bold text-decoration-none extra-small">View Products <i class="fas fa-arrow-right ms-1"></i></a> -->
          </div>
        </div>
      </div>

      <!-- 3. Merino -->
      <div class="col-6 col-md-4 col-lg-2 brand_item" data-category="laminates panels">
        <div class="brands_second_section_card bg-white rounded-4 p-3 text-center h-100 d-flex flex-column align-items-center justify-content-between shadow-sm border">
          <div class="brands_second_section_logo_box mb-2">
            <img src="./assets/img/merino.png" alt="Merino" class="img-fluid">
          </div>
          <div>
            <h6 class="brands_second_section_title fw-bold mb-1">Merino</h6>
            <p class="brands_second_section_category text-muted small mb-2">Laminates & Panels</p>
            <!-- <a href="#" class="brands_second_section_link text-gold fw-bold text-decoration-none extra-small">View Products <i class="fas fa-arrow-right ms-1"></i></a> -->
          </div>
        </div>
      </div>

      <!-- 4. Greenlam -->
      <div class="col-6 col-md-4 col-lg-2 brand_item" data-category="laminates">
        <div class="brands_second_section_card bg-white rounded-4 p-3 text-center h-100 d-flex flex-column align-items-center justify-content-between shadow-sm border">
          <div class="brands_second_section_logo_box mb-2">
            <img src="./assets/img/greenlam.png" alt="Greenlam" class="img-fluid">
          </div>
          <div>
            <h6 class="brands_second_section_title fw-bold mb-1">Greenlam</h6>
            <p class="brands_second_section_category text-muted small mb-2">Laminates</p>
            <!-- <a href="#" class="brands_second_section_link text-gold fw-bold text-decoration-none extra-small">View Products <i class="fas fa-arrow-right ms-1"></i></a> -->
          </div>
        </div>
      </div>

      <!-- 5. Sunmica -->
      <div class="col-6 col-md-4 col-lg-2 brand_item" data-category="laminates">
        <div class="brands_second_section_card bg-white rounded-4 p-3 text-center h-100 d-flex flex-column align-items-center justify-content-between shadow-sm border">
          <div class="brands_second_section_logo_box mb-2">
            <img src="./assets/img/sunmica.png" alt="Sunmica" class="img-fluid">
          </div>
          <div>
            <h6 class="brands_second_section_title fw-bold mb-1">Sunmica</h6>
            <p class="brands_second_section_category text-muted small mb-2">Laminates</p>
            <!-- <a href="#" class="brands_second_section_link text-gold fw-bold text-decoration-none extra-small">View Products <i class="fas fa-arrow-right ms-1"></i></a> -->
          </div>
        </div>
      </div>

      <!-- 6. AIS Glass -->
      <div class="col-6 col-md-4 col-lg-2 brand_item" data-category="glass">
        <div class="brands_second_section_card bg-white rounded-4 p-3 text-center h-100 d-flex flex-column align-items-center justify-content-between shadow-sm border">
          <div class="brands_second_section_logo_box mb-2">
            <img src="./assets/img/ais.png" alt="AIS Glass" class="img-fluid">
          </div>
          <div>
            <h6 class="brands_second_section_title fw-bold mb-1">AIS Glass</h6>
            <p class="brands_second_section_category text-muted small mb-2">Glass Solutions</p>
            <!-- <a href="#" class="brands_second_section_link text-gold fw-bold text-decoration-none extra-small">View Products <i class="fas fa-arrow-right ms-1"></i></a> -->
          </div>
        </div>
      </div>

      <!-- 7. Saint-Gobain -->
      <div class="col-6 col-md-4 col-lg-2 brand_item" data-category="glass">
        <div class="brands_second_section_card bg-white rounded-4 p-3 text-center h-100 d-flex flex-column align-items-center justify-content-between shadow-sm border">
          <div class="brands_second_section_logo_box mb-2">
            <img src="./assets/img/saint-gobain.png" alt="Saint-Gobain" class="img-fluid">
          </div>
          <div>
            <h6 class="brands_second_section_title fw-bold mb-1">Saint-Gobain</h6>
            <p class="brands_second_section_category text-muted small mb-2">Glass Solutions</p>
            <!-- <a href="#" class="brands_second_section_link text-gold fw-bold text-decoration-none extra-small">View Products <i class="fas fa-arrow-right ms-1"></i></a> -->
          </div>
        </div>
      </div>

      <!-- 8. Hafele -->
      <div class="col-6 col-md-4 col-lg-2 brand_item" data-category="hardware modular">
        <div class="brands_second_section_card bg-white rounded-4 p-3 text-center h-100 d-flex flex-column align-items-center justify-content-between shadow-sm border">
          <div class="brands_second_section_logo_box mb-2">
            <img src="./assets/img/hafele.png" alt="Hafele" class="img-fluid">
          </div>
          <div>
            <h6 class="brands_second_section_title fw-bold mb-1">Hafele</h6>
            <p class="brands_second_section_category text-muted small mb-2">Furniture Fittings</p>
            <!-- <a href="#" class="brands_second_section_link text-gold fw-bold text-decoration-none extra-small">View Products <i class="fas fa-arrow-right ms-1"></i></a> -->
          </div>
        </div>
      </div>

      <!-- 9. Ebco -->
      <div class="col-6 col-md-4 col-lg-2 brand_item" data-category="hardware">
        <div class="brands_second_section_card bg-white rounded-4 p-3 text-center h-100 d-flex flex-column align-items-center justify-content-between shadow-sm border">
          <div class="brands_second_section_logo_box mb-2">
            <img src="./assets/img/ebco.png" alt="Ebco" class="img-fluid">
          </div>
          <div>
            <h6 class="brands_second_section_title fw-bold mb-1">Ebco</h6>
            <p class="brands_second_section_category text-muted small mb-2">Furniture Fittings</p>
            <!-- <a href="#" class="brands_second_section_link text-gold fw-bold text-decoration-none extra-small">View Products <i class="fas fa-arrow-right ms-1"></i></a> -->
          </div>
        </div>
      </div>

      <!-- 10. Godrej -->
      <div class="col-6 col-md-4 col-lg-2 brand_item" data-category="hardware doors">
        <div class="brands_second_section_card bg-white rounded-4 p-3 text-center h-100 d-flex flex-column align-items-center justify-content-between shadow-sm border">
          <div class="brands_second_section_logo_box mb-2">
            <img src="./assets/img/godrej.png" alt="Godrej" class="img-fluid">
          </div>
          <div>
            <h6 class="brands_second_section_title fw-bold mb-1">Godrej</h6>
            <p class="brands_second_section_category text-muted small mb-2">Locks & Hardware</p>
            <!-- <a href="#" class="brands_second_section_link text-gold fw-bold text-decoration-none extra-small">View Products <i class="fas fa-arrow-right ms-1"></i></a> -->
          </div>
        </div>
      </div>

      <!-- 11. Action Tesa -->
      <div class="col-6 col-md-4 col-lg-2 brand_item" data-category="laminates panels">
        <div class="brands_second_section_card bg-white rounded-4 p-3 text-center h-100 d-flex flex-column align-items-center justify-content-between shadow-sm border">
          <div class="brands_second_section_logo_box mb-2">
            <img src="./assets/img/action_tesa.png" alt="Action Tesa" class="img-fluid">
          </div>
          <div>
            <h6 class="brands_second_section_title fw-bold mb-1">Action Tesa</h6>
            <p class="brands_second_section_category text-muted small mb-2">Decorative Laminates</p>
            <!-- <a href="#" class="brands_second_section_link text-gold fw-bold text-decoration-none extra-small">View Products <i class="fas fa-arrow-right ms-1"></i></a> -->
          </div>
        </div>
      </div>

      <!-- 12. Virgo Laminates -->
      <div class="col-6 col-md-4 col-lg-2 brand_item" data-category="laminates">
        <div class="brands_second_section_card bg-white rounded-4 p-3 text-center h-100 d-flex flex-column align-items-center justify-content-between shadow-sm border">
          <div class="brands_second_section_logo_box mb-2">
            <img src="./assets/img/virgo.png" alt="Virgo Laminates" class="img-fluid">
          </div>
          <div>
            <h6 class="brands_second_section_title fw-bold mb-1">Virgo Laminates</h6>
            <p class="brands_second_section_category text-muted small mb-2">Laminates</p>
            <!-- <a href="#" class="brands_second_section_link text-gold fw-bold text-decoration-none extra-small">View Products <i class="fas fa-arrow-right ms-1"></i></a> -->
          </div>
        </div>
      </div>

      <!-- 13. Duro -->
      <div class="col-6 col-md-4 col-lg-2 brand_item" data-category="plywood">
        <div class="brands_second_section_card bg-white rounded-4 p-3 text-center h-100 d-flex flex-column align-items-center justify-content-between shadow-sm border">
          <div class="brands_second_section_logo_box mb-2">
            <img src="./assets/img/duro.png" alt="Duro" class="img-fluid">
          </div>
          <div>
            <h6 class="brands_second_section_title fw-bold mb-1">Duro</h6>
            <p class="brands_second_section_category text-muted small mb-2">Plywood & Boards</p>
            <!-- <a href="#" class="brands_second_section_link text-gold fw-bold text-decoration-none extra-small">View Products <i class="fas fa-arrow-right ms-1"></i></a> -->
          </div>
        </div>
      </div>

      <!-- 14. Kitply -->
      <div class="col-6 col-md-4 col-lg-2 brand_item" data-category="plywood">
        <div class="brands_second_section_card bg-white rounded-4 p-3 text-center h-100 d-flex flex-column align-items-center justify-content-between shadow-sm border">
          <div class="brands_second_section_logo_box mb-2">
            <img src="./assets/img/kitply.png" alt="Kitply" class="img-fluid">
          </div>
          <div>
            <h6 class="brands_second_section_title fw-bold mb-1">Kitply</h6>
            <p class="brands_second_section_category text-muted small mb-2">Plywood & Boards</p>
            <!-- <a href="#" class="brands_second_section_link text-gold fw-bold text-decoration-none extra-small">View Products <i class="fas fa-arrow-right ms-1"></i></a> -->
          </div>
        </div>
      </div>

      <!-- 15. Bison Panel -->
      <div class="col-6 col-md-4 col-lg-2 brand_item" data-category="panels plywood">
        <div class="brands_second_section_card bg-white rounded-4 p-3 text-center h-100 d-flex flex-column align-items-center justify-content-between shadow-sm border">
          <div class="brands_second_section_logo_box mb-2">
            <img src="./assets/img/bison.png" alt="Bison Panel" class="img-fluid">
          </div>
          <div>
            <h6 class="brands_second_section_title fw-bold mb-1">Bison Panel</h6>
            <p class="brands_second_section_category text-muted small mb-2">Plywood & Boards</p>
            <!-- <a href="#" class="brands_second_section_link text-gold fw-bold text-decoration-none extra-small">View Products <i class="fas fa-arrow-right ms-1"></i></a> -->
          </div>
        </div>
      </div>

      <!-- 16. Euro Pratik -->
      <div class="col-6 col-md-4 col-lg-2 brand_item" data-category="panels">
        <div class="brands_second_section_card bg-white rounded-4 p-3 text-center h-100 d-flex flex-column align-items-center justify-content-between shadow-sm border">
          <div class="brands_second_section_logo_box mb-2">
            <img src="./assets/img/euro-pratik.png" alt="Euro Pratik" class="img-fluid">
          </div>
          <div>
            <h6 class="brands_second_section_title fw-bold mb-1">Euro Pratik</h6>
            <p class="brands_second_section_category text-muted small mb-2">Decorative Panels</p>
            <!-- <a href="#" class="brands_second_section_link text-gold fw-bold text-decoration-none extra-small">View Products <i class="fas fa-arrow-right ms-1"></i></a> -->
          </div>
        </div>
      </div>

      <!-- 17. Alstone -->
      <div class="col-6 col-md-4 col-lg-2 brand_item" data-category="acp">
        <div class="brands_second_section_card bg-white rounded-4 p-3 text-center h-100 d-flex flex-column align-items-center justify-content-between shadow-sm border">
          <div class="brands_second_section_logo_box mb-2">
            <img src="./assets/img/alstone.png" alt="Alstone" class="img-fluid">
          </div>
          <div>
            <h6 class="brands_second_section_title fw-bold mb-1">Alstone</h6>
            <p class="brands_second_section_category text-muted small mb-2">ACP Sheets</p>
            <!-- <a href="#" class="brands_second_section_link text-gold fw-bold text-decoration-none extra-small">View Products <i class="fas fa-arrow-right ms-1"></i></a> -->
          </div>
        </div>
      </div>

      <!-- 18. Aica Laminates -->
      <div class="col-6 col-md-4 col-lg-2 brand_item" data-category="laminates">
        <div class="brands_second_section_card bg-white rounded-4 p-3 text-center h-100 d-flex flex-column align-items-center justify-content-between shadow-sm border">
          <div class="brands_second_section_logo_box mb-2">
            <img src="./assets/img/alca.png" alt="Aica Laminates" class="img-fluid">
          </div>
          <div>
            <h6 class="brands_second_section_title fw-bold mb-1">Aica Laminates</h6>
            <p class="brands_second_section_category text-muted small mb-2">Laminates</p>
            <!-- <a href="#" class="brands_second_section_link text-gold fw-bold text-decoration-none extra-small">View Products <i class="fas fa-arrow-right ms-1"></i></a> -->
          </div>
        </div>
      </div>

    </div>

  </div>
</section>

<div class="modal fade" id="brandsMobileFilterModal" tabindex="-1" aria-labelledby="brandsMobileFilterModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content brands_second_section_mobile_modal">
      <div class="modal-header border-0">
        <h5 class="modal-title fw-bold" id="brandsMobileFilterModalLabel">Select Brand Category</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body pt-0">
        <div class="d-grid gap-2">
          <button class="brands_second_section_filter_btn active w-100 text-start" data-filter="all" data-bs-dismiss="modal">All Brands</button>
          <button class="brands_second_section_filter_btn w-100 text-start" data-filter="plywood" data-bs-dismiss="modal">Plywood</button>
          <button class="brands_second_section_filter_btn w-100 text-start" data-filter="laminates" data-bs-dismiss="modal">Laminates</button>
          <button class="brands_second_section_filter_btn w-100 text-start" data-filter="glass" data-bs-dismiss="modal">Glass</button>
          <button class="brands_second_section_filter_btn w-100 text-start" data-filter="hardware" data-bs-dismiss="modal">Hardware</button>
          <button class="brands_second_section_filter_btn w-100 text-start" data-filter="panels" data-bs-dismiss="modal">Panels</button>
          <button class="brands_second_section_filter_btn w-100 text-start" data-filter="acp" data-bs-dismiss="modal">ACP & Sheets</button>
          <button class="brands_second_section_filter_btn w-100 text-start" data-filter="doors" data-bs-dismiss="modal">Doors</button>
          <button class="brands_second_section_filter_btn w-100 text-start" data-filter="modular" data-bs-dismiss="modal">Modular Solutions</button>
        </div>
      </div>
    </div>
  </div>
</div>



<!-- ===================================================
     BRANDS THIRD SECTION (Why Choose Our Brands Banner)
=================================================== -->
<section class="brands_third_section py-4">
  <div class="container">
    <div class="brands_third_section_box rounded-4 p-4 text-white text-center shadow-sm">
      
      <!-- Subtitle & Title -->
      <span class="brands_third_section_subtitle text-uppercase fw-bold text-gold d-block mb-1">Why Choose Our Brands?</span>
      <h2 class="brands_third_section_title fw-bold text-white mb-4">Quality You Can Trust</h2>

      <!-- 6 Features Grid -->
      <div class="row g-3 g-lg-0 align-items-center justify-content-center">
        
        <!-- Feature 1 -->
        <div class="col-6 col-md-4 col-lg">
          <div class="brands_third_section_item px-2">
            <div class="brands_third_section_icon mb-2"><i class="fas fa-certificate"></i></div>
            <span class="d-block fw-bold small text-white lh-sm">100%</span>
            <span class="d-block small text-light opacity-90 lh-sm">Genuine Products</span>
          </div>
        </div>

        <div class="brands_third_section_divider d-none d-lg-block"></div>

        <!-- Feature 2 -->
        <div class="col-6 col-md-4 col-lg">
          <div class="brands_third_section_item px-2">
            <div class="brands_third_section_icon mb-2"><i class="fas fa-shield-alt"></i></div>
            <span class="d-block fw-bold small text-white lh-sm">Trusted</span>
            <span class="d-block small text-light opacity-90 lh-sm">Brand Partners</span>
          </div>
        </div>

        <div class="brands_third_section_divider d-none d-lg-block"></div>

        <!-- Feature 3 -->
        <div class="col-6 col-md-4 col-lg">
          <div class="brands_third_section_item px-2">
            <div class="brands_third_section_icon mb-2"><i class="fas fa-award"></i></div>
            <span class="d-block fw-bold small text-white lh-sm">Best Quality</span>
            <span class="d-block small text-light opacity-90 lh-sm">Assurance</span>
          </div>
        </div>

        <div class="brands_third_section_divider d-none d-lg-block"></div>

        <!-- Feature 4 -->
        <div class="col-6 col-md-4 col-lg">
          <div class="brands_third_section_item px-2">
            <div class="brands_third_section_icon mb-2"><i class="fas fa-tag"></i></div>
            <span class="d-block fw-bold small text-white lh-sm">Competitive</span>
            <span class="d-block small text-light opacity-90 lh-sm">Pricing</span>
          </div>
        </div>

        <div class="brands_third_section_divider d-none d-lg-block"></div>

        <!-- Feature 5 -->
        <div class="col-6 col-md-4 col-lg">
          <div class="brands_third_section_item px-2">
            <div class="brands_third_section_icon mb-2"><i class="fas fa-shipping-fast"></i></div>
            <span class="d-block fw-bold small text-white lh-sm">Timely</span>
            <span class="d-block small text-light opacity-90 lh-sm">Delivery</span>
          </div>
        </div>

        <div class="brands_third_section_divider d-none d-lg-block"></div>

        <!-- Feature 6 -->
        <div class="col-6 col-md-4 col-lg">
          <div class="brands_third_section_item px-2">
            <div class="brands_third_section_icon mb-2"><i class="fas fa-headset"></i></div>
            <span class="d-block fw-bold small text-white lh-sm">Expert</span>
            <span class="d-block small text-light opacity-90 lh-sm">Support</span>
          </div>
        </div>

      </div>

    </div>
  </div>
</section>


<!-- ===================================================
     BRANDS FOURTH SECTION (Featured Collections)
=================================================== -->
<section class="brands_fourth_section py-5">
  <div class="container pb-lg-3">
    
    <!-- Title Area -->
    <div class="text-center mb-4">
      <span class="brands_fourth_section_subtitle text-uppercase fw-bold text-gold d-block mb-1">Featured Collections</span>
      <h2 class="brands_fourth_section_heading fw-bold mb-2">Explore The Best From Top Brands</h2>
      <div class="brands_fourth_section_line_dec mx-auto"></div>
    </div>

    <!-- 4 Cards Grid -->
    <div class="row g-3 g-md-4 pt-3">
      
      <!-- Card 1: Premium Plywood -->
      <div class="col-12 col-sm-6 col-lg-3">
        <a href="#" class="text-decoration-none">
          <div class="brands_fourth_section_card rounded-4 overflow-hidden position-relative shadow-sm">
            <img src="plywood_bg.jpg" alt="Premium Plywood" class="w-100 h-100 object-fit-cover position-absolute top-0 start-0">
            <div class="brands_fourth_section_overlay position-absolute top-0 start-0 w-100 h-100"></div>
            
            <div class="brands_fourth_section_content position-relative z-2 p-3 p-xl-4 d-flex flex-column justify-content-end h-100">
              <h5 class="brands_fourth_section_card_title text-white fw-bold mb-1">Premium Plywood</h5>
              <p class="brands_fourth_section_card_desc text-light opacity-85 extra-small mb-3">Strong, Durable, Reliable.</p>
              <div class="brands_fourth_section_link text-gold fw-bold extra-small d-flex align-items-center gap-2">
                <span>Explore Now</span>
                <i class="fas fa-arrow-right"></i>
              </div>
            </div>
          </div>
        </a>
      </div>

      <!-- Card 2: Designer Laminates -->
      <div class="col-12 col-sm-6 col-lg-3">
        <a href="#" class="text-decoration-none">
          <div class="brands_fourth_section_card rounded-4 overflow-hidden position-relative shadow-sm">
            <img src="laminates_bg.jpg" alt="Designer Laminates" class="w-100 h-100 object-fit-cover position-absolute top-0 start-0">
            <div class="brands_fourth_section_overlay position-absolute top-0 start-0 w-100 h-100"></div>
            
            <div class="brands_fourth_section_content position-relative z-2 p-3 p-xl-4 d-flex flex-column justify-content-end h-100">
              <h5 class="brands_fourth_section_card_title text-white fw-bold mb-1">Designer Laminates</h5>
              <p class="brands_fourth_section_card_desc text-light opacity-85 extra-small mb-3">Beautiful Surfaces, Endless Choices.</p>
              <div class="brands_fourth_section_link text-gold fw-bold extra-small d-flex align-items-center gap-2">
                <span>Explore Now</span>
                <i class="fas fa-arrow-right"></i>
              </div>
            </div>
          </div>
        </a>
      </div>

      <!-- Card 3: Toughened Glass -->
      <div class="col-12 col-sm-6 col-lg-3">
        <a href="#" class="text-decoration-none">
          <div class="brands_fourth_section_card rounded-4 overflow-hidden position-relative shadow-sm">
            <img src="glass_bg.jpg" alt="Toughened Glass" class="w-100 h-100 object-fit-cover position-absolute top-0 start-0">
            <div class="brands_fourth_section_overlay position-absolute top-0 start-0 w-100 h-100"></div>
            
            <div class="brands_fourth_section_content position-relative z-2 p-3 p-xl-4 d-flex flex-column justify-content-end h-100">
              <h5 class="brands_fourth_section_card_title text-white fw-bold mb-1">Toughened Glass</h5>
              <p class="brands_fourth_section_card_desc text-light opacity-85 extra-small mb-3">Strength with Style & Safety.</p>
              <div class="brands_fourth_section_link text-gold fw-bold extra-small d-flex align-items-center gap-2">
                <span>Explore Now</span>
                <i class="fas fa-arrow-right"></i>
              </div>
            </div>
          </div>
        </a>
      </div>

      <!-- Card 4: Modular Solutions -->
      <div class="col-12 col-sm-6 col-lg-3">
        <a href="#" class="text-decoration-none">
          <div class="brands_fourth_section_card rounded-4 overflow-hidden position-relative shadow-sm">
            <img src="modular_bg.jpg" alt="Modular Solutions" class="w-100 h-100 object-fit-cover position-absolute top-0 start-0">
            <div class="brands_fourth_section_overlay position-absolute top-0 start-0 w-100 h-100"></div>
            
            <div class="brands_fourth_section_content position-relative z-2 p-3 p-xl-4 d-flex flex-column justify-content-end h-100">
              <h5 class="brands_fourth_section_card_title text-white fw-bold mb-1">Modular Solutions</h5>
              <p class="brands_fourth_section_card_desc text-light opacity-85 extra-small mb-3">Stylish, Functional, Premium.</p>
              <div class="brands_fourth_section_link text-gold fw-bold extra-small d-flex align-items-center gap-2">
                <span>Explore Now</span>
                <i class="fas fa-arrow-right"></i>
              </div>
            </div>
          </div>
        </a>
      </div>

    </div>

  </div>
</section>


<?php include 'about_footer.php'; ?>
