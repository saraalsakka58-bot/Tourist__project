<?php
$conn = new mysqli("localhost", "root", "", "product_db");
if ($conn->connect_error) { die("Connection failed: " . $conn->connect_error); }

$sql = "SELECT * FROM products";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Product Page</title>
    <style>
        body { font-family: sans-serif; background-color: #f0f2f5; margin: 0; padding: 20px; }
        .header { background: #3498db; color: white; text-align: center; padding: 20px; margin-bottom: 30px; border-radius: 8px; }
        
        #tripsTable, #tripsTable tbody {
            display: flex !important;
            flex-wrap: wrap;
            justify-content: center;
            gap: 20px;
            border: none;
            width: 100%;
        }
        #tripsTable thead { display: none; }

        tr {
            display: block; 
            background: white;
            width: 300px;
            border-radius: 12px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
            overflow: hidden;
            border: none;
        }
        td { display: block; border: none; padding: 0; }
        /* الكلاس الجديد لزر التفاصيل */
.view-details-btn {
    display: block; 
    background: #fa7604; /* اللون البرتقالي الأصلي */
    color: white; 
    padding: 10px; 
    text-decoration: none; 
    border-radius: 6px; 
    font-weight: bold;
  
}

/* هذا الجزء هو المسؤول عن تغميق اللون عند تقريب الماوس */
.view-details-btn:hover {
    background: #d35400; /* درجة برتقالي أغمق */
}

        /* تنسيق الزر الجديد ليكون مشابه لزر التفاصيل */
        .book-btn {
            display: block; 
            background: #fa7604; /* لون أزرق لتمييزه */
            color: white; 
            padding: 10px; 
            text-decoration: none; 
            border-radius: 6px; 
            font-weight: bold;
            border: none;
            width: 100%;
            margin-bottom: 10px;
            cursor: pointer;
            font-size: 16px;
        }
        .book-btn:hover { background: #d35400; }
        .trip-img {
        width: 100%;
        height: 200px;
        object-fit: cover;
}
        .trip-content {
        padding: 15px;
        text-align: center;
}
        .trip-title {
        margin: 10px 0;
        color: #333;
}
        .trip-price {
        color: #27ae60;
        font-weight: bold;
        font-size: 1.2em;
}
    </style>
</head>
<body>

<div class="header"><h1>Our Trips</h1></div>

<table id="tripsTable">
    <tbody>
        <?php
        if ($result->num_rows > 0) {
            while($row = $result->fetch_assoc()) {
                ?>
                <tr>
                    <td>
                        <img src="photo/<?php echo $row['image']; ?>" class="trip-img">
                    </td>
                    <td class="trip-content">
                        <h3  class="trip-title"><?php echo $row['name']; ?></h3>
                        <p class="trip-price">$<?php echo $row['price']; ?></p>
                        
                        <button class="book-btn" onclick="showBookingAlert('<?php echo $row['name']; ?>')">
                           Book Now
                        </button>

                       <a href="details.php?id=<?php echo $row['id']; ?>" class="view-details-btn">
                            View Details
                        </a>
                    </td>
                </tr>
                <?php
            }
        }
        ?>
    </tbody>
</table>

<script>
   

    // الوظيفة الجديدة لإظهار رسالة النجاح عند الضغط على Book Now
    function showBookingAlert(destination) {
        alert("🎉 Successful Booking for " + destination + "!");
    }
</script>

</body>
</html>