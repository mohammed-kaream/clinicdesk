<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <title>الوصفات الطبية</title>
    <link rel="stylesheet" href="public/style.css">
</head>
<body>
    <h2>الوصفات الطبية</h2>
    <table border="1" cellpadding="5">
        <tr>
            <th>اسم الطبيب</th>
            <th>التشخيص</th>
            <th>الأدوية</th>
            <th>الملاحظات</th>
        </tr>
        <?php foreach ($prescriptions as $pres): ?>
            <tr>
                <td><?= htmlspecialchars($pres["doctor_name"]) ?></td>
                <td><?= htmlspecialchars($pres["diagnosis"]) ?></td>
                <td><?= htmlspecialchars($pres["medications"]) ?></td>
                <td><?= htmlspecialchars($pres["notes"]) ?></td>
            </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>
