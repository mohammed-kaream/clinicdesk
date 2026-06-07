<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <title>حجز موعد</title>
    <link rel="stylesheet" href="public/style.css">
</head>
<body>
    <h2>حجز موعد جديد</h2>

    <?php if (!empty($error)): ?>
        <p style="color:red;"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>

    <form method="POST" action="index.php?page=book_appointment">
        <label>اختر الطبيب:</label>
        <select name="doctor_id" required>
            <?php foreach ($doctors as $doc): ?>
                <option value="<?= $doc["id"] ?>">
                    <?= htmlspecialchars($doc["name"]) ?> (<?= htmlspecialchars($doc["specialization"]) ?>)
                </option>
            <?php endforeach; ?>
        </select><br>

        <label>التاريخ:</label>
        <input type="date" name="appt_date" required><br>

        <label>الوقت:</label>
        <input type="time" name="appt_time" required><br>

        <label>سبب الزيارة:</label>
        <textarea name="reason"></textarea><br>

        <button type="submit">تأكيد الحجز</button>
    </form>
</body>
</html>
