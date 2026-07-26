<?php
require "connection.php";
session_start();

if (isset($_SESSION["u"])) {
    $user = $_SESSION["u"]["email"];
?>

<?php require "header.php"; ?>

<div class="container py-5 mt-4" style="min-height: 70vh;">
    <h2 class="fw-bold mb-4 d-flex align-items-center gap-2">
        <span class="material-icons fs-1 text-danger">favorite</span>
        My Watchlist
    </h2>

    <?php
    $watchlist_rs = Database::search("SELECT * FROM `watchlist` WHERE `users_email` = '" . $user . "'");
    $watchlist_num = $watchlist_rs->num_rows;

    if ($watchlist_num == 0) {
    ?>
        <!-- Empty Watchlist -->
        <div class="col-12">
            <div class="card border-0 shadow-sm rounded-4 text-center py-5" style="background-color: var(--bg-surface);">
                <div class="card-body">
                    <span class="material-icons text-muted" style="font-size: 80px; opacity: 0.5;">heart_broken</span>
                    <h3 class="mt-4 fw-bold">Your Watchlist is Empty</h3>
                    <p class="text-muted mb-4">You have no items saved in your watchlist.</p>
                    <a href="index.php" class="btn btn-warning px-4 py-2 rounded-pill fw-bold shadow-sm">
                        <span class="material-icons align-middle fs-5 me-1">storefront</span> Explore Menu
                    </a>
                </div>
            </div>
        </div>
    <?php
    } else {
    ?>
        <div class="row g-4">
            <?php
            for ($x = 0; $x < $watchlist_num; $x++) {
                $watchlist_data = $watchlist_rs->fetch_assoc();
                $list_id = $watchlist_data["product_id"];

                $product_rs = Database::search("SELECT * FROM `product` WHERE `id`='" . $list_id . "'");
                $product_data = $product_rs->fetch_assoc();

                $img_rs = Database::search("SELECT * FROM `product_img` WHERE `product_id`='" . $list_id . "'");
                $img_data = $img_rs->fetch_assoc();
            ?>
                <!-- Watchlist Item Card -->
                <div class="col-sm-6 col-md-4 col-lg-3">
                    <div class="card h-100 border-0 shadow-sm rounded-4 product-card" style="background-color: var(--bg-surface); overflow: hidden; transition: transform 0.3s ease, box-shadow 0.3s ease;">
                        <div class="position-relative">
                            <img src="<?php echo $img_data["img_path"]; ?>" class="card-img-top object-fit-cover" alt="Product Image" style="height: 200px;">
                            <button class="btn btn-light position-absolute rounded-circle shadow-sm p-2 d-flex justify-content-center align-items-center" 
                                    style="top: 10px; right: 10px; width: 35px; height: 35px; color: #dc3545;" 
                                    onclick="removeFromWatchlist(<?php echo $watchlist_data['id']; ?>);" title="Remove">
                                <span class="material-icons" style="font-size: 18px;">delete</span>
                            </button>
                        </div>
                        <div class="card-body d-flex flex-column text-center p-3">
                            <h5 class="card-title fw-bold text-truncate mb-2"><?php echo $product_data["title"]; ?></h5>
                            <h6 class="fw-bold text-warning fs-5 mt-auto mb-3">Rs. <?php echo number_format($product_data["price"], 2); ?></h6>
                            
                            <button class="btn btn-warning rounded-pill fw-bold shadow-sm w-100 d-flex align-items-center justify-content-center gap-2" onclick="addToCart(<?php echo $product_data['id']; ?>);">
                                <span class="material-icons fs-5">add_shopping_cart</span> Add to Cart
                            </button>
                        </div>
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

<?php require "footer.php"; ?>

<style>
.product-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 25px rgba(0,0,0,0.1) !important;
}
</style>

<?php
} else {
    header("Location: login.php");
}
?>
