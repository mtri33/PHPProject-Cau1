<?php
session_start();
header('Content-Type: text/html; charset=UTF-8');

$books = require __DIR__ . '/data/books.php';
$booksById = [];
foreach ($books as $book) {
    $booksById[$book['id']] = $book;
}

if (!isset($_SESSION['cart']) || !is_array($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $id = isset($_POST['id']) ? (int)$_POST['id'] : 0;

    if ($action === 'add' && isset($booksById[$id])) {
        $_SESSION['cart'][$id] = ($_SESSION['cart'][$id] ?? 0) + 1;
    } elseif ($action === 'remove') {
        unset($_SESSION['cart'][$id]);
    } elseif ($action === 'clear') {
        $_SESSION['cart'] = [];
    }

    header('Location: cart.php');
    exit;
}

$cart = $_SESSION['cart'];
$cartCount = array_sum($cart);
$grandTotal = 0;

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
  <title>Giỏ Hàng — BookStore PHP</title>
  <link rel="stylesheet" href="assets/style.css">
</head>
<body>
  <header class="navbar">
    <div class="nav-inner">
      <a class="brand" href="index.php">BookStore PHP</a>
      <nav class="nav-links">
        <a href="index.php">Trang chủ</a>
        <a href="cart.php" class="active cart-link">Giỏ hàng (<?= (int)$cartCount ?>)</a>
      </nav>
    </div>
  </header>

  <main class="container">
    <section class="hero">
      <h1>Giỏ Hàng Của Bạn</h1>
      <p>Kiểm tra sách đã chọn trước khi đặt hàng</p>
    </section>

    <?php if (empty($cart)): ?>
      <div class="card empty-box">
        <p>Giỏ hàng đang trống.</p>
        <a href="index.php" class="btn btn-primary" style="margin-top: 1rem; display: inline-block;">← Tiếp tục mua sách</a>
      </div>
    <?php else: ?>
      <div class="card">
        <div class="table-wrap">
          <table class="cart-table">
            <thead>
              <tr>
                <th>Tên sách</th>
                <th>Đơn giá</th>
                <th>Số lượng</th>
                <th>Thành tiền</th>
                <th>Thao tác</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($cart as $bookId => $qty): ?>
                <?php if (!isset($booksById[$bookId])) continue; ?>
                <?php
                  $item = $booksById[$bookId];
                  $subtotal = $item['price'] * (int)$qty;
                  $grandTotal += $subtotal;
                ?>
                <tr>
                  <td>
                    <a href="book.php?id=<?= (int)$item['id'] ?>" class="table-link"><?= h($item['title']) ?></a>
                  </td>
                  <td><?= h(formatPrice($item['price'])) ?></td>
                  <td><?= (int)$qty ?></td>
                  <td><strong><?= h(formatPrice($subtotal)) ?></strong></td>
                  <td>
                    <form method="POST" action="cart.php">
                      <input type="hidden" name="action" value="remove">
                      <input type="hidden" name="id" value="<?= (int)$item['id'] ?>">
                      <button type="submit" class="btn btn-danger">Xóa</button>
                    </form>
                  </td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>

        <div class="cart-summary">
          <div class="total-line">
            Tổng cộng: <strong><?= h(formatPrice($grandTotal)) ?></strong>
          </div>
          <div class="cart-actions">
            <a href="index.php" class="btn btn-secondary">← Tiếp tục mua sách</a>
            <form method="POST" action="cart.php">
              <input type="hidden" name="action" value="clear">
              <button type="submit" class="btn btn-danger">Xóa giỏ hàng</button>
            </form>
          </div>
        </div>
      </div>
    <?php endif; ?>
  </main>
</body>
</html>
