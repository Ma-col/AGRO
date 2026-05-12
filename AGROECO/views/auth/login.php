<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Вход | AGROECO B2B</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="auth-wrapper">
    <div class="auth-card">
        <h2>Личный кабинет</h2>
        <?php if(isset($error)) echo "<p style='color:red; font-size:14px;'>$error</p>"; ?>
        <form method="POST" action="index.php?action=login">
            <div class="form-group">
                <label>Логин</label>
                <input type="text" name="username" class="form-control" required>
            </div>
            <div class="form-group">
                <label>Пароль</label>
                <input type="password" name="password" class="form-control" required>
            </div>
            <button type="submit" class="btn-agro">Войти в систему</button>
        </form>
        <p style="text-align:center; font-size:14px; margin-top:20px;">
            <a href="index.php?action=register_form" style="color:#2d5a27; text-decoration:none;">Регистрация партнера</a>
        </p>
    </div>
</body>
</html>