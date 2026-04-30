<?php
session_start();

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "product_db";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// المجلد الذي سيتم حفظ الصور فيه (تأكدي من إنشائه بجانب الملف)
$target_dir = "photo/";
if (!file_exists($target_dir)) {
    mkdir($target_dir, 0777, true);
}

// Handle form submission for adding products
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['add'])) {
    $name = $_POST['name'];
    $price = $_POST['price'];
    $description = $_POST['description'];
    
    // منطق رفع الصورة
    $image = $_FILES['image']['name'];
    $target_file = $target_dir . basename($image);
    move_uploaded_file($_FILES['image']['tmp_name'], $target_file);

    $sql = "INSERT INTO products (name, price, description, image) VALUES ('$name', '$price', '$description', '$image')";
    if ($conn->query($sql) === TRUE) {
        echo "<p class='alert success'>New product added successfully</p>";
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
}

// Handle deletion
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $sql = "DELETE FROM products WHERE id=$id";
    $conn->query($sql);
}

// Handle update fetch
if (isset($_GET['edit'])) {
    $id = $_GET['edit'];
    $result = $conn->query("SELECT * FROM products WHERE id=$id");
    $product = $result->fetch_assoc();
}

// Handle the update submission
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['update'])) {
    $id = $_POST['id'];
    $name = $_POST['name'];
    $price = $_POST['price'];
    $description = $_POST['description'];
    
    // تحديث الصورة إذا تم اختيار صورة جديدة
    if (!empty($_FILES['image']['name'])) {
        $image = $_FILES['image']['name'];
        $target_file = $target_dir . basename($image);
        move_uploaded_file($_FILES['image']['tmp_name'], $target_file);
        $sql = "UPDATE products SET name='$name', price='$price', description='$description', image='$image' WHERE id=$id";
    } else {
        $sql = "UPDATE products SET name='$name', price='$price', description='$description' WHERE id=$id";
    }

    if ($conn->query($sql) === TRUE) {
        header("Location: admin.php");
        exit;
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
}

$sql = "SELECT * FROM products";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <style>
        /* الأساسيات */
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f7f6;
            margin: 0;
            padding: 20px;
            color: #333;
        }

        h1, h2 {
            text-align: center;
            color: #2c3e50;
        }

        /* تنسيق النموذج (Form) باستخدام Flexbox */
        form {
            background: #fff;
            max-width: 500px;
            margin: 20px auto;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            display: flex;
            flex-direction: column;
            gap: 15px;
        }

        form label {
            font-weight: bold;
        }

        form input[type="text"], 
        form textarea, 
        form input[type="file"] {
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
            width: 100%;
            box-sizing: border-box; /* لضمان عدم خروج الحواف */
        }

        form input[type="submit"] {
            background-color: #27ae60;
            color: white;
            border: none;
            padding: 12px;
            cursor: pointer;
            border-radius: 4px;
            font-size: 16px;
        }

        form input[type="submit"]:hover {
            background-color: #219150;
        }
        /* تنسيق الجدول باستخدام الـ Container المستجيب */
        .table-container {
            overflow-x: auto; /* للسماح بالتمرير الأفقي على الشاشات الصغيرة جداً */
            margin-top: 30px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: #fff;
            margin-top:20px;
        }

        table, th, td {
            border: 1px solid #ddd;
        }

         td {
            padding: 12px;
            text-align: center;
            color:#444;
        }

        th {
            background-color: #34495e;
            color: white;
            padding:20px 15px;
            font-weight:bold;
        }

        /* تنسيق الأزرار داخل الجدول */
        .btn-edit { color: #2980b9; text-decoration: none; margin-right: 10px; font-weight: bold; }
        .btn-delete { color: #c0392b; text-decoration: none; font-weight: bold; }

        /* تنسيق صورة المنتج */
        .product-img {
            width: 50px;
            height: 50px;
            object-fit: cover;
            border-radius: 4px;
        }

        /* استخدام الـ Grid لتوزيع الأقسام (في الشاشات الكبيرة) */
        .main-content {
            display: grid;
            grid-template-columns: 1fr; /* عمود واحد افتراضياً */
            gap: 20px;
        }

        /* Media Queries للشاشات المتوسطة والكبيرة */
        @media screen and (min-width: 768px) {
            .main-content {
                grid-template-columns: 1fr 1fr; /* تقسيم الصفحة لنصفين: فورم وجدول */
                align-items: start;
            }
            
            .table-container {
                grid-column: span 2; /* الجدول يأخذ العرض الكامل تحت الفورم */
            }
        }

        .alert {
            padding: 10px;
            text-align: center;
            background: #d4edda;
            color: #155724;
            border-radius: 5px;
        }

        .view-link {
            display: block;
            text-align: center;
            margin-top: 20px;
            text-decoration: none;
            color: #34495e;
            font-weight: bold;
        }
    </style>
</head>
<body>

    <h1>Admin Dashboard</h1>

    <div class="main-content">
        <section>
            <h2>Add New Product</h2>
            <form method="post" action="" enctype="multipart/form-data">
                <label>Product Name:</label>
                <input type="text" name="name" required>
                
                <label>Price:</label>
                <input type="text" name="price" required>
                
                <label>Description:</label>
                <textarea name="description" rows="4" required></textarea>

                <label>Product Image:</label>
                <input type="file" name="image" accept="image/*">
                
                <input type="submit" name="add" value="Add Product">
            </form>
        </section>

        <?php if (isset($product)): ?>
        <section>
            <h2>Edit Product</h2>
            <form method="post" action="" enctype="multipart/form-data">
                <input type="hidden" name="id" value="<?php echo $product['id']; ?>">
                
                <label>Name:</label>
                <input type="text" name="name" value="<?php echo $product['name']; ?>" required>
                
                <label>Price:</label>
                <input type="text" name="price" value="<?php echo $product['price']; ?>" required>
                
                <label>Description:</label>
                <textarea name="description" required><?php echo $product['description']; ?></textarea>

                <label>Change Image (Optional):</label>
                <input type="file" name="image" accept="image/*">
                
                <input type="submit" name="update" value="Update Product" style="background-color: #f39c12;">
            </form>
        </section>
        <?php endif; ?>
        <div class="table-container">
            <h2>Existing Products</h2>
            <table>
                <tr>
                    <th>ID</th>
                    <th>Image</th>
                    <th>Name</th>
                    <th>Price</th>
                    <th>Description</th>
                    <th>Actions</th>
                </tr>
                <?php
                if ($result->num_rows > 0) {
                    while ($row = $result->fetch_assoc()) {
                        $img_src = !empty($row['image']) ? $target_dir . $row['image'] : 'placeholder.png';
                        echo "<tr>
                            <td>{$row['id']}</td>
                            <td><img src='{$img_src}' class='product-img' alt='product'></td>
                            <td>{$row['name']}</td>
                            <td>{$row['price']}</td>
                            <td>{$row['description']}</td>
                            <td>
                                <a href='admin.php?edit={$row['id']}' class='btn-edit'>Edit</a>
                                <a href='admin.php?delete={$row['id']}' class='btn-delete' onclick='return confirm(\"Are you sure?\")'>Delete</a>
                            </td>
                        </tr>";
                    }
                } else {
                    echo "<tr><td colspan='6'>No products found</td></tr>";
                }
                ?>
            </table>
        </div>
    </div>

    <a href="proudect.php" class="view-link">← View Public Products Page</a>

</body>
</html>

<?php
$conn->close();
?>