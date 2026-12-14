<?php
session_start();
header('Content-Type: text/html; charset=UTF-8');

$books = require __DIR__ . '/data/books.php';
$cart = $_SESSION['cart'] ?? [];
$cartCount = array_sum($cart);

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$foundBook = null;
foreach ($books as $book) {
    if ($book['id'] === $id) {
        $foundBook = $book;
        break;
    }
}

if ($foundBook === null) {
    http_response_code(404);
}

function h(string $value): string {
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

function formatPrice(int $price): string {
    return number_format($price, 0, ',', '.') . ' ₫';
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= $foundBook ? h($foundBook['title']) . ' — BookStore PHP' : 'Không tìm thấy sách — BookStore PHP' ?></title>
  <link rel="stylesheet" href="assets/style.css">
</head>
<body>
  <header class="navbar">
    <div class="nav-inner">
      <a class="brand" href="index.php">BookStore PHP</a>
      <nav class="nav-links">
        <a href="index.php">Trang chủ</a>
        <a href="cart.php" class="cart-link">Giỏ hàng (<?= (int)$cartCount ?>)</a>
      </nav>
    </div>
  </header>

  <main class="container">
    <?php if ($foundBook === null): ?>
      <div class="card empty-box">
        <h1>Không tìm thấy sách</h1>
        <p>Cuốn sách bạn yêu cầu không tồn tại hoặc đã bị xóa.</p>
        <a href="index.php" class="btn btn-primary" style="margin-top: 1rem; display: inline-block;">← Quay lại danh sách</a>
      </div>
    <?php else: ?>
      <div class="card detail-card">
        <div class="detail-cover" style="background-color: <?= h($foundBook['color']) ?>;">
          <span class="book-cat"><?= h($foundBook['category']) ?></span>
          <h1><?= h($foundBook['title']) ?></h1>
        </div>
        <div class="detail-info">
          <p class="detail-meta"><strong>Tác giả:</strong> <?= h($foundBook['author']) ?></p>
          <p class="detail-meta"><strong>Năm xuất bản:</strong> <?= (int)$foundBook['year'] ?> &bull; <strong>Số trang:</strong> <?= (int)$foundBook['pages'] ?> trang</p>
          <p class="detail-desc"><?= h($foundBook['description']) ?></p>
          <p class="detail-price"><?= h(formatPrice($foundBook['price'])) ?></p>

          <div class="detail-actions">
            <form method="POST" action="cart.php">
              <input type="hidden" name="action" value="add">
              <input type="hidden" name="id" value="<?= (int)$foundBook['id'] ?>">
              <button type="submit" class="btn btn-primary">Thêm vào giỏ hàng</button>
            </form>
            <a href="index.php" class="btn btn-secondary">← Quay lại danh sách</a>
          </div>
        </div>
      </div>
    <?php endif; ?>
  </main>
</body>
</html>
