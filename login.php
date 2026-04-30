<?php
session_start();
$servername = "localhost";
$dbusername = "root";
$password = ""; // كلمة مرور السيرفر
$dbname = "log-in";
//تنشئ اتصال بين PHP وقاعدة البيانات
$conn = new mysqli($servername, $dbusername, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$usernameErr = $passwordErr = "";
 $emailErr="";
$isValid = true;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // التحقق من اسم المستخدم
    if (empty($_POST["username"])) {
        $usernameErr = "Username is required";
        $isValid = false;
    } 
    elseif(!preg_match("/^[a-zA-Z]+$/", $_POST["username"])) {
        $usernameErr = "Username can only contain letters";
        $isValid = false;
    }
    else {
        // يحذف المسافات الزائدة
        $username = trim($_POST["username"]);
    }

    // التحقق من كلمة المرور
    if (empty($_POST["password"])) {
        $passwordErr = "Password is required";
        $isValid = false;
    }
    else if (strlen($_POST["password"]) < 8) {
        $passwordErr = "Password must be at least 8 characters long";
        $isValid = false;
    } 
     else {
        $pass_input = $_POST["password"]; // كلمة المرور التي كتبها المستخدم
    }
    // Validate email
    if (empty($_POST["email"])) {
        $emailErr = "Email is required";
        $isValid = false;
    } elseif (!filter_var($_POST["email"], FILTER_VALIDATE_EMAIL)) {
        $emailErr = "Invalid email format";
        $isValid = false;
    } else {
        $email = trim($_POST["email"]);
    }

    if ($isValid) {
        // 2. البحث عن المستخدم
        $sql = "SELECT * FROM login WHERE username='$username'";
        $result = $conn->query($sql);
            // إذا المستخدم موجود
        if ($result->num_rows > 0) { 
            $row = $result->fetch_assoc(); //يحول الصف إلى array
            
            if ($row['email'] !== $email) {
            $error_message = "The email provided does not match this account.";
            }
    
            //  ايقارن كلمة المرور مع النسخة المشفرة في DB
            else if (password_verify($pass_input, $row['password'])) {
                // إنشاء Session
                $_SESSION['username'] = $row['username'];
                $_SESSION['role'] = $row['role']; 

                // 4. التوجيه حسب الـ Role
                if ($row['role'] == "admin") {
                    header("Location: admin.php"); 
                } else {
                    header("Location: a&s.php"); 
                }
                exit();
            } else {
                $error_message = "Invalid password";
            }
        } else {
            $error_message = "No user found with that username.";
        }
    }
}
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <style>
        /* كود الـ CSS    */
        body { margin: 0; padding: 0; height: 100%; width: 100%; } //إزالة الفراغات الافتراضية +جعل الصفحة تملأ الشاشة
        .box h2{ text-align: center; } 
        label{ display: block; text-align: left; margin-top: 10px; font-weight:bold }
       input { width: 100%; padding: 10px; margin: 10px 0;box-sizing: border-box;}
       .box {background-color: rgba(225,225,225,0.8); padding: 30px; border-radius: 10px;width: 300px; max-width:90%;text-align: center;}
        .parent {display: flex;justify-content: center; /* توسيط أفقي */align-items: center;height: 100vh;width: 100%; background-image: url('photo/3776.jpg');background-size: cover;background-position: center;}
        @media (max-width: 480px) {
  .box {
    padding: 20px;
  }

  h2 {
    font-size: 20px;
  }
}
    </style>
</head>
<body>
   
<div class="parent">
  <div class="box">
    <h2>Login</h2>
    <form method="post" action="">
      <label>Your Username:</label>
      <input type="text" placeholder="Enter your username" name="username">
      <span style="color:red;"><?php echo $usernameErr; ?></span>
      <br>
      <label for="email"> Your Email:</label>
        <input type="email" name="email" placeholder="Enter your email">
        <span style="color:red;"><?php echo $emailErr; ?></span>
        <br>
      <label>Your Password:</label>
      <input type="password" placeholder="Enter your password" name="password">
      <span style="color:red;"><?php echo $passwordErr; ?></span>
      <br>
      <input type="submit" value="Login" name="login" style="background: #2196F3; color: white; border: none; cursor: pointer;">
    </form>
    <a href="sign.php">Don't have an account? Sign Up</a>
    <?php if (isset($error_message)): ?>
        <p style="color:red;"><?php echo htmlspecialchars($error_message); ?></p>
    <?php endif; ?>
  </div>
</div>

</body>
</html>