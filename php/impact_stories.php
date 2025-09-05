<?php
require 'db_connect.php';

// Fetch all blogs where category='impact stories'
$sql = "SELECT * FROM blogs WHERE category = 'impact-stories' ORDER BY publishDate DESC";
$result = $conn->query($sql);

if (!$result) {
    echo "<p>Error retrieving data: " . htmlspecialchars($conn->error) . "</p>";
    exit;
}
?>
<!-- Swiper CSS -->
<link
  rel="stylesheet"
  href="https://cdn.jsdelivr.net/npm/swiper@9/swiper-bundle.min.css"
/>

<style>
  /* Mobile-first responsive design */
  .impact-stories-section {
    padding: 2rem 0;
  }
  
  /* Desktop grid styling */
  @media (min-width: 768px) {
    .desktop-grid {
      display: flex;
      flex-wrap: wrap;
      gap: 1.5rem;
    }
    .desktop-grid > div {
      flex: 0 0 calc(50% - 0.75rem);
      max-width: calc(50% - 0.75rem);
      margin-bottom: 1rem;
    }
    .mobile-slider { 
      display: none !important; 
    }
  }
  
  /* Mobile styling */
  @media (max-width: 767.98px) {
    .desktop-grid { 
      display: none !important; 
    }
    .mobile-slider { 
      display: block !important; 
    }
    
    .impact-stories-section {
      padding: 1.5rem 0;
    }
    
    .impact-stories-section h2 {
      font-size: 1.8rem;
      margin-bottom: 0.5rem;
    }
    
    .impact-stories-section .lead {
      font-size: 1rem;
      margin-bottom: 2rem;
    }
    
    /* Mobile slider improvements */
    .swiper-slide {
      padding: 0.5rem;
      height: auto !important;
    }
    
    .mobile-slide-content {
      display: flex;
      flex-direction: column;
      gap: 1rem;
    }
    
    .mobile-slide-content img {
      width: 100%;
      height: 200px;
      object-fit: cover;
      border-radius: 0.5rem;
    }
    
    .mobile-slide-content .content-wrapper {
      padding: 0 0.5rem;
    }
    
    .mobile-slide-content h4 {
      font-size: 1.1rem;
      font-weight: 600;
      margin: 0.5rem 0;
      line-height: 1.3;
    }
    
    .mobile-slide-content p {
      font-size: 0.9rem;
      line-height: 1.4;
      margin-bottom: 1rem;
      color: #555;
    }
    
    .mobile-slide-content .btn {
      font-size: 0.85rem;
      padding: 0.5rem 1rem;
      display: block;
      margin: 0 auto;
      text-align: center;
    }
    
    .swiper-pagination {
      position: relative;
      margin-top: 1rem;
    }
    
    .swiper-pagination-bullet {
      width: 8px;
      height: 8px;
      background: #e62d26;
      opacity: 0.5;
    }
    
    .swiper-pagination-bullet-active {
      opacity: 1;
    }
  }
  
  /* Desktop card improvements */
  .desktop-grid .card {
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    border-radius: 0.75rem;
    overflow: hidden;
  }
  
  .desktop-grid .card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 25px rgba(0,0,0,0.15);
  }
  
  .desktop-grid .card img {
    height: 200px;
    object-fit: cover;
  }
  
  .desktop-grid .card-body {
    padding: 1.5rem;
  }
  
  .desktop-grid .card-body h4 {
    font-size: 1.2rem;
    font-weight: 600;
    margin: 0.75rem 0;
    line-height: 1.3;
  }
  
  .desktop-grid .card-body p {
    color: #555;
    line-height: 1.5;
    margin-bottom: 1rem;
  }
  
  /* View All button improvements */
  .view-all-btn {
    margin-top: 2rem;
    padding: 0.75rem 2rem;
    font-weight: 600;
    border-radius: 0.5rem;
    transition: all 0.3s ease;
  }
  
  .view-all-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(230, 45, 38, 0.3);
  }
</style>

