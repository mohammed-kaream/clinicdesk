<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <title>إدارة المستخدمين</title>
    <link rel="stylesheet" href="public/style.css">
</head>
<body>
    <h2>إدارة المستخدمين</h2>

    <!-- زر إضافة مستخدم جديد -->
    <a href="index.php?page=add_user" 
       style="display:inline-block; margin-bottom:10px; padding:8px 12px; background:#4CAF50; color:#fff; text-decoration:none; border-radius:4px;">
       ➕ إضافة مستخدم جديد
    </a>

    <table border="1" cellpadding="5">
        <tr>
            <th>الاسم</th>
            <th>البريد</th>
            <th>الدور</th>
            <th>الحالة</th>
            <th>إجراءات</th>
        </tr>
        <?php foreach ($users as $user): ?>
            <tr>
                <td><?= htmlspecialchars($user["name"]) ?></td>
                <td><?= htmlspecialchars($user["email"]) ?></td>
                <td><?= htmlspecialchars($user["role"]) ?></td>
                <td><?= $user["is_active"] ? "مفعل" : "معطل" ?></td>
                <td>
                    <a href="index.php?page=toggle_user_active&id=<?= $user["id"] ?>">
                        <?= $user["is_active"] ? "تعطيل" : "تفعيل" ?>
                    </a> |
                    <a href="index.php?page=delete_user&id=<?= $user["id"] ?>" 
                       onclick="return confirm('هل أنت متأكد من الحذف؟')">
                       🗑️ حذف
                    </a>
                </td>
            </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>
