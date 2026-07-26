<!DOCTYPE html>
<html>

<head>

  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />

  <link rel="shortcut icon" href="images/favicon.png" type="">
  <title>Book Table | Resto </title>
  <link rel="icon" href="resources/food-svgrepo-com.svg">
  <link rel="stylesheet" type="text/css" href="css/bootstrap.css" />
  <link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jquery-nice-select/1.1.0/css/nice-select.min.css" integrity="sha512-CruCP+TD3yXzlvvijET8wV5WxxEh5H8P4cmz0RFbKK6FlZ2sYl3AEsKlLPHbniXKSrDdFewhbmBK5skbdsASbQ==" crossorigin="anonymous" />
  <link href="css/font-awesome.min.css" rel="stylesheet" />
  <link href="css/style.css" rel="stylesheet" />
  <link href="css/responsive.css" rel="stylesheet" />
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=AR+One+Sans&family=Comfortaa:wght@500&family=Tilt+Neon&family=Young+Serif&display=swap" rel="stylesheet">

  <style>
    .book {
      cursor: pointer;
      font-family: 'AR One Sans', sans-serif;
      font-family: 'Comfortaa', sans-serif;
      font-family: 'Tilt Neon', sans-serif;
      font-family: 'Young Serif', serif;
      background-color: orange;
      font-size: 22px;
      padding: 15px 32px;
      border-radius: 5px;
    }

    .book:hover{
      background:#0694a7 ;
      color: white;
    }
  </style>

</head>

<body class="sub_page bg-light">
  <!-- book section -->
  <section class="book_section py-5">
    <div class="container my-5">
      <div class="heading_container text-center mb-5" data-aos="fade-down">
        <h2 class="display-5 fw-bold text-dark w-100" style="font-family: 'Outfit', sans-serif;">
          Book Your <span style="color: #ffbe33;">Table</span>
        </h2>
        <p class="text-muted mx-auto mt-2 w-100">Reserve your spot and enjoy a premium dining experience with us.</p>
      </div>
      
      <div class="row align-items-center bg-white rounded-4 shadow-lg overflow-hidden" style="border: 1px solid rgba(0,0,0,0.05);">
        
        <!-- Form Column -->
        <div class="col-md-6 p-5" data-aos="fade-right" data-aos-delay="100">
          <div class="form_container">
            <form action="">
              <div class="row g-4 mt-2">
                
                <div class="col-md-6">
                  <div class="form-group text-start">
                    <label for="fname" class="text-muted fw-bold mb-2"><i class="fa fa-user me-2"></i>First Name</label>
                    <input type="text" class="form-control rounded-3 px-3 py-2 bg-light border-0" id="fname" placeholder="Enter your first name">
                  </div>
                </div>
                
                <div class="col-md-6">
                  <div class="form-group text-start">
                    <label for="lname" class="text-muted fw-bold mb-2">Last Name</label>
                    <input type="text" class="form-control rounded-3 px-3 py-2 bg-light border-0" id="lname" placeholder="Enter your last name">
                  </div>
                </div>
                
                <div class="col-md-6">
                  <div class="form-group text-start">
                    <label for="mobile" class="text-muted fw-bold mb-2"><i class="fa fa-phone me-2"></i>Phone Number</label>
                    <input type="text" class="form-control rounded-3 px-3 py-2 bg-light border-0" id="mobile" placeholder="e.g. +94 7X XXX XXXX">
                  </div>
                </div>
                
                <div class="col-md-6">
                  <div class="form-group text-start">
                    <label for="email" class="text-muted fw-bold mb-2"><i class="fa fa-envelope me-2"></i>Email Address</label>
                    <input type="email" class="form-control rounded-3 px-3 py-2 bg-light border-0" id="email" placeholder="example@email.com">
                  </div>
                </div>
                
                <div class="col-md-6">
                  <div class="form-group text-start">
                    <label for="person" class="text-muted fw-bold mb-2"><i class="fa fa-users me-2"></i>No. of Persons</label>
                    <input type="number" class="form-control rounded-3 px-3 py-2 bg-light border-0" id="person" placeholder="How many people?">
                  </div>
                </div>
                
                <div class="col-md-6">
                  <div class="form-group text-start">
                    <label for="date" class="text-muted fw-bold mb-2"><i class="fa fa-calendar me-2"></i>Date</label>
                    <input type="date" class="form-control rounded-3 px-3 py-2 bg-light border-0" id="date">
                  </div>
                </div>
                
                <div class="col-12 mt-4 text-center text-md-start">
                  <button type="button" onclick="bookTable()" class="btn btn-warning btn-lg rounded-pill px-5 fw-bold text-dark shadow-sm w-100 py-3 mt-3" style="transition: all 0.3s ease;">
                    Reserve Table Now <i class="fa fa-arrow-right ms-2"></i>
                  </button>
                </div>
                
              </div>
            </form>
          </div>
        </div>
        
        <!-- Image Column -->
        <div class="col-md-6 p-0 d-none d-md-block" style="background-color: #f8f9fa;" data-aos="fade-left" data-aos-delay="200">
          <div class="map_container h-100 w-100 d-flex justify-content-center align-items-center p-4">
            <img src="resources/giphy.gif" alt="Booking Animation" class="img-fluid rounded-4 shadow" style="max-height: 450px; object-fit: cover;">
          </div>
        </div>
        
      </div>
    </div>
  </section>
  <!-- end book section -->



  <script src="js/jquery-3.4.1.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.0/dist/umd/popper.min.js" integrity="sha384-Q6E9RHvbIyZFJoft+2mJbHaEWldlvI9IOYy5n3zV9zzTtmI3UksdQRVvoxMfooAo" crossorigin="anonymous"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
  <script src="js/bootstrap.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js"></script>
  <script src="https://unpkg.com/isotope-layout@3.0.4/dist/isotope.pkgd.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-nice-select/1.1.0/js/jquery.nice-select.min.js"></script>
  <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
  <script src="script.js"></script>


</body>

</html>