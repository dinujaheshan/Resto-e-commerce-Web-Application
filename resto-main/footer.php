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

</head>

<body>
    <!-- footer section -->
    <footer class="footer_section pt-5 pb-3" style="background-color: #1a1a1a; color: #f8f9fa; border-top: 3px solid #ffb703;">
        <div class="container">
            <div class="row g-4">
                <div class="col-md-4 footer-col text-center text-md-start">
                    <h4 class="fw-bold mb-4" style="color: #ffb703;">
                        <span class="material-icons align-middle me-2">storefront</span>Resto
                    </h4>
                    <p class="text-muted small lh-lg pe-md-4">
                        We provide the best, most delicious food right to your doorstep. Experience the taste of true culinary excellence with our 24/7 delivery service.
                    </p>
                    <div class="footer_social d-flex justify-content-center justify-content-md-start gap-3 mt-4">
                        <a href="#" class="text-white bg-dark rounded-circle d-flex align-items-center justify-content-center text-decoration-none transition-all hover-bg-warning" style="width: 40px; height: 40px; transition: 0.3s;">
                            <i class="fa fa-facebook fs-5" aria-hidden="true"></i>
                        </a>
                        <a href="#" class="text-white bg-dark rounded-circle d-flex align-items-center justify-content-center text-decoration-none transition-all hover-bg-warning" style="width: 40px; height: 40px; transition: 0.3s;">
                            <i class="fa fa-twitter fs-5" aria-hidden="true"></i>
                        </a>
                        <a href="#" class="text-white bg-dark rounded-circle d-flex align-items-center justify-content-center text-decoration-none transition-all hover-bg-warning" style="width: 40px; height: 40px; transition: 0.3s;">
                            <i class="fa fa-instagram fs-5" aria-hidden="true"></i>
                        </a>
                    </div>
                </div>
                <div class="col-md-4 footer-col text-center text-md-start">
                    <h4 class="fw-bold mb-4 text-white">
                        Contact Us
                    </h4>
                    <div class="contact_link_box d-flex flex-column gap-3">
                        <a href="#" class="text-muted text-decoration-none d-flex align-items-center justify-content-center justify-content-md-start hover-text-warning transition-all" style="transition: 0.3s;">
                            <i class="fa fa-map-marker fs-5 me-3 text-warning" aria-hidden="true"></i>
                            <span>Matale Rd, Galewela</span>
                        </a>
                        <a href="#" class="text-muted text-decoration-none d-flex align-items-center justify-content-center justify-content-md-start hover-text-warning transition-all" style="transition: 0.3s;">
                            <i class="fa fa-phone fs-5 me-3 text-warning" aria-hidden="true"></i>
                            <span>+94 78 427 3993</span>
                        </a>
                        <a href="#" class="text-muted text-decoration-none d-flex align-items-center justify-content-center justify-content-md-start hover-text-warning transition-all" style="transition: 0.3s;">
                            <i class="fa fa-envelope fs-5 me-3 text-warning" aria-hidden="true"></i>
                            <span>dinujaheshan659@gmail.com</span>
                        </a>
                    </div>
                </div>
                <div class="col-md-4 footer-col text-center text-md-start">
                    <h4 class="fw-bold mb-4 text-white">
                        Opening Hours
                    </h4>
                    <div class="d-flex flex-column gap-2 text-muted">
                        <p class="mb-1 d-flex justify-content-center justify-content-md-start align-items-center">
                            <span class="material-icons fs-6 me-2 text-warning">event_available</span> Everyday
                        </p>
                        <p class="mb-0 d-flex justify-content-center justify-content-md-start align-items-center">
                            <span class="material-icons fs-6 me-2 text-warning">schedule</span> 10.00 Am - 10.00 Pm
                        </p>
                    </div>
                </div>
            </div>
            
            <hr class="border-secondary mt-5 mb-4">
            
            <div class="footer-info text-center text-muted small">
                <p class="mb-1">
                    &copy; <span id="displayYear"></span> All Rights Reserved By <a href="#" class="text-warning text-decoration-none fw-bold">Resto.lk</a>
                </p>
                <p class="mb-0">
                    Designed By <a href="#" class="text-warning text-decoration-none fw-bold" target="_blank">Dinuja Heshan</a>
                </p>
            </div>
        </div>
    </footer>
    <!-- footer section -->

    <!-- Scroll to Top Button -->
    <a href="#" class="btn btn-warning rounded-circle shadow position-fixed d-flex justify-content-center align-items-center" id="scrollToTopBtn" style="bottom: 30px; right: 30px; width: 50px; height: 50px; display: none !important; z-index: 999; transition: all 0.3s ease; background-color: #ffb703; border: none;">
        <span class="material-icons text-dark fw-bold">arrow_upward</span>
    </a>
    <style>
        .hover-bg-warning:hover { background-color: #ffb703 !important; color: #000 !important; }
        .hover-text-warning:hover { color: #ffb703 !important; }
    </style>
    <script>
        // Set current year
        document.getElementById('displayYear').textContent = new Date().getFullYear();

        // Scroll to Top Logic
        window.onscroll = function() {
            var scrollBtn = document.getElementById("scrollToTopBtn");
            if (document.body.scrollTop > 300 || document.documentElement.scrollTop > 300) {
                scrollBtn.style.setProperty("display", "flex", "important");
                scrollBtn.style.opacity = "1";
            } else {
                scrollBtn.style.opacity = "0";
                setTimeout(() => {
                    if (document.body.scrollTop <= 300 && document.documentElement.scrollTop <= 300) {
                        scrollBtn.style.setProperty("display", "none", "important");
                    }
                }, 300);
            }
        };

        document.getElementById("scrollToTopBtn").addEventListener("click", function(e) {
            e.preventDefault();
            window.scrollTo({ top: 0, behavior: 'smooth' });
        });
    </script>

  <script src="js/jquery-3.4.1.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.0/dist/umd/popper.min.js" integrity="sha384-Q6E9RHvbIyZFJoft+2mJbHaEWldlvI9IOYy5n3zV9zzTtmI3UksdQRVvoxMfooAo" crossorigin="anonymous"></script>
  <script src="js/bootstrap.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js"></script>
  <script src="https://unpkg.com/isotope-layout@3.0.4/dist/isotope.pkgd.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-nice-select/1.1.0/js/jquery.nice-select.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <script>
    // Override default alert with SweetAlert2
    window.alert = function(msg) {
        if (typeof msg === 'string') {
            if (msg.toLowerCase() === 'success' || msg.toLowerCase().includes('successfully') || msg.toLowerCase().includes('has sent')) {
                return Swal.fire({
                    icon: 'success',
                    title: 'Success!',
                    text: msg,
                    confirmButtonColor: '#ffb703'
                });
            } else if (msg.toLowerCase().includes('please')) {
                return Swal.fire({
                    icon: 'info',
                    title: 'Notice',
                    text: msg,
                    confirmButtonColor: '#ffb703'
                });
            } else if (msg.toLowerCase().includes('removed')) {
                return Swal.fire({
                    icon: 'success',
                    title: 'Done',
                    text: msg,
                    confirmButtonColor: '#ffb703'
                });
            } else {
                return Swal.fire({
                    icon: 'warning',
                    title: 'Alert',
                    text: msg,
                    confirmButtonColor: '#ffb703'
                });
            }
        } else {
            return Swal.fire({
                icon: 'info',
                text: msg,
                confirmButtonColor: '#ffb703'
            });
        }
    };
  </script>
  
</body>

</html>