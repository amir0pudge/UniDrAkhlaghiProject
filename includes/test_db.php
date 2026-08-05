<?php
require __DIR__ . '/../includes/database.php';

try {
    $pdo = db();
    echo "اتصال موفق بود!";
} catch (PDOException $e) {
    echo "خطای واقعی: " . $e->getMessage();
}