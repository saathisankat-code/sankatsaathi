<?php
require 'db_connect.php';

// Categories order
$categoryOrder = ['impact-stories', 'news', 'programs', 'events'];

// Get selected category or default
$selectedCategory = isset($_GET['category']) && in_array($_GET['category'], $categoryOrder) ? $_GET['category'] : 'impact-stories';

// Get search query if any
$searchQuery = isset($_GET['search']) ? strtolower(trim($_GET['search'])) : '';

// Current page and pagination variables
$page = isset($_GET['page']) ? max(1, intval($_GET['page'])) : 1;
$limit = 9;
$offset = ($page - 1) * $limit;

// Base where clause with category filter
$sqlBase = "FROM blogs WHERE category = ?";

// Search filter by title or author if searchQuery set
if ($searchQuery !== '') {
    $sqlBase .= " AND (LOWER(title) LIKE CONCAT('%', ?, '%') OR LOWER(author) LIKE CONCAT('%', ?, '%'))";
}

// Count total posts for pagination
if ($searchQuery !== '') {
    $stmtCount = $conn->prepare("SELECT COUNT(*) AS total $sqlBase");
    $stmtCount->bind_param("sss", $selectedCategory, $searchQuery, $searchQuery);
} else {
    $stmtCount = $conn->prepare("SELECT COUNT(*) AS total $sqlBase");
    $stmtCount->bind_param("s", $selectedCategory);
}
$stmtCount->execute();
$totalRes = $stmtCount->get_result();
$totalPosts = $totalRes->fetch_assoc()['total'];
$totalPages = (int)ceil($totalPosts / $limit);
$stmtCount->close();

// Fetch paginated posts
if ($searchQuery !== '') {
    $stmt = $conn->prepare("SELECT id, title, heading, author, category, publishDate, image_url, content $sqlBase ORDER BY publishDate DESC LIMIT ? OFFSET ?");
    $stmt->bind_param("sssii", $selectedCategory, $searchQuery, $searchQuery, $limit, $offset);
} else {
    $stmt = $conn->prepare("SELECT id, title, heading, author, category, publishDate, image_url, content $sqlBase ORDER BY publishDate DESC LIMIT ? OFFSET ?");
    $stmt->bind_param("sii", $selectedCategory, $limit, $offset);
}
$stmt->execute();
$result = $stmt->get_result();

$blogs = [];
while ($row = $result->fetch_assoc()) {
    $blogs[] = $row;
}
$stmt->close();
$conn->close();

$badgeColors = [
    'news' => 'success',
    'milestone' => 'success',
    'award' => 'warning',
    'expansion' => 'info',
    'events' => 'warning',
    'fundraising' => 'success',
    'programs' => 'primary',
    'impact-stories' => 'danger',
];
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"/>
<meta name="viewport" content="width=device-width, initial-scale=1"/>
<title>All Blogs - Sankat Sathi</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"/>
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet"/>
<style>
    body { padding: 1rem; }
    .search-container { max-width: 400px; }
    .category-dropdown { min-width: 220px; }
    .card-img-top { height: 200px; object-fit: cover; }
    .back-button { }
    @media (max-width: 768px) {
        .desktop-only { display: none !important; }
        .mobile-only { display: flex !important; flex-direction: column; gap: 1rem;}
        .mobile-slider-row { margin-bottom: 1.4rem; }
        .mobile-header-row {
            display: flex; justify-content: space-between; align-items: center; gap: 1rem;
        }
        .mobile-header-row .category-dropdown {
            flex: 1;
            min-width: auto;
        }
        .mobile-header-row .back-button {
            white-space: nowrap;
        }
    }
    @media (min-width: 769px) {
        .desktop-only { display: flex !important; flex-direction: column; }
        .mobile-only { display: none !important; }
    }

    body{
        background: white;
    }
</style>
</head>
<body>

<h1 class="text-center mb-4">All Blogs - Sankat Sathi</h1>

<!-- Desktop header row: search left, category next, back button right -->
<div class="desktop-only d-flex align-items-center mb-4 justify-content-between gap-3 flex-wrap">
    <div class="d-flex align-items-center gap-3 flex-grow-1 max-w-600px">
        <div class="input-group search-container flex-grow-1">
            <input type="text" id="categorySearch" class="form-control" placeholder="Search by title or author..." autocomplete="off" value="<?= htmlspecialchars($searchQuery) ?>"/>
            <button class="btn btn-outline-secondary" type="button" id="searchGoBtn"><i class="fa-solid fa-magnifying-glass"></i></button>
        </div>
        <form method="get" id="categoryForm" style="width: 220px;">
            <input type="hidden" name="search" id="hiddenSearch" value="<?= htmlspecialchars($searchQuery) ?>"/>
            <select name="category" class="form-select category-dropdown" style="font-weight:600;font-size:1.15rem;" onchange="this.form.submit()">
                <?php foreach($categoryOrder as $cat): ?>
                    <option value="<?= $cat ?>" <?= ($selectedCategory == $cat) ? 'selected' : '' ?>>
                        <?= ucwords(str_replace('-', ' ', $cat)) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </form>
            <a href="/sankatsaathi/blogs.php" class="btn btn-outline-secondary back-button ms-auto">
        <i class="fa-solid fa-arrow-left"></i> 
    </a>
    </div>
