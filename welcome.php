<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: existing.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Личный кабинет</title>
    <link rel="stylesheet" href="css/existin.css">
</head>
<body>
    <div class="">
        <h1>Добро пожаловать, <?php echo $_SESSION['username']; ?>!</h1>
    </div>
</body>
</html>