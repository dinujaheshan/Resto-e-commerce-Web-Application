<?php

require "connection.php";

$text = $_POST["t"];
$select = $_POST["s"];

$query = "SELECT * FROM `product`";

if (!empty($text) && empty($select)) {
    $query .= " WHERE `title` LIKE '%" . $text . "%'";
} else if (empty($text) && !empty($select)) {
    $query .= " WHERE `category_id`='" . $select . "'";
} else if (!empty($text) && !empty($select)) {
    $query .= " WHERE `title` LIKE '%" . $text . "%' AND `category_id`='" . $select . "'";
}

?>

<div class="container mt-2">
    <div class="row text-start">
        <div class="row">
       
            <?php

            if ("0" != $_POST["page"]) {

                $pageno = $_POST["page"];
            } else {

                $pageno = 1;
            }

            $product_rs = Database::search($query);
            $product_num = $product_rs->num_rows;

            $results_per_page = 12;
            $number_of_pages = ceil($product_num / $results_per_page);

            //echo ("$number_of_pages");

            $page_results = ($pageno - 1) * $results_per_page;

            $selected_rs = Database::search($query . " LIMIT " . $results_per_page . " OFFSET " . $page_results . "");

            $select_num = $selected_rs->num_rows;

            for ($x = 0; $x < $select_num; $x++) {
                $selected_data = $selected_rs->fetch_assoc();

                $product_img_rs = Database::search("SELECT * FROM `product_img` WHERE `product_id`='" . $selected_data["id"] . "'");
                $img_path = "https://via.placeholder.com/200?text=No+Image";
                if ($product_img_rs->num_rows > 0) {
                    $product_img_data = $product_img_rs->fetch_assoc();
                    $img_path = $product_img_data["img_path"];
                }
                ?>

                <!-- card -->
               
                <div class="col-lg-3 col-md-4 col-sm-6 mb-4">
                    <div class="product-grid6">

                        <div class="product-image6">

                            <a href="<?php echo "singleproductview.php?id=" . ($selected_data["id"]); ?>">
                                <img class="card-img-top mt-2" src="<?php echo $img_path; ?>" alt="<?php echo $selected_data["title"]; ?>">
                            </a>
                        </div>
                        <div class="product-content">
                            <h3 class="title"><?php echo $selected_data["title"]; ?></h3>
                            <div class="price">Rs.<?php echo $selected_data["price"]; ?>.00

                            </div>
                        </div>
                        <ul class="social">
                            <li><a href="<?php echo "singleproductview.php?id=" . ($selected_data["id"]); ?>" data-tip="Buy Now">
                                        <span class="material-icons align-middle text-dark">visibility</span>
                                    </a></li>
                            <li><button onclick="addToWatchlist(<?php echo $selected_data['id']; ?>);" style="border: none; background: transparent;"><a href="#" data-tip="Add to Wishlist"><span class="material-icons align-middle text-dark">favorite_border</span></a></button></li>
                            <li><button onclick="addToCart(<?php echo $selected_data['id']; ?>);" style="border: none; background: transparent;"><a href="#" data-tip="Add to Cart"><span class="material-icons align-middle text-dark">shopping_cart</span></a></button></li>
                        </ul>
                    </div>
                </div>
        
        <!-- card -->

    <?php

            }

    ?>
        </div> <!-- close inner row -->

<div class="offset-2 offset-lg-3 col-8 col-lg-6 text-center mb-3 mt-4">
    <nav aria-label="Page navigation example">
        <ul class="pagination pagination-lg justify-content-center">
            <li class="page-item <?php if ($pageno <= 1) { echo 'disabled'; } ?>">
                <a class="page-link" href="javascript:void(0);" <?php if ($pageno > 1) { ?> onclick="basicSearch(<?php echo ($pageno - 1) ?>);" <?php } ?> aria-label="Previous">
                    <span aria-hidden="true">&laquo;</span>
                </a>
            </li>

            <?php

            for ($x = 1; $x <= $number_of_pages; $x++) {
                if ($x == $pageno) {
            ?>

                    <li class="page-item active">
                        <a class="page-link" href="javascript:void(0);" onclick="basicSearch(<?php echo ($x); ?>);"><?php echo $x; ?></a>
                    </li>
                <?php
                } else {
                ?>
                    <li class="page-item">
                        <a class="page-link" href="javascript:void(0);" onclick="basicSearch(<?php echo ($x); ?>);"><?php echo $x; ?></a>
                    </li>
            <?php
                }
            }

            ?>

            <li class="page-item <?php if ($pageno >= $number_of_pages) { echo 'disabled'; } ?>">
                <a class="page-link" href="javascript:void(0);" <?php if ($pageno < $number_of_pages) { ?> onclick="basicSearch(<?php echo ($pageno + 1) ?>);" <?php } ?> aria-label="Next">
                    <span aria-hidden="true">&raquo;</span>
                </a>
            </li>
        </ul>
    </nav>
</div>
    </div> <!-- close offset-lg-1 -->
</div> <!-- close outer row -->
