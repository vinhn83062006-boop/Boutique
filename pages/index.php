<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <title>Trang Chủ - Túi Xinh Boutique</title>
  <link rel="stylesheet" href="../css/Style.css">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
</head>

<body>
  <!-- Header -->
  <header>
    <i class="bi bi-bag-heart-fill"></i> Túi Xinh Boutique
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

  <!-- Banner -->
  <section class="banner">
    <img src="../img/banner.jpg" alt="Túi Xinh Boutique Banner">
  </section>

  <!-- Sản phẩm nổi bật + Blog -->
  <main>
    <h2 style="color:#834b0b; margin-bottom:30px;">👜 Sản Phẩm Nổi Bật 👜</h2>

    <?php
      include("data/sanpham.php");
      $featured = array_slice($products, 0, 6);
      $blogs = [
        [
          "img" => "../img/blog1.webp",
          "title" => "Phong Cách Thanh Lịch",
          "text" => "Khám phá các mẫu túi tông nâu cổ điển mang lại nét sang trọng và tinh tế cho mọi outfit."
        ],
        [
          "img" => "../img/blog2.jpeg",
          "title" => "Tự Tin Mỗi Ngày",
          "text" => "Túi đeo chéo nhẹ nhàng, tiện dụng – người bạn đồng hành hoàn hảo cho phái đẹp năng động."
        ],
        [
          "img" => "../img/blog3.jpg",
          "title" => "Năng Động & Cá Tính",
          "text" => "Túi mini trẻ trung, phối cùng đồ street style giúp bạn nổi bật giữa đám đông."
        ]
      ];

      for ($i = 0; $i < 3; $i++) {
        $isEven = $i % 2 == 0 ? "row-normal" : "row-reverse";
        echo "<div class='ziczac-row $isEven'>";

        echo "<div class='product-column'>";
        for ($j = $i * 2; $j < $i * 2 + 2; $j++) {
          $sp = $featured[$j];
          echo "
          <div class='product'>
            <a href='chitietsp.php?id={$sp['id']}'>
              <img src='{$sp['img']}' alt='{$sp['name']}'>
            </a>
            <p>{$sp['name']}</p>
            <span>".number_format($sp['price'])."₫</span><br>
            <button class='btn-buy' onclick='addToCart(\"{$sp['name']}\", {$sp['price']})'>
              <i class=\"bi bi-cart-plus\"></i> Thêm vào giỏ
            </button>
          </div>";
        }
        echo "</div>";

        $b = $blogs[$i];
        echo "
        <div class='blog-item'>
          <img src='{$b['img']}' alt='{$b['title']}'>
          <div class='blog-text'>
            <h3>{$b['title']}</h3>
            <p>{$b['text']}</p>
          </div>
        </div>";

        echo "</div>";
      }
    ?>
  </main>

  <!-- Footer -->
  <footer>
    © 2025 Túi Xinh Boutique
  </footer>

  <!-- Script -->
  <script>
    // ✅ Xác định giỏ hàng theo user (email)
    function getCartKey() {
      const user = JSON.parse(localStorage.getItem("currentUser"));
      return user ? "cart_" + user.email : "cart_guest";
    }

    // 🛒 Thêm vào giỏ hàng
    function addToCart(name, price) {
      let cart = JSON.parse(localStorage.getItem(getCartKey())) || [];
      const item = cart.find(i => i.name === name);
      if (item) item.quantity += 1;
      else cart.push({ name, price, quantity: 1 });

      localStorage.setItem(getCartKey(), JSON.stringify(cart));
      updateCartCount();
      alert(`👜 Đã thêm "${name}" vào giỏ hàng!`);
    }

    // 🔢 Cập nhật số lượng hiển thị
    function updateCartCount() {
      const cart = JSON.parse(localStorage.getItem(getCartKey())) || [];
      const count = cart.reduce((sum, i) => sum + i.quantity, 0);
      document.getElementById("cartCount").textContent = count;
    }

    document.addEventListener("DOMContentLoaded", updateCartCount);
    window.addEventListener("storage", updateCartCount);
  </script>
</body>
</html>
