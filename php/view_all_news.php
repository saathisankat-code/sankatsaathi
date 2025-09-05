<?php
require 'db_connect.php';

// Pagination setup
$limit = 9;  // 9 posts per page
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
if ($page < 1) $page = 1;
$offset = ($page - 1) * $limit;

// Count total posts
$total_sql = "SELECT COUNT(*) as total FROM blogs WHERE category = 'news'";
$total_res = $conn->query($total_sql);
$total_row = $total_res->fetch_assoc();
$total_posts = $total_row['total'];
$total_pages = ceil($total_posts / $limit);

// Fetch limited results
$sql = "SELECT * FROM blogs WHERE category = 'news' ORDER BY publishDate DESC LIMIT $limit OFFSET $offset";
$result = $conn->query($sql);
$blogs = $result ? $result->fetch_all(MYSQLI_ASSOC) : [];

$badgeColors = ['primary', 'secondary', 'success', 'danger', 'warning', 'info', 'dark'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>All News</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet" />
  <style>
    .card-img-top { height: 160px; object-fit: cover; }
    .btn-back-icon {
        border-radius: 50%;
        width: 45px; height: 45px;
        display: flex; align-items: center; justify-content: center;
        font-size: 20px; background-color: #fff;
        border: 2px solid #e60000ff; color: #e60000ff;
        box-shadow: 0 2px 6px rgba(0,0,0,0.2);
        transition: all 0.2s ease-in-out;
        text-decoration: none;
    }
    .btn-back-icon:hover { background-color: #e60000ff; color: #fff; text-decoration: none; }
    .header-container { position: relative; text-align: center; }
    .header-container .btn-back-icon { position: absolute; right: 0; top: 50%; transform: translateY(-50%); }


    /* Responsive toggle */
    @media (max-width: 768px) {
      .desktop-grid { display: none; }
      .mobile-sliders { display: block; }
      .carousel-item > .card { margin: 0 auto; } /* center card in mobile slider */
    }
    @media (min-width: 769px) {
      .desktop-grid { display: flex; flex-wrap: wrap; }
      .mobile-sliders { display: none; }
    }
  </style>
</head>
<body>

<section class="section-padding bg-light py-3">
  <div class="container">
    <!-- Header -->
    <div class="header-container mb-4 mt-2">
      <h2 class="fw-bold mb-1">Latest News</h2>
      <p class="lead mb-0 text-muted">Stay updated with our latest announcements</p>
      <a href="/sankatsaathi/news-stories.php" class="btn-back-icon" title="Back">
        <i class="fas fa-arrow-left"></i>
      </a>
    </div>

    <!-- Desktop Grid (3x3) -->
    <div class="row mt-3 desktop-grid">
      <?php if (!empty($blogs)) : ?>
        <?php foreach ($blogs as $blog):
          $title = htmlspecialchars($blog['title']);
          $category = htmlspecialchars($blog['category']);
          $date = date("F j, Y", strtotime($blog['publishDate']));
          $imgRaw = trim($blog['image_url'] ?? '');
          $image = $imgRaw ? (preg_match('/^https?:\/\//', $imgRaw) ? $imgRaw : '/sankatsaathi/' . ltrim($imgRaw, '/')) : 'https://via.placeholder.com/400x250?text=No+Image';
          $badgeClass = $badgeColors[array_rand($badgeColors)];
          $excerpt = substr(strip_tags($blog['content']), 0, 117) . '...';
        ?>
        <div class="col-lg-4 col-md-6 mb-4">
          <div class="card border-0 shadow-sm h-100">
            <img src="<?= $image ?>" class="card-img-top" alt="<?= $title ?>">
            <div class="card-body d-flex flex-column">
              <div class="d-flex justify-content-between align-items-center mb-2">
                <span class="badge bg-<?= $badgeClass ?>"><?= ucfirst($category) ?></span>
                <small class="text-muted"><?= $date ?></small>
              </div>
              <h5 class="card-title fw-bold"><?= $title ?></h5>
              <p class="card-text"><?= $excerpt ?></p>
              <a href="/sankatsaathi/php/blog-details.php?id=<?= $blog['id'] ?>" class="btn btn-outline-danger mt-auto">Read More</a>

            </div>
          </div>
        </div>
        <?php endforeach; ?>
      <?php endif; ?>
    </div>

    <!-- Mobile: 3 separate sliders, each slider shows 1 post per slide full width -->
    <div class="mobile-sliders">
      <?php 
      // Split posts into 3 groups for rows
      $rows = array_chunk($blogs, 3); // max 3 posts per row, max 3 rows (total 9 posts)
      $rowCount = 0;
      foreach ($rows as $row):
        $rowCount++;
      ?>
        <div id="carouselRow<?= $rowCount ?>" class="carousel slide mb-4" data-bs-ride="carousel" data-bs-touch="true">
          <div class="carousel-inner">
            <?php 
            $first = true;
            foreach ($row as $blog):
              $title = htmlspecialchars($blog['title']);
              $category = htmlspecialchars($blog['category']);
              $date = date("F j, Y", strtotime($blog['publishDate']));
              $imgRaw = trim($blog['image_url'] ?? '');
              $image = $imgRaw ? (preg_match('/^https?:\/\//', $imgRaw) ? $imgRaw : '/sankatsaathi/' . ltrim($imgRaw, '/')) : 'https://via.placeholder.com/400x250?text=No+Image';
              $badgeClass = $badgeColors[array_rand($badgeColors)];
              $excerpt = substr(strip_tags($blog['content']), 0, 100) . '...';
            ?>
            <div class="carousel-item <?= $first ? 'active' : '' ?>">
              <div class="card border-0 shadow-sm h-100 mx-auto" style="max-width: 100%;">
                <img src="<?= $image ?>" class="card-img-top" alt="<?= $title ?>">
                <div class="card-body d-flex flex-column">
                  <div class="d-flex justify-content-between align-items-center mb-2">
                    <span class="badge bg-<?= $badgeClass ?>"><?= ucfirst($category) ?></span>
                    <small class="text-muted"><?= $date ?></small>
                  </div>
                  <h5 class="card-title fw-bold"><?= $title ?></h5>
                  <p class="card-text"><?= $excerpt ?></p>
                  <a href="/sankatsaathi/php/blog-details.php?id=<?= $blog['id'] ?>" class="btn btn-outline-danger mt-auto">Read More</a>
                </div>
              </div>
            </div>
            <?php
            $first = false;
            endforeach;
            ?>
          </div>
          <button class="carousel-control-prev" type="button" data-bs-target="#carouselRow<?= $rowCount ?>" data-bs-slide="prev">
            <span class="carousel-control-prev-icon"></span>
          </button>
          <button class="carousel-control-next" type="button" data-bs-target="#carouselRow<?= $rowCount ?>" data-bs-slide="next">
            <span class="carousel-control-next-icon"></span>
          </button>
        </div>
      <?php endforeach; ?>
    </div>

    <!-- Pagination -->
    <div class="d-flex justify-content-center mt-4">
      <nav>
        <ul class="pagination">
          <li class="page-item <?= ($page <= 1) ? 'disabled' : '' ?>">
            <a class="page-link" href="?page=<?= $page - 1 ?>">Prev</a>
          </li>
          <?php for ($i = 1; $i <= $total_pages; $i++): ?>
            <li class="page-item <?= ($i == $page) ? 'active' : '' ?>">
              <a class="page-link" href="?page=<?= $i ?>"><?= $i ?></a>
            </li>
          <?php endfor; ?>
          <li class="page-item <?= ($page >= $total_pages) ? 'disabled' : '' ?>">
            <a class="page-link" href="?page=<?= $page + 1 ?>">Next</a>
          </li>
        </ul>
      </nav>
    </div>
  </div>
</section>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

<?php $conn->close(); ?>
