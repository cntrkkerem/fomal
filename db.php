
<?php

try {

    $db = new PDO('sqlite:' . __DIR__ . '/bikeshop.sqlite');

    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

} catch (PDOException $e) {

    die("Database connection error: " . $e->getMessage());

}

?>
