
<?php
require_once 'auth.php';

if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true) {
    header("Location: index.php");
    exit;
}

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === "admin" && $password === "bike2026") {
        session_regenerate_id(true);
        $_SESSION['admin_logged_in'] = true;
        $_SESSION['admin_username'] = $username;

        header("Location: index.php");
        exit;
    } else {
        $error = "Invalid username or password!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BikeMaster - Login</title>

    <style>
        * {
            box-sizing: border-box;
        }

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

        main {
            max-width: 1100px;
            margin: 40px auto;
            padding: 0 20px;
        }

        .login-panel {
            max-width: 520px;
            margin: 0 auto;
            padding: 30px;
            background-color: white;
            border: 1px solid #dce2e9;
            border-left: 4px solid #304e73;
            border-radius: 6px;
        }

        h2 {
            margin-top: 0;
            margin-bottom: 22px;
            color: #304e73;
            font-size: 25px;
        }

        label {
            display: block;
            margin-top: 17px;
            margin-bottom: 7px;
            color: #34465d;
            font-weight: bold;
        }

        input {
            width: 100%;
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
            margin-top: 22px;
            padding: 13px 23px;
            background-color: #304e73;
            color: white;
            border: 1px solid #304e73;
            border-radius: 5px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
        }

        button:hover {
            background-color: #263b59;
        }

        .error {
            padding: 12px;
            margin-bottom: 18px;
            background-color: #fbeaea;
            border: 1px solid #e8c5c5;
            border-radius: 5px;
            color: #a52e2e;
        }

        .back-link {
            display: inline-block;
            margin-top: 22px;
            color: #304e73;
            text-decoration: none;
        }

        .back-link:hover {
            text-decoration: underline;
        }

        @media (max-width: 600px) {
            header {
                padding: 22px;
            }

            main {
                margin-top: 25px;
            }

            .login-panel {
                padding: 22px;
            }
        }
    </style>
</head>

<body>

<header>
    <div class="header-content">
        <h1>🚲 BikeMaster</h1>
        <p>Bicycle Management System</p>
    </div>
</header>

<main>
    <div class="login-panel">

        <h2>Administrator Login</h2>

        <?php if (!empty($error)): ?>
            <div class="error">
                <?php echo htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="login.php">

            <label>Username:</label>
            <input type="text" name="username" required>

            <label>Password:</label>
            <input type="password" name="password" required>

            <button type="submit">Login</button>

        </form>

        <a href="index.php" class="back-link">← Back to Home</a>

    </div>
</main>

</body>
</html>