<section class="impact-stories-section bg-light">
  <div class="container">
    <div class="text-center mb-5">
      <h2 class="fw-bold">Impact Stories</h2>
      <p class="lead">Real stories from children who have transformed their lives</p>
    </div>

    <!-- Desktop grid (limit to 6 cards) -->
    <div class="desktop-grid">
      <?php
      $count = 0;
      while ($blog = $result->fetch_assoc()) :
        if ($count >= 6) break;  // Stop after 6 posts on desktop
        $count++;

        $image = !empty($blog['image_url']) ? htmlspecialchars($blog['image_url']) : 'https://via.placeholder.com/600x400?text=No+Image';
        $heading = !empty($blog['heading']) ? htmlspecialchars($blog['heading']) : htmlspecialchars($blog['title']);
        $excerpt = strip_tags($blog['content']);
        if (strlen($excerpt) > 200) {
          $excerpt = substr($excerpt, 0, 197) . '...';
        }
        $readMoreLink = "php/impact_blog_details.php?id=" . urlencode($blog['id']);
      ?>
        <div>
          <div class="card border-0 shadow-sm">
            <div class="row g-0">
              <div class="col-md-5">
                <img src="<?= $image ?>" alt="<?= $heading ?>" class="img-fluid w-100" />
              </div>
              <div class="col-md-7">
                <div class="card-body d-flex flex-column">
                  <span class="badge bg-danger align-self-start mb-2">Impact Story</span>
                  <h4><?= $heading ?></h4>
                  <p class="flex-grow-1"><?= $excerpt ?></p>
                  <a href="<?= $readMoreLink ?>" class="btn btn-outline-danger align-self-start mt-auto">Read Full Story</a>
                </div>
              </div>
            </div>
          </div>
        </div>
      <?php endwhile; ?>
    </div>

    <?php
    // Reset the result pointer for the mobile slider loop
    if ($result) $result->data_seek(0);
    ?>

    <!-- Mobile Swiper Slider (show all posts) -->
    <div class="mobile-slider swiper mySwiper">
      <div class="swiper-wrapper">
        <?php 
        $count = 0;
        while ($blog = $result->fetch_assoc()) :
          if ($count >= 6) break;  // Stop after 6 posts on mobile
          $count++;
          
          $image = !empty($blog['image_url']) ? htmlspecialchars($blog['image_url']) : 'https://via.placeholder.com/600x400?text=No+Image';
          $heading = !empty($blog['heading']) ? htmlspecialchars($blog['heading']) : htmlspecialchars($blog['title']);
          $excerpt = strip_tags($blog['content']);
          if (strlen($excerpt) > 100) {
            $excerpt = substr($excerpt, 0, 97) . '...';
          }
          $readMoreLink = "php/impact_blog_details.php?id=" . urlencode($blog['id']);
        ?>
          <div class="swiper-slide">
            <div class="card border-0 shadow-sm">
              <div class="mobile-slide-content">
                <img src="<?= $image ?>" alt="<?= $heading ?>" />
                <div class="content-wrapper">
                  <span class="badge bg-danger mb-2">Impact Story</span>
                  <h4><?= $heading ?></h4>
                  <p><?= $excerpt ?></p>
                  <a href="<?= $readMoreLink ?>" class="btn btn-outline-danger">Read Full Story</a>
                </div>
              </div>
            </div>
          </div>
        <?php endwhile; ?>
      </div>
      <div class="swiper-pagination"></div>
    </div>

    <div class="text-center mt-4">
      <a href="php/view_all_impact.php" class="btn btn-danger view-all-btn">View All Impact Stories</a>
    </div>
  </div>
</section>

<?php $conn->close(); ?>

<!-- Swiper JS -->
<script src="https://cdn.jsdelivr.net/npm/swiper@9/swiper-bundle.min.js"></script>
<script>
  function initSwiper() {
    if (window.innerWidth < 768) {
      const swiper = new Swiper(".mySwiper", {
        slidesPerView: 1,
        spaceBetween: 15,
        loop: false,
        pagination: {
          el: ".swiper-pagination",
          clickable: true,
          dynamicBullets: true,
        },
        simulateTouch: true,
        grabCursor: true,
        autoplay: {
          delay: 5000,
          disableOnInteraction: false,
        },
        breakpoints: {
          320: {
            slidesPerView: 1,
            spaceBetween: 10
          },
          480: {
            slidesPerView: 1,
            spaceBetween: 15
          }
        }
      });
      
      // Add touch events for better mobile experience
      swiper.on('touchStart', function() {
        document.body.style.overflow = 'hidden';
      });
      
      swiper.on('touchEnd', function() {
        document.body.style.overflow = '';
      });
    }
  }

  // Initialize swiper on load and resize
  document.addEventListener('DOMContentLoaded', function() {
    initSwiper();
    
    // Reinitialize on window resize
    let resizeTimer;
    window.addEventListener('resize', function() {
      clearTimeout(resizeTimer);
      resizeTimer = setTimeout(function() {
        const swiperInstance = document.querySelector('.mySwiper').swiper;
        if (swiperInstance) {
          swiperInstance.destroy(true, true);
        }
        initSwiper();
      }, 250);
    });
  });
</script>
