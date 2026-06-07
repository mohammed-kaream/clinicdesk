<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <title>مواعيدي</title>
    <link rel="stylesheet" href="public/style.css">
</head>
<body>
    <h2>مواعيدي</h2>
    <table border="1" cellpadding="5">
        <tr>
            <th>اسم الطبيب</th>
            <th>التاريخ</th>
            <th>الوقت</th>
            <th>الحالة</th>
            <th>ملاحظات</th>
        </tr>
        <?php foreach ($appointments as $appt): ?>
            <tr>
                <td><?= htmlspecialchars($appt["doctor_name"]) ?></td>
                <td><?= htmlspecialchars($appt["appt_date"]) ?></td>
                <td><?= htmlspecialchars($appt["appt_time"]) ?></td>
                <td><?= htmlspecialchars($appt["status"]) ?></td>
                <td><?= htmlspecialchars($appt["notes"]) ?></td>
            </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>
