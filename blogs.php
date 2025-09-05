<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Learn about the mission, vision, and impact of the Sankat Saathi Seva Foundation, a not-for-profit organization dedicated to eliminating classroom hunger in India.">
    <meta name="keywords" content="Sankat Saathi, mid-day meal, classroom hunger, education, nutrition, India, non-profit">
    <meta name="author" content="Sankat Saathi Seva Foundation">
    <title>Who We Are - Sankat Saathi Seva Foundation</title>

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-9ndCyUaIbzAi2FUVXJi0CjmCapSmO7SnpJef0486qhLnuZ2cdeRhO02iuK6FUUVM" crossorigin="anonymous">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" integrity="sha512-iecdLmaskl7CVkqkXNQ/ZH/XLlvWZOJyj7Yy7tcenmpD1ypASozpmT/E0iPtmFIB46ZmdtAc9eNBvH0H/ZpiBw==" crossorigin="anonymous">

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- Custom CSS -->
    <link rel="stylesheet" href="css/style.css">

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
</style>
</head>
<body>
    <!-- Navigation -->
    <!-- Navigation -->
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
                 
                    <li class="nav-item">
                        <a class="nav-link" href="about.html">About Us</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="get-involved.html">Get Involved</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link1" href="impact-reports.html">Impact Reports</a>
                        <ul class="dropdown">
                            <li><a href="ambulance-seva.html">Ambulance Seva</a></li>
                            <li><a href="food-distribution.html">Food Distribution</a></li>
                            <li><a href="child-education.html">Child Education</a></li>
                        </ul>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="news-stories.php">News & Stories</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="blogs.php">Blogs</a>
                    </li>
                </ul>
                
                <div class="d-flex">
                    <a href="donate.html" class="btn  me-2 " style="background-color: #e62d26; color:white;">Donate Now</a>
                    <a href="admin.html" class="btn admin-btn">Admin</a>
                    <style>.admin-btn {border: 1px solid black;color: black;transition: all 0.3s ease;}.admin-btn:hover {background-color: rgb(85, 84, 84);color: white;}</style>
                    <script>
                        // Check admin session status for navbar
                        fetch("php/check_admin.php")
                            .then(res => res.json())
                            .then(data => {
                                const adminBtn = document.querySelector('.admin-btn');
                                
                                if (adminBtn && data.logged_in) {
                                    // User is logged in - show "A" icon
                                    adminBtn.innerHTML = '<i class="fas fa-user-shield"></i>';
                                    adminBtn.title = 'Admin Dashboard (Logged In)';
                                    adminBtn.style.backgroundColor = '#e62d26';
                                    adminBtn.style.color = 'white';
                                    adminBtn.style.border = 'none';
                                } else if (adminBtn) {
                                    // User is not logged in - show "Admin" text
                                    adminBtn.innerHTML = 'Admin';
                                    adminBtn.title = 'Admin Login';
                                    adminBtn.style.backgroundColor = '';
                                    adminBtn.style.color = 'black';
                                    adminBtn.style.border = '1px solid black';
                                }
                            })
                            .catch(err => {
                                console.error('Admin session check failed', err);
                            });
                    </script>

                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <!-- <section class="hero-section" style="height: 60vh; background-image: url('banner.jpg'); background-size: cover; background-position: center;">
        <div class="hero-overlay">
            <div class="container">
                <div class="row align-items-center h-100">
                    <div class="col-lg-8">
                        <h1 class="display-4 fw-bold text-white mb-4">Our Vision & Mission</h1>
                        <p class="lead text-white">Guiding principles that drive our work every day</p>
                    </div>
                </div>
            </div>
        </div>
    </section> -->

        <section class="hero-section" style="

    height: 50vh;

    background-image: url('banner.jpg');
    background-size: cover;
    background-position: center;">
<div class="hero-overlay">
  <div class="container">
    <div class="row justify-content-center">

      <div class="col-lg-8 mt-5">
        <h2>Our Vision & Mission</h2>

        <p class="lead">Guiding principles that drive our work every day</p>
      </div>
    </div>
  </div>
