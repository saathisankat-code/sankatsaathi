<?php
require 'db_connect.php';  // Adjust this to your DB connection file

// Preferred order of categories
$categoryOrder = ['impact-stories', 'news', 'programs', 'events'];

// Fetch all blogs ordered by category and publish date desc
$sql = "SELECT id, title, heading, author, category, publishDate, image_url, content FROM blogs ORDER BY FIELD(category, '" . implode("','", $categoryOrder) . "'), publishDate DESC";
$result = $conn->query($sql);

$blogsByCategory = [];
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $cat = $row['category'];
        if (!isset($blogsByCategory[$cat])) {
            $blogsByCategory[$cat] = [];
        }
        $blogsByCategory[$cat][] = $row;
    }
}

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
$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>All Blogs - Sankat Sathi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet" />
    <style>
        body { padding: 1rem; background: #f7fafd;}
        .search-container { max-width: 350px; }
        .card-img-top { height: 200px; object-fit: cover; }
        .category-dropdown { min-width: 180px; font-weight: 600; }
        .back-button { white-space: nowrap; }
        @media (max-width: 768px) {
            .desktop-only { display: none !important; }
            .mobile-only { display: flex !important; flex-direction: column; gap: 1rem; }
            .mobile-header-row { display: flex; justify-content: space-between; align-items: center; gap: 1rem; }
            .mobile-header-row .category-dropdown { flex: 1; min-width: auto; }
            .mobile-header-row .back-button { flex-shrink: 0; }
            .mobile-slider-row { margin-bottom: 1.4rem; }
        }
        @media (min-width: 769px) {
            .desktop-only { display: flex !important; flex-direction: column; }
            .mobile-only { display: none !important; }
        }
    </style>
</head>
<body>
<h1 class="text-center mb-4">All Blogs - Sankat Sathi</h1>

<!-- Desktop header row: search left, category next, back button right -->
<div class="desktop-only d-flex align-items-center mb-4 justify-content-between gap-3 flex-wrap">
    <div class="d-flex align-items-center gap-3 flex-grow-1 max-w-600px">
        <div class="input-group search-container flex-grow-1">
            <input type="text" id="categorySearch" class="form-control" placeholder="Search blog title or author..." autocomplete="off" />
            <button class="btn btn-outline-secondary" type="button" id="searchGoBtn"><i class="fa-solid fa-magnifying-glass"></i></button>
        </div>
        <select id="desktopCategoryDD" class="form-select category-dropdown ms-3">
            <option value="all">All Categories</option>
            <?php foreach($categoryOrder as $cat): ?>
                <option value="<?= $cat ?>"><?= ucwords(str_replace('-', ' ', $cat)) ?></option>
            <?php endforeach; ?>
        </select>
        <a href="/sankatsaathi/admin.html" class="btn btn-outline-secondary back-button ms-auto">
        <i class="fa-solid fa-arrow-left" style="margin-right: 4px;"></i> Back
    </a>
    </div>
    
</div>

<!-- Desktop: Cards by category -->
<div class="desktop-only" id="desktopBlogs">
    <?php if (empty($blogsByCategory)): ?>
        <p class="text-center">No blogs found.</p>
    <?php else: ?>
        <?php foreach ($categoryOrder as $catKey): 
            if (!isset($blogsByCategory[$catKey])) continue;
            $displayName = ucwords(str_replace('-', ' ', $catKey));
        ?>
            <section id="cat-<?= htmlspecialchars($catKey) ?>" class="mb-5 blog-category-section" data-category="<?= $catKey ?>">
                <h3 class="fw-bold text-danger mb-4"><?= htmlspecialchars($displayName) ?></h3>
                <div class="row">
                    <?php foreach ($blogsByCategory[$catKey] as $blog):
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
                        <div class="col-lg-4 col-md-6 mb-4 blog-card"
                            data-title="<?= strtolower($title) ?>"
                            data-author="<?= strtolower($author) ?>"
                            data-category="<?= $catKey ?>">
                            <div class="card h-100 shadow-sm border-0">
                                <img src="<?= htmlspecialchars($image) ?>" alt="<?= $title ?>" class="card-img-top" />
                                <div class="card-body d-flex flex-column">
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <span class="badge bg-<?= $badgeClass ?>"><?= ucwords(str_replace('-', ' ', $catLower)) ?></span>
                                        <small class="text-muted"><?= $date ?></small>
                                    </div>
                                    <h5 class="card-title fw-bold"><?= $title ?></h5>
                                    <p class="card-text"><?= $excerpt ?></p>
                                    <a href="blog-details.php?id=<?= $blog['id'] ?>" class="btn btn-outline-danger mt-auto">Read More</a>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </section>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

<!-- Mobile top area -->
<div class="mobile-only">
    <div class="input-group search-container mb-3" style="width: 100%;">
        <input type="text" id="categorySearchMobile" class="form-control" placeholder="Search blog title or author..." autocomplete="off" />
        <button class="btn btn-outline-secondary p-2" type="button" id="searchGoBtnMobile" style="padding: 0.35rem 0.75rem;">
            <i class="fa-solid fa-magnifying-glass" style="margin-right: 0;"></i>
        </button>
    </div>
    <div class="mobile-header-row mb-3">
        <select id="mobileCategoryDD" class="form-select category-dropdown me-2">
            <option value="all">All Categories</option>
            <?php foreach ($categoryOrder as $cat): ?>
                <option value="<?= $cat ?>"><?= ucwords(str_replace('-', ' ', $cat)) ?></option>
            <?php endforeach; ?>
        </select>
        <a href="/sankatsaathi/admin.html" class="btn btn-outline-secondary back-button" style="white-space: nowrap;">
            <i class="fa-solid fa-arrow-left" style="margin-right: 4px;"></i> Back
        </a>
    </div>
    <div id="mobileSliders">
        <?php
        // Collate all blogs in preferred order for mobile use
        $allBlogs = [];
        foreach ($categoryOrder as $catKey) {
            if(!isset($blogsByCategory[$catKey])) continue;
            foreach ($blogsByCategory[$catKey] as $blog) {
                $blog['catKey'] = $catKey;
                $allBlogs[] = $blog;
            }
        }
        // 9 per page grid for swipe sliders, grouped in rows of 3:
        $rows = array_chunk($allBlogs, 3);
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
                $catKey = $blog['catKey'];
                $badgeClass = $badgeColors[$catLower] ?? 'danger';
                $date = date('F j, Y', strtotime($blog['publishDate']));
                $image = !empty($blog['image_url']) ? '/sankatsaathi/' . ltrim($blog['image_url'], '/') : 'https://via.placeholder.com/400x250?text=No+Image';
                $excerpt = strip_tags($blog['content']);
                if (strlen($excerpt) > 150) $excerpt = substr($excerpt, 0, 147) . '...';
            ?>
            <div class="carousel-item <?= $first ? 'active' : '' ?>">
                <div class="card h-100 shadow-sm border-0 w-100 mx-auto blog-card"
                    data-title="<?= strtolower($title) ?>"
                    data-author="<?= strtolower($author) ?>"
                    data-category="<?= $catKey ?>">
                    <img src="<?= htmlspecialchars($image) ?>" alt="<?= $title ?>" class="card-img-top" style="height:200px;object-fit:cover;" />
                    <div class="card-body d-flex flex-column">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="badge bg-<?= $badgeClass ?>"><?= ucwords(str_replace('-', ' ', $catLower)) ?></span>
                            <small class="text-muted"><?= $date ?></small>
                        </div>
                        <h5 class="card-title fw-bold"><?= $title ?></h5>
                        <p class="card-text"><?= $excerpt ?></p>
                        <a href="blog-details.php?id=<?= $blog['id'] ?>" class="btn btn-outline-danger mt-auto">Read More</a>
                    </div>
                </div>
            </div>
            <?php $first = false; endforeach; ?>
            </div>
            <button class="carousel-control-prev" type="button" data-bs-target="#sliderRow<?= $sliderRowNum ?>" data-bs-slide="prev">
                <span class="carousel-control-prev-icon"></span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#sliderRow<?= $sliderRowNum ?>" data-bs-slide="next">
                <span class="carousel-control-next-icon"></span>
            </button>
        </div>
        <?php } ?>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
