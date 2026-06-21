<?= $this->extend('staff/layout') ?>

<?= $this->section('title') ?>Product Details<?= $this->endSection() ?>

<?= $this->section('styles') ?>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>
  :root { --primary-color: rgb(113, 36, 36); --secondary-color:#2c3e50; }
  .page-header { display:flex; justify-content:space-between; align-items:center; margin-bottom:30px; padding-bottom:20px; border-bottom:2px solid #e9ecef; }
  .page-title { font-size:2rem; color: var(--secondary-color); font-weight:600; }
  .back-link { display:inline-flex; align-items:center; margin-bottom:20px; color: var(--primary-color); text-decoration:none; font-weight:500; }
  .back-link i { margin-right:8px; }
  .product-details { background:#fff; border-radius:10px; box-shadow:0 4px 15px rgba(0,0,0,0.05); padding:30px; display:grid; grid-template-columns:300px 1fr; gap:30px; }
  .product-image { width:100%; height:auto; border-radius:8px; object-fit:cover; }
  .product-info h2 { font-size:1.8rem; margin-bottom:15px; color: var(--secondary-color); }
  .product-meta { margin-bottom:20px; }
  .meta-item { display:flex; margin-bottom:10px; }
  .meta-label { width:120px; font-weight:600; color:#6c757d; }
  .meta-value { flex:1; }
  .stock-badge { display:inline-block; padding:5px 12px; border-radius:20px; font-size:.85rem; font-weight:600; }
  .stock-high { background:#d4edda; color:#155724; }
  .stock-medium { background:#fff3cd; color:#856404; }
  .stock-low { background:#f8d7da; color:#721c24; }
  .product-description { margin-top:20px; line-height:1.6; }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
  <a href="/staff/products" class="back-link"><i class="fas fa-arrow-left"></i> Back to Products</a>
  <div class="page-header">
    <h1 class="page-title">Product Details</h1>
  </div>
  <div class="product-details">
    <div class="product-image-container">
      <img src="/uploads/<?= $product['image'] ?>" alt="<?= $product['name'] ?>" class="product-image">
    </div>
    <div class="product-info">
      <h2><?= $product['name'] ?></h2>
      <div class="product-meta">
        <div class="meta-item">
          <div class="meta-label">Category:</div>
          <div class="meta-value"><?= $product['category'] ?></div>
        </div>
        <div class="meta-item">
          <div class="meta-label">Price:</div>
          <div class="meta-value">₱<?= number_format($product['price'], 2) ?></div>
        </div>
        <div class="meta-item">
          <div class="meta-label">Stock:</div>
          <div class="meta-value">
            <?php 
              $stock = $product['stock'];
              $stockClass = $stock > 10 ? 'stock-high' : ($stock > 5 ? 'stock-medium' : 'stock-low');
            ?>
            <span class="stock-badge <?= $stockClass ?>"><?= $stock ?></span>
          </div>
        </div>
      </div>
      <div class="product-description">
        <h3>Description</h3>
        <p><?= $product['description'] ?></p>
      </div>
    </div>
  </div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
  function toggleDropdown() {
    const dropdown = document.getElementById('userDropdown');
    dropdown.classList.toggle('show');
  }
  document.addEventListener('click', function(event) {
    const userMenu = document.querySelector('.user-menu');
    const dropdown = document.getElementById('userDropdown');
    if (!userMenu || !dropdown) return;
    if (!userMenu.contains(event.target)) { dropdown.classList.remove('show'); }
  });
<?= $this->endSection() ?>