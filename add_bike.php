
<?php
require_once 'auth.php';
requireLogin();
require_once 'db.php';

$errors = [];
$success = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST['name'] ?? '');
    $category = $_POST['category'] ?? '';
    $price = trim($_POST['price'] ?? '');
    $stock = trim($_POST['stock'] ?? '');
    $manufacturer = trim($_POST['manufacturer'] ?? '');

    if (strlen($name) < 4) {
        $errors[] = "Name must contain at least 4 characters.";
    }

    $categories = ['MTB', 'Road', 'Trekking', 'BMX', 'Electric'];

    if (!in_array($category, $categories, true)) {
        $errors[] = "Invalid bicycle category.";
    }

    if (!is_numeric($price) || $price <= 0) {
        $errors[] = "Price must be a positive number.";
    }

    if (filter_var($stock, FILTER_VALIDATE_INT) === false || $stock <= 0) {
        $errors[] = "Stock must be a positive integer.";
    }

    if (!preg_match('/^[\p{L} ]+$/u', $manufacturer)) {
        $errors[] = "Manufacturer can contain only letters and spaces.";
    }

    if (empty($errors)) {
        try {
            $sql = "INSERT INTO bikes
                    (name, category, price, stock, manufacturer)
                    VALUES
                    (:name, :category, :price, :stock, :manufacturer)";

            $stmt = $db->prepare($sql);

            $stmt->execute([
                ':name' => $name,
                ':category' => $category,
                ':price' => $price,
                ':stock' => $stock,
                ':manufacturer' => $manufacturer
            ]);

            $success = "Bicycle added successfully!";

        } catch (PDOException $e) {
            $errors[] = "Database error: " . $e->getMessage();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BikeMaster - Add Bike</title>

    <style>
        * { box-sizing: border-box; }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background-color: #edf0f4;
            color: #303b4a;
        }

        header {
            background-color: #263b59;
            color: white;
            padding: 25px 40px;
        }

        .header-content {
            max-width: 1100px;
            margin: auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
        }

        header h1 {
            margin: 0;
            color: white;
            font-size: 30px;
        }

        header p {
            margin: 6px 0 0;
            color: #dce4ef;
            font-size: 16px;
        }

        .user-info {
            color: #e0e8f2;
            font-size: 15px;
        }

        .logout-link {
            margin-left: 12px;
            padding: 7px 12px;
            border: 1px solid #dce4ef;
            border-radius: 4px;
            color: white;
            text-decoration: none;
            font-size: 14px;
        }

        .logout-link:hover {
            background-color: #405675;
        }

        main {
            max-width: 1100px;
            margin: 40px auto;
            padding: 0 20px;
        }

        .content-panel {
            padding: 30px;
            background-color: white;
            border: 1px solid #dce2e9;
            border-left: 4px solid #304e73;
            border-radius: 6px;
        }

        h2 {
            margin-top: 0;
            color: #304e73;
            font-size: 25px;
        }

        form { max-width: 700px; }

        label {
            display: block;
            margin-top: 18px;
            margin-bottom: 7px;
            color: #34465d;
            font-weight: bold;
        }

        input, select {
            width: 100%;
            padding: 12px;
            border: 1px solid #cbd5e1;
            border-radius: 5px;
            background-color: white;
            font-size: 15px;
            color: #303b4a;
        }

        input:focus, select:focus {
            outline: none;
            border-color: #547ba8;
        }

        button {
            margin-top: 24px;
            padding: 13px 23px;
            background-color: #304e73;
            color: white;
            border: 1px solid #304e73;
            border-radius: 5px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
        }

        button:hover { background-color: #263b59; }

        .error {
            padding: 12px;
            margin-bottom: 18px;
            background-color: #fbeaea;
            border: 1px solid #e8c5c5;
            border-radius: 5px;
            color: #a52e2e;
        }

        .success {
            padding: 12px;
            margin-bottom: 18px;
            background-color: #eaf5ee;
            border: 1px solid #c8e2d1;
            border-radius: 5px;
            color: #28734b;
        }

        .back-link {
            display: inline-block;
            margin-top: 22px;
            color: #304e73;
            text-decoration: none;
        }

        .back-link:hover { text-decoration: underline; }

        @media (max-width: 600px) {
            header { padding: 22px; }

            .header-content {
                flex-direction: column;
                align-items: flex-start;
            }

            main { margin-top: 25px; }

            .content-panel { padding: 22px; }
        }
    </style>
</head>

<body>

<header>
    <div class="header-content">
        <div>
            <h1>🚲 BikeMaster</h1>
            <p>Bicycle Management System</p>
        </div>

        <div class="user-info">
            Logged in as:
            <strong><?php echo htmlspecialchars($_SESSION['admin_username']); ?></strong>
            <a href="logout.php" class="logout-link">Logout</a>
        </div>
    </div>
</header>

<main>
    <div class="content-panel">

        <h2>➕ Add New Bicycle</h2>

        <?php if (!empty($errors)): ?>
            <div class="error">
                <?php foreach ($errors as $error): ?>
                    <p><?php echo htmlspecialchars($error); ?></p>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <?php if (!empty($success)): ?>
            <div class="success">
                <?php echo htmlspecialchars($success); ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="add_bike.php">

            <label>Bike Name:</label>
            <input type="text" name="name" required>

            <label>Category:</label>
            <select name="category" required>
                <option value="">Select Category</option>
                <option value="MTB">MTB</option>
                <option value="Road">Road</option>
                <option value="Trekking">Trekking</option>
                <option value="BMX">BMX</option>
                <option value="Electric">Electric</option>
            </select>

            <label>Price:</label>
            <input type="number" name="price" step="0.01" required>

            <label>Stock:</label>
            <input type="number" name="stock" step="1" required>

            <label>Manufacturer:</label>
            <input type="text" name="manufacturer" required>

            <button type="submit">Add Bicycle</button>

        </form>

        <a href="index.php" class="back-link">← Back to Home</a>

    </div>
</main>

</body>
</html>
