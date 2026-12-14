<?php
session_start();
header('Content-Type: text/html; charset=UTF-8');

$books = require __DIR__ . '/data/books.php';
$cart = $_SESSION['cart'] ?? [];
$cartCount = array_sum($cart);

$search = trim($_GET['q'] ?? '');
$selectedCategory = trim($_GET['category'] ?? '');

$categories = array_values(array_unique(array_column($books, 'category')));

function textMatches(string $haystack, string $needle): bool {
    if ($needle === '') {
        return true;
    }
    if (function_exists('mb_stripos')) {
        return mb_stripos($haystack, $needle, 0, 'UTF-8') !== false;
    }
    return stripos($haystack, $needle) !== false;
}

$filteredBooks = array_filter($books, function (array $book) use ($search, $selectedCategory): bool {
    if ($selectedCategory !== '' && $book['category'] !== $selectedCategory) {
        return false;
    }
    if ($search !== '') {
        return textMatches($book['title'], $search) || textMatches($book['author'], $search);
    }
    return true;
});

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
  <title>BookStore PHP — Nhà Sách Công Nghệ</title>
  <link rel="stylesheet" href="assets/style.css">
</head>
<body>
  <header class="navbar">
    <div class="nav-inner">
      <a class="brand" href="index.php">BookStore PHP 123</a>
      <nav class="nav-links">
        <a href="index.php" class="active">Trang chủ</a>
        <a href="cart.php" class="cart-link">Giỏ hàng (<?= (int)$cartCount ?>)</a>
      </nav>
    </div>
  </header>

  <main class="container">
    <section class="hero">
      <h1>Nhà Sách Công Nghệ</h1>
      <p>Bài 1 — PHP Bookstore &amp; CI/CD GitHub Actions</p>
    </section>

    <section class="filters">
      <form method="GET" action="index.php" class="search-form">
        <?php if ($selectedCategory !== ''): ?>
          <input type="hidden" name="category" value="<?= h($selectedCategory) ?>">
        <?php endif; ?>
        <input
          type="text"
          name="q"
          value="<?= h($search) ?>"
          placeholder="Tìm theo tên sách hoặc tác giả..."
        >
        <button type="submit" class="btn btn-primary">Tìm kiếm</button>
        <?php if ($search !== '' || $selectedCategory !== ''): ?>
          <a href="index.php" class="btn btn-secondary">Xóa lọc</a>
        <?php endif; ?>
      </form>

      <div class="category-pills">
        <a href="index.php<?= $search !== '' ? '?q=' . urlencode($search) : '' ?>"
           class="pill <?= $selectedCategory === '' ? 'active' : '' ?>">Tất cả</a>
        <?php foreach ($categories as $cat): ?>
          <?php
            $params = ['category' => $cat];
            if ($search !== '') {
                $params['q'] = $search;
            }
          ?>
          <a href="index.php?<?= http_build_query($params) ?>"
             class="pill <?= $selectedCategory === $cat ? 'active' : '' ?>">
            <?= h($cat) ?>
          </a>
        <?php endforeach; ?>
      </div>
    </section>

    <?php if (empty($filteredBooks)): ?>
      <div class="card empty-box">
        <p>Không tìm thấy sách phù hợp với từ khóa của bạn.</p>
      </div>
    <?php else: ?>
      <section class="book-grid">
        <?php foreach ($filteredBooks as $book): ?>
          <article class="book-card">
            <div class="book-cover" style="background-color: <?= h($book['color']) ?>;">
              <span class="book-cat"><?= h($book['category']) ?></span>
              <h2><?= h($book['title']) ?></h2>
            </div>
            <div class="book-body">
              <p class="book-author">Tác giả: <?= h($book['author']) ?></p>
              <p class="book-desc"><?= h($book['description']) ?></p>
              <div class="book-footer">
                <span class="book-price"><?= h(formatPrice($book['price'])) ?></span>
                <div class="book-actions">
                  <a href="book.php?id=<?= (int)$book['id'] ?>" class="btn btn-secondary">Chi tiết</a>
                  <form method="POST" action="cart.php">
                    <input type="hidden" name="action" value="add">
                    <input type="hidden" name="id" value="<?= (int)$book['id'] ?>">
                    <button type="submit" class="btn btn-primary">+ Giỏ</button>
                  </form>
                </div>
              </div>
            </div>
          </article>
        <?php endforeach; ?>
      </section>
    <?php endif; ?>
  </main>
</body>
</html>