</div>
</section>


    <!-- Vision and Mission -->
    <section class="section-padding bg-light mt-4 py-5">
        <div class="container">
            <!-- <div class="text-center mb-5">
                <h2 class="fw-bold">Our Vision & Mission</h2>
                <p class="lead">Guiding principles that drive our work every day</p>
            </div> -->            
            <div class="row">
                <div class="col-lg-6 mb-4">
                    <div class="card h-100 border-0 shadow-sm">
                        <div class="card-body text-center p-5">
                            <i class="fas fa-eye fa-3x text-danger mb-4" aria-hidden="true"></i>
                            <h3 class="fw-bold mb-4">Our Vision</h3>
                            <p class="lead">"No child in India shall be deprived of education because of hunger"</p>
                            <p>We envision a world where every child has access to education without the barrier of hunger. Our vision drives us to create sustainable solutions that ensure nutritional security for children across India.</p>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-6 mb-4">
                    <div class="card h-100 border-0 shadow-sm">
                        <div class="card-body text-center p-5">
                            <i class="fas fa-bullseye fa-3x text-danger mb-4" aria-hidden="true"></i>
                            <h3 class="fw-bold mb-4">Our Mission</h3>
                            <p class="lead">"To feed 3 million children every day by 2025"</p>
                            <p>We are committed to scaling our operations to reach more children in need. Our mission encompasses not just feeding children, but ensuring they receive nutritious, wholesome meals that support their growth and learning.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="section-padding">
  <div class="container">
    <div class="row" id="impact-stories ">
      <?php include 'php/all_blogs_six.php'; ?>
    </div>
  </div>
