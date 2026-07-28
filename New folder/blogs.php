<?php include  'about_navbar.php'; ?>

<!-- ===================================================
     CONTACT FIRST SECTION (Hero Banner)
=================================================== -->
<section class="about_first_section position-relative overflow-hidden">
    <div class="container h-100">
        <div class="row h-100 align-items-center position-relative z-2">
            <div class="col-12 col-md-8 col-lg-6 py-5">

                <!-- Subtitle -->
                <span class="about_first_section_subtitle text-uppercase fw-semibold mb-2 d-block">Blogs US</span>

                <!-- Main Heading -->
                <h1 class="about_first_section_title text-white fw-bold mb-3">
                    Lorem ipsum
                </h1>

                <!-- Paragraph Text -->
                <p class="about_first_section_desc text-light opacity-75 mb-4">
                    dolor sit amet consectetur adipisicing elit. Quibusdam libero obcaecati, veniam ad distinctio fuga odit nesciunt soluta, totam maxime mollitia aliquid esse molestias ullam eaque dicta, excepturi accusamus quia? </p>

                <!-- Breadcrumb Links -->
                <div class="about_first_section_breadcrumb d-flex align-items-center gap-2 fs-6">
                    <a href="index.html" class="text-white text-decoration-none">Home</a>
                    <span class="text-white opacity-50">&gt;</span>
                    <span class="about_first_section_active_page fw-semibold">Blogs</span>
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
     BLOGS FIRST SECTION (Blog Listing & Sidebar)
