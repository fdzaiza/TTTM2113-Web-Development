<?php
ob_start();
?>

<div class="card shadow border-0 border-start border-5 border-primary mb-4">
    <div class="card-body d-flex align-items-center justify-content-between p-4">
        <div class="d-flex align-items-center gap-3">
            <img src="<?= BASE_URL ?>logo.jpg" alt="NekoSheen Logo" class="shadow-sm border" style="width: 65px; height: 65px; object-fit: cover;">
            <div>
                <h1 class="fw-bold mb-1">Welcome to NekoSheen!</h1>
                <p class="text-muted mb-0">Choose your cozy cat window perches for your beloved one and make them purr with joy!</p>
            </div>
        </div>
        <div>
            <span class="badge bg-primary px-3 py-2 rounded-pill fs-6">🐾 Cat Comfort Hub</span>
        </div>
    </div>
</div>

<div id="productPromoCarousel" class="carousel slide shadow-sm rounded-4 overflow-hidden mb-4" data-bs-ride="carousel">

    <div class="carousel-indicators">
        <button type="button" data-bs-target="#productPromoCarousel" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
        <button type="button" data-bs-target="#productPromoCarousel" data-bs-slide-to="1" aria-label="Slide 2"></button>
        <button type="button" data-bs-target="#productPromoCarousel" data-bs-slide-to="2" aria-label="Slide 3"></button>
    </div>

    <div class="carousel-inner">
        
        <div class="carousel-item active bg-dark text-white text-center p-5">
            <div class="py-3 col-md-8 mx-auto">
                <span class="badge bg-danger mb-3 px-3 py-2 rounded-pill shadow-sm">🔥 Best Seller</span>
                <h2 class="fw-bold mb-3 display-6">Wooden Window Hammock 🛏️</h2>
                <p class="lead text-white-50 mb-4">
                    Give your cat a front-row seat to the outdoors with maximum comfort!
                </p>
                <a href="<?= BASE_URL ?>productcontroller" class="btn btn-light rounded-pill px-4 py-2 fw-bold shadow-sm">
                    Shop Now →
                </a>
            </div>
        </div>

        <div class="carousel-item bg-secondary text-white text-center p-5">
            <div class="py-3 col-md-8 mx-auto">
                <span class="badge bg-dark mb-3 px-3 py-2 rounded-pill shadow-sm">🐱 Perfect For Multi-Cats</span>
                <h2 class="fw-bold mb-3 display-6">Double Sunbed Perch 🐾</h2>
                <p class="lead text-white-50 mb-4">
                    2-tier space-saving design so all your furry best friends can lounge together.
                </p>
                <a href="<?= BASE_URL ?>productcontroller" class="btn btn-light rounded-pill px-4 py-2 fw-bold shadow-sm">
                    Shop Now →
                </a>
            </div>
        </div>

        <div class="carousel-item bg-primary text-white text-center p-5">
            <div class="py-3 col-md-8 mx-auto">
                <span class="badge bg-light text-dark mb-3 px-3 py-2 rounded-pill shadow-sm">✨ Premium Quality</span>
                <h2 class="fw-bold mb-3 display-6">Safe & Easy Suction Mounting 🪟</h2>
                <p class="lead text-white-50 mb-4">
                    Engineered for stability and safety. Easy to install on any glass window!
                </p>
                <a href="<?= BASE_URL ?>productcontroller" class="btn btn-light rounded-pill px-4 py-2 fw-bold shadow-sm">
                    Explore All Perches →
                </a>
            </div>
        </div>
    </div>

    <button class="carousel-control-prev" type="button" data-bs-target="#productPromoCarousel" data-bs-slide="prev">
        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
        <span class="visually-hidden">Previous</span>
    </button>
    <button class="carousel-control-next" type="button" data-bs-target="#productPromoCarousel" data-bs-slide="next">
        <span class="carousel-control-next-icon" aria-hidden="true"></span>
        <span class="visually-hidden">Next</span>
    </button>
</div>

