<?php
include './db.connection/db_connection.php';

$service = isset($_GET['service']) ? trim($_GET['service']) : '';
$search = isset($_GET['q']) ? trim($_GET['q']) : '';
$sort = isset($_GET['sort']) ? trim($_GET['sort']) : 'latest';
$page = max(1, (int) ($_GET['page'] ?? 1));
$perPage = 9;
$offset = ($page - 1) * $perPage;

$allowedSorts = [
    'latest' => 'created_at DESC',
    'oldest' => 'created_at ASC',
    'popular' => 'created_at DESC',
];
$orderBy = $allowedSorts[$sort] ?? $allowedSorts['latest'];

$bindStatement = function ($stmt, $types, $values) {
    if ($types === '') {
        return;
    }
    $refs = [];
    $refs[] = $types;
    foreach ($values as $key => $value) {
        $refs[$key + 1] = &$values[$key];
    }
    call_user_func_array([$stmt, 'bind_param'], $refs);
};

$where = [];
$types = '';
$params = [];

if ($service !== '') {
    $where[] = 'TRIM(service) = ?';
    $types .= 's';
    $params[] = $service;
}

if ($search !== '') {
    $where[] = '(title LIKE ? OR TRIM(service) LIKE ? OR main_content LIKE ?)';
    $types .= 'sss';
    $like = '%' . $search . '%';
    $params[] = $like;
    $params[] = $like;
    $params[] = $like;
}

$whereSql = $where ? (' WHERE ' . implode(' AND ', $where)) : '';

$countSql = "SELECT COUNT(*) AS total FROM blogs" . $whereSql;
$countStmt = $conn->prepare($countSql);
if ($types !== '') {
    $bindStatement($countStmt, $types, $params);
}
$countStmt->execute();
$totalRows = (int) ($countStmt->get_result()->fetch_assoc()['total'] ?? 0);
$totalPages = max(1, (int) ceil($totalRows / $perPage));

$sql = "SELECT id, slug, title, main_content, main_image, created_at, service FROM blogs" . $whereSql . " ORDER BY {$orderBy} LIMIT ? OFFSET ?";
$stmt = $conn->prepare($sql);

if ($types !== '') {
    $bindTypes = $types . 'ii';
    $bindParams = array_merge($params, [$perPage, $offset]);
    $bindStatement($stmt, $bindTypes, $bindParams);
} else {
    $stmt->bind_param('ii', $perPage, $offset);
}
$stmt->execute();
$result = $stmt->get_result();

function blogs_active_service($value, $currentService) {
    return $value === $currentService ? 'active' : '';
}

$searchValue = htmlspecialchars($search);

$countsSql = "SELECT TRIM(service) AS service_name, COUNT(*) AS total FROM blogs WHERE service IS NOT NULL AND TRIM(service) <> '' GROUP BY TRIM(service) ORDER BY total DESC, service_name ASC";
$countsResult = $conn->query($countsSql);
$serviceCounts = [];
$serviceList = [];
if ($countsResult) {
    while ($countRow = $countsResult->fetch_assoc()) {
        $serviceName = trim($countRow['service_name']);
        if ($serviceName === '') {
            continue;
        }
        $serviceCounts[$serviceName] = (int) $countRow['total'];
        $serviceList[] = $serviceName;
    }
}

