<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Chi Tiết Sản Phẩm - Túi Xinh Boutique</title>
  <link rel="stylesheet" href="../css/Style.css">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
</head>

<body>
  <!-- Navbar -->
   <header>
    <i class="bi bi-bag-heart-fill"></i> Túi Xinh Boutique
  </header>

  <!-- Navbar -->
  <nav>
    <a href="index.php"><i class="nav-item"></i> Trang chủ</a>
    <a href="sanpham.php"><i class="bi bi-bag"></i> Sản phẩm</a>
    <a href="feedback.php"><i class="bi bi-chat-dots"></i> Feedback</a>
    <li class="nav-item"><a class="nav-link" href="GioiThieu.html">Giới thiệu</a></li>

    <!-- Icon tài khoản & giỏ hàng -->
    <a href="user.php" class="icon-btn"><i class="bi bi-person-circle"></i></a>
    <a href="giohang.php" class="icon-btn position-relative">
      <i class="bi bi-cart3"></i>
      <span id="cartCount" class="cart-count">0</span>
    </a>
  </nav>
  <!-- Nội dung chính -->
  <main>
    <?php
      include("data/sanpham.php");

      // Lấy id và kiểm tra hợp lệ
      $id = isset($_GET['id']) ? intval($_GET['id']) : 0;

      if ($id > 0 && isset($products[$id])) {
        $sp = $products[$id];
        $desc = $sp['desc'] ?? "Sản phẩm đang được cập nhật mô tả.";

        echo "
        <div class='product-detail'>
          <img src='{$sp['img']}' alt='{$sp['name']}'>
          <div class='product-info'>
            <h2>{$sp['name']}</h2>
            <p class='price'>".number_format($sp['price'])."₫</p>
            <p>{$desc}</p>
            <button class='btn-buy' onclick='addToCart(\"{$sp['name']}\", {$sp['price']})'>
              <i class=\"bi bi-cart-plus\"></i> Thêm vào giỏ
            </button>
          </div>
        </div>
        ";

        // --- Gợi ý sản phẩm ---
        echo "<div class='related-products'>";
        echo "<h3>Sản phẩm gợi ý</h3>";

        $temp = $products;
        unset($temp[$id]); // bỏ sản phẩm hiện tại
        shuffle($temp);
        $goiY = array_slice($temp, 0, 3);

        echo "<div class='related-grid'>";
        foreach ($goiY as $p) {
          echo "
          <div class='suggest-item'>
            <a href='chitietsp.php?id={$p['id']}'>
              <img src='{$p['img']}' alt='{$p['name']}'>
              <p class='suggest-name'>{$p['name']}</p>
              <span class='suggest-price'>".number_format($p['price'])."₫</span>
            </a>
          </div>
          ";
        }
        echo "</div></div>";
      } else {
        echo "<p style='text-align:center;color:red;'>❌ Không tìm thấy sản phẩm!</p>";
      }
    ?>
  </main>

  <!-- Footer -->
  <footer>
    © 2025 Túi Xinh Boutique
  </footer>

  <!-- Script giỏ hàng -->
  <script>
    function addToCart(name, price) {
      let cart = JSON.parse(localStorage.getItem("cart")) || [];
      const item = cart.find(i => i.name === name);
      if (item) item.quantity += 1;
      else cart.push({ name, price, quantity: 1 });
      localStorage.setItem("cart", JSON.stringify(cart));
      updateCartCount();
      alert(`👜 Đã thêm "${name}" vào giỏ hàng!`);
    }

    function updateCartCount() {
      let cart = JSON.parse(localStorage.getItem("cart")) || [];
      let count = cart.reduce((t, i) => t + i.quantity, 0);
      document.getElementById("cartCount").textContent = count;
    }

    document.addEventListener("DOMContentLoaded", updateCartCount);
    window.addEventListener("storage", updateCartCount);
  </script>
</body>
</html>
