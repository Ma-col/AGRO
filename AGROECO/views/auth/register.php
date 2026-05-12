<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Регистрация партнера | AGROECO B2B</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="auth-wrapper">
    <div class="auth-card">
        <h2>Регистрация партнера</h2>
        <?php if(isset($error)) echo "<p style='color:red; font-size:14px;'>$error</p>"; ?>
        <form method="POST" action="index.php?action=do_register">
            <div class="form-group"><label>Логин</label><input type="text" name="username" class="form-control" required></div>
            <div class="form-group"><label>Пароль</label><input type="password" name="password" class="form-control" required></div>
            <div class="form-group"><label>Название организации</label><input type="text" name="company_name" class="form-control" required></div>
            <div class="form-group"><label>ИНН организации</label><input type="text" name="inn" class="form-control" required></div>
            <button type="submit" class="btn-agro">Отправить заявку</button>
        </form>
        <p style="text-align:center; font-size:14px; margin-top:20px;"><a href="index.php" style="color:#2d5a27; text-decoration:none;">Назад ко входу</a></p>
    </div>
</body>
</html>