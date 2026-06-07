<h2>إضافة مستخدم جديد</h2>
<form method="POST" action="index.php?page=add_user">
    <label>الاسم:</label>
    <input type="text" name="name" required><br>

    <label>البريد:</label>
    <input type="email" name="email" required><br>

    <label>كلمة المرور:</label>
    <input type="password" name="password" required><br>

    <label>الدور:</label>
    <select name="role">
        <option value="patient">مريض</option>
        <option value="doctor">دكتور</option>
        <option value="admin">أدمن</option>
    </select><br>

    <button type="submit">حفظ</button>
</form>