</div>

<!-- Desktop cards grid -->
<div class="desktop-only">
    <div class="row">
        <?php if (empty($blogs)): ?>
            <p class="text-center">No blogs found matching your criteria.</p>
        <?php else: ?>
            <?php foreach ($blogs as $blog):
                $title = htmlspecialchars($blog['title']);
                $heading = htmlspecialchars($blog['heading']);
                $author = htmlspecialchars($blog['author']);
                $catLower = strtolower($blog['category']);
                $badgeClass = $badgeColors[$catLower] ?? 'danger';
                $date = date('F j, Y', strtotime($blog['publishDate']));
                $image = !empty($blog['image_url']) ? '/sankatsaathi/' . ltrim($blog['image_url'], '/') : 'https://via.placeholder.com/400x250?text=No+Image';
                $excerpt = strip_tags($blog['content']);
                if (strlen($excerpt) > 150) $excerpt = substr($excerpt, 0, 147) . '...';
            ?>
            <div class="col-lg-4 col-md-6 mb-4">
                <div class="card h-100 shadow-sm border-0">
                    <img src="<?= htmlspecialchars($image) ?>" alt="<?= $title ?>" class="card-img-top" />
                    <div class="card-body d-flex flex-column">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="badge bg-<?= $badgeClass ?>"><?= ucwords(str_replace('-', ' ', $catLower)) ?></span>
                            <small class="text-muted"><?= $date ?></small>
                        </div>
                        <h5 class="card-title fw-bold"><?= $title ?></h5>
                        <p class="card-text"><?= $excerpt ?></p>
                        <!-- <div class="mt-2"><span class="text-muted"><i class="fa fa-user"></i> <?= $author ?></span></div> -->
                        <a href="blog-details.php?id=<?= $blog['id'] ?>" class="btn btn-outline-danger mt-auto">Read More</a>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>

    <!-- Desktop pagination below cards -->
    <nav aria-label="Page navigation" class="my-3">
        <ul class="pagination justify-content-center">
            <li class="page-item <?= ($page <= 1) ? 'disabled' : '' ?>">
                <a class="page-link" href="?category=<?= $selectedCategory ?>&search=<?= urlencode($searchQuery) ?>&page=<?= max(1, $page-1) ?>">Prev</a>
            </li>
            <?php for ($i=1; $i <= $totalPages; $i++): ?>
                <li class="page-item <?= ($i == $page) ? 'active' : '' ?>">
                    <a class="page-link" href="?category=<?= $selectedCategory ?>&search=<?= urlencode($searchQuery) ?>&page=<?= $i ?>"><?= $i ?></a>
                </li>
            <?php endfor; ?>
            <li class="page-item <?= ($page >= $totalPages) ? 'disabled' : '' ?>">
                <a class="page-link" href="?category=<?= $selectedCategory ?>&search=<?= urlencode($searchQuery) ?>&page=<?= min($totalPages, $page+1) ?>">Next</a>
            </li>
        </ul>
    </nav>
</div>

