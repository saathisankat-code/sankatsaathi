<?php
require 'db_connect.php';

// Fetch latest 6 posts from 'news'
$sql = "SELECT * FROM blogs WHERE category = 'news' ORDER BY publishDate DESC LIMIT 6";
$result = $conn->query($sql);
?>

<!-- Include Swiper CSS for styling -->
<link
  rel="stylesheet"
  href="https://cdn.jsdelivr.net/npm/swiper@9/swiper-bundle.min.css"
/>

<style>
  /* Hide Bootstrap grid on mobile, show Swiper slider */
  @media (max-width: 767.98px) {
    .desktop-grid { display: none; }
    .mobile-slider { display: block; }
  }
  /* Show Bootstrap grid on larger screens, hide Swiper slider */
  @media (min-width: 768px) {
    .desktop-grid { display: flex; flex-wrap: wrap; gap: 1rem; }
    .desktop-grid > div {
      flex: 0 0 32%;
      max-width: 32%;
      margin-bottom: 1rem;
    }
    .mobile-slider { display: none; }
  }
  .swiper-slide {
    width: 100% !important; /* each slide full width */
  }
</style>


<div class="desktop-grid">
  <?php
  if ($result && $result->num_rows > 0) {
    $badgeColors = ['success'];
    while ($blog = $result->fetch_assoc()) {
      $title = htmlspecialchars($blog['title']);
      $category = htmlspecialchars($blog['category']);
      $date = date("F j, Y", strtotime($blog['publishDate']));

      $imgRaw = isset($blog['image_url']) ? trim($blog['image_url']) : '';
      if (!empty($imgRaw)) {
        if (preg_match('/^https?:\/\//', $imgRaw)) {
          $image = htmlspecialchars($imgRaw);
        } else {
          $image = '/sankatsaathi/' . ltrim($imgRaw, '/');
          $image = htmlspecialchars($image);
        }
      } else {
        $image = 'https://via.placeholder.com/400x250?text=No+Image';
      }

      $badgeClass = $badgeColors[array_rand($badgeColors)];

      $excerpt = strip_tags($blog['content']);
      if (strlen($excerpt) > 150) $excerpt = substr($excerpt, 0, 147) . '...';

      echo '
      <div class="col-lg-4 col-md-6 mb-4" style="flex: 0 0 32%; max-width: 32%;">
        <div class="card border-0 shadow-sm h-100">
          <img src="' . $image . '" class="card-img-top" style="height: 200px; object-fit: cover;" alt="' . $title . '" 
            onerror="this.onerror=null;this.src=\'https://via.placeholder.com/400x250?text=No+Image\';">
          <div class="card-body d-flex flex-column">
            <div class="d-flex justify-content-between align-items-center mb-2">
              <span class="badge bg-' . $badgeClass . '">' . ucfirst($category) . '</span>
              <small class="text-muted">' . $date . '</small>
            </div>
            <h5 class="card-title fw-bold">' . $title . '</h5>
            <p class="card-text flex-grow-1">' . $excerpt . '</p>
            <a href="/sankatsaathi/php/blog-details.php?id=' . $blog['id'] . '" class="btn btn-outline-danger mt-auto">Read More</a>
          </div>
        </div>
      </div>';
    }
  } else {
    echo '<p class="text-center">No blog posts available right now.</p>';
  }
  ?>
</div>

<!-- Mobile Swiper Slider -->
<div class="mobile-slider swiper mySwiper">
  <div class="swiper-wrapper">
    <?php
    // Reset result pointer for looping again if needed:
    if ($result) $result->data_seek(0);
    if ($result && $result->num_rows > 0) {
      $badgeColors = ['success'];
      while ($blog = $result->fetch_assoc()) {
        $title = htmlspecialchars($blog['title']);
        $category = htmlspecialchars($blog['category']);
        $date = date("F j, Y", strtotime($blog['publishDate']));

        $imgRaw = isset($blog['image_url']) ? trim($blog['image_url']) : '';
        if (!empty($imgRaw)) {
          if (preg_match('/^https?:\/\//', $imgRaw)) {
            $image = htmlspecialchars($imgRaw);
          } else {
            $image = '/sankatsaathi/' . ltrim($imgRaw, '/');
            $image = htmlspecialchars($image);
          }
        } else {
          $image = 'https://via.placeholder.com/400x250?text=No+Image';
        }

        $badgeClass = $badgeColors[array_rand($badgeColors)];

        $excerpt = strip_tags($blog['content']);
        if (strlen($excerpt) > 150) $excerpt = substr($excerpt, 0, 147) . '...';

        echo '

        <div class="swiper-slide">
          <div class="card border-0 shadow-sm h-100 mx-2">
            <img src="' . $image . '" class="card-img-top" style="height: 200px; object-fit: cover;" alt="' . $title . '" 
              onerror="this.onerror=null;this.src=\'https://via.placeholder.com/400x250?text=No+Image\';">
            <div class="card-body d-flex flex-column">
              <div class="d-flex justify-content-between align-items-center mb-2">
                <span class="badge bg-' . $badgeClass . '">' . ucfirst($category) . '</span>
                <small class="text-muted">' . $date . '</small>
              </div>
              <h5 class="card-title fw-bold">' . $title . '</h5>
              <p class="card-text flex-grow-1">' . $excerpt . '</p>
              <a href="/sankatsaathi/php/blog-details.php?id=' . $blog['id'] . '" class="btn btn-outline-danger mt-auto">Read More</a>

            </div>
          </div>
        </div>';
      }
    }
    ?>
  </div>
  <!-- Pagination bullets -->
  <div class="swiper-pagination"></div>
</div>

<?php
// View all button (below)
if ($result && $result->num_rows > 0) {

  echo '
  <div class="text-center mt-3">
    <a href="/sankatsaathi/php/view_all_news.php" class="btn btn-danger btn-lg">View All</a>
  </div>';

}
$conn->close();
?>

<!-- Swiper JS -->
<script src="https://cdn.jsdelivr.net/npm/swiper@9/swiper-bundle.min.js"></script>

<script>
// Initialize Swiper slider only on mobile
function initSwiper() {
  if (window.innerWidth < 768) {
    new Swiper(".mySwiper", {
      slidesPerView: 1,
      spaceBetween: 10,
      loop: false,
      pagination: {
        el: ".swiper-pagination",
        clickable: true,
      },
    });
  }
}
// Initialize on load and resize
window.addEventListener('load', initSwiper);
window.addEventListener('resize', () => {
  // Optional: You can add logic here to destroy and re-init swiper on resize
  // For simplicity, refresh page on resize to re-init (or implement more complex logic)
});
</script>
