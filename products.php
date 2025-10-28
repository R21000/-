<?php
require_once 'config.php';

if (!isLoggedIn()) {
    header('Location: login.php');
    exit;
}

$stmt = $pdo->query("SELECT * FROM products");
$products = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>منتجاتنا - Smart Store</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <div class="container">
        <h2>منتجاتنا</h2>
        <a href="logout.php">تسجيل الخروج</a> | 
        <a href="view_cart.php">عرض العربة</a>
        <div class="products">
            <?php if ($products): ?>
                <?php foreach ($products as $product): ?>
                    <div class="product">
                        <h3><?php echo htmlspecialchars($product['name']); ?></h3>
                        <img src="images/<?php echo htmlspecialchars($product['image']); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>" width="200">
                        <p><?php echo htmlspecialchars($product['description']); ?></p>
                        <p>السعر: $<?php echo htmlspecialchars($product['price']); ?></p>

                        <form method="post" action="add_to_cart.php">
                            <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                            <button type="submit">أضف للعربة</button>
                        </form>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p>لا توجد منتجات حالياً.</p>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
