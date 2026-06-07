<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <title>الوصفات الطبية</title>
    <link rel="stylesheet" href="public/style.css">
</head>
<body>
    <h2>الوصفات الطبية</h2>

    <form method="POST" action="index.php?page=add_prescription">
        <label>الموعد:</label>
        <select name="appointment_id" required>
            <?php foreach ($appointments as $appt): ?>
                <option value="<?= $appt["id"] ?>">
                    <?= htmlspecialchars($appt["patient_name"]) ?> - <?= $appt["appt_date"] ?> <?= $appt["appt_time"] ?>
                </option>
            <?php endforeach; ?>
        </select><br>

        <label>التشخيص:</label>
        <input type="text" name="diagnosis" required><br>

        <label>الأدوية:</label>
        <textarea name="medications" required></textarea><br>

        <label>ملاحظات:</label>
        <textarea name="notes"></textarea><br>

        <button type="submit">إضافة وصفة</button>
    </form>

    <h3>الوصفات السابقة</h3>
    <table border="1" cellpadding="5">
        <tr>
            <th>المريض</th>
            <th>التشخيص</th>
            <th>الأدوية</th>
            <th>الملاحظات</th>
        </tr>
        <?php foreach ($appointments as $appt): ?>
            <?php if (!empty($appt["prescription"])): ?>
                <tr>
                    <td><?= htmlspecialchars($appt["patient_name"]) ?></td>
                    <td><?= htmlspecialchars($appt["prescription"]["diagnosis"]) ?></td>
                    <td><?= htmlspecialchars($appt["prescription"]["medications"]) ?></td>
                    <td><?= htmlspecialchars($appt["prescription"]["notes"]) ?></td>
                </tr>
            <?php endif; ?>
        <?php endforeach; ?>
    </table>
</body>
</html>
