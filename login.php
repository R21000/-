<?php
require_once 'config.php';

if (isLoggedIn()) {
    header('Location: products.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    if (empty($email) || empty($password)) {
        $error = 'الرجاء إدخال البريد الإلكتروني وكلمة المرور.';
    } else {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            header('Location: products.php');
            exit;
        } else {
            $error = 'بيانات تسجيل الدخول غير صحيحة.';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>تسجيل الدخول - Smart Store</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <div class="container">
        <h2>تسجيل الدخول</h2>
        <?php if ($error): ?>
            <p style="color:red;"><?php echo $error; ?></p>
        <?php endif; ?>
        <form method="post">
            <label>البريد الإلكتروني:</label><br>
            <input type="email" name="email" required><br><br>

            <label>كلمة المرور:</label><br>
            <input type="password" name="password" required><br><br>

            <button type="submit">دخول</button>
        </form>
        <p>ليس لديك حساب؟ <a href="register.php">سجّل الآن</a></p>
    </div>
</body>
</html>
