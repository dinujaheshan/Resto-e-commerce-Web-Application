<?php

session_start();

require "connection.php";

if (isset($_GET["id"])) {

    $pid = $_GET["id"];



    $product_rs = Database::search("SELECT product.price,product.description,product.title,product.datetime_added,
  product.delivery_fee,product.category_id,product.users_email,product.status_status_id FROM `product`  WHERE product.id='" . $pid . "'");

    $product_num = $product_rs->num_rows;

    if ($product_num == 1) {
        $product_data = $product_rs->fetch_assoc();

?>

        <!DOCTYPE html>
        <html lang="en">

        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title><?php echo $product_data["title"]; ?> | resto</title>
            <link rel="icon" href="resources/food-svgrepo-com.svg">
            <!-- Note: Bootstrap 5 and Material Icons are already included in header.php -->
            <style>
                .product-img-wrapper {
                    border-radius: 24px;
                    overflow: hidden;
                    box-shadow: 0 10px 30px rgba(0,0,0,0.08);
                    position: relative;
                }
                .product-img-wrapper img {
                    transition: transform 0.5s ease;
                    object-fit: cover;
                    width: 100%;
                    max-height: 500px;
                }
                .product-img-wrapper:hover img {
                    transform: scale(1.05);
                }
                .qty-input::-webkit-outer-spin-button,
                .qty-input::-webkit-inner-spin-button {
                    -webkit-appearance: none;
                    margin: 0;
                }
            </style>
        </head>

        <body>
            <?php require "header.php" ?>
            
            <div class="container my-5 py-4" data-aos="fade-up">
                <div class="row bg-white rounded-5 shadow-sm p-4 p-md-5 border" style="border-color: var(--border-color, rgba(0,0,0,0.05)) !important;">
                    
                    <!-- Left: Image -->
                    <div class="col-md-6 mb-4 mb-md-0">
                        <?php
                        $img_rs = Database::search("SELECT * FROM `product_img` WHERE `product_id` = '" . $pid . "'");
                        $img_num = $img_rs->num_rows;
                        $img_path = "https://via.placeholder.com/550x380?text=No+Image";
                        if ($img_num > 0) {
                            $img_data = $img_rs->fetch_assoc();
                            $img_path = $img_data["img_path"];
                        }
                        ?>
                        <div class="product-img-wrapper h-100 d-flex align-items-center justify-content-center bg-light">
                            <img src="<?php echo $img_path; ?>" alt="<?php echo $product_data["title"]; ?>">
                        </div>
                    </div>

                    <!-- Right: Content -->
                    <div class="col-md-6 d-flex flex-column justify-content-center px-lg-5">
                        <span class="badge bg-success rounded-pill px-3 py-2 fs-6 mb-3 align-self-start shadow-sm">
                            <span class="material-icons align-middle fs-5 me-1">check_circle</span> In Stock
                        </span>
                        
                        <h1 class="fw-bolder mb-3 text-capitalize" style="font-size: 2.5rem; color: var(--text-primary);"><?php echo $product_data["title"]; ?></h1>
                        <p class="text-secondary fs-5 mb-4 lh-base" style="color: var(--text-secondary);"><?php echo $product_data["description"]; ?></p>
                        
                        <?php
                        $price = $product_data["price"];
                        $adding_price = ($price / 100) * 5;
                        $new_price = $price + $adding_price;
                        ?>
                        
                        <div class="d-flex align-items-end gap-3 mb-4">
                            <h2 class="fw-bolder mb-0" style="color: #ffb703; font-size: 2.5rem;">Rs. <?php echo number_format((float)$price, 2); ?></h2>
                            <span class="text-decoration-line-through text-muted fs-4 mb-1">Rs. <?php echo number_format((float)$new_price, 2); ?></span>
                        </div>
                        
                        <div class="bg-light rounded-4 p-3 mb-4 border d-inline-block shadow-sm">
                            <div class="d-flex align-items-center text-muted fs-5">
                                <span class="material-icons text-primary me-2 fs-4">local_shipping</span>
                                Delivery Fee: <strong class="ms-2 text-dark">Rs. <?php echo number_format((float)$product_data["delivery_fee"], 2); ?></strong>
                            </div>
                        </div>

                        <div class="d-flex align-items-center gap-3 mb-5">
                            <label class="fw-bold fs-5 mb-0 text-dark">Quantity:</label>
                            <div class="input-group" style="width: 120px;">
                                <input type="number" class="form-control form-control-lg rounded-pill text-center qty-input shadow-sm border-0 bg-light fw-bold" value="1" min="1" id="qty_input">
                            </div>
                        </div>

                        <div class="d-flex gap-3 flex-wrap">
                            <button class="btn btn-warning rounded-pill px-4 py-3 fw-bold shadow-sm d-flex align-items-center flex-grow-1 justify-content-center" onclick="payNow(<?php echo $pid ?>);" style="font-size: 1.1rem;">
                                <span class="material-icons me-2">payments</span> Pay Now
                            </button>
                            <button class="btn btn-dark rounded-pill px-4 py-3 fw-bold shadow-sm d-flex align-items-center flex-grow-1 justify-content-center" onclick="addToCart(<?php echo $pid ?>);" style="font-size: 1.1rem;">
                                <span class="material-icons me-2">shopping_cart</span> Add to Cart
                            </button>
                            <button class="btn btn-outline-danger rounded-pill px-4 py-3 fw-bold shadow-sm d-flex align-items-center flex-grow-1 justify-content-center" onclick="addToWatchlist(<?php echo $pid ?>);" style="font-size: 1.1rem;">
                                <span class="material-icons me-2">favorite</span> Watchlist
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <div class="container mb-5 pb-5">
                <div class="d-flex justify-content-between align-items-center mb-4 mt-5">
                    <h3 class="fw-bold mb-0" style="color: var(--text-primary); border-left: 5px solid #ffb703; padding-left: 15px;">Related Products</h3>
                </div>
                <div class="row g-4">
                    <?php
                    $related_rs = Database::search("SELECT * FROM `product` WHERE `category_id`='" . $product_data["category_id"] . "' AND `id`!='" . $pid . "' LIMIT 4");
                    $related_num = $related_rs->num_rows;

                    if ($related_num > 0) {
                        while ($related_data = $related_rs->fetch_assoc()) {
                            $r_img_rs = Database::search("SELECT * FROM `product_img` WHERE `product_id`='" . $related_data["id"] . "'");
                            $r_img_data = $r_img_rs->fetch_assoc();
                            $r_img_path = empty($r_img_data["img_path"]) ? "https://via.placeholder.com/200?text=No+Image" : $r_img_data["img_path"];
                    ?>
                            <div class="col-sm-6 col-md-4 col-lg-3" data-aos="fade-up" data-aos-delay="100">
                                <div class="card h-100 border-0 shadow-sm rounded-4 product-card" style="background-color: var(--bg-surface); overflow: hidden; transition: transform 0.3s ease, box-shadow 0.3s ease;">
                                    <div class="position-relative">
                                        <a href="singleproductview.php?id=<?php echo $related_data["id"]; ?>">
                                            <img src="<?php echo $r_img_path; ?>" class="card-img-top object-fit-cover" alt="<?php echo $related_data["title"]; ?>" style="height: 200px;">
                                        </a>
                                        <button class="btn btn-light position-absolute rounded-circle shadow-sm p-2 d-flex justify-content-center align-items-center" 
                                                style="top: 10px; right: 10px; width: 35px; height: 35px; color: #dc3545;" 
                                                onclick="addToWatchlist(<?php echo $related_data['id']; ?>);" title="Add to Watchlist">
                                            <span class="material-icons" style="font-size: 18px;">favorite</span>
                                        </button>
                                    </div>
                                    <div class="card-body d-flex flex-column text-center p-3">
                                        <h5 class="card-title fw-bold text-truncate mb-2">
                                            <a href="singleproductview.php?id=<?php echo $related_data["id"]; ?>" style="text-decoration: none; color: var(--text-primary);">
                                                <?php echo $related_data["title"]; ?>
                                            </a>
                                        </h5>
                                        <h6 class="fw-bold text-warning fs-5 mt-auto mb-3">Rs. <?php echo number_format((float)$related_data["price"], 2); ?></h6>
                                        
                                        <button class="btn btn-warning rounded-pill fw-bold shadow-sm w-100 d-flex align-items-center justify-content-center gap-2" onclick="addToCart(<?php echo $related_data['id']; ?>);">
                                            <span class="material-icons fs-5">add_shopping_cart</span> Add to Cart
                                        </button>
                                    </div>
                                </div>
                            </div>
                    <?php
                        }
                    } else {
                    ?>
                        <div class="col-12 text-center text-muted mt-4">
                            <p>No related products found in this category.</p>
                        </div>
                    <?php
                    }
                    ?>
                </div>
            </div>

            <?php require "footer.php" ?>
            <script type="text/javascript" src="https://www.payhere.lk/lib/payhere.js"></script>
            <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
            <script src="script.js"></script>
            <script>
                if (typeof AOS !== 'undefined') {
                    AOS.init();
                }
            </script>
        </body>

        </html>

    <?php

    } else {
    ?>


<?php

    }
}
