<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <title>إنشاء حساب جديد</title>
    <link rel="stylesheet" href="public/style.css">
</head>
<body>
    <h2>إنشاء حساب جديد</h2>

    <?php if (!empty($error)): ?>
        <p style="color:red;"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>

    <?php if (!empty($success)): ?>
        <p style="color:green;"><?= htmlspecialchars($success) ?></p>
    <?php endif; ?>

    <form method="POST" action="index.php?page=register">
        <!-- حقل CSRF -->
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf) ?>">

        <label>الاسم الكامل:</label>
        <input type="text" name="name" required><br>

        <label>البريد الإلكتروني:</label>
        <input type="email" name="email" required><br>

        <label>كلمة المرور:</label>
        <input type="password" name="password" required><br>

        <label>رقم الهاتف:</label>
        <input type="text" name="phone"><br>

        <label>الدور (role):</label>
        <select name="role" required>
            <option value="user">مستخدم</option>
            <option value="admin">مدير</option>
        </select><br>

        <button type="submit">تسجيل</button>
    </form>
</body>
</html>
