<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: index.html");
    exit();
}
?>
<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>لوحة التحكم - M&J Store</title>
    <style>
        body { font-family: Arial; margin: 0; padding: 20px; background: #f5f5f5; }
        .container { max-width: 800px; margin: 50px auto; padding: 20px; background: white; border-radius: 10px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
        .welcome { text-align: center; color: #2c3e50; }
        .user-info { background: #f8f9fa; padding: 15px; border-radius: 5px; margin: 20px 0; }
        .logout-btn { background: #e74c3c; color: white; padding: 10px 20px; border: none; border-radius: 5px; cursor: pointer; text-decoration: none; }
    </style>
</head>
<body>
    <div class="container">
        <div class="welcome">
            <h1>مرحباً بك في M&J Store!</h1>
            <p>شكراً لتسجيلك معنا</p>
        </div>
        
        <div class="user-info">
            <h3>معلومات حسابك:</h3>
            <p><strong>الاسم:</strong> <?php echo $_SESSION['user_name']; ?></p>
            <p><strong>البريد الإلكتروني:</strong> <?php echo $_SESSION['user_email']; ?></p>
        </div>
        
        <a href="logout.php" class="logout-btn">تسجيل الخروج</a>
    </div>
</body>
</html>