</section>

    <!-- Core Values -->
    <section class="section-padding py-5">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="fw-bold">Our Core Values</h2>
                <p class="lead">The principles that guide our operations and decision-making</p>
            </div>
            
            <div class="row">
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="card border-0 shadow-sm h-100 card-hover">
                        <div class="card-body text-center p-4">
                            <i class="fas fa-hands-helping fa-3x text-danger mb-3" aria-hidden="true"></i>
                            <h5 class="fw-bold">Service</h5>
                            <p>Dedicated service to children and communities in need, ensuring every action contributes to their well-being and development.</p>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="card border-0 shadow-sm h-100 card-hover">
                        <div class="card-body text-center p-4">
                            <i class="fas fa-shield-alt fa-3x text-danger mb-3" aria-hidden="true"></i>
                            <h5 class="fw-bold">Integrity</h5>
                            <p>Maintaining the highest standards of honesty, transparency, and ethical conduct in all our operations and relationships.</p>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="card border-0 shadow-sm h-100 card-hover">
                        <div class="card-body text-center p-4">
                            <i class="fas fa-lightbulb fa-3x text-danger mb-3" aria-hidden="true"></i>
                            <h5 class="fw-bold">Innovation</h5>
                            <p>Embracing creative solutions and technology to enhance our impact and reach more children effectively.</p>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="card border-0 shadow-sm h-100 card-hover">
                        <div class="card-body text-center p-4">
                            <i class="fas fa-users fa-3x text-danger mb-3" aria-hidden="true"></i>
                            <h5 class="fw-bold">Collaboration</h5>
                            <p>Working together with government, partners, and communities to create sustainable change and maximize impact.</p>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="card border-0 shadow-sm h-100 card-hover">
                        <div class="card-body text-center p-4">
                            <i class="fas fa-leaf fa-3x text-danger mb-3" aria-hidden="true"></i>
                            <h5 class="fw-bold">Sustainability</h5>
                            <p>Implementing environmentally responsible practices and creating long-term solutions for food security.</p>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="card border-0 shadow-sm h-100 card-hover">
                        <div class="card-body text-center p-4">
                            <i class="fas fa-award fa-3x text-danger mb-3" aria-hidden="true"></i>
                            <h5 class="fw-bold">Excellence</h5>
                            <p>Striving for the highest quality in everything we do, from food preparation to program delivery and impact measurement.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Impact Statistics -->
    <section class="section-padding bg-danger text-white py-5">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="fw-bold">Our Impact by Numbers</h2>
                <p class="lead">See how we're making a difference across India</p>
            </div>
            
            <div class="row text-center">
                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="stat-item">
                        <h3 class="stat-number text-white" data-target="4000000000">0</h3>
                        <p>Meals Served</p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="stat-item">
                        <h3 class="stat-number text-white" data-target="2250000">0</h3>
                        <p>Children Benefitted</p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="stat-item">
                        <h3 class="stat-number text-white" data-target="23111">0</h3>
                        <p>Schools Reached</p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="stat-item">
                        <h3 class="stat-number text-white" data-target="78">0</h3>
                        <p>Kitchen Locations</p>
                    </div>
                </div>
            </div>
            
            <div class="row mt-5">
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="text-center">
                        <h4 class="fw-bold">16 States & 3 Union Territories</h4>
                        <p>Our reach across India</p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="text-center">
                        <h4 class="fw-bold">47 ISO Certified Kitchens</h4>
                        <p>Food Safety Management System certified</p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="text-center">
                        <h4 class="fw-bold">Daily Operations</h4>
                        <p>Serving millions of meals every day</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Awards and Recognition -->
    <section class="section-padding py-5">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="fw-bold">Awards & Recognition</h2>
                <p class="lead">Our achievements and milestones</p>
            </div>
            
            <div class="row">
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="card border-0 shadow-sm text-center h-100">
                        <div class="card-body p-4">
                            <i class="fas fa-trophy fa-3x text-warning mb-3" aria-hidden="true"></i>
                            <h5 class="fw-bold">Food Safety Culture Award</h5>
                            <p class="text-muted">2025</p>
                            <p>Recognized for maintaining the highest standards in food safety and quality management.</p>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="card border-0 shadow-sm text-center h-100">
                        <div class="card-body p-4">
                            <i class="fas fa-globe fa-3x text-danger mb-3" aria-hidden="true"></i>
                            <h5 class="fw-bold">UN Recognition</h5>
                            <p class="text-muted">2024</p>
                            <p>4 Billion Meals milestone commemorated at the UN Headquarters, New York.</p>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="card border-0 shadow-sm text-center h-100">
                        <div class="card-body p-4">
                            <i class="fas fa-certificate fa-3x text-success mb-3" aria-hidden="true"></i>
                            <h5 class="fw-bold">ISO 22000:2018</h5>
                            <p class="text-muted">Ongoing</p>
                            <p>47 kitchens certified for Food Safety Management System ensuring quality and safety.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Call to Action -->
    <section class="section-padding bg-light py-5">
        <div class="container text-center">
            <h2 class="fw-bold mb-4">Join Our Mission</h2>
            <p class="lead mb-4">Be part of our journey to eliminate classroom hunger and transform lives through education</p>
            <div class="row justify-content-center">
                <div class="col-md-6">
                    <a href="donate.html" class="btn btn-danger btn-lg me-3 mb-2">Help Us Today</a>
                    <a href="get-involved.html" class="btn btn-danger btn-lg mb-2">Get Involved</a>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <?php include 'footer.php'; ?>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js" integrity="sha384-geWF76RCwLtnZ8qwWowPQNguL3RmwHVBC9FhGdlKrxdiJJigb/j/68SIy3Te4Bkz" crossorigin="anonymous"></script>
    
    <!-- Main JavaScript -->
    <script src="js/main.js"></script>
    
    <!-- Custom JS for Stat Counters -->
    <script>
        // Animate stat counters
        function animateStats() {
            const stats = document.querySelectorAll('.stat-number');
            stats.forEach(stat => {
                const target = parseInt(stat.getAttribute('data-target'));
                const duration = 2000; // Animation duration in ms
                const increment = target / (duration / 16); // Approx 60fps
                let current = 0;

                const updateStat = () => {
                    current += increment;
                    if (current >= target) {
                        stat.textContent = target.toLocaleString();
                    } else {
                        stat.textContent = Math.floor(current).toLocaleString();
                        requestAnimationFrame(updateStat);
                    }
                };
                updateStat();
            });
        }

        // Trigger animation when section is in view
        window.addEventListener('load', () => {
            const statsSection = document.querySelector('.section-padding.bg-danger');
            const observer = new IntersectionObserver((entries) => {
                if (entries[0].isIntersecting) {
                    animateStats();
                    observer.disconnect();
                }
            }, { threshold: 0.5 });
            observer.observe(statsSection);
        });
    </script>
</body>
</html>