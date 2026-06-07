<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <title>تسجيل الدخول</title>
    <link rel="stylesheet" href="public/style.css">
</head>
<body>
    <h2>تسجيل الدخول</h2>

    <?php if (!empty($error)): ?>
        <p style="color:red;"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>

    <form method="POST" action="index.php?page=login">
        <!-- حقل CSRF -->
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf) ?>">

        <label>البريد الإلكتروني:</label>
        <input type="email" name="email" required><br>

        <label>كلمة المرور:</label>
        <input type="password" name="password" required><br>

        <button type="submit">دخول</button>
    </form>
</body>
</html>
