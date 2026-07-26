<?php
session_start();
require "connection.php";

if (!isset($_SESSION["u"])) {
    header("Location: index.php");
    exit();
}

$email = $_SESSION["u"]["email"];
$details_rs = Database::search("SELECT * FROM `users` WHERE `email`='" . $email . "'");
$image_rs = Database::search("SELECT * FROM `profile_img` WHERE `users_email`='" . $email . "'");
$address_rs = Database::search("SELECT * FROM `users_has_address` INNER JOIN `city` ON users_has_address.city_city_id = city.city_id INNER JOIN `district` ON city.district_district_id = district.district_id INNER JOIN `province` ON district.province_province_id = province.province_id WHERE `users_email`='" . $email . "'");

$details_data = $details_rs->fetch_assoc();
$image_data = $image_rs->fetch_assoc();
$address_data = $address_rs->fetch_assoc();
?>

<?php require "header.php"; ?>

<div class="container py-5 mt-4" style="min-height: 70vh;">
    <div class="row mb-4">
        <div class="col-12 text-center text-md-start">
            <h2 class="fw-bold d-flex justify-content-center justify-content-md-start align-items-center gap-2">
                <span class="material-icons fs-1 text-primary">account_circle</span>
                My Profile
            </h2>
            <p class="text-muted">Manage your account details and addresses here.</p>
        </div>
    </div>

    <div class="row g-4">
        <!-- Profile Sidebar -->
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm rounded-4 text-center p-4 sticky-top" style="top: 100px; background-color: var(--bg-surface); z-index: 10;">
                <div class="position-relative d-inline-block mx-auto mb-3">
                    <?php if (empty($image_data["path"])) { ?>
                        <img src="resources/user-circle-svgrepo-com (1).svg" id="viewImg" class="rounded-circle object-fit-cover shadow-sm border border-3 border-white" style="width: 150px; height: 150px;">
                    <?php } else { ?>
                        <img src="<?php echo $image_data["path"]; ?>" id="viewImg" class="rounded-circle object-fit-cover shadow-sm border border-3 border-white" style="width: 150px; height: 150px;">
                    <?php } ?>
                    
                    <label for="profileimg" class="position-absolute bottom-0 end-0 bg-warning text-dark rounded-circle p-2 shadow-sm" style="cursor: pointer; transform: translate(10%, -10%);">
                        <span class="material-icons fs-5">photo_camera</span>
                    </label>
                    <input type="file" class="d-none" id="profileimg" accept="image/*" onchange="changeImage();" />
                </div>

                <h4 class="fw-bold mb-1"><?php echo $details_data["fname"] . " " . $details_data["lname"]; ?></h4>
                <p class="text-muted small mb-3"><?php echo $email; ?></p>
                <p class="text-muted small mb-0"><span class="fw-bold">Joined:</span> <?php echo date("F Y", strtotime($details_data["joined_date"])); ?></p>
            </div>
        </div>

        <!-- Profile Details -->
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm rounded-4 mb-4" style="background-color: var(--bg-surface);">
                <div class="card-body p-4 p-md-5">
                    <h4 class="fw-bold mb-4 border-bottom pb-3"><span class="material-icons align-middle text-warning me-2">person</span> Personal Information</h4>
                    
                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="form-floating">
                                <input type="text" class="form-control" id="fname" value="<?php echo $details_data["fname"]; ?>" placeholder="First Name">
                                <label for="fname">First Name</label>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-floating">
                                <input type="text" class="form-control" id="lname" value="<?php echo $details_data["lname"]; ?>" placeholder="Last Name">
                                <label for="lname">Last Name</label>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-floating">
                                <input type="text" class="form-control" value="<?php echo $details_data["mobile"]; ?>" readonly placeholder="Mobile">
                                <label>Mobile Number (Readonly)</label>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-floating">
                                <input type="text" class="form-control" value="<?php echo $details_data["password"]; ?>" readonly placeholder="Password">
                                <label>Password</label>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="form-floating">
                                <input type="email" class="form-control" value="<?php echo $email; ?>" readonly placeholder="Email">
                                <label>Email Address</label>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card border-0 shadow-sm rounded-4 mb-4" style="background-color: var(--bg-surface);">
                <div class="card-body p-4 p-md-5">
                    <h4 class="fw-bold mb-4 border-bottom pb-3"><span class="material-icons align-middle text-warning me-2">location_on</span> Address Details</h4>
                    
                    <div class="row g-3">
                        <div class="col-12">
                            <div class="form-floating">
                                <input type="text" class="form-control" id="line1" value="<?php echo empty($address_data["line1"]) ? "" : $address_data["line1"]; ?>" placeholder="Address Line 1">
                                <label for="line1">Address Line 1</label>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="form-floating">
                                <input type="text" class="form-control" id="line2" value="<?php echo empty($address_data["line2"]) ? "" : $address_data["line2"]; ?>" placeholder="Address Line 2">
                                <label for="line2">Address Line 2</label>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-floating">
                                <select class="form-select" id="province">
                                    <option value="0">Select Province</option>
                                    <?php
                                    $province_rs = Database::search("SELECT * FROM `province`");
                                    while ($province_data = $province_rs->fetch_assoc()) {
                                        $selected = (!empty($address_data) && $address_data["province_id"] == $province_data["province_id"]) ? "selected" : "";
                                        echo "<option value='" . $province_data["province_id"] . "' $selected>" . $province_data["province_name"] . "</option>";
                                    }
                                    ?>
                                </select>
                                <label for="province">Province</label>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-floating">
                                <select class="form-select" id="district">
                                    <option value="0">Select District</option>
                                    <?php
                                    $district_rs = Database::search("SELECT * FROM `district`");
                                    while ($district_data = $district_rs->fetch_assoc()) {
                                        $selected = (!empty($address_data) && $address_data["district_id"] == $district_data["district_id"]) ? "selected" : "";
                                        echo "<option value='" . $district_data["district_id"] . "' $selected>" . $district_data["district_name"] . "</option>";
                                    }
                                    ?>
                                </select>
                                <label for="district">District</label>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-floating">
                                <select class="form-select" id="city">
                                    <option value="0">Select City</option>
                                    <?php
                                    $city_rs = Database::search("SELECT * FROM `city`");
                                    while ($city_data = $city_rs->fetch_assoc()) {
                                        $selected = (!empty($address_data) && $address_data["city_id"] == $city_data["city_id"]) ? "selected" : "";
                                        echo "<option value='" . $city_data["city_id"] . "' $selected>" . $city_data["city_name"] . "</option>";
                                    }
                                    ?>
                                </select>
                                <label for="city">City</label>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-floating">
                                <input type="text" class="form-control" id="pcode" value="<?php echo empty($address_data["postal_code"]) ? "" : $address_data["postal_code"]; ?>" placeholder="Postal Code">
                                <label for="pcode">Postal Code</label>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="text-end">
                <button class="btn btn-warning px-5 py-3 rounded-pill fw-bold shadow-sm d-inline-flex align-items-center gap-2" onclick="updateProfile();">
                    <span class="material-icons">save</span> Save Changes
                </button>
            </div>
        </div>
    </div>
</div>

<?php require "footer.php"; ?>

<style>
/* Custom styling for floating labels to adapt to dark mode */
.form-floating > .form-control,
.form-floating > .form-select {
    background-color: var(--bg-color);
    color: var(--text-primary);
    border-color: var(--border-color);
}
.form-floating > .form-control:focus,
.form-floating > .form-select:focus {
    border-color: #ffb703;
    box-shadow: 0 0 0 0.25rem rgba(255, 183, 3, 0.25);
}
.form-floating > label {
    color: var(--text-secondary);
}
.form-floating > .form-control:focus ~ label,
.form-floating > .form-control:not(:placeholder-shown) ~ label,
.form-floating > .form-select ~ label {
    color: #ffb703;
    background-color: transparent !important;
}
/* Ensure readonly fields look consistent */
.form-control[readonly] {
    background-color: var(--bg-surface);
    opacity: 0.8;
}
</style>