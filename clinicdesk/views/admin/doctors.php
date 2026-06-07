<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <title>إدارة الأطباء</title>
    <link rel="stylesheet" href="public/style.css">
</head>
<body>
    <h2>إدارة الأطباء</h2>
    <table border="1" cellpadding="5">
        <tr>
            <th>اسم الطبيب</th>
            <th>التخصص</th>
            <th>السيرة الذاتية</th>
            <th>الأجر</th>
            <th>الأيام المتاحة</th>
        </tr>
        <?php foreach ($doctors as $doctor): ?>
            <tr>
                <td><?= htmlspecialchars($doctor["name"]) ?></td>
                <td><?= htmlspecialchars($doctor["specialization"]) ?></td>
                <td><?= htmlspecialchars($doctor["bio"]) ?></td>
                <td><?= htmlspecialchars($doctor["consultation_fee"]) ?> $</td>
                <td><?= htmlspecialchars($doctor["available_days"]) ?></td>
            </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>
