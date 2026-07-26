<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Document</title>
  <link rel="stylesheet" type="text/css" href="css/bootstrap.css" />
  <link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jquery-nice-select/1.1.0/css/nice-select.min.css" integrity="sha512-CruCP+TD3yXzlvvijET8wV5WxxEh5H8P4cmz0RFbKK6FlZ2sYl3AEsKlLPHbniXKSrDdFewhbmBK5skbdsASbQ==" crossorigin="anonymous" />
  <link href="css/font-awesome.min.css" rel="stylesheet" />
  <link href="css/style.css" rel="stylesheet" />
  <link href="css/responsive.css" rel="stylesheet" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
  <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
  <!-- Material Icons -->
  <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
  <style>
    body {
      background-color: #f8f9fa;
    }

    .search-container {
      max-width: 600px;
      margin: 50px auto;
      text-align: center;
    }

    .search-input {
      width: 60%;
      padding: 10px;
      border-radius: 5px 0 0 5px;
      border: 1px solid #ced4da;
    }

    .search-button,
    .selector {
      padding: 10px;
      border-radius: 0 5px 5px 0;
    }

    .search-button {
      background-color: #007bff;
      color: #fff;
      border: 1px solid #007bff;
      cursor: pointer;
    }
    
  </style>
  <script>
    // Theme loader (placed here to prevent white flash on load)
    const savedTheme = localStorage.getItem('resto_theme');
    if (savedTheme === 'dark') {
      document.documentElement.setAttribute('data-theme', 'dark');
    }
  </script>
</head>

<body>
  <!-- header  -->
  <style>
    .header-action {
      transition: opacity 0.3s ease;
      cursor: pointer;
    }
    .header-action:hover {
      opacity: 0.8;
      color: #ffb703 !important;
    }
    .hover-text-warning:hover {
      color: #ffb703 !important;
    }
  </style>
  <header class="header_section shadow-sm py-3" style="background-color: var(--header-bg); border-bottom: 1px solid rgba(255,255,255,0.05);">
    <div class="container-fluid px-lg-5">
      <div class="row align-items-center">
        <!-- Logo -->
        <div class="col-6 col-lg-2 mb-3 mb-lg-0 text-center text-lg-start">
          <a class="navbar-brand m-0" href="index.php">
            <img src="resources/resto-high-resolution-logo-color-on-transparent-background.svg" alt="Resto Logo" width="80px">
          </a>
        </div>

        <!-- Search Bar (Center) -->
        <div class="col-12 col-lg-6 mb-3 mb-lg-0 order-3 order-lg-2">
          <div class="input-group shadow-sm rounded-pill">
            <input type="text" class="form-control rounded-start-pill py-2 border-2 border-warning shadow-none px-4" placeholder="Search for food..." id="header_search_txt" style="border-color: #ffb703 !important; font-size: 15px;" onkeyup="if(event.key === 'Enter') basicSearch(0);">
            <button class="btn btn-warning rounded-end-pill px-4 fw-bold d-flex align-items-center justify-content-center" type="button" style="background-color: #ffb703; color: #000;" onclick="basicSearch(0);">
              <span class="material-icons align-middle">search</span>
            </button>
          </div>
        </div>

        <!-- Right Actions -->
        <div class="col-6 col-lg-4 d-flex align-items-center justify-content-end gap-3 gap-xl-4 order-2 order-lg-3">
          
          <button class="btn btn-link text-warning p-0 text-decoration-none shadow-none" id="theme-toggle" title="Toggle Theme">
            <span class="material-icons fs-4" id="theme-icon">dark_mode</span>
          </button>

          <?php if (isset($_SESSION["u"])) { 
            $email = $_SESSION["u"]["email"];
            $session_data = $_SESSION["u"];
            $image_rs = Database::search_prep("SELECT * FROM `profile_img` WHERE `users_email`=?", "s", $email);
            $image_data = $image_rs->fetch_assoc();
          ?>
            <!-- Watchlist -->
            <a href="watchlist.php" class="text-decoration-none d-flex align-items-center text-white header-action" title="Watchlist">
              <span class="material-icons fs-3">favorite_border</span>
            </a>

            <!-- User Profile -->
            <a href="userProfile.php" class="text-decoration-none d-flex align-items-center text-white header-action" title="Profile">
              <span class="material-icons fs-3">person_outline</span>
            </a>

            <!-- Cart -->
            <a href="cart.php" class="text-decoration-none d-flex align-items-center text-white header-action position-relative" title="Cart">
              <span class="material-icons fs-3">shopping_cart</span>
            </a>
            
            <button class="btn btn-sm btn-outline-light rounded-pill px-3 fw-bold d-none d-md-inline-block text-nowrap ms-2" onclick="signout();" style="font-size: 12px;">Sign Out</button>

          <?php } else { ?>
            <!-- Guest -->
            <a href="signInandsignUp.php" class="text-decoration-none d-flex align-items-center text-white header-action" title="Sign In">
              <span class="material-icons fs-3">person_outline</span>
            </a>
          <?php } ?>
        </div>
      </div>
      
      <!-- Bottom Navigation Links -->
      <div class="row mt-2 d-none d-lg-block border-top border-secondary pt-2" style="border-color: rgba(255,255,255,0.1) !important;">
        <div class="col-12 d-flex align-items-center gap-4">
          <a href="index.php#menu" class="text-decoration-none text-white fw-bold hover-text-warning d-flex align-items-center">
            <span class="material-icons fs-6 me-1">restaurant_menu</span> Menu
          </a>
          
          <!-- Category Select -->
          <div class="d-flex align-items-center ms-auto">
            <span class="text-white me-2 fw-bold" style="font-size: 14px;">Category:</span>
            <select class="form-select form-select-sm bg-transparent text-white border-warning shadow-none" id="header_category" style="width: 200px; cursor: pointer;" onchange="basicSearch(0);">
              <option value="0" class="text-dark">All Categories</option>
              <?php
              $h_category_rs = Database::search("SELECT * FROM `category`");
              $h_category_num = $h_category_rs->num_rows;
              for ($x = 0; $x < $h_category_num; $x++) {
                $h_category_data = $h_category_rs->fetch_assoc();
              ?>
                <option value="<?php echo $h_category_data["id"]; ?>" class="text-dark"><?php echo $h_category_data["cat_name"]; ?></option>
              <?php
              }
              ?>
            </select>
          </div>
        </div>
      </div>
    </div>
  </header>

  <!-- end header section -->

  <script src="js/jquery-3.4.1.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.0/dist/umd/popper.min.js" integrity="sha384-Q6E9RHvbIyZFJoft+2mJbHaEWldlvI9IOYy5n3zV9zzTtmI3UksdQRVvoxMfooAo" crossorigin="anonymous"> </script>
  <script src="js/bootstrap.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js"></script>
  <script src="https://unpkg.com/isotope-layout@3.0.4/dist/isotope.pkgd.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-nice-select/1.1.0/js/jquery.nice-select.min.js"></script>
  <script src="bootstrap.bundle.js"></script>
  <script src="js/bootstrap.js"></script>
  <script src="script.js"></script>

</body>

</html>