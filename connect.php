<?php
// إعدادات التقرير عن الأخطاء
error_reporting(E_ALL);
ini_set('display_errors', 1);

// معلومات الاتصال بقاعدة البيانات
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "mkj_store";

// إنشاء الاتصال
$conn = new mysqli($servername, $username, $password, $dbname);

// التحقق من الاتصال
if ($conn->connect_error) {
    die("فشل الاتصال بقاعدة البيانات: " . $conn->connect_error);
}

// تحديد الترميز
$conn->set_charset("utf8");

// معالجة النماذج
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $action = $_POST['action'];
    
    if ($action == 'register') {
        // تسجيل مستخدم جديد
        $full_name = trim($_POST['full_name']);
        $email = trim($_POST['email']);
        $phone = trim($_POST['phone']);
        $password = $_POST['password'];
        
        // التحقق من البيانات
        if (empty($full_name) || empty($email) || empty($password)) {
            echo "❌ جميع الحقول المطلوبة يجب ملؤها";
            exit;
        }
        
        // التحقق من صحة البريد الإلكتروني
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            echo "❌ صيغة البريد الإلكتروني غير صحيحة";
            exit;
        }
        
        // التحقق إذا كان البريد الإلكتروني مستخدم مسبقاً
        $check_email_sql = "SELECT id FROM users WHERE email = ?";
        $check_stmt = $conn->prepare($check_email_sql);
        $check_stmt->bind_param("s", $email);
        $check_stmt->execute();
        $check_result = $check_stmt->get_result();
        
        if ($check_result->num_rows > 0) {
            echo "❌ هذا البريد الإلكتروني مستخدم بالفعل";
            exit;
        }
        
        // تشفير كلمة المرور
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        
        // إدخال المستخدم الجديد في قاعدة البيانات
        $insert_sql = "INSERT INTO users (full_name, email, phone, password) VALUES (?, ?, ?, ?)";
        $insert_stmt = $conn->prepare($insert_sql);
        $insert_stmt->bind_param("ssss", $full_name, $email, $phone, $hashed_password);
        
        if ($insert_stmt->execute()) {
            echo "✅ تم التسجيل بنجاح! يمكنك الآن تسجيل الدخول.";
        } else {
            echo "❌ خطأ في التسجيل: " . $insert_stmt->error;
        }
        
        $insert_stmt->close();
        $check_stmt->close();
        
    } elseif ($action == 'login') {
        // تسجيل الدخول
        $email = trim($_POST['email']);
        $password = $_POST['password'];
        
        // البحث عن المستخدم في قاعدة البيانات
        $sql = "SELECT id, full_name, email, password FROM users WHERE email = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows == 1) {
            $user = $result->fetch_assoc();
            
            // التحقق من كلمة المرور
            if (password_verify($password, $user['password'])) {
                // بدء الجلسة
                session_start();
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_name'] = $user['full_name'];
                $_SESSION['user_email'] = $user['email'];
                $_SESSION['logged_in'] = true;
                
                echo "✅ تم تسجيل الدخول بنجاح! أهلاً بعودتك " . $user['full_name'];
            } else {
                echo "❌ كلمة المرور غير صحيحة";
            }
        } else {
            echo "❌ لا يوجد حساب مرتبط بهذا البريد الإلكتروني";
        }
        
        $stmt->close();
    }
}

// إغلاق الاتصال
$conn->close();
?>