=================================================== -->
<section class="blogs_first_section py-5">
  <div class="container py-lg-2">
    
    <div class="row g-4">
      
      <!-- ================= LEFT COLUMN: MAIN BLOG GRID ================= -->
      <div class="col-12 col-lg-8">
        
        <!-- Top Toolbar (Showing Results & Sorting Dropdown) -->
        <div class="d-flex flex-wrap align-items-center justify-content-between mb-4 gap-2">
          <p class="blogs_first_section_results_text text-muted mb-0 extra-small fw-medium">
            Showing <span class="text-dark fw-bold">1-9</span> of <span class="text-dark fw-bold">45</span> results
          </p>
          <div class="blogs_first_section_sort_wrapper">
            <select class="form-select blogs_first_section_sort_select extra-small">
              <option selected>Latest First</option>
              <option value="oldest">Oldest First</option>
              <option value="popular">Most Popular</option>
            </select>
          </div>
        </div>

        <!-- Blog Cards Grid (3x3 Layout) -->
        <div class="row g-3 g-md-4">
          
          <!-- Blog Card 1 -->
          <div class="col-12 col-md-4">
            <div class="blogs_first_section_card bg-white rounded-4 overflow-hidden h-100 shadow-sm border d-flex flex-column justify-content-between">
              <div>
                <div class="blogs_first_section_img_box position-relative overflow-hidden">
                  <img src="blog_plywood.jpg" alt="Choosing the Right Plywood" class="w-100 h-100 object-fit-cover">
                  <span class="blogs_first_section_badge position-absolute top-0 start-0 m-3 px-2 py-1 rounded-2 text-white extra-small">Plywood</span>
                </div>
                <div class="blogs_first_section_card_body p-3">
                  <div class="d-flex align-items-center gap-3 text-muted extra-small mb-2">
                    <span><i class="far fa-clock me-1 text-gold"></i> 21 May 2024</span>
                    <span><i class="far fa-hourglass me-1 text-gold"></i> 5 min read</span>
                  </div>
                  <h6 class="blogs_first_section_card_title fw-bold text-dark mb-2">Choosing the Right Plywood for Your Home Interiors</h6>
                  <p class="blogs_first_section_card_desc text-muted extra-small mb-0">
                    A complete guide to plywood types, grades and uses to help you make the best choice for your interiors.
                  </p>
                </div>
              </div>
              <div class="p-3 pt-0">
                <a href="#" class="blogs_first_section_readmore text-gold fw-bold text-decoration-none extra-small">Read More <i class="fas fa-arrow-right ms-1"></i></a>
              </div>
            </div>
          </div>

          <!-- Blog Card 2 -->
          <div class="col-12 col-md-4">
            <div class="blogs_first_section_card bg-white rounded-4 overflow-hidden h-100 shadow-sm border d-flex flex-column justify-content-between">
              <div>
                <div class="blogs_first_section_img_box position-relative overflow-hidden">
                  <img src="blog_laminates.jpg" alt="Best Laminates" class="w-100 h-100 object-fit-cover">
                  <span class="blogs_first_section_badge position-absolute top-0 start-0 m-3 px-2 py-1 rounded-2 text-white extra-small">Laminates</span>
                </div>
                <div class="blogs_first_section_card_body p-3">
                  <div class="d-flex align-items-center gap-3 text-muted extra-small mb-2">
                    <span><i class="far fa-clock me-1 text-gold"></i> 18 May 2024</span>
                    <span><i class="far fa-hourglass me-1 text-gold"></i> 4 min read</span>
                  </div>
                  <h6 class="blogs_first_section_card_title fw-bold text-dark mb-2">Best Laminates for Modern Interior Designs</h6>
                  <p class="blogs_first_section_card_desc text-muted extra-small mb-0">
                    Explore the latest laminate trends, finishes and textures that add style and durability to your spaces.
                  </p>
                </div>
              </div>
              <div class="p-3 pt-0">
                <a href="#" class="blogs_first_section_readmore text-gold fw-bold text-decoration-none extra-small">Read More <i class="fas fa-arrow-right ms-1"></i></a>
              </div>
            </div>
          </div>

          <!-- Blog Card 3 -->
          <div class="col-12 col-md-4">
            <div class="blogs_first_section_card bg-white rounded-4 overflow-hidden h-100 shadow-sm border d-flex flex-column justify-content-between">
              <div>
                <div class="blogs_first_section_img_box position-relative overflow-hidden">
                  <img src="blog_glass.jpg" alt="Types of Glass" class="w-100 h-100 object-fit-cover">
                  <span class="blogs_first_section_badge position-absolute top-0 start-0 m-3 px-2 py-1 rounded-2 text-white extra-small">Glass</span>
                </div>
                <div class="blogs_first_section_card_body p-3">
                  <div class="d-flex align-items-center gap-3 text-muted extra-small mb-2">
                    <span><i class="far fa-clock me-1 text-gold"></i> 15 May 2024</span>
                    <span><i class="far fa-hourglass me-1 text-gold"></i> 6 min read</span>
                  </div>
                  <h6 class="blogs_first_section_card_title fw-bold text-dark mb-2">Types of Glass Used in Interiors & Their Benefits</h6>
                  <p class="blogs_first_section_card_desc text-muted extra-small mb-0">
                    Understand different types of glass and how they enhance aesthetics, safety and functionality.
                  </p>
                </div>
              </div>
              <div class="p-3 pt-0">
                <a href="#" class="blogs_first_section_readmore text-gold fw-bold text-decoration-none extra-small">Read More <i class="fas fa-arrow-right ms-1"></i></a>
              </div>
            </div>
          </div>

          <!-- Blog Card 4 -->
          <div class="col-12 col-md-4">
            <div class="blogs_first_section_card bg-white rounded-4 overflow-hidden h-100 shadow-sm border d-flex flex-column justify-content-between">
              <div>
                <div class="blogs_first_section_img_box position-relative overflow-hidden">
                  <img src="blog_kitchen.jpg" alt="Modular Kitchen" class="w-100 h-100 object-fit-cover">
                  <span class="blogs_first_section_badge position-absolute top-0 start-0 m-3 px-2 py-1 rounded-2 text-white extra-small">Modular Kitchen</span>
                </div>
                <div class="blogs_first_section_card_body p-3">
                  <div class="d-flex align-items-center gap-3 text-muted extra-small mb-2">
                    <span><i class="far fa-clock me-1 text-gold"></i> 12 May 2024</span>
                    <span><i class="far fa-hourglass me-1 text-gold"></i> 5 min read</span>
                  </div>
                  <h6 class="blogs_first_section_card_title fw-bold text-dark mb-2">Modular Kitchen - Style Meets Functionality</h6>
                  <p class="blogs_first_section_card_desc text-muted extra-small mb-0">
                    Everything you need to know about modular kitchens, materials, layouts and latest design ideas.
                  </p>
                </div>
              </div>
              <div class="p-3 pt-0">
                <a href="#" class="blogs_first_section_readmore text-gold fw-bold text-decoration-none extra-small">Read More <i class="fas fa-arrow-right ms-1"></i></a>
              </div>
            </div>
          </div>

          <!-- Blog Card 5 -->
          <div class="col-12 col-md-4">
            <div class="blogs_first_section_card bg-white rounded-4 overflow-hidden h-100 shadow-sm border d-flex flex-column justify-content-between">
              <div>
                <div class="blogs_first_section_img_box position-relative overflow-hidden">
                  <img src="blog_hardware.jpg" alt="Essential Hardware" class="w-100 h-100 object-fit-cover">
                  <span class="blogs_first_section_badge position-absolute top-0 start-0 m-3 px-2 py-1 rounded-2 text-white extra-small">Hardware</span>
                </div>
                <div class="blogs_first_section_card_body p-3">
                  <div class="d-flex align-items-center gap-3 text-muted extra-small mb-2">
                    <span><i class="far fa-clock me-1 text-gold"></i> 10 May 2024</span>
                    <span><i class="far fa-hourglass me-1 text-gold"></i> 4 min read</span>
                  </div>
                  <h6 class="blogs_first_section_card_title fw-bold text-dark mb-2">Essential Hardware for Your Furniture</h6>
                  <p class="blogs_first_section_card_desc text-muted extra-small mb-0">
                    A guide to choosing the right fittings and hardware for long-lasting and smooth functioning furniture.
                  </p>
                </div>
              </div>
              <div class="p-3 pt-0">
                <a href="#" class="blogs_first_section_readmore text-gold fw-bold text-decoration-none extra-small">Read More <i class="fas fa-arrow-right ms-1"></i></a>
              </div>
            </div>
          </div>

          <!-- Blog Card 6 -->
          <div class="col-12 col-md-4">
            <div class="blogs_first_section_card bg-white rounded-4 overflow-hidden h-100 shadow-sm border d-flex flex-column justify-content-between">
              <div>
                <div class="blogs_first_section_img_box position-relative overflow-hidden">
                  <img src="blog_doors.jpg" alt="Perfect Door" class="w-100 h-100 object-fit-cover">
                  <span class="blogs_first_section_badge position-absolute top-0 start-0 m-3 px-2 py-1 rounded-2 text-white extra-small">Doors</span>
                </div>
                <div class="blogs_first_section_card_body p-3">
                  <div class="d-flex align-items-center gap-3 text-muted extra-small mb-2">
                    <span><i class="far fa-clock me-1 text-gold"></i> 08 May 2024</span>
                    <span><i class="far fa-hourglass me-1 text-gold"></i> 4 min read</span>
                  </div>
                  <h6 class="blogs_first_section_card_title fw-bold text-dark mb-2">How to Choose the Perfect Door for Your Home</h6>
                  <p class="blogs_first_section_card_desc text-muted extra-small mb-0">
                    Explore different door types, materials and finishes to find the perfect match for your interiors.
                  </p>
                </div>
              </div>
              <div class="p-3 pt-0">
                <a href="#" class="blogs_first_section_readmore text-gold fw-bold text-decoration-none extra-small">Read More <i class="fas fa-arrow-right ms-1"></i></a>
              </div>
            </div>
          </div>

          <!-- Blog Card 7 -->
          <div class="col-12 col-md-4">
            <div class="blogs_first_section_card bg-white rounded-4 overflow-hidden h-100 shadow-sm border d-flex flex-column justify-content-between">
              <div>
                <div class="blogs_first_section_img_box position-relative overflow-hidden">
                  <img src="blog_veneers.jpg" alt="Natural Veneers" class="w-100 h-100 object-fit-cover">
                  <span class="blogs_first_section_badge position-absolute top-0 start-0 m-3 px-2 py-1 rounded-2 text-white extra-small">Veneers</span>
                </div>
                <div class="blogs_first_section_card_body p-3">
                  <div class="d-flex align-items-center gap-3 text-muted extra-small mb-2">
                    <span><i class="far fa-clock me-1 text-gold"></i> 05 May 2024</span>
                    <span><i class="far fa-hourglass me-1 text-gold"></i> 4 min read</span>
                  </div>
                  <h6 class="blogs_first_section_card_title fw-bold text-dark mb-2">Natural Veneers: Bring Nature Into Your Home</h6>
                  <p class="blogs_first_section_card_desc text-muted extra-small mb-0">
                    Add warmth and luxury to your interiors with natural wood veneers. Types, uses and maintenance tips.
                  </p>
                </div>
              </div>
              <div class="p-3 pt-0">
                <a href="#" class="blogs_first_section_readmore text-gold fw-bold text-decoration-none extra-small">Read More <i class="fas fa-arrow-right ms-1"></i></a>
              </div>
            </div>
          </div>

          <!-- Blog Card 8 -->
          <div class="col-12 col-md-4">
            <div class="blogs_first_section_card bg-white rounded-4 overflow-hidden h-100 shadow-sm border d-flex flex-column justify-content-between">
              <div>
                <div class="blogs_first_section_img_box position-relative overflow-hidden">
                  <img src="blog_acp.jpg" alt="ACP Sheets" class="w-100 h-100 object-fit-cover">
                  <span class="blogs_first_section_badge position-absolute top-0 start-0 m-3 px-2 py-1 rounded-2 text-white extra-small">ACP Sheets</span>
                </div>
                <div class="blogs_first_section_card_body p-3">
                  <div class="d-flex align-items-center gap-3 text-muted extra-small mb-2">
                    <span><i class="far fa-clock me-1 text-gold"></i> 03 May 2024</span>
                    <span><i class="far fa-hourglass me-1 text-gold"></i> 5 min read</span>
                  </div>
                  <h6 class="blogs_first_section_card_title fw-bold text-dark mb-2">ACP Sheets for Exterior Design - Durable & Stylish</h6>
                  <p class="blogs_first_section_card_desc text-muted extra-small mb-0">
                    Why ACP sheets are the ideal choice for modern exterior cladding and architectural applications.
                  </p>
                </div>
              </div>
              <div class="p-3 pt-0">
                <a href="#" class="blogs_first_section_readmore text-gold fw-bold text-decoration-none extra-small">Read More <i class="fas fa-arrow-right ms-1"></i></a>
              </div>
            </div>
          </div>

          <!-- Blog Card 9 -->
          <div class="col-12 col-md-4">
            <div class="blogs_first_section_card bg-white rounded-4 overflow-hidden h-100 shadow-sm border d-flex flex-column justify-content-between">
              <div>
                <div class="blogs_first_section_img_box position-relative overflow-hidden">
                  <img src="blog_tv_unit.jpg" alt="Top 10 TV Unit Designs" class="w-100 h-100 object-fit-cover">
                  <span class="blogs_first_section_badge position-absolute top-0 start-0 m-3 px-2 py-1 rounded-2 text-white extra-small">Design Ideas</span>
                </div>
                <div class="blogs_first_section_card_body p-3">
                  <div class="d-flex align-items-center gap-3 text-muted extra-small mb-2">
                    <span><i class="far fa-clock me-1 text-gold"></i> 01 May 2024</span>
                    <span><i class="far fa-hourglass me-1 text-gold"></i> 6 min read</span>
                  </div>
                  <h6 class="blogs_first_section_card_title fw-bold text-dark mb-2">Top 10 TV Unit Designs for Your Living Room</h6>
                  <p class="blogs_first_section_card_desc text-muted extra-small mb-0">
                    Creative and space-saving TV unit design ideas that elevate the look of your living room.
                  </p>
                </div>
              </div>
              <div class="p-3 pt-0">
                <a href="#" class="blogs_first_section_readmore text-gold fw-bold text-decoration-none extra-small">Read More <i class="fas fa-arrow-right ms-1"></i></a>
              </div>
            </div>
          </div>

        </div>

        <!-- Pagination Bar -->
        <div class="d-flex align-items-center justify-content-center gap-2 mt-5 blogs_first_section_pagination">
          <a href="#" class="blogs_first_section_page_link active rounded-2">1</a>
          <a href="#" class="blogs_first_section_page_link bg-white border rounded-2">2</a>
          <a href="#" class="blogs_first_section_page_link bg-white border rounded-2">3</a>
          <a href="#" class="blogs_first_section_page_link bg-white border rounded-2">4</a>
          <span class="blogs_first_section_page_link bg-white border rounded-2 text-muted">...</span>
          <a href="#" class="blogs_first_section_page_link bg-white border rounded-2">5</a>
          <a href="#" class="blogs_first_section_page_link bg-white border rounded-2"><i class="fas fa-arrow-right extra-small"></i></a>
        </div>

      </div>

      <!-- ================= RIGHT COLUMN: SIDEBAR ================= -->
      <div class="col-12 col-lg-4">
        
        <!-- Search Input Box -->
        <div class="blogs_first_section_search_box mb-4">
          <div class="input-group">
            <input type="text" class="form-select blogs_first_section_search_input bg-white" placeholder="Search blogs...">
            <button class="btn blogs_first_section_search_btn" type="button">
              <i class="fas fa-search"></i>
            </button>
          </div>
        </div>

        <!-- Categories Sidebar Card -->
        <div class="blogs_first_section_sidebar_card bg-white rounded-4 p-4 mb-4 border shadow-sm">
          <h5 class="blogs_first_section_sidebar_title fw-bold mb-3">Categories</h5>
          
          <ul class="list-unstyled mb-0 d-flex flex-column gap-2 blogs_first_section_category_list">
            <li class="d-flex align-items-center justify-content-between py-1">
              <a href="#" class="d-flex align-items-center gap-2 text-decoration-none text-dark extra-small">
                <i class="fas fa-layer-group text-gold"></i>
                <span>Plywood</span>
              </a>
              <span class="text-muted extra-small">12</span>
            </li>
            <li class="d-flex align-items-center justify-content-between py-1">
              <a href="#" class="d-flex align-items-center gap-2 text-decoration-none text-dark extra-small">
                <i class="fas fa-th text-gold"></i>
                <span>Laminates</span>
              </a>
              <span class="text-muted extra-small">10</span>
            </li>
            <li class="d-flex align-items-center justify-content-between py-1">
              <a href="#" class="d-flex align-items-center gap-2 text-decoration-none text-dark extra-small">
                <i class="fas fa-square text-gold"></i>
                <span>Glass</span>
              </a>
              <span class="text-muted extra-small">08</span>
            </li>
            <li class="d-flex align-items-center justify-content-between py-1">
              <a href="#" class="d-flex align-items-center gap-2 text-decoration-none text-dark extra-small">
                <i class="fas fa-utensils text-gold"></i>
                <span>Modular Kitchen</span>
              </a>
              <span class="text-muted extra-small">06</span>
            </li>
            <li class="d-flex align-items-center justify-content-between py-1">
              <a href="#" class="d-flex align-items-center gap-2 text-decoration-none text-dark extra-small">
                <i class="fas fa-tools text-gold"></i>
                <span>Hardware</span>
              </a>
              <span class="text-muted extra-small">07</span>
            </li>
            <li class="d-flex align-items-center justify-content-between py-1">
              <a href="#" class="d-flex align-items-center gap-2 text-decoration-none text-dark extra-small">
                <i class="fas fa-door-closed text-gold"></i>
                <span>Doors</span>
              </a>
              <span class="text-muted extra-small">05</span>
            </li>
            <li class="d-flex align-items-center justify-content-between py-1">
              <a href="#" class="d-flex align-items-center gap-2 text-decoration-none text-dark extra-small">
                <i class="fas fa-scroll text-gold"></i>
                <span>Veneers</span>
              </a>
              <span class="text-muted extra-small">04</span>
            </li>
            <li class="d-flex align-items-center justify-content-between py-1">
              <a href="#" class="d-flex align-items-center gap-2 text-decoration-none text-dark extra-small">
                <i class="fas fa-building text-gold"></i>
                <span>ACP Sheets</span>
              </a>
              <span class="text-muted extra-small">05</span>
            </li>
            <li class="d-flex align-items-center justify-content-between py-1">
              <a href="#" class="d-flex align-items-center gap-2 text-decoration-none text-dark extra-small">
                <i class="fas fa-lightbulb text-gold"></i>
                <span>Design Ideas</span>
              </a>
              <span class="text-muted extra-small">09</span>
            </li>
            <li class="d-flex align-items-center justify-content-between py-1">
              <a href="#" class="d-flex align-items-center gap-2 text-decoration-none text-dark extra-small">
                <i class="fas fa-wrench text-gold"></i>
                <span>Maintenance Tips</span>
              </a>
              <span class="text-muted extra-small">07</span>
            </li>
          </ul>
        </div>

        <!-- Popular Posts Sidebar Card -->
        <div class="blogs_first_section_sidebar_card bg-white rounded-4 p-4 mb-4 border shadow-sm">
          <h5 class="blogs_first_section_sidebar_title fw-bold mb-3">Popular Posts</h5>
          
          <div class="d-flex flex-column gap-3 blogs_first_section_popular_list">
            
            <!-- Item 1 -->
            <a href="#" class="d-flex align-items-center gap-3 text-decoration-none group">
              <div class="blogs_first_section_pop_img rounded-3 overflow-hidden flex-shrink-0">
                <img src="pop_plywood.jpg" alt="Popular 1" class="w-100 h-100 object-fit-cover">
              </div>
              <div>
                <h6 class="blogs_first_section_pop_title text-dark fw-bold mb-1 extra-small lh-sm">How to Select the Best Plywood for Interiors</h6>
                <span class="blogs_first_section_pop_date text-muted extra-small">15 Apr 2024</span>
              </div>
            </a>

            <!-- Item 2 -->
            <a href="#" class="d-flex align-items-center gap-3 text-decoration-none group">
              <div class="blogs_first_section_pop_img rounded-3 overflow-hidden flex-shrink-0">
                <img src="pop_kitchen.jpg" alt="Popular 2" class="w-100 h-100 object-fit-cover">
              </div>
              <div>
                <h6 class="blogs_first_section_pop_title text-dark fw-bold mb-1 extra-small lh-sm">Modular Kitchen Materials - A Complete Guide</h6>
                <span class="blogs_first_section_pop_date text-muted extra-small">10 Apr 2024</span>
              </div>
            </a>

            <!-- Item 3 -->
            <a href="#" class="d-flex align-items-center gap-3 text-decoration-none group">
              <div class="blogs_first_section_pop_img rounded-3 overflow-hidden flex-shrink-0">
                <img src="pop_glass.jpg" alt="Popular 3" class="w-100 h-100 object-fit-cover">
              </div>
              <div>
                <h6 class="blogs_first_section_pop_title text-dark fw-bold mb-1 extra-small lh-sm">Toughened vs Laminated Glass: Which is Better?</h6>
                <span class="blogs_first_section_pop_date text-muted extra-small">08 Apr 2024</span>
              </div>
            </a>

            <!-- Item 4 -->
            <a href="#" class="d-flex align-items-center gap-3 text-decoration-none group">
              <div class="blogs_first_section_pop_img rounded-3 overflow-hidden flex-shrink-0">
                <img src="pop_door.jpg" alt="Popular 4" class="w-100 h-100 object-fit-cover">
              </div>
              <div>
                <h6 class="blogs_first_section_pop_title text-dark fw-bold mb-1 extra-small lh-sm">Main Door Design Ideas for a Grand Entrance</h6>
                <span class="blogs_first_section_pop_date text-muted extra-small">05 Apr 2024</span>
              </div>
            </a>

            <!-- Item 5 -->
            <a href="#" class="d-flex align-items-center gap-3 text-decoration-none group">
              <div class="blogs_first_section_pop_img rounded-3 overflow-hidden flex-shrink-0">
                <img src="pop_laminates.jpg" alt="Popular 5" class="w-100 h-100 object-fit-cover">
              </div>
              <div>
                <h6 class="blogs_first_section_pop_title text-dark fw-bold mb-1 extra-small lh-sm">Laminate Finishes That Are Trending in 2024</h6>
                <span class="blogs_first_section_pop_date text-muted extra-small">01 Apr 2024</span>
              </div>
            </a>

          </div>
        </div>

        <!-- Call to Action Promo Box (Dark Green) -->
        <div class="blogs_first_section_promo_box rounded-4 p-4 text-white position-relative shadow-sm">
          <div class="blogs_first_section_promo_icon mb-3">
            <i class="fas fa-drafting-compass"></i>
          </div>
          <h5 class="blogs_first_section_promo_title fw-bold mb-2">Need Expert Advice for Your Project?</h5>
          <p class="blogs_first_section_promo_desc opacity-85 extra-small mb-4">
            Our experts are here to help you choose the right materials.
          </p>
          <a href="#" class="btn blogs_first_section_promo_btn w-100 fw-bold rounded-3 extra-small">
            Talk To Expert <i class="fas fa-arrow-right ms-1"></i>
          </a>
        </div>

      </div>

    </div>

  </div>
</section>






<?php include 'about_footer.php'; ?>