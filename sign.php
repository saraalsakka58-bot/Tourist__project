<?php
$servername = "localhost";
$dbusername = "root";
$password = "";
$dbname = "log-in";

// Create connection
$conn = new mysqli($servername, $dbusername, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$username =$email= $password = "";
$usernameErr = $emailErr =$passwordErr = "";
$isValid = true;

// Handle registration
if ($_SERVER["REQUEST_METHOD"] == "POST") {
// Validate username
    if (empty($_POST["username"])) {
        $usernameErr = "Username is required";
        $isValid = false;
    } 
    elseif(!preg_match("/^[a-zA-Z]+$/", $_POST["username"])) {

        $usernameErr = "Username can only contain letters";
        $isValid = false;
    }
    else {
        $username = trim($_POST["username"]);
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
    
 // Check if email already exists
        $checkEmail = "SELECT email FROM login WHERE email = '$email'";
        $result = $conn->query($checkEmail);
        if ($result->num_rows > 0) {
            $emailErr = "Email already registered";
            $isValid = false;
        }
    }
    //validate password
 if (empty($_POST["password"])) {
        $passwordErr = "Password is required";
        $isValid = false;
    }
    else if (strlen($_POST["password"]) < 8) {
        $passwordErr = "Password must be at least 8 characters long";
        $isValid = false;

    } 
    else {
        $password = $_POST["password"];
    }

    // If all inputs are valid
    if ($isValid) {
       $username = $_POST['username'];
       $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT); // Hash the password
        // Here you can proceed with further processing (like saving data to a database)
    $sql = "INSERT INTO login (username,email, password, role) VALUES ('$username','$email', '$password', 'user')";
    if ($conn->query($sql) === TRUE) {
        header("Location: sign.php?success");
        exit();
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
}}


$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign</title>
    <style>
          body { 
            margin: 0;
           padding: 0; 
           height: 100%;
            width: 100%; 
        } //إزالة الفراغات الافتراضية +جعل الصفحة تملأ الشاشة
        .box h2{
             text-align: center;
             } 
        label{
             display: block;
              text-align: left; 
              margin-top: 10px;
               font-weight:bold
             }
       input {
         width: 100%;
          padding: 10px;
           margin: 10px 0;
           box-sizing: border-box;
        }
       .box {
        background-color: rgba(225,225,225,0.8);
         padding: 30px; 
         border-radius: 10px;
         width: 300px;
          max-width:90%;
          text-align: center;
        }
        .parent {
            display: flex;
            justify-content: center; /* توسيط أفقي */
            align-items: center;
            height: 100vh;
            width: 100%;
             background-image: url('photo/3776.jpg');background-size: cover;
             background-position: center;
            }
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
    <h2>sign up</h2>
    <form id="signupForm" method="post" action="" >
      <label for="UserName">Your Username:</label>
      <input type="text" id="username" placeholder="Enter your Username" name="username" >
      <span style="color:red;"><?php echo $usernameErr; ?></span><br>
      <label for="email">Your Email:</label>
      <input type="email" id="email" placeholder="Enter your email" name="email" value="<?php echo htmlspecialchars($email); ?>">
      <span  style="color:red;"><?php echo $emailErr; ?></span><br>
      <label for="password">Enter Your password:</label>
      <input type="password" id="password" placeholder="Enter your password" name="password">
      <span style="color:red;"><?php echo $passwordErr; ?></span><br>
      <input type="submit" value="Creat Account" name="signup" style="background: #2196F3; color: white; border: none; cursor: pointer;">
    </form>
         <a href="login.php">Login</a>
  </div>
</div>

<script>
// Event 1
document.querySelector('[name="username"]').addEventListener('keyup', function() {
    if (this.value !== "" && !/^[a-zA-Z]+$/.test(this.value)) {
        this.style.border = "2px solid red";
        this.style.backgroundColor = "#ffe8e8";
    } 
    else if (this.value !== "" && /^[a-zA-Z]+$/.test(this.value)) {
        this.style.border = "2px solid green";
        this.style.backgroundColor = "#e8f5e8";
    }
    else {
        this.style.border = "";
        this.style.backgroundColor = "";
    }
});
// Event 2 - Email validation 
        document.querySelector('[name="email"]').addEventListener('keyup', function() {
            var emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (this.value !== "" && !emailPattern.test(this.value)) {
                this.style.border = "2px solid red";
                this.style.backgroundColor = "#ffe8e8";
            } 
            else if (this.value !== "" && emailPattern.test(this.value)) {
                this.style.border = "2px solid green";
                this.style.backgroundColor = "#e8f5e8";
            }
            else {
                this.style.border = "";
                this.style.backgroundColor = "";
            }
        });

// Event 2
document.querySelector('[name="password"]').addEventListener('input', function() {
    if (this.value.length > 0 && this.value.length < 8) {
        this.style.border = "2px solid red";
        this.style.backgroundColor = "#ffe8e8";
    } 
    else if (this.value.length >= 8) {
        this.style.border = "2px solid green";
        this.style.backgroundColor = "#e8f5e8";
    }
    else {
        this.style.border = "";
        this.style.backgroundColor = "";
    }
});

// ✅ هذا هو الـ WINDOW (alert) المطلوب - أضفته بسطر واحد
if (window.location.search.includes("success")) {
    alert("Account created successfully!");
    window.location.href = "login.php";
}
</script>
</body>
</html>