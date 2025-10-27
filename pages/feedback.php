<?php
session_start();

// Giả lập đăng nhập (chỉ để test). Khi có hệ thống login thật thì bỏ dòng này.
if (!isset($_SESSION["username"])) {
  $_SESSION["username"] = "khachhang_demo";
}

// --- Xử lý gửi feedback ---
if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $user = $_SESSION["username"];
  $rating = $_POST['rating'] ?? 0;
  $message = trim($_POST['message'] ?? '');

  if ($rating >= 1 && $rating <= 5 && $message != "") {
    $file = fopen("feedback_data.txt", "a");
    fwrite($file, "$user|$rating|$message\n");
    fclose($file);
    $success = "Cảm ơn bạn đã gửi phản hồi!";
  }
}

// --- Đọc danh sách feedback ---
$feedbacks = [];
if (file_exists("feedback_data.txt")) {
  $lines = file("feedback_data.txt", FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
  foreach ($lines as $line) {
    $parts = explode("|", $line);
    if (count($parts) === 3) {
      list($user, $rating, $message) = $parts;
      $feedbacks[] = ["user" => $user, "rating" => $rating, "message" => $message];
    }
  }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Phản hồi khách hàng - Túi Xinh Boutique</title>
  <link rel="stylesheet" href="../css/Style.css">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
  <script src="https://kit.fontawesome.com/a2e0e6ad2f.js" crossorigin="anonymous"></script>
  <style>
    .star {
      font-size: 1.8rem;
      color: #ccc;
      cursor: pointer;
      transition: color 0.2s;
    }
    .star.selected {
      color: #FFD700;
    }
    .feedback-box {
      background: #fff;
      border-radius: 10px;
      padding: 20px;
      margin-bottom: 15px;
      box-shadow: 0 0 10px rgba(0,0,0,0.1);
    }
  </style>
</head>
<body>

<!-- Navbar -->
 <header>
    <i class="bi bi-bag-heart-fill"></i> Túi Xinh Boutique
  </header>

  <!-- Navbar -->
  <nav>
    <a href="index.php"><i class="nav-item"></i> Trang chủ</a>
    <a href="sanpham.php"><i class="nav-item"></i> Sản phẩm</a>
    <a href="feedback.php"><i class="nav-item"></i> Feedback</a>
   <a href="GioiThieu.html"><i class="nav-item"></i> Giới Thiệu</a>

    <!-- Icon tài khoản & giỏ hàng -->
    <a href="user.html" class="icon-btn"><i class="bi bi-person-circle"></i></a>
    <a href="giohang.html" class="icon-btn position-relative">
      <i class="bi bi-cart3"></i>
      <span id="cartCount" class="cart-count">0</span>
    </a>
  </nav>

<!-- Feedback Section -->
<div class="container py-5">
  <h2 class="text-center mb-4 text-primary"><i class="fa-solid fa-comments"></i> Phản hồi khách hàng</h2>

  <!-- Form gửi feedback -->
  <?php if (!empty($_SESSION["username"])): ?>
  <div class="card mb-5 shadow-sm">
    <div class="card-body">
      <h5 class="card-title mb-3 text-center">Gửi đánh giá của bạn</h5>

      <?php if (!empty($success)): ?>
        <div class="alert alert-success text-center"><?= $success ?></div>
      <?php endif; ?>

      <form method="POST" id="feedbackForm">
        <div class="mb-3 text-center">
          <label class="form-label d-block">Đánh giá sao:</label>
          <div id="starContainer">
            <?php for ($i = 1; $i <= 5; $i++): ?>
              <i class="fa-solid fa-star star" data-value="<?= $i ?>"></i>
            <?php endfor; ?>
          </div>
          <input type="hidden" name="rating" id="rating" value="0" required>
        </div>

        <div class="mb-3">
          <label class="form-label">Nội dung phản hồi</label>
          <textarea name="message" class="form-control" rows="3" required placeholder="Viết cảm nhận của bạn..."></textarea>
        </div>

        <button type="submit" class="btn btn-primary w-100"><i class="bi bi-send"></i> Gửi phản hồi</button>
      </form>
    </div>
  </div>
  <?php else: ?>
    <div class="alert alert-warning text-center">
      Bạn cần <a href="dangnhap.php" class="fw-bold text-decoration-none">đăng nhập</a> để gửi phản hồi.
    </div>
  <?php endif; ?>

  <!-- Danh sách feedback -->
  <h4 class="mb-3"><i class="fa-solid fa-star text-warning"></i> Đánh giá gần đây</h4>
  <?php if (empty($feedbacks)): ?>
    <p class="text-muted text-center">Chưa có phản hồi nào.</p>
  <?php else: ?>
    <?php foreach (array_reverse($feedbacks) as $fb): ?>
      <div class="feedback-box">
        <div class="d-flex align-items-center mb-2">
          <strong class="me-2 text-primary"><?= htmlspecialchars($fb["user"]) ?></strong>
          <?php for ($i = 1; $i <= 5; $i++): ?>
            <i class="fa-solid fa-star <?= $i <= $fb["rating"] ? 'text-warning' : 'text-secondary' ?>"></i>
          <?php endfor; ?>
        </div>
        <p class="mb-0"><?= htmlspecialchars($fb["message"]) ?></p>
      </div>
    <?php endforeach; ?>
  <?php endif; ?>
</div>

<!-- Footer -->
<footer class="text-center bg-dark text-white py-3 mt-5">
  &copy; 2025 Túi Xinh Boutique
</footer>

<script>
  // Chọn sao đánh giá
  const stars = document.querySelectorAll(".star");
  const ratingInput = document.querySelector("#rating");

  stars.forEach(star => {
    star.addEventListener("click", () => {
      const value = parseInt(star.getAttribute("data-value"));
      ratingInput.value = value;
      stars.forEach(s => s.classList.remove("selected"));
      for (let i = 0; i < value; i++) stars[i].classList.add("selected");
    });
  });

  // Đồng bộ giỏ hàng ảo
  function updateCartCount() {
    let cart = JSON.parse(localStorage.getItem("cart")) || [];
    let count = cart.reduce((sum, item) => sum + item.quantity, 0);
    document.getElementById("cartCount").textContent = count;
  }
  document.addEventListener("DOMContentLoaded", updateCartCount);
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
