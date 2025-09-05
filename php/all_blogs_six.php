<?php
require 'db_connect.php';

$sql = "SELECT * FROM blogs ORDER BY publishDate DESC LIMIT 6";
$result = $conn->query($sql);

if (!$result) {
    echo "<p>Error retrieving data: " . htmlspecialchars($conn->error) . "</p>";
    exit;
}
$blogs = $result->fetch_all(MYSQLI_ASSOC);

$badgeColors = [
    'news' => 'primary',
    'milestone' => 'success',
    'award' => 'warning',
    'expansion' => 'info',
    'event' => 'secondary',
    'fundraising' => 'success',
    'programs' => 'info',
    'impact-stories' => 'danger'
];
?>

<section class="section-padding bg-light">
    <div class="container">
        <div class="text-center mb-5 mt-3">
            <h2 class="fw-bold">Latest Stories</h2>
            <p class="lead">Browse recent updates from all categories</p>
        </div>

        <!-- Desktop grid: equal height cards -->
        <div class="row desktop-grid g-4">
            <?php foreach ($blogs as $blog):
                $imgRaw = trim($blog['image_url'] ?? '');
                $image = !empty($imgRaw)
                    ? (preg_match('/^https?:\/\//', $imgRaw) ? htmlspecialchars($imgRaw) : '/sankatsaathi/' . ltrim($imgRaw, '/'))
                    : 'https://via.placeholder.com/600x400?text=No+Image';

                $heading = !empty($blog['heading']) ? htmlspecialchars($blog['heading']) : htmlspecialchars($blog['title']);
                $excerpt = strip_tags($blog['content']);
                if (strlen($excerpt) > 200) $excerpt = substr($excerpt, 0, 197) . '...';

                $categoryLower = strtolower($blog['category']);
                $badgeClass = $badgeColors[$categoryLower] ?? 'dark';
            ?>
            <div class="col-lg-6 d-flex">
                <div class="card border-0 shadow-sm flex-grow-1 d-flex flex-column">
                    <div class="row g-0 flex-grow-1">
                        <div class="col-md-5 blog-image-container">
                            <img src="<?= $image ?>" alt="<?= $heading ?>" class="img-fluid h-100 object-fit-cover rounded-start" onerror="this.onerror=null;this.src='https://via.placeholder.com/600x400?text=No+Image';" />
                        </div>
                        <div class="col-md-7 d-flex flex-column">
                            <div class="card-body d-flex flex-column h-100">
                                <span class="badge bg-<?= $badgeClass ?> align-self-start mb-2">
                                    <?= ucfirst(str_replace('-', ' ', $blog['category'])) ?>
                                </span>
                                <h4><?= $heading ?></h4>
                                <p class="flex-grow-1"><?= $excerpt ?></p>
                                <a href="php/blog-details.php?id=<?= $blog['id'] ?>" class="btn btn-outline-danger align-self-start mt-auto">Read Full Story</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

        <!-- Mobile slider -->
        <div id="mobileSlider" class="carousel slide mobile-slider mt-4" data-bs-ride="carousel" data-bs-touch="true">
            <div class="carousel-inner">
                <?php
                $first = true;
                foreach ($blogs as $blog):
                    $imgRaw = trim($blog['image_url'] ?? '');
                    $image = !empty($imgRaw)
                        ? (preg_match('/^https?:\/\//', $imgRaw) ? htmlspecialchars($imgRaw) : '/sankatsaathi/' . ltrim($imgRaw, '/'))
                        : 'https://via.placeholder.com/600x400?text=No+Image';

                    $heading = !empty($blog['heading']) ? htmlspecialchars($blog['heading']) : htmlspecialchars($blog['title']);
                    $excerpt = strip_tags($blog['content']);
                    if (strlen($excerpt) > 200) $excerpt = substr($excerpt, 0, 197) . '...';

                    $categoryLower = strtolower($blog['category']);
                    $badgeClass = $badgeColors[$categoryLower] ?? 'dark';
                ?>
                <div class="carousel-item <?= $first ? 'active' : '' ?>">
                    <div class="card border-0 shadow-sm w-100 mx-auto" style="max-width:600px;">
                        <div class="row g-0 flex-row h-100">
                            <div class="col-5 blog-image-container">
                                <img src="<?= $image ?>" alt="<?= $heading ?>" class="img-fluid h-100 object-fit-cover rounded-start" onerror="this.onerror=null;this.src='https://via.placeholder.com/600x400?text=No+Image';" />
                            </div>
                            <div class="col-7 d-flex flex-column">
                                <div class="card-body d-flex flex-column h-100">
                                    <span class="badge bg-<?= $badgeClass ?> align-self-start mb-2">
                                        <?= ucfirst(str_replace('-', ' ', $blog['category'])) ?>
                                    </span>
                                    <h4><?= $heading ?></h4>
                                    <p class="flex-grow-1"><?= $excerpt ?></p>
                                    <a href="php/blog-details.php?id=<?= $blog['id'] ?>" class="btn btn-outline-danger align-self-start mt-auto">Read Full Story</a>

                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <?php
                $first = false;
                endforeach;
                ?>
            </div>

            <button class="carousel-control-prev" type="button" data-bs-target="#mobileSlider" data-bs-slide="prev">
                <span class="carousel-control-prev-icon"></span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#mobileSlider" data-bs-slide="next">
                <span class="carousel-control-next-icon"></span>
            </button>
        </div>


        <div class="text-center mb-5 mt-4">
            <a href="php/show_all_blogs.php" class="btn btn-danger btn-lg">View All</a>

        </div>
    </div>
</section>

<style>
    /* Desktop and Mobile toggle */
    @media (min-width: 769px) {
        .mobile-slider { display: none; }
    }
    @media (max-width: 768px) {
        .desktop-grid { display: none; }
        .mobile-slider { display: block; }
        .carousel-item > .card {
            margin-left: auto;
            margin-right: auto;
            max-width: 100%;
        }
        .carousel-inner {
            /* Fix carousel inner height so images & content align nicely */
            min-height: 220px;
        }
    }

    /* Fix for large mobile screenshots - limit image dimensions */
    .blog-image-container {
        position: relative;
        overflow: hidden;
    }
    
    .blog-image-container img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        max-height: 250px; /* Limit maximum height */
        max-width: 100%; /* Ensure it doesn't overflow container */
    }
    
    /* Desktop specific adjustments */
    @media (min-width: 769px) {
        .blog-image-container img {
            max-height: 200px; /* Slightly smaller on desktop */
        }
    }
    
    /* Mobile specific adjustments */
    @media (max-width: 768px) {
        .blog-image-container img {
            max-height: 180px; /* Consistent height on mobile */
        }
    }
</style>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<?php
$conn->close();
?>
