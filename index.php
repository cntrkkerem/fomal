
<?php
require_once 'auth.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BikeMaster - Home</title>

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

        .welcome-card {
            background-color: white;
            padding: 30px 32px;
            border: 1px solid #dce2e9;
            border-left: 4px solid #304e73;
            border-radius: 6px;
            margin-bottom: 32px;
        }

        .welcome-card h2 {
            margin: 0 0 10px;
            color: #304e73;
            font-size: 25px;
        }

        .welcome-card p {
            margin: 0;
            color: #667386;
            font-size: 17px;
            line-height: 1.5;
        }

        .section-title {
            color: #30445f;
            font-size: 21px;
            margin-bottom: 17px;
        }

        .menu {
            display: flex;
            flex-wrap: wrap;
            gap: 13px;
        }

        .menu-card {
            display: inline-block;
            min-width: 190px;
            padding: 15px 23px;
            background-color: white;
            border: 1px solid #cbd5e1;
            border-radius: 5px;
            color: #304e73;
            text-decoration: none;
            font-size: 17px;
            font-weight: bold;
            text-align: center;
        }

        .menu-card:hover {
            background-color: #e1e8f1;
        }

        .menu-card h3 {
            display: inline;
            margin: 0;
            font-size: 17px;
        }

        .menu-card .icon {
            display: inline;
            margin-right: 6px;
        }

        @media (max-width: 600px) {
            header { padding: 22px; }

            .header-content {
                flex-direction: column;
                align-items: flex-start;
            }

            main { margin-top: 25px; }

            .menu-card { width: 100%; }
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

        <?php if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true): ?>
            <div class="user-info">
                Logged in as:
                <strong><?php echo htmlspecialchars($_SESSION['admin_username']); ?></strong>
                <a href="logout.php" class="logout-link">Logout</a>
            </div>
        <?php endif; ?>
    </div>
</header>

<main>

    <?php if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true): ?>

        <div class="welcome-card">
            <h2>Welcome, <?php echo htmlspecialchars($_SESSION['admin_username']); ?>!</h2>
            <p>Manage your bicycle inventory using the menu below.</p>
        </div>

        <h2 class="section-title">Navigation Menu</h2>

        <div class="menu">
            <a href="list_bikes.php" class="menu-card">
                <span class="icon">🚲</span><h3>List Bikes</h3>
            </a>

            <a href="add_bike.php" class="menu-card">
                <span class="icon">➕</span><h3>Add Bike</h3>
            </a>

            <a href="search.php" class="menu-card">
                <span class="icon">🔎</span><h3>Search</h3>
            </a>
        </div>

    <?php else: ?>

        <div class="welcome-card">
            <h2>Welcome to BikeMaster!</h2>
            <p>Please log in to manage the bicycle inventory.</p>
        </div>

        <div class="menu">
            <a href="login.php" class="menu-card">
                <span class="icon">🔐</span><h3>Administrator Login</h3>
            </a>
        </div>

    <?php endif; ?>

</main>

</body>
</html>
