<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <title>إدارة التخصصات</title>
    <link rel="stylesheet" href="public/style.css">
</head>
<body>
    <h2>إدارة التخصصات</h2>

    <form method="POST" action="index.php?page=add_specialization">
        <label>اسم التخصص:</label>
        <input type="text" name="name" required>
        <button type="submit">إضافة</button>
    </form>

    <table border="1" cellpadding="5">
        <tr>
            <th>اسم التخصص</th>
            <th>إجراءات</th>
        </tr>
        <?php foreach ($specializations as $spec): ?>
            <tr>
                <td><?= htmlspecialchars($spec["name"]) ?></td>
                <td>
                    <a href="index.php?page=delete_specialization&id=<?= $spec["id"] ?>">حذف</a>
                </td>
            </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>
