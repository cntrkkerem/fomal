
<?php
require_once 'auth.php';
requireLogin();
require_once 'db.php';

$bikes = [];
$search = "";

if (isset($_GET['search'])) {
    $search = trim($_GET['search']);

    try {
        $sql = "SELECT * FROM bikes
                WHERE name LIKE :name_search
                OR category LIKE :category_search";

        $stmt = $db->prepare($sql);

        $searchTerm = '%' . $search . '%';

        $stmt->execute([
            ':name_search' => $searchTerm,
            ':category_search' => $searchTerm
        ]);

        $bikes = $stmt->fetchAll(PDO::FETCH_ASSOC);

    } catch (PDOException $e) {
        die("Search error: " . $e->getMessage());
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BikeMaster - Search Bikes</title>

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

        form {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 10px;
            max-width: 750px;
            margin-top: 20px;
        }

        input {
            flex: 1;
            min-width: 200px;
            padding: 12px;
            border: 1px solid #cbd5e1;
            border-radius: 5px;
            font-size: 15px;
        }

        input:focus {
            outline: none;
            border-color: #547ba8;
        }

        button {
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

        table {
            width: 100%;
            margin-top: 22px;
            border-collapse: collapse;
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

        .back-link {
            display: inline-block;
            margin-top: 22px;
            color: #304e73;
            text-decoration: none;
        }

        .back-link:hover { text-decoration: underline; }

        .table-wrapper { overflow-x: auto; }

        @media (max-width: 750px) {
            header { padding: 22px; }

            .header-content {
                flex-direction: column;
                align-items: flex-start;
            }

            .content-panel { padding: 18px; }

            table { min-width: 750px; }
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

        <h2>🔎 Search Bicycles</h2>
        <p>Search for bicycles by name or category.</p>

        <form method="GET" action="search.php">
            <input
                type="text"
                name="search"
                placeholder="Enter bicycle name or category"
                value="<?php echo htmlspecialchars($search); ?>"
            >
            <button type="submit">Search</button>
        </form>

        <?php if (isset($_GET['search'])): ?>

            <h2>Search Results</h2>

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
                            </tr>
                        <?php endforeach; ?>

                    </table>
                </div>

            <?php else: ?>

                <p>No bicycles found.</p>

            <?php endif; ?>

        <?php endif; ?>

        <a href="index.php" class="back-link">← Back to Home</a>

    </div>
</main>

</body>
</html>
