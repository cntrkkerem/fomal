
<?php

require_once 'db.php';

try {

    $sql = "CREATE TABLE IF NOT EXISTS bikes (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        name TEXT NOT NULL,
        category TEXT NOT NULL,
        price REAL NOT NULL,
        stock INTEGER NOT NULL,
        manufacturer TEXT NOT NULL,
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP
    )";

    $db->exec($sql);

    $countStmt = $db->prepare("SELECT COUNT(*) FROM bikes");
    $countStmt->execute();
    $count = $countStmt->fetchColumn();

    if ($count == 0) {

        $sql = "INSERT INTO bikes
                (name, category, price, stock, manufacturer)
                VALUES
                (:name, :category, :price, :stock, :manufacturer)";

        $stmt = $db->prepare($sql);

        $bikes = [
            ['Mountain Pro', 'MTB', 850, 5, 'Trek'],
            ['Road Speed', 'Road', 1200, 2, 'Giant'],
            ['City Explorer', 'Trekking', 700, 8, 'Cube'],
            ['BMX Rider', 'BMX', 450, 1, 'Kink'],
            ['Electric Motion', 'Electric', 2100, 4, 'Specialized']
        ];

        foreach ($bikes as $bike) {

            $stmt->execute([
                ':name' => $bike[0],
                ':category' => $bike[1],
                ':price' => $bike[2],
                ':stock' => $bike[3],
                ':manufacturer' => $bike[4]
            ]);

        }

    }

    echo "Database initialized successfully!";

} catch (PDOException $e) {

    die("Database initialization error: " . $e->getMessage());

}

?>
