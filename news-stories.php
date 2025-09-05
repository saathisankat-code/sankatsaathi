<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>News & Stories - Sankat Saathi Seva Foundation</title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Custom CSS -->
    <link rel="stylesheet" href="css/style.css">

    <link
  rel="stylesheet"
  href="https://cdn.jsdelivr.net/npm/swiper@9/swiper-bundle.min.css"
/>

    <style>
  .hero-overlay {
    height: 100vh; /* full viewport height */

    background-size: cover;
    display: flex;
    /* align-items: center;     */
    justify-content: center;  /* horizontal centering */
    text-align: center;
    color: #fff; /* white text */
    font-family: 'Poppins', sans-serif; /* attractive, clean font */
    padding-top: 100px; /* same as above */
  }
  .hero-overlay h1 {
    font-weight: 900; /* extra bold */
    font-size: 4rem;  /* larger */
  }
  .hero-overlay p.lead {
    font-weight: 600;
    font-size: 20px;
    max-width: 600px;
    margin: 0 auto;
  }

.navbar-nav .nav-item {
      margin-right: 12px;
    }
    .navbar-nav .nav-item:last-child {
      margin-right: 0;
    }

    /* Dropdown hidden by default */
    .navbar-nav .nav-item .dropdown {
      display: none;
      position: absolute;
      background: #fff;
      padding: 10px 0;
      margin-top: 1px;
      list-style: none;
      min-width: 200px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.1);
      border-radius: 6px;
      z-index: 1000;
    }

    /* Show dropdown on hover */
    .navbar-nav .nav-item:hover > .dropdown {
      display: block;
    }

    /* Dropdown items */
    .navbar-nav .dropdown li {
      padding: 0;
    }

    .navbar-nav .dropdown li a {
      display: block;
      padding: 10px 15px;
      color: #000;
      text-decoration: none;
      transition: background 0.2s;
    }

    /* Hover effect on dropdown items */
    .navbar-nav .dropdown li a:hover {
      background: #f5f5f5;
      color: #e62d26;
    }

    /* Navbar underline effect */
    .navbar-nav .nav-link {
      position: relative;
      display: inline-block;
      color: #000;
      padding: 5px 0;
      text-decoration: none;
    }

    .navbar-nav .nav-link::after {
      content: "";
      position: absolute;
      left: 0;
      bottom: -6px;
      width: 0;
      height: 2px;
      background-color: #e62d26;
      transition: width 0.3s ease-in-out;
      z-index: 5;
    }

    /* Hover underline */
    .navbar-nav .nav-link:hover::after {
      width: 90%;
    }

    /* Keep underline on active/current page */
    .navbar-nav .nav-link.active::after {
      width: 95%;
    }

    /* Active & hover text color */
    .nav-link:hover,
    .nav-link.active {
      color: #e62d26 !important;
    }

    /* Another version of nav-link (custom) */
    .navbar-nav .nav-link1 {
      position: relative;
      display: inline-block;
      color: #000;
      padding: 5px 0;
      text-decoration: none;
    }

    .navbar-nav .nav-link1::after {
      content: "";
      position: absolute;
      left: 0;
      bottom: -6px;
      width: 0;
      height: 2px;
      background-color: #e62d26;
      transition: width 0.3s ease-in-out;
      z-index: 5;
    }

    .nav-link1:hover,
    .nav-link1.active {
      color: #e62d26 !important;
    }


      /* Hide Bootstrap grid on small/mobile */
  @media (max-width: 767.98px) {
    .desktop-grid { display: none; }
    .mobile-slider { display: block; }
  }
  /* Show Bootstrap grid on larger screens */
  @media (min-width: 768px) {
    .desktop-grid { display: flex; flex-wrap: wrap; gap: 0.5rem; }
    .desktop-grid > .col-lg-4 {
      flex: 0 0 32%;
      max-width: 31.5%;
      margin-bottom: 1rem;
    }
    .mobile-slider { display: none; }
  }
  /* Testimonial card styling */
  .testimonial-card {
    background: #fff;
    padding: 1.5rem;
    box-shadow: 0 2px 10px rgb(0 0 0 / 0.1);
    border-radius: 0.5rem;
    height: 100%;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
  }
  .testimonial-content p {
    font-style: italic;
    font-size: 1rem;
    color: #333;
  }
  .testimonial-author h6 {
    margin-bottom: 0.25rem;
  }

  /* Swiper slide custom */
  .swiper-slide {
    padding: 1rem;
  }

</style>

</head>
<body>
   

        <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm fixed-top">
        <div class="container">
         <a class="navbar-brand" href="index.html">
    <img src="sankatsaathi.png" alt="Sankat Saathi" class="me-2" style="width:50px; height:auto;">
    <span class="fw-bold text-sankat" style="color: #e62d26; margin-top: 5px; display: inline-block;">Sankat Saathi</span>
