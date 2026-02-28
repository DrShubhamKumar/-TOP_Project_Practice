<?php include 'includes/header.php'; ?>

<!-- Hero Section -->
<section class="hero-section">
    <div class="container">
        <h1 class="display-4 fw-bold">Celebrate Every Moment with Style</h1>
        <p class="lead">From birthdays to anniversaries, we have everything you need</p>
        <button class="btn btn-light btn-lg mt-3">Explore Products</button>
    </div>
</section>

<!-- Product Filters -->
<section class="filters-section py-4 bg-light">
    <div class="container">
        <div class="row g-3">
            <div class="col-md-3">
                <select class="form-select" id="categoryFilter">
                    <option value="">All Categories</option>
                    <option value="cake">Cakes</option>
                    <option value="decoration">Decorations</option>
                    <option value="gift">Gifts</option>
                </select>
            </div>
            <div class="col-md-3">
                <select class="form-select" id="priceFilter">
                    <option value="">Price Range</option>
                    <option value="0-500">₹0 - ₹500</option>
                    <option value="500-2000">₹500 - ₹2000</option>
                </select>
            </div>
            <div class="col-md-3">
                <select class="form-select" id="popularityFilter">
                    <option value="">Sort by</option>
                    <option value="popular">Most Popular</option>
                </select>
            </div>
            <div class="col-md-3">
                <div class="input-group">
                    <input type="text" class="form-control" placeholder="Search...">
                    <button class="btn btn-primary">Search</button>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Products Section -->
<section class="products-section py-5">
    <div class="container">
        <h2 class="text-center mb-4">Featured Products</h2>
        <div class="row" id="productsGrid">
            <!-- Sample Products -->
            <div class="col-lg-3 col-md-4 col-6">
                <div class="product-card">
                    <img src="https://via.placeholder.com/200" class="card-img-top" alt="Product">
                    <div class="card-body">
                        <h5 class="card-title">Birthday Cake</h5>
                        <p class="card-text">₹999 <del class="text-muted">₹1299</del></p>
                        <button class="btn btn-primary btn-sm">Add to Cart</button>
                    </div>
                </div>
            </div>
            <!-- Add more products similarly -->
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
