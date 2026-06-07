<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <title>لوحة الإدارة</title>
    <link rel="stylesheet" href="public/style.css">
</head>
<body>
    <h2>لوحة الإدارة</h2>
    <p>عدد المستخدمين: <?= $usersCount ?></p>
    <p>عدد الأطباء: <?= $doctorsCount ?></p>
    <p>عدد التخصصات: <?= $specializationsCount ?></p>

    <nav>
        <ul>
            <li><a href="index.php?page=manage_users">إدارة المستخدمين</a></li>
            <li><a href="index.php?page=manage_doctors">إدارة الأطباء</a></li>
            <li><a href="index.php?page=manage_specializations">إدارة التخصصات</a></li>
        </ul>
    </nav>
</body>
</html>
