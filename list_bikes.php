
<?php
require_once 'auth.php';
requireLogin();
require_once 'db.php';

try {
    $sql = "SELECT * FROM bikes ORDER BY id ASC";
    $stmt = $db->prepare($sql);
    $stmt->execute();
    $bikes = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    die("Error loading bicycles: " . $e->getMessage());
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BikeMaster - Bicycle Inventory</title>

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

        .logout-link:hover { background-color: #405675; }

        main {
            max-width: 1200px;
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

        table {
            width: 100%;
            margin-top: 22px;
            border-collapse: collapse;
            background-color: white;
        }

        th {
            padding: 13px 10px;
            background-color: #30445f;
            color: white;
            text-align: left;
        }

        td {
            padding: 12px 10px;
            border-bottom: 1px solid #e1e5eb;
        }

        tr:nth-child(even) { background-color: #f5f7fa; }

        .low-stock {
            color: #b44a32;
            font-weight: bold;
        }

        .success {
            color: #28734b;
            font-weight: bold;
        }

        .back-link {
            display: inline-block;
            margin-top: 22px;
            color: #304e73;
            text-decoration: none;
        }

        .back-link:hover { text-decoration: underline; }

        @media (max-width: 750px) {
            header { padding: 22px; }

            .header-content {
                flex-direction: column;
                align-items: flex-start;
            }

            .content-panel { padding: 18px; }

            .table-wrapper { overflow-x: auto; }

            table { min-width: 850px; }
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

        <h2>🚲 Bicycle Inventory</h2>
        <p>All bicycles currently stored in the database.</p>

        <?php if (count($bikes) > 0): ?>

            <div class="table-wrapper">
                <table>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Category</th>
                        <th>Price</th>
                        <th>Stock</th>
                        <th>Manufacturer</th>
                        <th>Created At</th>
                        <th>Status</th>
                    </tr>

                    <?php foreach ($bikes as $bike): ?>
                        <tr>
                            <td><?php echo htmlspecialchars((string)$bike['id']); ?></td>
                            <td><?php echo htmlspecialchars($bike['name']); ?></td>
                            <td><?php echo htmlspecialchars($bike['category']); ?></td>
                            <td><?php echo htmlspecialchars((string)$bike['price']); ?></td>
                            <td><?php echo htmlspecialchars((string)$bike['stock']); ?></td>
                            <td><?php echo htmlspecialchars($bike['manufacturer']); ?></td>
                            <td><?php echo htmlspecialchars($bike['created_at']); ?></td>
                            <td>
                                <?php if ($bike['stock'] < 3): ?>
                                    <span class="low-stock">⚠ Low stock</span>
                                <?php else: ?>
                                    <span class="success">In stock</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>

                </table>
            </div>

        <?php else: ?>

            <p>No bicycles found in the database.</p>

        <?php endif; ?>

        <a href="index.php" class="back-link">← Back to Home</a>

    </div>
</main>

</body>
</html>
