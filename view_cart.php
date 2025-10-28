<?php
require_once 'config.php';

if (!isLoggedIn()) {
    header('Location: login.php');
    exit;
}

$user_id = currentUserId();

$stmt = $pdo->prepare("
    SELECT c.quantity, p.name, p.price 
    FROM cart c 
    JOIN products p ON c.product_id = p.id 
    WHERE c.user_id = ?
");
$stmt->execute([$user_id]);
$cart_items = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>عربة التسوق - Smart Store</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <h2>عربة التسوق</h2>
    <a href="products.php">العودة للمنتجات</a> | 
    <a href="logout.php">تسجيل الخروج</a>

    <table border="1" cellpadding="10" cellspacing="0">
        <tr>
            <th>المنتج</th>
            <th>السعر</th>
            <th>الكمية</th>
            <th>الإجمالي</th>
        </tr>
        <?php 
        $total = 0;
        foreach ($cart_items as $item): 
            $subtotal = $item['price'] * $item['quantity'];
            $total += $subtotal;
        ?>
            <tr>
                <td><?php echo htmlspecialchars($item['name']); ?></td>
                <td>$<?php echo htmlspecialchars($item['price']); ?></td>
                <td><?php echo $item['quantity']; ?></td>
                <td>$<?php echo $subtotal; ?></td>
            </tr>
        <?php endforeach; ?>
        <tr>
            <td colspan="3"><strong>الإجمالي الكلي</strong></td>
            <td><strong>$<?php echo $total; ?></strong></td>
        </tr>
    </table>
</body>
</html>
