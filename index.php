
<?php
// Start session FIRST (pinaka taas)
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Database connection
$conn = new mysqli("localhost", "root", "", "hotel_db");

// Function para dali makuha ang settings
function getSetting($key, $conn) {
    $result = $conn->query("SELECT meta_value FROM site_settings WHERE meta_key = '$key'");
    return ($result->num_rows > 0) ? $result->fetch_assoc()['meta_value'] : '';
}

// Fetch Rooms
$rooms_query = $conn->query("SELECT r.*, c.slug FROM rooms r JOIN room_categories c ON r.category_id = c.id");

// Check login
$is_logged_in = isset($_SESSION['user_id']);
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <title>CONVENTION HALL & HOTEL </title>
  <meta name="description" content="">
  <meta name="keywords" content="">
  


  <!-- Favicons -->
  <link href="assets\LOGO.png" rel="icon">
  <link href="assets/img/apple-touch-icon.png" rel="apple-touch-icon">
  
  <!-- Fonts -->
  <link href="https://fonts.googleapis.com" rel="preconnect">
  <link href="https://fonts.gstatic.com" rel="preconnect" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100;0,300;0,400;0,500;0,700;0,900;1,100;1,300;1,400;1,500;1,700;1,900&family=Inter:wght@100;200;300;400;500;600;700;800;900&family=Amatic+SC:wght@400;700&display=swap" rel="stylesheet">

  <!-- Vendor CSS Files -->
  <link href="assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
  <link href="assets/vendor/aos/aos.css" rel="stylesheet">
  <link href="assets/vendor/glightbox/css/glightbox.min.css" rel="stylesheet">
  <link href="assets/vendor/swiper/swiper-bundle.min.css" rel="stylesheet">

  <!-- Main CSS File -->
  <link href="assets/css/main.css" rel="stylesheet">

  <!-- =======================================================
  * Template Name: Yummy
  * Template URL: https://bootstrapmade.com/yummy-bootstrap-restaurant-website-template/
  * Updated: Aug 07 2024 with Bootstrap v5.3.3
  * Author: BootstrapMade.com
  * License: https://bootstrapmade.com/license/
  ======================================================== -->
</head>



<body class="index-page">

  <header id="header" class="header d-flex align-items-center sticky-top">
    <div class="container position-relative d-flex align-items-center justify-content-between">

      <a href="" class="logo d-flex align-items-center me-auto me-xl-0">
        <!-- Uncomment the line below if you also wish to use an image logo -->
         <img src="assets\LOGO.png" alt="">
        
        <h1 class="sitename" style="margin: 0; font-size: 30px; line-height: 1.1; letter-spacing: 1px;">
  SEMBUEN DLEPUYAN
</h1>
        <!--<span>.</span>-->
      </a>

    <nav id="navmenu" class="navmenu">
  <ul>
  <li><a href="#hero" class="active">Home</a></li>

  <!-- ABOUT DROPDOWN -->
  <li class="dropdown">
    <a href="#about">
      <span>About</span> 
      <i class="bi bi-chevron-down toggle-dropdown"></i>
    </a>
    <ul>
      <li><a href="#mission-vision">Mission&Vision</a></li>
     
    </ul>
  </li>

  <li><a href="#menu">Menu</a></li>
  <li><a href="#services">Services</a></li>
  <li><a href="#chefs">Chefs</a></li>
  <li><a href="#gallery">Gallery</a></li>
  <li><a href="#contact">Contact</a></li> 

  

    
        <li><a href="user_login.php">User Login</a></li>
        <li><a href="admin_login.php">Admin Login</a></li>
      </ul>
    </li>
  </ul>
</nav>

  <i class="mobile-nav-toggle d-xl-none bi bi-list"></i>
</nav>

      
      

    </div>
  </header>

  