$allCount = array_sum($serviceCounts);
$serviceIcons = [
    'Plywood' => 'fas fa-layer-group',
    'Laminates' => 'fas fa-th',
    'Glass' => 'fas fa-square',
    'Modular Kitchen' => 'fas fa-utensils',
    'Hardware' => 'fas fa-tools',
    'Doors' => 'fas fa-door-closed',
    'Veneers' => 'fas fa-scroll',
    'ACP Sheets' => 'fas fa-building',
    'Design Ideas' => 'fas fa-lightbulb',
    'Maintenance Tips' => 'fas fa-wrench',
];
?>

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
                    <a href="index.php" class="text-white text-decoration-none">Home</a>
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
            Showing <span class="text-dark fw-bold"><?php echo $totalRows > 0 ? ($offset + 1) . '-' . min($offset + $perPage, $totalRows) : '0'; ?></span> of <span class="text-dark fw-bold"><?php echo $totalRows; ?></span> results
          </p>
          <div class="blogs_first_section_sort_wrapper">
            <form method="get" class="m-0">
              <?php if ($service !== ''): ?><input type="hidden" name="service" value="<?php echo htmlspecialchars($service); ?>"><?php endif; ?>
              <?php if ($search !== ''): ?><input type="hidden" name="q" value="<?php echo $searchValue; ?>"><?php endif; ?>
              <select name="sort" class="form-select blogs_first_section_sort_select extra-small" onchange="this.form.submit()">
                <option value="latest" <?php echo $sort === 'latest' ? 'selected' : ''; ?>>Latest First</option>
                <option value="oldest" <?php echo $sort === 'oldest' ? 'selected' : ''; ?>>Oldest First</option>
                <option value="popular" <?php echo $sort === 'popular' ? 'selected' : ''; ?>>Most Popular</option>
              </select>
            </form>
          </div>
        </div>

        <!-- Blog Cards Grid (3x3 Layout) -->
        <div class="row g-3 g-md-4">
          <?php if ($result && $result->num_rows > 0): ?>
            <?php while ($row = $result->fetch_assoc()): ?>
              <?php
                $image_path = !empty($row['main_image']) ? "admin/uploads/photos/" . htmlspecialchars($row['main_image']) : "./assets/img/4.png";
                $blog_link_val = !empty($row['slug']) ? urlencode($row['slug']) : $row['id'];
                $final_url = "fullblog.php?id=" . $blog_link_val;
                $formatted_date = !empty($row['created_at']) ? date("d M Y", strtotime($row['created_at'])) : '';
                $read_time = max(3, (int) ceil(str_word_count(strip_tags(html_entity_decode($row['main_content']))) / 180));
                $preview = substr(trim(strip_tags(html_entity_decode($row['main_content']))), 0, 120);
                $category = !empty($row['service']) ? $row['service'] : 'Blog';
              ?>
              <div class="col-12 col-md-4">
                <div class="blogs_first_section_card bg-white rounded-4 overflow-hidden h-100 shadow-sm border d-flex flex-column justify-content-between">
                  <div>
                    <div class="blogs_first_section_img_box position-relative overflow-hidden">
                      <img src="<?php echo $image_path; ?>" alt="<?php echo htmlspecialchars($row['title']); ?>" class="w-100 h-100 object-fit-cover">
                      <span class="blogs_first_section_badge position-absolute top-0 start-0 m-3 px-2 py-1 rounded-2 text-white extra-small"><?php echo htmlspecialchars($category); ?></span>
                    </div>
                    <div class="blogs_first_section_card_body p-3">
                      <div class="d-flex align-items-center gap-3 text-muted extra-small mb-2">
                        <span><i class="far fa-clock me-1 text-gold"></i> <?php echo htmlspecialchars($formatted_date); ?></span>
                        <span><i class="far fa-hourglass me-1 text-gold"></i> <?php echo $read_time; ?> min read</span>
                      </div>
                      <h6 class="blogs_first_section_card_title fw-bold text-dark mb-2"><?php echo htmlspecialchars($row['title']); ?></h6>
                      <p class="blogs_first_section_card_desc text-muted extra-small mb-0">
                        <?php echo htmlspecialchars($preview); ?>...
                      </p>
                    </div>
                  </div>
                  <div class="p-3 pt-0">
                    <a href="<?php echo $final_url; ?>" class="blogs_first_section_readmore text-gold fw-bold text-decoration-none extra-small">Read More <i class="fas fa-arrow-right ms-1"></i></a>
                  </div>
                </div>
              </div>
            <?php endwhile; ?>
          <?php else: ?>
            <div class="col-12">
              <div class="alert alert-light border text-center mb-0">No blog posts found.</div>
            </div>
          <?php endif; ?>

        </div>

        <!-- Pagination Bar -->
        <div class="d-flex align-items-center justify-content-center gap-2 mt-5 blogs_first_section_pagination flex-wrap">
          <?php
            $buildPageUrl = function ($targetPage) use ($service, $search, $sort) {
                $params = ['page' => $targetPage];
                if ($service !== '') {
                    $params['service'] = $service;
                }
                if ($search !== '') {
                    $params['q'] = $search;
                }
                if ($sort !== '' && $sort !== 'latest') {
                    $params['sort'] = $sort;
                } elseif ($sort === 'latest') {
                    $params['sort'] = 'latest';
                }
                return 'blogs.php?' . http_build_query($params);
            };
          ?>
          <a href="<?php echo $buildPageUrl(max(1, $page - 1)); ?>" class="blogs_first_section_page_link bg-white border rounded-2 <?php echo $page === 1 ? 'disabled' : ''; ?>">&larr;</a>
          <?php
            $start = max(1, $page - 2);
            $end = min($totalPages, $start + 4);
            if ($end - $start < 4) {
                $start = max(1, $end - 4);
            }
            for ($i = $start; $i <= $end; $i++):
          ?>
            <a href="<?php echo $buildPageUrl($i); ?>" class="blogs_first_section_page_link <?php echo $i === $page ? 'active rounded-2' : 'bg-white border rounded-2'; ?>"><?php echo $i; ?></a>
          <?php endfor; ?>
          <a href="<?php echo $buildPageUrl(min($totalPages, $page + 1)); ?>" class="blogs_first_section_page_link bg-white border rounded-2 <?php echo $page >= $totalPages ? 'disabled' : ''; ?>">&rarr;</a>
        </div>

      </div>

      <!-- ================= RIGHT COLUMN: SIDEBAR ================= -->
      <div class="col-12 col-lg-4">
        
        <!-- Search Input Box -->
          <div class="blogs_first_section_search_box mb-4">
          <div class="input-group">
            <input type="text" name="q" value="<?php echo $searchValue; ?>" list="blogServiceSuggestions" class="form-select blogs_first_section_search_input bg-white" placeholder="Search blogs..." form="blogSearchForm">
            <button class="btn blogs_first_section_search_btn" type="submit" form="blogSearchForm">
              <i class="fas fa-search"></i>
            </button>
          </div>
          <form id="blogSearchForm" method="get" class="d-none">
            <?php if ($service !== ''): ?><input type="hidden" name="service" value="<?php echo htmlspecialchars($service); ?>"><?php endif; ?>
            <?php if ($sort !== ''): ?><input type="hidden" name="sort" value="<?php echo htmlspecialchars($sort); ?>"><?php endif; ?>
          </form>
          <datalist id="blogServiceSuggestions">
            <?php foreach (array_keys($serviceCounts) as $serviceName): ?>
              <option value="<?php echo htmlspecialchars($serviceName); ?>"></option>
            <?php endforeach; ?>
          </datalist>
        </div>

        <!-- Categories Sidebar Card -->
        <div class="blogs_first_section_sidebar_card bg-white rounded-4 p-4 mb-4 border shadow-sm">
          <h5 class="blogs_first_section_sidebar_title fw-bold mb-3">Categories</h5>
          
          <ul class="list-unstyled mb-0 d-flex flex-column gap-2 blogs_first_section_category_list">
            <li class="d-flex align-items-center justify-content-between py-1">
              <a href="blogs.php" class="d-flex align-items-center gap-2 text-decoration-none text-dark extra-small <?php echo blogs_active_service('', $service); ?>">
                <i class="fas fa-layer-group text-gold"></i>
                <span>All Blogs</span>
              </a>
              <span class="text-muted extra-small"><?php echo (int) $allCount; ?></span>
            </li>
            <?php foreach ($serviceList as $serviceName): ?>
              <li class="d-flex align-items-center justify-content-between py-1">
                <a href="blogs.php?service=<?php echo urlencode($serviceName); ?>" class="d-flex align-items-center gap-2 text-decoration-none text-dark extra-small <?php echo blogs_active_service($serviceName, $service); ?>">
                  <i class="<?php echo htmlspecialchars($serviceIcons[$serviceName] ?? 'fas fa-tag'); ?> text-gold"></i>
                  <span><?php echo htmlspecialchars($serviceName); ?></span>
                </a>
                <span class="text-muted extra-small"><?php echo (int) ($serviceCounts[$serviceName] ?? 0); ?></span>
              </li>
            <?php endforeach; ?>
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