</a>

            
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-5 me-auto">
                    <li class="nav-item ">
                            <a class="nav-link" href="about.html">About Us</a>
                    </li>
                        <li class="nav-item">
                            <a class="nav-link " href="get-involved.html">Get Involved</a>
                    </li>
                 
       
                       <li class="nav-item">
                        <a class="nav-link1 " href="impact-reports.html">Impact Reports</a>
                        <ul class="dropdown">
                            <li><a href="ambulance-seva.html">Ambulance Seva</a></li>
                            <li><a href="food-distribution.html">Food Distribution</a></li>
                            <li><a href="child-education.html">Child Education</a></li>
                        </ul>
                    </li>
                       <li class="nav-item">
                        <a class="nav-link active" href="news-stories.php">News & Stories</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="blogs.php">Blogs</a>

                    </li>
                </ul>
                
                <div class="d-flex">
                    <a href="donate.html" class="btn  me-2 " style="background-color: #e62d26; color:white;">Donate Now</a>
                    <a href="admin.html" class="btn  admin-btn">Admin</a>
                    <style>.admin-btn {border: 1px solid black;color: black;transition: all 0.3s ease;}.admin-btn:hover {background-color: rgb(85, 84, 84);color: white;}</style>

                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
<section class="hero-section" style="
    height: 50vh;

    background-image: url('banner.jpg');
    background-size: cover;
    background-position: center;">
<div class="hero-overlay">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-lg-8 mt-4">
        <h2>News & Stories</h2>
        <p class="lead">Discover the latest updates, achievements, and inspiring stories from our mission to eliminate classroom hunger.</p>
      </div>
    </div>
  </div>
</div>
</section>


    <!-- Latest News Section -->
<section class="section-padding">
    <div class="container mb-4">
        <div class="text-center mb-5 mt-3">

            <h2 class="fw-bold">Latest News</h2>
            <p class="lead">Stay updated with our recent achievements and milestones</p>
        </div>
        
        <div class="row" id="latest-news">
            <?php include 'php/get_latest_blogs.php'; ?>
        </div>
    </div>
</section>


<section class="section-padding">
  <div class="container ">
    <div class="row" id="impact-stories ">
      <?php include 'php/impact_stories.php'; ?>
    </div>
  </div>
