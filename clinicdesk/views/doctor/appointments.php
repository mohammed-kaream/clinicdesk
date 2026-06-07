<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <title>مواعيد الطبيب</title>
    <link rel="stylesheet" href="public/style.css">
</head>
<body>
    <h2>مواعيد الطبيب</h2>
    <table border="1" cellpadding="5">
        <tr>
            <th>اسم المريض</th>
            <th>التاريخ</th>
            <th>الوقت</th>
            <th>الحالة</th>
            <th>إجراءات</th>
        </tr>
        <?php foreach ($appointments as $appt): ?>
            <tr>
                <td><?= htmlspecialchars($appt["patient_name"]) ?></td>
                <td><?= htmlspecialchars($appt["appt_date"]) ?></td>
                <td><?= htmlspecialchars($appt["appt_time"]) ?></td>
                <td><?= htmlspecialchars($appt["status"]) ?></td>
                <td>
                    <form method="POST" action="index.php?page=update_appointment_status">
                        <input type="hidden" name="id" value="<?= $appt["id"] ?>">
                        <select name="status">
                            <option value="pending" <?= $appt["status"]=="pending"?"selected":"" ?>>قيد الانتظار</option>
                            <option value="confirmed" <?= $appt["status"]=="confirmed"?"selected":"" ?>>مؤكد</option>
                            <option value="completed" <?= $appt["status"]=="completed"?"selected":"" ?>>منجز</option>
                            <option value="cancelled" <?= $appt["status"]=="cancelled"?"selected":"" ?>>ملغي</option>
                        </select>
                        <input type="text" name="notes" placeholder="ملاحظات">
                        <button type="submit">تحديث</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>
