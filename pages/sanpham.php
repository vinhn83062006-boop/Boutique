<!DOCTYPE html>
<html lang="vi">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Trang chủ - Túi Xinh Boutique</title>

  <!-- Bootstrap + Icon -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
  <link rel="stylesheet" href="../css/Style.css">
</head>

<body>
  <!-- Header -->
  <header class="text-center py-3 bg-light shadow-sm">
    <h1 class="fw-bold text-primary"><i class="bi bi-bag-heart-fill text-danger"></i> Túi Xinh Boutique</h1>
  </header>

  <!-- Navbar -->
  <nav>
    <a href="index.php"><i class="nav-item"></i> Trang chủ</a>
    <a href="sanpham.php"><i class="bi bi-bag"></i> Sản phẩm</a>
    <a href="feedback.php"><i class="bi bi-chat-dots"></i> Feedback</a>
    <a href="GioiThieu.html"><i class="nav-item"></i> Giới Thiệu</a>

    <!-- Icon tài khoản & giỏ hàng -->
    <a href="user.html" class="icon-btn"><i class="bi bi-person-circle"></i></a>
    <a href="giohang.html" class="icon-btn position-relative">
      <i class="bi bi-cart3"></i>
      <span id="cartCount" class="cart-count">0</span>
    </a>
  </nav>

  <!-- Sản phẩm nổi bật -->
  <div class="container my-5">
    <h2 class="text-center text-primary mb-4"><i class="bi bi-stars"></i> Sản phẩm nổi bật</h2>
    <div class="row" id="product-list">
      <?php include("data/sanpham.php"); ?>
      <?php foreach (array_slice($products, 0, 15) as $p): ?>
        <div class="col-6 col-md-3 mb-4">
          <div class="card product-card h-100 shadow-sm">
            <a href="chitietsp.php?id=<?= $p['id'] ?>">
              <img src="<?= $p['img'] ?>" class="card-img-top product-img" alt="<?= $p['name'] ?>">
            </a>
            <div class="card-body text-center">
              <h6><?= $p['name'] ?></h6>
              <p class="text-danger fw-bold"><?= number_format($p['price'], 0, ',', '.') ?>₫</p>
              <button class="btn btn-dark btn-sm"
                onclick="addToCart(<?= $p['id'] ?>, '<?= $p['name'] ?>', <?= $p['price'] ?>, '<?= $p['img'] ?>')">
                <i class="bi bi-cart-plus"></i> Thêm vào giỏ
              </button>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>

  <!-- Footer -->
  <footer class="text-center bg-dark text-white py-3 mt-5">
    &copy; 2025 Túi Xinh Boutique
  </footer>

  <!-- JS xử lý giỏ hàng -->
  <script>
    // ✅ Lấy key giỏ hàng theo user
    function getCartKey() {
      const user = JSON.parse(localStorage.getItem("currentUser"));
      return user ? "cart_" + user.email : "cart_guest";
    }

    // ✅ Thêm sản phẩm vào giỏ
    function addToCart(id, name, price, img) {
      let cart = JSON.parse(localStorage.getItem(getCartKey())) || [];
      const existing = cart.find(item => item.id === id);
      if (existing) existing.quantity++;
      else cart.push({ id, name, price, img, quantity: 1 });
      localStorage.setItem(getCartKey(), JSON.stringify(cart));
      updateCartCount();
      alert(`✅ Đã thêm "${name}" vào giỏ hàng!`);
    }

    // 🔔 Cập nhật số lượng hiển thị ở icon
    function updateCartCount() {
      const cart = JSON.parse(localStorage.getItem(getCartKey())) || [];
      const count = cart.reduce((sum, i) => sum + i.quantity, 0);
      document.getElementById("cartCount").textContent = count;
    }

    document.addEventListener("DOMContentLoaded", updateCartCount);
    window.addEventListener("storage", updateCartCount);
  </script>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>