<style>
body{margin:0;font-family:Arial,sans-serif;color:#fff}.hero{background:url("assets/waterfalls.jpg") no-repeat center center;background-size:cover;min-height:100vh;display:flex;align-items:center;justify-content:center;position:relative;color:#fff!important}#hero h1{font-size:100px;font-weight:900;color:#fff!important;line-height:1;text-transform:uppercase}#hero p{font-size:1.2rem;text-shadow:2px 2px 4px rgba(0,0,0,0.5)}.btn-get-started{padding:15px 40px;border-radius:50px;background:#f00!important;color:#fff!important;text-decoration:none;font-weight:700;font-size:1.1rem;transition:.3s;border:none;display:inline-block;box-shadow:0 4px 15px rgba(255,0,0,.3)}.btn-get-started:hover{background:#c00!important;transform:scale(1.05)}@media (max-width:992px){#hero h1{font-size:60px}}@media (max-width:576px){#hero h1{font-size:38px!important;text-align:center}#hero p{text-align:center}.btn-wrap{display:flex;justify-content:center!important}}
</style>
</head>

<body>

<main>
  
    </div>
  </section>
</main>
<!-- Hero Section -->
 
   <?php 
include 'db_connect.php'; 

// Fetch tanan settings
$res = $conn->query("SELECT * FROM site_settings");
$site = [];
while($row = $res->fetch_assoc()) { 
    $site[$row['meta_key']] = $row['meta_value']; 
}
?>

<section id="hero" class="hero section light-background">
  <div class="container">
    <div class="row gy-4 justify-content-center justify-content-lg-between">
      <div class="col-lg-5 d-flex flex-column justify-content-center">
        <h1 data-aos="fade-up"><?php echo nl2br($site['home_title'] ?? 'CONVENTION HALL & HOTEL'); ?></h1>
        <p data-aos="fade-up"><?php echo $site['home_subtitle'] ?? 'Your tagline here...'; ?></p>
        <div class="d-flex">
 <a href="#services" class="btn-get-started">Book Now</a>
 <a href="#menu" class="btn-get-started ms-3">Menu</a>


</div>
      </div>
    </div>
  </div>
</section>




<section id="about" class="about section">
  <div class="container text-center mb-4">
    <h2>About Our Hotel</h2>
  </div>
  <div class="container">
    <div class="row gy-4">
      <div class="col-lg-7">
        <img src="<?php echo $site['about_img'] ?? 'assets/img/about-default.jpg'; ?>" class="img-fluid rounded shadow" alt="About Hotel">
        <div class="book-a-room p-3 mt-3 bg-light rounded">
          <h3>Book a Room</h3>
          <p><?php echo $site['contact_phone'] ?? '+63 912 345 6789'; ?></p>
        </div>
      </div>
      
      <div class="col-lg-5">
        <div class="content ps-lg-5">
          <p class="fst-italic"><?php echo nl2br($site['about_desc'] ?? 'Welcome text here...'); ?></p>
          
          <ul style="list-style: none; padding-left: 0;">
            <?php 
            if (!empty($site['about_features'])) {
                // I-explode ang text per line
                $features = explode("\n", str_replace("\r", "", $site['about_features']));
                foreach ($features as $feature) {
                    if (trim($feature) != "") {
                        echo '<li style="margin-bottom: 10px;">
                                <i class="bi bi-check-circle-fill" style="color:#ce1212; margin-right:8px;"></i> ' 
                                . htmlspecialchars($feature) . 
                             '</li>';
                    }
                }
            } else {
                // Default display kung empty ang database
                echo '<li><i class="bi bi-check-circle-fill" style="color:#ce1212;"></i> Modern Amenities</li>';
                echo '<li><i class="bi bi-check-circle-fill" style="color:#ce1212;"></i> Professional Service</li>';
            }
            ?>
          </ul>

          <p class="fst-italic">
            <?php echo nl2br($site['about_footer_text'] ?? 'Welcome to our hotel, where comfort meets convenience.'); ?>
          </p>
        </div>
      </div>
    </div>
  </div>
</section>

<section id="mission-vision" class="py-5">
    <div class="container">
        <h2 class="mb-2">ABOUT US</h2>
        <p class="text-muted mb-5">Our purpose and goals for providing quality service.</p>

        <div class="row g-4">
            <div class="col-md-6">
                <div class="mission-card">
                    <i class="bi bi-flag-fill mb-3" style="font-size: 2rem; color: #d4af37;"></i>
                    <h3>OUR MISSION</h3>
                    <p>
                        <?php echo nl2br(htmlspecialchars($site['mission'] ?? 'No mission set.')); ?>
                    </p>
                </div>
            </div>

            <div class="col-md-6">
                <div class="mission-card">
                    <i class="bi bi-eye-fill mb-3" style="font-size: 2rem; color: #d4af37;"></i>
                    <h3>OUR VISION</h3>
                    <p>
                        <?php echo nl2br(htmlspecialchars($site['vision'] ?? 'No vision set.')); ?>
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>
<section id="menu" class="menu section py-5">
  <div class="container text-center mb-5">
    <h2>Our Menu</h2>
    <p class="fs-4">
      <span>Check Our</span> <span class="description-title">Yummy Menu</span>
      <span style="font-size: 14px; margin-left: 10px;">
        <?php if(!isset($_SESSION['food_user_id'])): ?>
          | <a href="login_food.php" style="text-decoration: none; color: #ce1212; font-weight: bold;">Log in / Register</a>
        <?php else: ?>
          | <a href="my_orders.php" style="text-decoration: none; color: #444; font-weight: bold;">My Account</a>
          | <a href="logout_food.php" style="text-decoration: none; color: #ce1212; font-size: 12px;">Logout</a>
        <?php endif; ?>
      </span>
    </p>
  </div>

  <div class="container">
    <ul class="nav nav-tabs d-flex justify-content-center border-0 mb-5">
      <?php
      $categories = ['Foods', 'Drinks'];
      foreach ($categories as $index => $cat):
          $active = ($index === 0) ? 'active' : '';
      ?>
      <li class="nav-item">
        <a class="nav-link <?php echo $active; ?> fw-bold px-4" data-bs-toggle="tab" data-bs-target="#menu-<?php echo strtolower($cat); ?>" style="cursor: pointer; color: #444;">
          <h4><?php echo $cat; ?></h4>
        </a>
      </li>
      <?php endforeach; ?>
    </ul>

    <div class="tab-content">
      <?php foreach ($categories as $index => $cat): 
          $active_pane = ($index === 0) ? 'active show' : '';
      ?>
      <div class="tab-pane fade <?php echo $active_pane; ?>" id="menu-<?php echo strtolower($cat); ?>">
        <div class="row gy-5">
          <?php
          // Query base sa imong table
          $q = ($cat === 'Foods') ? "SELECT * FROM menu WHERE category != 'Drinks'" : "SELECT * FROM menu WHERE category = 'Drinks'";
          $res = $conn->query($q);

          if ($res->num_rows > 0):
              while($item = $res->fetch_assoc()):
                $img = !empty($item['image']) ? 'uploads/'.$item['image'] : 'assets/img/menu/default.png';
          ?>
          <div class="col-lg-4 menu-item text-center">
            <div class="p-4 shadow-sm rounded-4 bg-white h-100">
                <img src="<?php echo $img; ?>" class="img-fluid mb-3" style="height: 200px; object-fit: contain;">
                <h4 class="fw-bold"><?php echo htmlspecialchars($item['name']); ?></h4>
                <p class="text-muted small"><?php echo htmlspecialchars($item['description']); ?></p>
                <p class="fs-5 fw-bold text-danger">₱<?php echo number_format($item['price'], 2); ?></p>
                
                <?php if(isset($_SESSION['food_user_id'])): ?>
                    <button type="button" class="btn btn-danger rounded-pill px-4" 
                            onclick="setOrderDetails('<?php echo addslashes(htmlspecialchars($item['name'])); ?>', '<?php echo $item['price']; ?>')"
                            data-bs-toggle="modal" data-bs-target="#orderModal">
                      Buy Now
                    </button>
                <?php else: ?>
                    <a href="login_food.php" class="btn btn-danger rounded-pill px-4">Buy Now</a>
                <?php endif; ?>
            </div>
          </div>
          <?php endwhile; endif; ?>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<div class="modal fade" id="orderModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content rounded-4 border-0">
      <div class="modal-header bg-danger text-white">
        <h5 class="modal-title">Confirm Order</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <form action="place_order.php" method="POST">
        <div class="modal-body p-4 text-center">
          <h3 id="display_food_name" class="fw-bold"></h3>
          <h4 id="display_price" class="text-danger"></h4>
          
          <input type="hidden" name="food_name" id="modal_food_name">
          <input type="hidden" name="price" id="modal_price">

          <div class="text-start mt-3">
            <label class="small fw-bold">Table / Room Number</label>
            <input type="text" name="room_or_table" class="form-control" placeholder="Ex: Table 1 / Room 101" required>
            
            <label class="small fw-bold mt-2">Quantity</label>
            <input type="number" name="quantity" class="form-control" value="1" min="1" required>
          </div>
        </div>
        <div class="modal-footer border-0">
          <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
          <button type="submit" name="confirm_order" class="btn btn-danger px-4">Confirm Order</button>
        </div>
      </form>
    </div>
  </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
function setOrderDetails(name, price) {
    document.getElementById('display_food_name').innerText = name;
    document.getElementById('display_price').innerText = '₱' + parseFloat(price).toLocaleString();
    document.getElementById('modal_food_name').value = name;
    document.getElementById('modal_price').value = price;
}
</script>




<section id="services" class="services section mt-5">
  <div class="container text-center">
    <h2>Rooms</h2>
    <p><span>Check Our</span> <b>Accommodations</b></p>
  </div>

  <div class="container mt-4">
    <ul class="nav nav-tabs justify-content-center">
      <?php
      $categories = ['Solo', 'Double', 'Family', 'Barkada', 'Hall'];
      foreach ($categories as $index => $cat):
          $active = ($index === 0) ? 'active' : '';
          $target = strtolower(str_replace(' ', '', $cat));
      ?>
      <li class="nav-item">
        <button class="nav-link <?php echo $active; ?>" data-bs-toggle="tab" data-bs-target="#<?php echo $target; ?>">
            <?php echo $cat; ?>
        </button>
      </li>
      <?php endforeach; ?>
    </ul>

    <div class="tab-content mt-4">
      <?php foreach ($categories as $index => $cat): 
          $active_pane = ($index === 0) ? 'show active' : '';
          $target = strtolower(str_replace(' ', '', $cat));
      ?>
      <div class="tab-pane fade <?php echo $active_pane; ?>" id="<?php echo $target; ?>">
        <div class="row g-4">
          <?php
          // Database Category Mapping
          $db_cat = ($cat == 'Hall') ? 'Convention Hall' : (($cat == 'Barkada') ? 'Barkadahan' : $cat);
          
          $stmt = $conn->prepare("SELECT * FROM services WHERE category = ?");
          $stmt->bind_param("s", $db_cat);
          $stmt->execute();
          $result = $stmt->get_result();

          while($row = $result->fetch_assoc()):
              $img = !empty($row['image']) ? 'uploads/services/'.$row['image'] : 'assets/img/default-room.jpg';
          ?>
          <div class="col-lg-3 col-md-6 text-center">
            <div class="room-card p-3 border rounded shadow-sm">
                <img src="<?php echo $img; ?>" class="img-fluid rounded mb-3" style="height:200px; width:100%; object-fit:cover;">
                <h4><?php echo htmlspecialchars($row['title']); ?></h4>
                <p class="mb-1 fw-bold text-danger">₱<?php echo number_format($row['price'], 2); ?> / night</p>
                <p class="small text-muted">₱<?php echo number_format($row['extend_price'], 2); ?> / Extend Every Hour</p>
                
                <button class="btn btn-danger w-100 mt-2" 
                    onclick="<?php echo isset($_SESSION['user_id']) ? "window.location.href='user_dashboard.php?cat=".urlencode($db_cat)."'" : "window.location.href='user_login.php'"; ?>">
                    Book Now
                </button>
            </div>
          </div>
          <?php endwhile; ?>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>


    <!-- Chefs Section -->
    <?php 
include 'db_connect.php'; 
?>

<section id="chefs" class="chefs section">

  <div class="container section-title" data-aos="fade-up">
    <h2>chefs</h2>
    <p><span>Our</span> <span class="description-title"> Chefs<br></span></p>
  </div><div class="container">

    <div class="row gy-4">

      <?php
      // Siguroha nga husto ang table name nimo: 'chefs'
      $query = "SELECT * FROM chefs ORDER BY id DESC";
      $result = $conn->query($query);

      if ($result && $result->num_rows > 0):
          while($row = $result->fetch_assoc()):
      ?>
          <div class="col-lg-4 d-flex align-items-stretch" data-aos="fade-up" data-aos-delay="100">
            <div class="team-member">
              <div class="member-img">
                <img src="uploads/<?php echo $row['image']; ?>" class="img-fluid" alt="">
                
                <div class="social">
                  <a href=""><i class="bi bi-twitter-x"></i></a>
                  <a href=""><i class="bi bi-facebook"></i></a>
                  <a href=""><i class="bi bi-instagram"></i></a>
                  <a href=""><i class="bi bi-linkedin"></i></a>
                </div>
              </div>
              <div class="member-info">
                <h4><?php echo htmlspecialchars($row['name']); ?></h4>
                <span><?php echo htmlspecialchars($row['position']); ?></span>
                <p></p>
              </div>
            </div>
          </div><?php 
          endwhile; 
      else:
          echo "<div class='col-12 text-center'><p>No chefs found in database.</p></div>";
      endif;
      ?>

    </div>

  </div>

</section>```

<section id="gallery" class="gallery section light-background">

  <div class="container section-title" data-aos="fade-up">
    <h2>Gallery</h2>
    <p><span>Check</span> <span class="description-title">Our Gallery</span></p>
  </div>

  <div class="container" data-aos="fade-up" data-aos-delay="100">

    <ul class="nav nav-tabs justify-content-center mb-4" id="galleryTabs" role="tablist">
      <li class="nav-item" role="presentation">
        <button class="nav-link active" id="rooms-tab" data-bs-toggle="tab" data-bs-target="#gallery-rooms" type="button" role="tab">Rooms</button>
      </li>
      <li class="nav-item" role="presentation">
        <button class="nav-link" id="menu-tab" data-bs-toggle="tab" data-bs-target="#gallery-menu" type="button" role="tab">Menu</button>
      </li>
      <li class="nav-item" role="presentation">
        <button class="nav-link" id="events-tab" data-bs-toggle="tab" data-bs-target="#gallery-events" type="button" role="tab">Events Hall</button>
      </li>
    </ul>

    <div class="tab-content" id="galleryTabContent">

      <?php
      include 'db_connect.php';
      
      // I-define nato ang categories para dili magbalik-balik ang code
      $categories = [
          'rooms' => 'gallery-rooms',
          'menu' => 'gallery-menu',
          'events' => 'gallery-events'
      ];

      foreach ($categories as $cat => $tab_id):
          $active_class = ($cat == 'rooms') ? 'show active' : '';
      ?>
      
      <div class="tab-pane fade <?php echo $active_class; ?>" id="<?php echo $tab_id; ?>" role="tabpanel">
        <div class="swiper init-swiper">
          <script type="application/json" class="swiper-config">
            {
              "loop": true,
              "speed": 600,
              "autoplay": { "delay": 5000 },
              "slidesPerView": "auto",
              "centeredSlides": true,
              "observer": true,
              "observeParents": true,
              "pagination": { "el": ".swiper-pagination", "type": "bullets", "clickable": true },
              "breakpoints": {
                "320": { "slidesPerView": 1, "spaceBetween": 20 },
                "768": { "slidesPerView": 3, "spaceBetween": 20 },
                "1200": { "slidesPerView": 5, "spaceBetween": 20 }
              }
            }
          </script>
          <div class="swiper-wrapper align-items-center">
            <?php
            $query = $conn->query("SELECT * FROM gallery WHERE category = '$cat' ORDER BY id DESC");
            while($row = $query->fetch_assoc()):
            ?>
              <div class="swiper-slide">
                <a class="glightbox" data-gallery="<?php echo $cat; ?>-gallery" href="uploads/gallery/<?php echo $cat; ?>/<?php echo $row['image']; ?>">
                  <img src="uploads/gallery/<?php echo $cat; ?>/<?php echo $row['image']; ?>" class="img-fluid" alt="<?php echo htmlspecialchars($row['title']); ?>">
                </a>
              </div>
            <?php endwhile; ?>
          </div>
          <div class="swiper-pagination"></div>
        </div>
      </div>
      
      <?php endforeach; ?>

    </div>
  </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', function() {
  var tabEls = document.querySelectorAll('button[data-bs-toggle="tab"]');
  tabEls.forEach(function(el) {
    el.addEventListener('shown.bs.tab', function () {
      // Gi-refresh ang tanang Swiper instances inig balhin og tab
      window.dispatchEvent(new Event('resize'));
    });
  });
});
</script>
  
<section id="contact" class="contact section">
  <div class="container section-title" data-aos="fade-up">
    <h2>Contact</h2>
    <p><span>Need Help?</span> <span class="description-title">Contact Us</span></p>
  </div>

  <div class="container" data-aos="fade-up" data-aos-delay="100">

    <div class="mb-5">
      <iframe 
        style="width: 100%; height: 400px; border:0;" 
        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d63283.82424422206!2d123.15555198!3d7.60334885!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3256a4270d47d48d%3A0x6b696f0592931569!2sLapuyan%2C%20Zamboanga%20del%20Sur!5e0!3m2!1sen!2sph!4v1700000000000!5m2!1sen!2sph" 
        allowfullscreen="" 
        loading="lazy" 
        referrerpolicy="no-referrer-when-downgrade">
      </iframe>
    </div><div class="row gy-4">
      <div class="col-md-6">
        <div class="info-item d-flex align-items-center">
          <i class="icon bi bi-geo-alt flex-shrink-0"></i>
          <div>
            <h3>Address</h3>
            <p><?php echo $site['address'] ?? 'Bhaga, Lapuyan, Zamboanga del Sur'; ?></p>
          </div>
        </div>
      </div>

      <div class="col-md-6">
        <div class="info-item d-flex align-items-center">
          <i class="icon bi bi-telephone flex-shrink-0"></i>
          <div>
            <h3>Call Us</h3>
            <p><?php echo $site['contact_phone'] ?? '+63 912 345 6789'; ?></p>
          </div>
        </div>
      </div>

      <div class="col-md-6">
        <div class="info-item d-flex align-items-center">
          <i class="icon bi bi-envelope flex-shrink-0"></i>
          <div>
            <h3>Email Us</h3>
            <p><?php echo $site['contact_email'] ?? 'hotel@example.com'; ?></p>
          </div>
        </div>
      </div>

      <div class="col-md-6">
        <div class="info-item d-flex align-items-center">
          <i class="icon bi bi-clock flex-shrink-0"></i>
          <div>
            <h3>Opening Hours</h3>
            <p><strong>Monday-Saturday:</strong> 7AM - 6PM</p>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>


  <footer id="footer" class="footer dark-background">

    <div class="container">
      <div class="row gy-3">
        <div class="col-lg-3 col-md-6 d-flex">
          <i class="bi bi-geo-alt icon"></i>
          <div class="address">
            <h4>Address</h4>
            <p>Waterfalls</p>
            <p>Bhaga</p>
            <p></p>
          </div>

        </div>

        <div class="col-lg-3 col-md-6 d-flex">
          <i class="bi bi-telephone icon"></i>
          <div>
            <h4>Contact</h4>
            <p>
              <strong>Phone:</strong> <span>+1 5589 55488 55</span><br>
              <strong>Email:</strong> <span>waterfalls@gmail.com</span><br>
            </p>
          </div>
        </div>

        <div class="col-lg-3 col-md-6 d-flex">
          <i class="bi bi-clock icon"></i>
          <div>
            <h4>Opening Hours</h4>
            <p>
              <strong>Monday- Sunday:</strong> <span>7AM - 6PM</span><br>
              
            </p>
          </div>
        </div>

        <div class="col-lg-3 col-md-6">
          <h4>Follow Us</h4>
          <div class="social-links d-flex">
            <a href="#" class="twitter"><i class="bi bi-twitter-x"></i></a>
            <a href="#" class="facebook"><i class="bi bi-facebook"></i></a>
            <a href="#" class="instagram"><i class="bi bi-instagram"></i></a>
            <a href="#" class="linkedin"><i class="bi bi-linkedin"></i></a>
          </div>
        </div>

      </div>
    </div>

    <div class="container copyright text-center mt-4">
      <p>© <span>Copyright</span> <strong class="px-1 sitename">Waterfaslls</strong> <span>All Rights Reserved</span></p>
      <div class="credits">
        <!-- All the links in the footer should remain intact. -->
        <!-- You can delete the links only if you've purchased the pro version. -->
        <!-- Licensing information: https://bootstrapmade.com/license/ -->
        <!-- Purchase the pro version with working PHP/AJAX contact form: [buy-url] -->
        Designed by <a href="https://bootstrapmade.com/">BootstrapMade</a> | <a href="https://bootstrapmade.com/tools/">DevTools</a>
      </div>
    </div>

  </footer>

  <!-- Scroll Top -->
  <a href="#" id="scroll-top" class="scroll-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>

  <!-- Preloader -->
  <div id="preloader"></div>

  <!-- Vendor JS Files -->
  <script src="assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
  <script src="assets/vendor/php-email-form/validate.js"></script>
  <script src="assets/vendor/aos/aos.js"></script>
  <script src="assets/vendor/glightbox/js/glightbox.min.js"></script>
  <script src="assets/vendor/purecounter/purecounter_vanilla.js"></script>
  <script src="assets/vendor/swiper/swiper-bundle.min.js"></script>

  <!-- Main JS File -->
  <script src="assets/js/main.js"></script>

</body>

</html>