// --- Unified Filtering Logic: Desktop and Mobile ---
function filterBlogsView(searchInputId, categoryDDId, cardContainerSel, sectionSel) {
    const searchTerm = document.getElementById(searchInputId).value.trim().toLowerCase();
    const selectedCategory = document.getElementById(categoryDDId).value;

    let anyMatch = false;
    let hasSection = document.querySelectorAll(sectionSel).length > 0;

    document.querySelectorAll(cardContainerSel).forEach(card => {
        const title = card.getAttribute('data-title');
        const author = card.getAttribute('data-author');
        const cardCat = card.getAttribute('data-category');

        const titleMatch = title.includes(searchTerm);
        const authorMatch = author.includes(searchTerm);
        const catMatch = selectedCategory === "all" || cardCat === selectedCategory;
        const shouldShow = (titleMatch || authorMatch) && catMatch;

        card.style.display = shouldShow ? '' : 'none';
        if (shouldShow) anyMatch = true;
    });

    // For desktop, show/hide sections based on presence of visible cards
    if(hasSection){
        document.querySelectorAll(sectionSel).forEach(section => {
            let visible = false;
            section.querySelectorAll(cardContainerSel).forEach(card => {
                if(card.style.display !== 'none') visible = true;
            });
            section.style.display = visible ? '' : 'none';
        });
    }

    // Optionally, show a no results message
    const blogsContainer = document.getElementById('desktopBlogs');
    const mobileSliders = document.getElementById('mobileSliders');
    if (!anyMatch) {
        if (blogsContainer && cardContainerSel === '.blog-card') {
            blogsContainer.innerHTML = '<p class="text-center">No blogs found.</p>';
        }
        if (mobileSliders && cardContainerSel === '.blog-card') {
            mobileSliders.innerHTML = '<p class="text-center">No blogs found.</p>';
        }
    }
}

document.getElementById('searchGoBtn').addEventListener('click', function(){
    filterBlogsView('categorySearch', 'desktopCategoryDD', '.blog-card', '.blog-category-section');
});
document.getElementById('categorySearch').addEventListener('keyup', function(e){
    filterBlogsView('categorySearch', 'desktopCategoryDD', '.blog-card', '.blog-category-section');
});
document.getElementById('desktopCategoryDD').addEventListener('change', function(){
    filterBlogsView('categorySearch', 'desktopCategoryDD', '.blog-card', '.blog-category-section');
});

document.getElementById('searchGoBtnMobile').addEventListener('click', function(){
    filterBlogsView('categorySearchMobile', 'mobileCategoryDD', '.blog-card', '');
});
document.getElementById('categorySearchMobile').addEventListener('keyup', function(e){
    filterBlogsView('categorySearchMobile', 'mobileCategoryDD', '.blog-card', '');
});
document.getElementById('mobileCategoryDD').addEventListener('change', function(){
    filterBlogsView('categorySearchMobile', 'mobileCategoryDD', '.blog-card', '');
});
</script>
</body>
</html>
