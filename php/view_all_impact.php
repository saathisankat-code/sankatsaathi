<?php
require 'db_connect.php';

// Get the current page from query param, default to 1
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
if ($page < 1) $page = 1;

// Desktop settings - 6 posts per page
$desktop_limit = 6;
$desktop_offset = ($page - 1) * $desktop_limit;

// Mobile settings - 9 posts per page
$mobile_limit = 9;
$mobile_offset = ($page - 1) * $mobile_limit;

// Get total count for pagination (using desktop results count to keep consistent pagination)
$total_sql = "SELECT COUNT(*) AS total FROM blogs WHERE category = 'impact-stories'";
$total_res = $conn->query($total_sql);
$total_row = $total_res->fetch_assoc();
$total_posts = (int)$total_row['total'];
$total_pages_desktop = (int)ceil($total_posts / $desktop_limit);
$total_pages_mobile = (int)ceil($total_posts / $mobile_limit);

// Fetch desktop posts (6 per page)
$sql_desktop = "SELECT * FROM blogs WHERE category = 'impact-stories' ORDER BY publishDate DESC LIMIT $desktop_limit OFFSET $desktop_offset";
$result_desktop = $conn->query($sql_desktop);
$blogs_desktop = $result_desktop ? $result_desktop->fetch_all(MYSQLI_ASSOC) : [];

// Fetch mobile posts (9 per page)
$sql_mobile = "SELECT * FROM blogs WHERE category = 'impact-stories' ORDER BY publishDate DESC LIMIT $mobile_limit OFFSET $mobile_offset";
$result_mobile = $conn->query($sql_mobile);
$blogs_mobile = $result_mobile ? $result_mobile->fetch_all(MYSQLI_ASSOC) : [];

?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Impact Stories</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet" />
  <style>
    .card-img-fixed {
      width: 100%;
      max-height: 230px;
      min-height: 180px;
      object-fit: cover;
      border-top-left-radius: 0.375rem;
      border-bottom-left-radius: 0.375rem;
    }
    .card-body h4 {
      font-weight: 600;
    }
    .card.h-100 {
      height: 100%;
    }
    .row.g-4 > [class^='col-'] {
      display: flex;
    }
    /* Back icon button style */
    .btn-back-icon {
      border-radius: 50%;
      width: 45px;
      height: 45px;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 20px;
      background-color: #fff;
      border: 2px solid #e60000ff;
      color: #e60000ff;
      box-shadow: 0 2px 6px rgba(0,0,0,0.2);
      transition: all 0.2s ease-in-out;
      text-decoration: none;
    }
    .btn-back-icon:hover {
      background-color: #e60000ff;
      color: #fff;
      transform: scale(1.1);
      text-decoration: none;
    }
    /* Center heading */
    .header-container {
      position: relative;
      text-align: center;
    }
    .header-container .btn-back-icon {
      position: absolute;
      right: 0;
      top: 50%;
      transform: translateY(-50%);
    }
    /* Responsive toggling */
    @media (max-width: 768px) {
      .desktop-grid { display: none; }
      .mobile-sliders { display: block; }
      .carousel-item > .card { margin: 0 auto; max-width: 100%; }
    }
    @media (min-width: 769px) {
      .desktop-grid { display: flex; flex-wrap: wrap; }
      .mobile-sliders { display: none; }
    }
  </style>