<div class="card shadow-sm mb-4">
    <div class="card-body">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="mb-0">
                <i class="bi bi-box2-heart-fill text-primary me-2"></i>
                Featured Cat Window Perches
            </h5>
            <a href="<?= BASE_URL ?>productcontroller" class="text-primary text-decoration-none fw-semibold">
                View All <i class="bi bi-arrow-right"></i>
            </a>
        </div>

        <hr class="mb-4">

        <div class="row g-3">
            
            <!-- Produk 1 -->
            <div class="col-md-6 col-lg-3">
                <div class="card border border-light-subtle shadow-sm rounded-3 h-100 overflow-hidden">
                    <img src="<?= BASE_URL ?>images/p001.jpg" class="card-img-top bg-light" style="height: 200px; object-fit: contain;" alt="Wooden Window Hammock">
                    <div class="card-body p-3 d-flex flex-column justify-content-between">
                        <div>
                            <span class="badge bg-warning text-dark mb-2">Best Seller</span>
                            <h6 class="fw-bold text-dark mb-1">Wooden Window Hammock</h6>
                            <p class="text-muted small mb-3">Sturdy wooden frame with a soft, cozy bed for relaxing.</p>
                        </div>
                        <a href="<?= BASE_URL ?>productcontroller" class="btn btn-outline-primary btn-sm w-100 rounded-2">View Product</a>
                    </div>
                </div>
            </div>

            <!-- Produk 2 -->
            <div class="col-md-6 col-lg-3">
                <div class="card border border-light-subtle shadow-sm rounded-3 h-100 overflow-hidden">
                    <img src="<?= BASE_URL ?>images/p002.jpg" class="card-img-top bg-light" style="height: 200px; object-fit: contain;" alt="Hanging Swing Perch">
                    <div class="card-body p-3 d-flex flex-column justify-content-between">
                        <div>
                            <span class="badge bg-success mb-2">New</span>
                            <h6 class="fw-bold text-dark mb-1">Hanging Swing Perch</h6>
                            <p class="text-muted small mb-3">Charming hanging rope design for a breezy view.</p>
                        </div>
                        <a href="<?= BASE_URL ?>productcontroller" class="btn btn-outline-primary btn-sm w-100 rounded-2">View Product</a>
                    </div>
                </div>
            </div>

            <!-- Produk 3 -->
            <div class="col-md-6 col-lg-3">
                <div class="card border border-light-subtle shadow-sm rounded-3 h-100 overflow-hidden">
                    <img src="<?= BASE_URL ?>images/p003.jpg" class="card-img-top bg-light" style="height: 200px; object-fit: contain;" alt="Moon Shaped Lounge Perch">
                    <div class="card-body p-3 d-flex flex-column justify-content-between">
                        <div>
                            <span class="badge bg-primary mb-2">Popular</span>
                            <h6 class="fw-bold text-dark mb-1">Moon Lounge Perch</h6>
                            <p class="text-muted small mb-3">Unique curved structure with plush striped cushion.</p>
                        </div>
                        <a href="<?= BASE_URL ?>productcontroller" class="btn btn-outline-primary btn-sm w-100 rounded-2">View Product</a>
                    </div>
                </div>
            </div>

            <!-- Produk 4 -->
            <div class="col-md-6 col-lg-3">
                <div class="card border border-light-subtle shadow-sm rounded-3 h-100 overflow-hidden">
                    <img src="<?= BASE_URL ?>images/p004.jpg" class="card-img-top bg-light" style="height: 200px; object-fit: contain;" alt="Double Sunbed Perch">
                    <div class="card-body p-3 d-flex flex-column justify-content-between">
                        <div>
                            <span class="badge bg-secondary mb-2">2-Tier</span>
                            <h6 class="fw-bold text-dark mb-1">Double Sunbed Perch</h6>
                            <p class="text-muted small mb-3">Sturdy 2-tier suction perch perfect for two cats.</p>
                        </div>
                        <a href="<?= BASE_URL ?>productcontroller" class="btn btn-outline-primary btn-sm w-100 rounded-2">View Product</a>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

<div class="card shadow-sm mb-4">
    <div class="card-body text-center p-4">
        <div class="p-4 bg-primary bg-opacity-10 rounded-4 border-0">
            <h4 class="fw-bold text-dark mb-2">Want to see more comfy designs for your cat?</h4>
            <p class="text-secondary mb-3">Discover our full catalog of premium cat window perches!</p>
            <a href="<?= BASE_URL ?>productcontroller" class="btn btn-primary btn-lg rounded-pill px-4 fw-bold text-light shadow-sm">
                See All Products <i class="bi bi-arrow-right-circle-fill ms-2"></i>
            </a>
        </div>
    </div>
</div>

<?php
$content = ob_get_clean();
require_once 'layout.php';
?>