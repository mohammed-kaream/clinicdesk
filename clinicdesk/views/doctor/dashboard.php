<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <title>لوحة الطبيب</title>
    <link rel="stylesheet" href="public/style.css">
</head>
<body>
    <h2>لوحة الطبيب</h2>
    <h3>المواعيد القادمة</h3>
    <table border="1" cellpadding="5">
        <tr>
            <th>اسم المريض</th>
            <th>التاريخ</th>
            <th>الوقت</th>
            <th>الحالة</th>
        </tr>
        <?php foreach ($appointments as $appt): ?>
            <tr>
                <td><?= htmlspecialchars($appt["patient_name"]) ?></td>
                <td><?= htmlspecialchars($appt["appt_date"]) ?></td>
                <td><?= htmlspecialchars($appt["appt_time"]) ?></td>
                <td><?= htmlspecialchars($appt["status"]) ?></td>
            </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>