</head>
<body>
  <section class="section-padding bg-light py-4">
    <div class="container">
      <!-- Header and back button -->
      <div class="header-container mb-4">
        <h2 class="fw-bold mb-1">Impact Stories</h2>
        <p class="lead mb-0 text-muted">Real stories from children who have transformed their lives</p>
        <a href="/sankatsaathi/news-stories.php" class="btn-back-icon" title="Back">
          <i class="fas fa-arrow-left"></i>
        </a>
      </div>


      <!-- Desktop Grid: 6 posts, 2 per row (col-lg-6) -->
      <div class="row g-4 desktop-grid">
        <?php if (!empty($blogs_desktop)) : ?>
          <?php foreach ($blogs_desktop as $blog):
            $imgRaw = trim($blog['image_url'] ?? '');
            $image = 'https://via.placeholder.com/600x400?text=No+Image';
            if (!empty($imgRaw)) {
              if (preg_match('/^https?:\/\//', $imgRaw)) {
                $image = htmlspecialchars($imgRaw);
              } else {
                $image = '/sankatsaathi/' . ltrim($imgRaw, '/');
                $image = htmlspecialchars($image);
              }
            }
            $heading = !empty($blog['heading']) ? htmlspecialchars($blog['heading']) : htmlspecialchars($blog['title']);
            $excerpt = strip_tags($blog['content']);
            if (strlen($excerpt) > 200) {
              $excerpt = substr($excerpt, 0, 197) . '...';
            }
            ?>
            <div class="col-lg-6 col-md-12 mb-4 d-flex">
              <div class="card border-0 shadow-sm h-100 w-100">
                <div class="row g-0 h-100">
                  <div class="col-md-5">
                    <img src="<?= $image ?>" alt="<?= $heading ?>" class="card-img-fixed" onerror="this.onerror=null;this.src='https://via.placeholder.com/600x400?text=No+Image';" />
                  </div>
                  <div class="col-md-7 d-flex flex-column">
                    <div class="card-body d-flex flex-column h-100">
                      <span class="badge bg-danger mb-2 align-self-start">Impact Story</span>
                      <h4><?= $heading ?></h4>
                      <p class="flex-grow-1"><?= $excerpt ?></p>
                      <a href="impact_blog_details.php?id=<?= $blog['id'] ?>" class="btn btn-outline-danger align-self-start mt-auto">Read Full Story</a>

                    </div>
                  </div>
                </div>
              </div>
            </div>
          <?php endforeach; ?>
        <?php else : ?>
          <p class="text-center">No impact stories available right now.</p>
        <?php endif; ?>
      </div>

      <!-- Mobile sliders: 9 posts per page and 3 vertical sliders of 3 posts each -->
      <div class="mobile-sliders">
        <?php
        if (!empty($blogs_mobile)) {
          $rows = array_chunk($blogs_mobile, 3);
          $rowCount = 0;
          foreach ($rows as $row) {
            $rowCount++;
            ?>
            <div id="carouselRow<?= $rowCount ?>" class="carousel slide mb-4" data-bs-ride="carousel" data-bs-touch="true">
              <div class="carousel-inner">
                <?php
                $first = true;
                foreach ($row as $blog) {
                  $imgRaw = trim($blog['image_url'] ?? '');
                  $image = 'https://via.placeholder.com/600x400?text=No+Image';
                  if (!empty($imgRaw)) {
                    if (preg_match('/^https?:\/\//', $imgRaw)) {
                      $image = htmlspecialchars($imgRaw);
                    } else {
                      $image = '/sankatsaathi/' . ltrim($imgRaw, '/');
                      $image = htmlspecialchars($image);
                    }
                  }
                  $heading = !empty($blog['heading']) ? htmlspecialchars($blog['heading']) : htmlspecialchars($blog['title']);
                  $excerpt = strip_tags($blog['content']);
                  if (strlen($excerpt) > 200) {
                    $excerpt = substr($excerpt, 0, 197) . '...';
                  }
                  ?>
                  <div class="carousel-item <?= $first ? 'active' : '' ?>">
                    <div class="card border-0 shadow-sm h-100 mx-auto" style="max-width:100%;">
                      <div class="row g-0 h-100">
                        <div class="col-md-5">
                          <img src="<?= $image ?>" alt="<?= $heading ?>" class="card-img-fixed" onerror="this.onerror=null;this.src='https://via.placeholder.com/600x400?text=No+Image';" />
                        </div>
                        <div class="col-md-7 d-flex flex-column">
                          <div class="card-body d-flex flex-column h-100">
                            <span class="badge bg-danger mb-2 align-self-start">Impact Story</span>
                            <h4><?= $heading ?></h4>
                            <p class="flex-grow-1"><?= $excerpt ?></p>
                            <a href="impact_blog_details.php?id=<?= $blog['id'] ?>" class="btn btn-outline-danger align-self-start mt-auto">Read Full Story</a>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                  <?php
                  $first = false;
                }
                ?>
              </div>
              <button class="carousel-control-prev" type="button" data-bs-target="#carouselRow<?= $rowCount ?>" data-bs-slide="prev">
                <span class="carousel-control-prev-icon"></span>
              </button>
              <button class="carousel-control-next" type="button" data-bs-target="#carouselRow<?= $rowCount ?>" data-bs-slide="next">
                <span class="carousel-control-next-icon"></span>
              </button>
            </div>
            <?php
          }
        }
        ?>
      </div>

      <!-- Pagination -->
      <div class="d-flex justify-content-center mt-4">
        <nav>
          <ul class="pagination">
            <li class="page-item <?= ($page <= 1) ? 'disabled' : '' ?>">
              <a class="page-link" href="?page=<?= $page - 1 ?>">Prev</a>
            </li>
            <?php for ($i = 1; $i <= $total_pages_desktop; $i++): ?>
              <li class="page-item <?= ($i == $page) ? 'active' : '' ?>">
                <a class="page-link" href="?page=<?= $i ?>"><?= $i ?></a>
              </li>
            <?php endfor; ?>
            <li class="page-item <?= ($page >= $total_pages_desktop) ? 'disabled' : '' ?>">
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
