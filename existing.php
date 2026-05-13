<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="css/existin.css">
</head>
<body>
   <div class="container">
    <h1>Вход на сайтек</h1>
    <a href="index.php" class="back">На главную</a>
    
    <form action="sql/login.php" method="POST">
        <div class="input-box">
            <input type="email" name="email" placeholder="Email" required>
        </div>
        <div class="input-box">
            <input type="password" name="password" placeholder="Парольчек" required>
        </div>
        <button type="submit" class="login-btn">
            Вход
        </button>
    </form>
</div>
    </div>
</body>
</html>