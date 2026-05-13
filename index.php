<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="css/regist.css">
</head>
<body>
  <div class="container">
    <h1>Регистрация на сайтек</h1>

    <form action="sql/start.php" method="POST">
      <div class="input-box">
        <input type="text" name="username" placeholder="Имя пользователя" required>
      </div>

      <div class="input-box">
        <input type="email" name="email" placeholder="Email" required>
      </div>

      <div class="input-box">
        <input type="password" name="password" placeholder="Пароль" required>
      </div>

      <div class="input-box">
        <input type="password" name="confirm_password" placeholder="Подтвердите пароль" required>
      </div>

      <button type="submit" class="register-btn">
        Создать аккаунт
      </button>
    </form>

    <div class="bottom-text">
      Уже есть аккаунт?
    </div>
    
    <form action="existing.php">
        <button type="submit" class="login-btn">Войти</button>
    </form>
</div>
</body>
</html>