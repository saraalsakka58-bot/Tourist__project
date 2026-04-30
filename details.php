<?php
// ملاحظة: إذا كنتِ تستخدمين نظام الصلاحيات، يفضل دائماً بدء الـ session
session_start(); 
$conn = new mysqli("localhost", "root", "", "product_db");

// استقبال الـ ID من الرابط
$target_id = isset($_GET['id']) ? $_GET['id'] : 0;

// ترتيب الداتا بيز بحيث الـ ID المطلوب يظهر أولاً
$sql = "SELECT * FROM products ORDER BY (id = $target_id) DESC, id ASC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Trip Details | Full Project</title>
    <style>
    body { font-family: 'Segoe UI', sans-serif; background-color: #eef2f7; margin: 0; padding: 0; }
    
    /* تنسيق شريط التنقل العلوي البسيط */
    .top-nav {
        background: #2c3e50;
        padding: 10px 5%;
        display: flex;
        justify-content: flex-end; /* وضع الزر على اليمين */
    }

    .admin-login-btn {
        color: white;
        text-decoration: none;
        font-size: 14px;
        border: 1px solid #ffffff50;
        padding: 6px 15px;
        border-radius: 20px;
        transition: all 0.3s ease;
    }

    .admin-login-btn:hover {
        background-color: #3498db;
        border-color: #3498db;
    }

    .main-title { text-align: center; color: #2c3e50; padding: 30px 0 10px 0; font-size: 30px; font-weight: bold; }
    
    .trip-section { 
        background: white; 
        width: 90%; 
        max-width: 850px; 
        margin: 20px auto 60px auto; 
        border-radius: 25px; 
        box-shadow: 0 15px 45px rgba(0,0,0,0.08); 
        overflow: hidden; 
    }
    
    .selected { border: 3px solid #3498db; }
    
    .trip-section img { 
        width: 100%; 
        height: auto; 
        max-height: 480px; 
        object-fit: cover; 
    }

    .info-content { padding: 40px; text-align: center; }
    .price-tag { color: #27ae60; font-size: 28px; font-weight: bold; margin-bottom: 20px; display: block; }
    
    .description-box { 
        color: #5d6d7e; 
        font-size: 18px; 
        line-height: 1.8; 
        text-align: justify; 
        padding: 0 20px; 
        margin-bottom: 30px; 
    }

    .book-btn { 
        background: linear-gradient(135deg, #3498db, #2980b9); 
        color: white; 
        padding: 16px 50px; 
        border: none; 
        border-radius: 50px; 
        font-size: 20px; 
        font-weight: bold; 
        cursor: pointer; 
        max-width: 100%;
        transition: transform 0.2s;
    }

    .book-btn:hover { transform: scale(1.05); }

    .back-link {
        display: inline-block;
        margin-top: 20px;
        color: #7f8c8d;
        text-decoration: none;
        font-weight: 500;
    }

    .back-link:hover { color: #2c3e50; }

    /* الاستجابة للموبايل */
    @media screen and (max-width: 768px) {
        .info-content { padding: 25px; }
        .description-box { font-size: 16px; padding: 0; }
        .main-title { font-size: 24px; }
    }

    @media screen and (max-width: 480px) {
        .trip-section { border-radius: 15px; width: 95%; }
        .trip-section img { max-height: 250px; }
        .book-btn { padding: 12px 30px; font-size: 18px; width: 100%; }
        .price-tag { font-size: 24px; }
    }
</style>
</head>
<body>

<div class="top-nav">
    <a href="login.php" class="admin-login-btn">Switch Account / Logout</a>
</div>

<div class="main-title">Trips Details</div>

<?php while($row = $result->fetch_assoc()): ?>
    <div class="trip-section <?php echo ($row['id'] == $target_id) ? 'selected' : ''; ?>">
        <img src="photo/<?php echo $row['image']; ?>">
        
        <div class="info-content">
            <h1><?php echo $row['name']; ?></h1>
            <span class="price-tag">$<?php echo $row['price']; ?></span>
            
            <div class="description-box">
                <?php echo $row['description']; ?><br><br>
                Experience the ultimate luxury with our exclusive <strong><?php echo $row['name']; ?></strong> package. 
                Our team ensures every detail of your journey is handled with perfection to create memories that last a lifetime.
            </div>

            <button class="book-btn" onclick="alert('🎉 Successful Booking for <?php echo $row['name']; ?>!')">Book Now</button>
            <br>
            <a href="proudect.php" class="back-link">← Back to Trips</a>
        </div>
    </div>
<?php endwhile; ?>

</body>
</html>