<!-- Mobile top area -->
<div class="mobile-only">
    <!-- Search bar full width -->
     <!-- Search bar full width -->
    <div class="input-group search-container mb-3" style="width: 100%;">
        <input type="text" id="categorySearchMobile" class="form-control" placeholder="Search by title or author..." value="<?= htmlspecialchars($searchQuery) ?>" autocomplete="off" />
        <button class="btn btn-outline-secondary p-2" type="button" id="searchGoBtnMobile" style="padding: 0.35rem 0.75rem;">
            <i class="fa-solid fa-magnifying-glass" style="margin-right: 0;"></i>
        </button>
    </div>

    <!-- Row with category dropdown left and back button right -->
    <div class="mobile-header-row mb-3 d-flex align-items-center justify-content-between">
        <form method="get" id="categoryFormMobile" class="flex-grow-1 me-2" style="min-width: 0;">
            <input type="hidden" name="search" id="hiddenSearchMobile" value="<?= htmlspecialchars($searchQuery) ?>" />
            <select name="category" class="form-select category-dropdown" style="font-weight:600; font-size:1.05rem;" onchange="this.form.submit()">
                <?php foreach ($categoryOrder as $cat): ?>
                    <option value="<?= $cat ?>" <?= ($selectedCategory == $cat) ? 'selected' : '' ?>>
                        <?= ucwords(str_replace('-', ' ', $cat)) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </form>
        <a href="/sankatsaathi/blogs.php" class="btn btn-outline-secondary back-button" style="white-space: nowrap; flex-shrink: 0;">
            <i class="fa-solid fa-arrow-left" style="margin-right: 4px;"></i> Back
        </a>
    </div>

    <!-- Mobile 3-row sliders -->
    <div class="flex-column" style="gap:1rem;">
        <?php
        if (empty($blogs)) {
            echo '<p class="text-center">No blogs found matching your criteria.</p>';
        } else {
            $rows = array_chunk($blogs, 3);
            $sliderRowNum = 0;
            foreach ($rows as $row) {
                $sliderRowNum++;
        ?>
        <div id="sliderRow<?= $sliderRowNum ?>" class="carousel slide mobile-slider-row" data-bs-ride="carousel" data-bs-touch="true">
            <div class="carousel-inner">
                <?php
                $first = true;
                foreach ($row as $blog):
                    $title = htmlspecialchars($blog['title']);
                    $heading = htmlspecialchars($blog['heading']);
                    $author = htmlspecialchars($blog['author']);
                    $catLower = strtolower($blog['category']);
                    $badgeClass = $badgeColors[$catLower] ?? 'danger';
                    $date = date('F j, Y', strtotime($blog['publishDate']));
                    $image = !empty($blog['image_url'])
                        ? '/sankatsaathi/' . ltrim($blog['image_url'], '/')
                        : 'https://via.placeholder.com/400x250?text=No+Image';
                    $excerpt = strip_tags($blog['content']);
                    if (strlen($excerpt) > 150) $excerpt = substr($excerpt, 0, 147) . '...';
                ?>
                <div class="carousel-item <?= $first ? 'active' : '' ?>">
                    <div class="card h-100 shadow-sm border-0 w-100 mx-auto" style="max-width:100%;">
                        <img src="<?= htmlspecialchars($image) ?>" alt="<?= $title ?>" class="card-img-top" style="height:200px;object-fit:cover;" />
                        <div class="card-body d-flex flex-column">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="badge bg-<?= $badgeClass ?>"><?= ucwords(str_replace('-', ' ', $catLower)) ?></span>
                                <small class="text-muted"><?= $date ?></small>
                            </div>
                            <h5 class="card-title fw-bold"><?= $title ?></h5>
                            <p class="card-text"><?= $excerpt ?></p>
                            <!-- <div class="mt-2"><span class="text-muted"><i class="fa fa-user"></i> <?= $author ?></span></div> -->
                            <a href="blog-details.php?id=<?= $blog['id'] ?>" class="btn btn-outline-danger mt-auto">Read More</a>
                        </div>
                    </div>
                </div>
                <?php 
                $first = false; 
                endforeach;?>
            </div>
            <button class="carousel-control-prev" type="button" data-bs-target="#sliderRow<?= $sliderRowNum ?>" data-bs-slide="prev">
                <span class="carousel-control-prev-icon"></span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#sliderRow<?= $sliderRowNum ?>" data-bs-slide="next">
                <span class="carousel-control-next-icon"></span>
            </button>
        </div>
        <?php
            }
        }
        ?>
    </div>

    <!-- Mobile pagination below all -->
    <nav aria-label="Page navigation" class="my-3 mobile-only">
        <ul class="pagination justify-content-center">
            <li class="page-item <?= ($page <= 1) ? 'disabled' : '' ?>">
                <a class="page-link" href="?category=<?= $selectedCategory ?>&search=<?= urlencode($searchQuery) ?>&page=<?= max(1, $page - 1) ?>">Prev</a>
            </li>
            <?php for ($i=1; $i <= $totalPages; $i++): ?>
                <li class="page-item <?= ($i == $page) ? 'active' : '' ?>">
                    <a class="page-link" href="?category=<?= $selectedCategory ?>&search=<?= urlencode($searchQuery) ?>&page=<?= $i ?>"><?= $i ?></a>
                </li>
            <?php endfor; ?>
            <li class="page-item <?= ($page >= $totalPages) ? 'disabled' : '' ?>">
                <a class="page-link" href="?category=<?= $selectedCategory ?>&search=<?= urlencode($searchQuery) ?>&page=<?= min($totalPages, $page + 1) ?>">Next</a>
            </li>
        </ul>
    </nav>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // Desktop search submit
    function desktopSearch() {
        var val = document.getElementById('categorySearch').value.trim();
        document.getElementById('hiddenSearch').value = val;
        document.getElementById('categoryForm').submit();
    }
    document.getElementById('searchGoBtn').addEventListener('click', desktopSearch);
    document.getElementById('categorySearch').addEventListener('keyup', function(e) {
        // Search on Enter or auto-fetch all if empty
        if (e.key === 'Enter') {
            desktopSearch();
        } else if (this.value.trim() === '') {
            desktopSearch();
        }
    });

    // Mobile search submit
    function mobileSearch() {
        var val = document.getElementById('categorySearchMobile').value.trim();
        document.getElementById('hiddenSearchMobile').value = val;
        document.getElementById('categoryFormMobile').submit();
    }
    document.getElementById('searchGoBtnMobile').addEventListener('click', mobileSearch);
    document.getElementById('categorySearchMobile').addEventListener('keyup', function(e) {
        // Search on Enter or auto-fetch all if empty
        if (e.key === 'Enter') {
            mobileSearch();
        } else if (this.value.trim() === '') {
            mobileSearch();
        }
    });
</script>

</body>
</html>
