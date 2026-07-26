<?php
session_start();
require "connection.php";

if (!isset($_SESSION["u"])) {
    header("Location: login.php");
    exit();
}

$user = $_SESSION["u"]["email"];
$total = 0;
$subtotal = 0;
$shipping = 0;
?>

<?php require "header.php"; ?>

<div class="container py-5 mt-4" style="min-height: 70vh;">
    <h2 class="fw-bold mb-4 d-flex align-items-center gap-2">
        <span class="material-icons fs-1 text-warning">shopping_cart</span>
        My Cart
    </h2>

    <div class="row g-4">
        <?php
        $cart_rs = Database::search("SELECT * FROM `cart` WHERE `users_email` = '" . $user . "'");
        $cart_num = $cart_rs->num_rows;

        if ($cart_num == 0) {
        ?>
            <!-- Empty Cart -->
            <div class="col-12">
                <div class="card border-0 shadow-sm rounded-4 text-center py-5" style="background-color: var(--bg-surface);">
                    <div class="card-body">
                        <span class="material-icons text-muted" style="font-size: 80px; opacity: 0.5;">remove_shopping_cart</span>
                        <h3 class="mt-4 fw-bold">Your Cart is Empty</h3>
                        <p class="text-muted mb-4">Looks like you haven't added anything to your cart yet.</p>
                        <a href="index.php" class="btn btn-warning px-4 py-2 rounded-pill fw-bold shadow-sm">
                            <span class="material-icons align-middle fs-5 me-1">storefront</span> Continue Shopping
                        </a>
                    </div>
                </div>
            </div>
        <?php
        } else {
        ?>
            <!-- Cart Items List -->
            <div class="col-lg-8">
                <div class="card border-0 shadow-sm rounded-4 overflow-hidden" style="background-color: var(--bg-surface);">
                    <div class="card-header bg-transparent border-bottom-0 pt-4 pb-0 px-4 d-flex justify-content-between align-items-center">
                        <h5 class="fw-bold mb-0">Products (<?php echo $cart_num; ?>)</h5>
                        <a href="index.php" class="text-decoration-none text-warning fw-bold d-flex align-items-center gap-1">
                            <span class="material-icons fs-6">arrow_back</span> Continue Shopping
                        </a>
                    </div>
                    <div class="card-body p-4">
                        <?php
                        for ($x = 0; $x < $cart_num; $x++) {
                            $cart_data = $cart_rs->fetch_assoc();

                            $product_rs = Database::search("SELECT * FROM `product` WHERE `id` ='" . $cart_data["product_id"] . "'");
                            $product_data = $product_rs->fetch_assoc();

                            $total += $product_data["price"] * $cart_data["qty"];

                            // Default delivery fee if no address setup
                            $ship = $product_data["delivery_fee"];
                            $shipping += $ship;

                            $seller_rs = Database::search("SELECT * FROM `users` WHERE `email` ='" . $product_data["users_email"] . "'");
                            $seller_data = $seller_rs->fetch_assoc();
                            $seller = $seller_data["fname"] . " " . $seller_data["lname"];

                            $img_rs = Database::search("SELECT * FROM `product_img` WHERE `product_id`='" . $product_data['id'] . "'");
                            $img_data = $img_rs->fetch_assoc();
                        ?>
                            <!-- Item -->
                            <div class="row align-items-center mb-4 pb-4 border-bottom position-relative">
                                <div class="col-12 col-md-3 text-center text-md-start mb-3 mb-md-0">
                                    <img src="<?php echo $img_data["img_path"]; ?>" alt="Product" class="img-fluid rounded-3 shadow-sm object-fit-cover" style="height: 120px; width: 100%;">
                                </div>
                                <div class="col-12 col-md-5 mb-3 mb-md-0 text-center text-md-start">
                                    <h5 class="fw-bold mb-1"><?php echo $product_data["title"]; ?></h5>
                                    <p class="text-muted small mb-2"><span class="material-icons fs-6 align-middle me-1">store</span> <?php echo $seller; ?></p>
                                    <h6 class="fw-bold text-warning mb-0">Rs. <?php echo number_format($product_data["price"], 2); ?></h6>
                                    <p class="text-muted small mt-1 mb-0">Delivery: Rs. <?php echo number_format($ship, 2); ?></p>
                                </div>
                                <div class="col-12 col-md-4 text-center text-md-end">
                                    <div class="d-flex align-items-center justify-content-center justify-content-md-end gap-2 mb-3">
                                        <label class="small text-muted fw-bold">Qty:</label>
                                        <input class="form-control form-control-sm text-center fw-bold" style="width: 60px; background-color: var(--bg-color); color: var(--text-primary); border-color: var(--border-color);" type="number" value="<?php echo $cart_data["qty"]; ?>" min="1">
                                    </div>
                                    <button class="btn btn-outline-danger btn-sm rounded-pill px-3 shadow-sm" type="button" onclick="deleteFromCart(<?php echo $cart_data['cart_id']; ?>);">
                                        <span class="material-icons align-middle fs-6">delete_outline</span> Remove
                                    </button>
                                </div>
                            </div>
                        <?php
                        }
                        ?>
                    </div>
                </div>
            </div>

            <!-- Order Summary -->
            <div class="col-lg-4">
                <div class="card border-0 shadow-sm rounded-4 sticky-top" style="top: 100px; background-color: var(--bg-surface); z-index: 10;">
                    <div class="card-body p-4">
                        <h4 class="fw-bold mb-4">Order Summary</h4>
                        
                        <div class="d-flex justify-content-between mb-3">
                            <span class="text-muted">Subtotal</span>
                            <span class="fw-bold">Rs. <?php echo number_format($total, 2); ?></span>
                        </div>
                        <div class="d-flex justify-content-between mb-3">
                            <span class="text-muted">Shipping</span>
                            <span class="fw-bold">Rs. <?php echo number_format($shipping, 2); ?></span>
                        </div>
                        
                        <hr class="my-4" style="border-color: var(--border-color);">
                        
                        <div class="d-flex justify-content-between mb-4">
                            <span class="fw-bold fs-5">Total</span>
                            <span class="fw-bold fs-4 text-warning">Rs. <?php echo number_format($total + $shipping, 2); ?></span>
                        </div>
                        
                        <button class="btn btn-warning w-100 py-3 rounded-3 fw-bold fs-5 shadow-sm">
                            Proceed to Checkout
                        </button>
                        
                        <div class="mt-4 text-center text-muted small">
                            <span class="material-icons fs-6 align-middle me-1">security</span> Secure Checkout
                        </div>
                    </div>
                </div>
            </div>
        <?php
        }
        ?>
    </div>
</div>

<?php require "footer.php"; ?>