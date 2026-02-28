<?php include __DIR__ . '/includes/header.php';?>
<section class="hero-section text-center">
  <div class="container">
    <h1 class="animate__animated animate__fadeInDown">Deals You Can't Resist</h1>
    <p class="lead animate__animated animate__fadeInUp animate__delay-1s">Upto 70% off on Celebration Essentials</p>
    <a href="#products" class="btn btn-light btn-lg mt-3 animate__animated animate__pulse animate__infinite">Explore Now</a>
  </div>
</section>

<div class="container my-5">
  <!-- Filters -->
  <form class="row g-3 mb-4" method="get">
    <div class="col-md-3">
      <select name="cat" class="form-select">
        <option value="">All Categories</option>
        <?php
        $cats=$conn->query("SELECT DISTINCT category FROM products");
        while($c=$cats->fetch_assoc()) echo '<option value="'.$c['category'].'">'.$c['category'].'</option>';
        ?>
      </select>
    </div>
    <div class="col-md-3">
      <select name="sort" class="form-select">
        <option value="">Sort by</option>
        <option value="price_asc">Price Low-High</option>
        <option value="price_desc">Price High-Low</option>
        <option value="popular">Popularity</option>
      </select>
    </div>
    <div class="col-md-2"><button class="btn btn-primary w-100">Apply</button></div>
  </form>

  <!-- Products -->
 <div id="products" class="product-grid product-scroll">
    <div class="row g-3">   <!-- ADD THIS -->

        <?php
        $where = $order = '';
        if (!empty($_GET['cat'])) $where = " WHERE category='" . $conn->real_escape_string($_GET['cat']) . "' ";
        if (isset($_GET['sort'])) {
            switch ($_GET['sort']) {
                case 'price_asc': $order = ' ORDER BY price ASC '; break;
                case 'price_desc': $order = ' ORDER BY price DESC '; break;
                case 'popular': $order = ' ORDER BY RAND() '; break;
            }
        }

        $res = $conn->query("SELECT * FROM products $where $order LIMIT 24");
        while ($p = $res->fetch_assoc()):
        ?>

        <div class="col-6 col-md-4 col-lg-3">   <!-- ADD THIS -->
            <div class="card shadow h-100">
                <img src="uploads/products/<?= htmlspecialchars($p['image']) ?>"
                     class="card-img-top"
                     alt="<?= htmlspecialchars($p['name']) ?>">

                <div class="card-body d-flex flex-column">
                    <h6 class="card-title"><?= htmlspecialchars($p['name']) ?></h6>

                    <div class="mt-auto">
                        <span class="fw-bold text-danger">
                            ₹<?= number_format($p['price'] * (1 - $p['discount'] / 100), 2) ?>
                        </span>

                        <small class="text-muted text-decoration-line-through">
                            ₹<?= number_format($p['price'], 2) ?>
                        </small>

                        <div class="d-grid gap-2 mt-2">
                            <a href="product_details.php?id=<?= $p['id'] ?>" class="btn btn-sm btn-primary">Order Now</a>
                            <button class="btn btn-sm btn-outline-warning add-to-cart" data-id="<?= $p['id'] ?>">
                                Add to Cart
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <?php endwhile; ?>

    </div> <!-- row end -->
</div>


  <!-- CTA -->
  <div class="text-center mt-5">
    <a href="products.php" class="btn btn-outline-primary btn-lg">View All Products</a>
  </div>
</div>

<script>
/* Add to Cart via fetch */
document.querySelectorAll('.add-to-cart').forEach(btn=>{
  btn.addEventListener('click',function(){
    fetch('api/cart.php?action=add&id='+this.dataset.id)
      .then(r=>r.json()).then(d=> alert(d.msg));
  });
});
</script>
<?php include 'includes/footer.php'; ?>