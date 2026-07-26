<?php

session_start();

require "connection.php";

?>
<!DOCTYPE html>
<html>

<head>

  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />

  <title> Resto </title>
  <link rel="icon" href="resources/food-svgrepo-com.svg">
  <link rel="stylesheet" type="text/css" href="css/bootstrap.css" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
  <link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jquery-nice-select/1.1.0/css/nice-select.min.css" integrity="sha512-CruCP+TD3yXzlvvijET8wV5WxxEh5H8P4cmz0RFbKK6FlZ2sYl3AEsKlLPHbniXKSrDdFewhbmBK5skbdsASbQ==" crossorigin="anonymous" />
  <link href="css/font-awesome.min.css" rel="stylesheet" />
  <link href="css/style.css" rel="stylesheet" />
  <link href="css/responsive.css" rel="stylesheet" />
  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css" />
  <style>
    .section-title {
      margin-top: 40px;
      margin-bottom: 30px;
      font-size: 40px;
      font-family: 'Outfit', sans-serif;
      font-weight: 700;
      color: #2d3436;
      text-align: center;
    }

    .product-grid6 {
      font-family: 'Inter', sans-serif;
      text-align: center;
      position: relative;
      transition: all .3s ease;
      background: var(--bg-surface, #fff);
      border-radius: 24px;
      box-shadow: 0 8px 24px rgba(0,0,0,0.04);
      padding-bottom: 24px;
      overflow: hidden;
      border: 1px solid var(--border-color, rgba(0,0,0,0.05));
    }

    .product-grid6:hover {
      box-shadow: 0 16px 40px rgba(0, 0, 0, 0.08);
      transform: translateY(-8px);
    }

    .product-grid6 .product-image6 {
      position: relative;
      overflow: hidden;
      border-radius: 24px 24px 0 0;
      padding: 15px;
      background: #fdfdfd;
    }
    
    html[data-theme="dark"] .product-grid6 .product-image6 {
      background: #2a2a2a;
    }

    .product-grid6 .product-image6 img {
      width: 100%;
      height: 200px;
      object-fit: cover;
      border-radius: 16px;
      transition: transform .5s ease;
    }

    .product-grid6:hover .product-image6 img {
      transform: scale(1.05);
    }

    .product-grid6 .product-content {
      padding: 20px 20px 0;
      transition: all .3s ease;
    }

    .product-grid6 .title {
      font-size: 18px;
      font-weight: 700;
      text-transform: capitalize;
      margin: 0 0 10px;
      color: var(--text-primary, #2d3436);
    }

    .product-grid6 .price {
      font-size: 20px;
      font-weight: 800;
      color: #ffb703; /* A premium warning/gold color */
    }

    .product-grid6 .social {
      width: 100%;
      padding: 0;
      margin: 15px 0 0;
      list-style: none;
      display: flex;
      justify-content: center;
      gap: 12px;
      opacity: 0;
      transform: translateY(20px);
      transition: all .4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
      position: absolute;
      bottom: 24px;
      left: 0;
    }

    .product-grid6:hover .product-content {
      transform: translateY(-20px);
      opacity: 0.3;
    }

    .product-grid6:hover .social {
      opacity: 1;
      transform: translateY(0);
    }

    .product-grid6 .social li button,
    .product-grid6 .social li a {
      display: flex;
      align-items: center;
      justify-content: center;
      background-color: var(--bg-surface, #fff);
      color: var(--text-primary, #333);
      width: 45px;
      height: 45px;
      border-radius: 50%;
      text-decoration: none;
      box-shadow: 0 4px 12px rgba(0,0,0,0.1);
      transition: all 0.3s ease;
      padding: 0;
    }
    
    .product-grid6 .social li button {
      border: none;
      cursor: pointer;
    }

    .product-grid6 .social li button:hover,
    .product-grid6 .social li a:hover {
      background-color: #ffb703;
      color: #000;
      transform: scale(1.1);
    }
    
    .product-grid6 .social li .material-icons {
      font-size: 20px;
    }

    @media only screen and (max-width:990px) {
      .product-grid6 {
        margin-bottom: 30px;
      }
    }

    .form-control-borderless {
      border: none;
    }

    .form-control-borderless:hover,
    .form-control-borderless:active,
    .form-control-borderless:focus {
      border: none;
      outline: none;
      box-shadow: none;
    }
  </style>
</head>

<body>

  <div class="hero_area">
    <div class="bg-box">
      <img src="images/hero-bg.jpg" alt="#">
    </div>

    <?php include 'header.php'; ?>

    <hr>
    <!-- slider section -->
    <section class="slider_section py-5">
      <div id="customCarousel1" class="carousel slide" data-bs-ride="carousel" data-bs-interval="5000">
        <div class="carousel-inner">
          <div class="carousel-item active">
            <div class="container ">
              <div class="row align-items-center">
                <div class="col-md-7 col-lg-6 ">
                  <div class="detail-box text-start">
                    <h1 class="display-3 fw-bolder text-white mb-4" style="text-shadow: 2px 2px 8px rgba(0,0,0,0.5);">
                      Taste the <span style="color: #ffbe33;">Perfection</span>
                    </h1>
                    <p class="lead text-light mb-5 fs-5 fw-normal" style="text-shadow: 1px 1px 4px rgba(0,0,0,0.5);">
                      Satisfy your cravings instantly with our delectable fast food options, crafted with the finest ingredients to deliver a burst of flavor in every bite.
                    </p>
                    <div class="btn-box d-flex gap-3">
                      <a href="#menu" class="btn btn-warning btn-lg rounded-pill px-5 fw-bold shadow-lg text-dark">
                        Order Now
                      </a>
                      <a href="about.php" class="btn btn-outline-light btn-lg rounded-pill px-5 fw-bold">
                        Read More
                      </a>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
          
          <div class="carousel-item">
            <div class="container ">
              <div class="row align-items-center">
                <div class="col-md-7 col-lg-6 ">
                  <div class="detail-box text-start">
                    <h1 class="display-3 fw-bolder text-white mb-4" style="text-shadow: 2px 2px 8px rgba(0,0,0,0.5);">
                      24 / 7 <span style="color: #ffbe33;">Delivery</span>
                    </h1>
                    <p class="lead text-light mb-5 fs-5 fw-normal" style="text-shadow: 1px 1px 4px rgba(0,0,0,0.5);">
                      Indulge your cravings anytime with our food selling website that offers a 24/7 service, ensuring a delectable array of culinary delights.
                    </p>
                    <div class="btn-box d-flex gap-3">
                      <a href="#menu" class="btn btn-warning btn-lg rounded-pill px-5 fw-bold shadow-lg text-dark">
                        Order Now
                      </a>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="container position-relative">
          <ol class="carousel-indicators justify-content-start mt-4 mb-0" style="bottom: -20px;">
            <li data-bs-target="#customCarousel1" data-bs-slide-to="0" class="active rounded-circle" style="width: 12px; height: 12px;"></li>
            <li data-bs-target="#customCarousel1" data-bs-slide-to="1" class="rounded-circle" style="width: 12px; height: 12px;"></li>
          </ol>
        </div>
      </div>

    </section>
    <!-- end slider section -->
  </div>

  <!-- offer section -->

  <section class="offer_section layout_padding-bottom">
    <div class="offer_container">
      <h2 class="section-title">Popular Dishes</h2>
      <div class="container ">
        <div class="row">
          <div class="col-md-6  ">
            <div class="box ">

              <div class="img-box">
                <img src="images/o1.jpg" alt="">
              </div>
              <div class="detail-box">
                <h5>
                  Tasty Thursdays
                </h5>
                <h6>
                  <span>20%</span> Off
                </h6>
                <a href="">
                  Order Now <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-cart4" viewBox="0 0 16 16">
                    <path d="M0 2.5A.5.5 0 0 1 .5 2H2a.5.5 0 0 1 .485.379L2.89 4H14.5a.5.5 0 0 1 .485.621l-1.5 6A.5.5 0 0 1 13 11H4a.5.5 0 0 1-.485-.379L1.61 3H.5a.5.5 0 0 1-.5-.5zM3.14 5l.5 2H5V5H3.14zM6 5v2h2V5H6zm3 0v2h2V5H9zm3 0v2h1.36l.5-2H12zm1.11 3H12v2h.61l.5-2zM11 8H9v2h2V8zM8 8H6v2h2V8zM5 8H3.89l.5 2H5V8zm0 5a1 1 0 1 0 0 2 1 1 0 0 0 0-2zm-2 1a2 2 0 1 1 4 0 2 2 0 0 1-4 0zm9-1a1 1 0 1 0 0 2 1 1 0 0 0 0-2zm-2 1a2 2 0 1 1 4 0 2 2 0 0 1-4 0z" />
                  </svg>
                </a>
              </div>
            </div>
          </div>
          <div class="col-md-6  ">
            <div class="box ">
              <div class="img-box">
                <img src="images/o2.jpg" alt="">
              </div>
              <div class="detail-box">
                <h5>
                  Pizza Days
                </h5>
                <h6>
                  <span>15%</span> Off
                </h6>
                <a href="">
                  Order Now <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-cart4" viewBox="0 0 16 16">
                    <path d="M0 2.5A.5.5 0 0 1 .5 2H2a.5.5 0 0 1 .485.379L2.89 4H14.5a.5.5 0 0 1 .485.621l-1.5 6A.5.5 0 0 1 13 11H4a.5.5 0 0 1-.485-.379L1.61 3H.5a.5.5 0 0 1-.5-.5zM3.14 5l.5 2H5V5H3.14zM6 5v2h2V5H6zm3 0v2h2V5H9zm3 0v2h1.36l.5-2H12zm1.11 3H12v2h.61l.5-2zM11 8H9v2h2V8zM8 8H6v2h2V8zM5 8H3.89l.5 2H5V8zm0 5a1 1 0 1 0 0 2 1 1 0 0 0 0-2zm-2 1a2 2 0 1 1 4 0 2 2 0 0 1-4 0zm9-1a1 1 0 1 0 0 2 1 1 0 0 0 0-2zm-2 1a2 2 0 1 1 4 0 2 2 0 0 1-4 0z" />
                  </svg>
                </a>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
  <!-- end offer section -->
  <!-- food section -->
  <div>
    <div class="container my-5" id="menu" data-aos="fade-up">
      <div class="row justify-content-center">
        <div class="col-12 mt-4 text-center">
          <h2 class="fw-bold" style="color: var(--text-primary);">Our Menu</h2>
          <hr class="w-25 mx-auto border-warning mb-4" style="border-width: 3px;">
        </div>
      </div>
      <div class="row mt-4" id="basicSearchResult">
        <div class="container">
          <div class="row">
            <div class="col-12 mt-2">
        <?php

        $c_rs = Database::search("SELECT * FROM `category`");
        $c_num = $c_rs->num_rows;

        for ($y = 0; $y < $c_num; $y++) {

          $c_data = $c_rs->fetch_assoc();

        ?>

          <!-- category names -->
          <div class="col-12 mt-3 mb-3">
            <a href="#" class="text-decoration-none text-dark fs-3 fw-bold">
              <?php echo $c_data["cat_name"]; ?>
            </a>&nbsp;&nbsp;

          </div>
          <!-- category names -->
          <div class="row gx-4 gy-4">
            <?php

            $product_rs = Database::search("SELECT * FROM `product` WHERE 
             `category_id`='" . $c_data['id'] . "' LIMIT 4");

            $product_num = $product_rs->num_rows;

            for ($x = 0; $x < $product_num; $x++) {
              $product_data = $product_rs->fetch_assoc();

            ?>
              <div class="col-lg-3 col-md-4 col-sm-6 mb-4">
                <div class="product-grid6">

                  <div class="product-image6">
                    <?php
                    $img_rs = Database::search("SELECT * FROM `product_img` WHERE `product_id`='" . $product_data['id'] . "'");
                    $img_path = "https://via.placeholder.com/200?text=No+Image";
                    if ($img_rs->num_rows > 0) {
                        $img_data = $img_rs->fetch_assoc();
                        $img_path = $img_data["img_path"];
                    }
                    ?>

                    <a href="<?php echo "singleproductview.php?id=" . ($product_data["id"]); ?>">
                      <img class="card-img-top mt-2" src="<?php echo $img_path; ?>" alt="<?php echo $product_data["title"]; ?>">
                    </a>
                  </div>
                  <div class="product-content">
                    <h3 class="title"><?php echo $product_data["title"]; ?></h3>
                    <div class="price">Rs.<?php echo $product_data["price"]; ?>.00

                    </div>
                  </div>
                  <ul class="social">
                    <li><a href="<?php echo "singleproductview.php?id=" . ($product_data["id"]); ?>" data-tip="Buy Now">
                          <span class="material-icons align-middle text-dark">visibility</span>
                        </a></li>
                    <li><button onclick="addToWatchlist(<?php echo $product_data['id']; ?>);" style="border: none; background: transparent;"><a href="#" data-tip="Add to Wishlist"><span class="material-icons align-middle text-dark">favorite_border</span></a></button></li>
                    <li><button onclick="addToCart(<?php echo $product_data['id']; ?>);" style="border: none; background: transparent;"><a href="#" data-tip="Add to Cart"><span class="material-icons align-middle text-dark">shopping_cart</span></a></button></li>
                  </ul>
                </div>

              </div>
            <?php
            }
            ?>
          </div>
        <?php
        }
        ?>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
    <!-- end food section -->

    <!-- about section -->
    <?php require "about.php" ?>
    <!-- end about section -->

    <!-- book section -->
    <?php require "book.php" ?>
    <!-- end book section -->

    

  <!-- footer section -->
  <?php require "footer.php" ?>
  <!-- footer section -->


  <script src="js/jquery-3.4.1.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.0/dist/umd/popper.min.js" integrity="sha384-Q6E9RHvbIyZFJoft+2mJbHaEWldlvI9IOYy5n3zV9zzTtmI3UksdQRVvoxMfooAo" crossorigin="anonymous"></script>
  <script src="js/bootstrap.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js"></script>
  <script src="https://unpkg.com/isotope-layout@3.0.4/dist/isotope.pkgd.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-nice-select/1.1.0/js/jquery.nice-select.min.js"></script>
  <script src="bootstrap.bundle.js"></script>
  <script src="js/bootstrap.js"></script>
  <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
  <script src="script.js"></script>

</body>

</html>