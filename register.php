<?php
require_once 'config.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);
    $confirm = trim($_POST['confirm']);

    if (empty($email) || empty($password) || empty($confirm)) {
        $error = 'الرجاء ملء جميع الحقول.';
    } elseif ($password !== $confirm) {
        $error = 'كلمة المرور وتأكيدها غير متطابقين.';
    } else {
        // تحقق إذا البريد موجود مسبقًا
        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            $error = 'البريد الإلكتروني موجود مسبقًا.';
        } else {
            $hashed = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO users (email, password) VALUES (?, ?)");
            $stmt->execute([$email, $hashed]);
            $success = 'تم إنشاء الحساب بنجاح! يمكنك تسجيل الدخول.';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>تسجيل حساب - Smart Store</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <div class="container">
        <h2>تسجيل حساب</h2>
        <?php if ($error) echo "<p style='color:red;'>$error</p>"; ?>
        <?php if ($success) echo "<p style='color:green;'>$success</p>"; ?>
        <form method="post">
            <label>البريد الإلكتروني:</label><br>
            <input type="email" name="email" required><br><br>

            <label>كلمة المرور:</label><br>
            <input type="password" name="password" required><br><br>

            <label>تأكيد كلمة المرور:</label><br>
            <input type="password" name="confirm" required><br><br>

            <button type="submit">سجّل</button>
        </form>
        <p>لديك حساب؟ <a href="login.php">تسجيل الدخول</a></p>
    </div>
</body>
</html>