</section>



    <!-- Testimonials Section -->
    <!-- <section class="section-padding">
        <div class="container mt-3">
            <div class="text-center mb-5">
                <h2 class="fw-bold">What Our Partners Say</h2>
                <p class="lead">Hear from our biggest contributors and supporters</p>
            </div>
            
            <div class="row">
                <div class="col-lg-4 mb-4">
                    <div class="testimonial-card">
                        <div class="testimonial-content mb-4">
                            <i class="fas fa-quote-left fa-2x text-danger mb-3"></i>
                            <p>"While we at NCML had heard about Sankat Saathi via various films, news articles, and images about the fabulous work it does tirelessly every day, visiting the schools and kitchens was really an eye-opener and a highly recommended experience for everyone."</p>
                        </div>
                        <div class="testimonial-author">
                            <h6 class="fw-bold">Bhuvan Atluri</h6>
                            <small class="text-muted">CEO, NCML MktYard Private Limited</small>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-4 mb-4">
                    <div class="testimonial-card">
                        <div class="testimonial-content mb-4">
                            <i class="fas fa-quote-left fa-2x text-danger mb-3"></i>
                            <p>"Hunger is not a natural disaster but man-made one to a large extent. Hence, I feel, it is our duty to make India hunger-free. It was pleasant to know about the implementation of the Mid-Day Meal Programme by The Sankat Saathi Seva Foundation."</p>
                        </div>
                        <div class="testimonial-author">
                            <h6 class="fw-bold">Mr. Urmelesh Swami</h6>
                            <small class="text-muted">Head - Galway Foundation</small>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-4 mb-4">
                    <div class="testimonial-card">
                        <div class="testimonial-content mb-4">
                            <i class="fas fa-quote-left fa-2x text-danger mb-3"></i>
                            <p>"The Sankat Saathi Seva Foundation's implementation of the Mid-Day Meal Programme is a great initiative to address two Sustainable Development Goals – Zero Hunger and Quality Education with nutritious and quality food."</p>
                        </div>
                        <div class="testimonial-author">
                            <h6 class="fw-bold">Ms. Priyadarshini Nigam</h6>
                            <small class="text-muted">Head, CSR Newgen Software Technologies Ltd</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section> -->


    <section class="section-padding">
  <div class="container mt-3">
    <div class="text-center mb-5">
      <h2 class="fw-bold">What Our Partners Say</h2>
      <p class="lead">Hear from our biggest contributors and supporters</p>
    </div>

    <!-- Desktop grid -->
    <div class="row desktop-grid">
      <div class="col-lg-4 mb-4">
        <div class="testimonial-card">
          <div class="testimonial-content mb-4">
            <i class="fas fa-quote-left fa-2x text-danger mb-3"></i>
            <p>"While we at NCML had heard about Sankat Saathi via various films, news articles, and images about the fabulous work it does tirelessly every day, visiting the schools and kitchens was really an eye-opener and a highly recommended experience for everyone."</p>
          </div>
          <div class="testimonial-author">
            <h6 class="fw-bold">Bhuvan Atluri</h6>
            <small class="text-muted">CEO, NCML MktYard Private Limited</small>
          </div>
        </div>
      </div>
      
      <div class="col-lg-4 mb-4">
        <div class="testimonial-card">
          <div class="testimonial-content mb-4">
            <i class="fas fa-quote-left fa-2x text-danger mb-3"></i>
            <p>"Hunger is not a natural disaster but man-made one to a large extent. Hence, I feel, it is our duty to make India hunger-free. It was pleasant to know about the implementation of the Mid-Day Meal Programme by The Sankat Saathi Seva Foundation."</p>
          </div>
          <div class="testimonial-author">
            <h6 class="fw-bold">Mr. Urmelesh Swami</h6>
            <small class="text-muted">Head - Galway Foundation</small>
          </div>
        </div>
      </div>
      
      <div class="col-lg-4 mb-4">
        <div class="testimonial-card">
          <div class="testimonial-content mb-4">
            <i class="fas fa-quote-left fa-2x text-danger mb-3"></i>
            <p>"The Sankat Saathi Seva Foundation's implementation of the Mid-Day Meal Programme is a great initiative to address two Sustainable Development Goals – Zero Hunger and Quality Education with nutritious and quality food."</p>
          </div>
          <div class="testimonial-author">
            <h6 class="fw-bold">Ms. Priyadarshini Nigam</h6>
            <small class="text-muted">Head, CSR Newgen Software Technologies Ltd</small>
          </div>
        </div>
      </div>
    </div>

    <!-- Mobile Swiper Slider -->
    <div class="mobile-slider swiper mySwiper">
      <div class="swiper-wrapper">
        <div class="swiper-slide">
          <div class="testimonial-card">
            <div class="testimonial-content mb-4">
              <i class="fas fa-quote-left fa-2x text-danger mb-3"></i>
              <p>"While we at NCML had heard about Sankat Saathi via various films, news articles, and images about the fabulous work it does tirelessly every day, visiting the schools and kitchens was really an eye-opener and a highly recommended experience for everyone."</p>
            </div>
            <div class="testimonial-author">
              <h6 class="fw-bold">Bhuvan Atluri</h6>
              <small class="text-muted">CEO, NCML MktYard Private Limited</small>
            </div>
          </div>
        </div>
        <div class="swiper-slide">
          <div class="testimonial-card">
            <div class="testimonial-content mb-4">
              <i class="fas fa-quote-left fa-2x text-danger mb-3"></i>
              <p>"Hunger is not a natural disaster but man-made one to a large extent. Hence, I feel, it is our duty to make India hunger-free. It was pleasant to know about the implementation of the Mid-Day Meal Programme by The Sankat Saathi Seva Foundation."</p>
            </div>
            <div class="testimonial-author">
              <h6 class="fw-bold">Mr. Urmelesh Swami</h6>
              <small class="text-muted">Head - Galway Foundation</small>
            </div>
          </div>
        </div>
        <div class="swiper-slide">
          <div class="testimonial-card">
            <div class="testimonial-content mb-4">
              <i class="fas fa-quote-left fa-2x text-danger mb-3"></i>
              <p>"The Sankat Saathi Seva Foundation's implementation of the Mid-Day Meal Programme is a great initiative to address two Sustainable Development Goals – Zero Hunger and Quality Education with nutritious and quality food."</p>
            </div>
            <div class="testimonial-author">
              <h6 class="fw-bold">Ms. Priyadarshini Nigam</h6>
              <small class="text-muted">Head, CSR Newgen Software Technologies Ltd</small>
            </div>
          </div>
        </div>
      </div>
      <div class="swiper-pagination"></div>
    </div>
  </div>
</section>

<!-- Swiper JS -->
<script src="https://cdn.jsdelivr.net/npm/swiper@9/swiper-bundle.min.js"></script>
<script>
  function initSwiper() {
    if (window.innerWidth < 768) {
      new Swiper(".mySwiper", {
        slidesPerView: 1,
        spaceBetween: 15,
        loop: false,
        pagination: {
          el: ".swiper-pagination",
          clickable: true,
        },
        simulateTouch: true,
        grabCursor: true,
      });
    }
  }

  window.addEventListener("load", initSwiper);
  window.addEventListener("resize", () => {
    // Optional: implement re-init on resize if wanted
  });
</script>

    <!-- Call to Action -->
    <section class="section-padding bg-danger text-white ">

        <div class="container text-center mt-3 py-3">

            <h2 class="fw-bold mb-4 mt-3">Be Part of Our Story</h2>
            <p class="lead mb-4">Help us create more success stories and transform more lives through nutrition and education</p>
            <div class="row justify-content-center">
                <div class="col-md-6 mb-4">
                    <a href="donate.html" class="btn btn-dark btn-lg me-3 mb-2">Support Our Mission</a>

                    <a href="get-involved.html#partnership-contact" class="btn btn-dark btn-lg me-3 mb-2">Share Your Story</a>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <?php include 'footer.php'; ?>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Custom JS -->
    <script src="js/main.js"></script>
</body>
</html>
