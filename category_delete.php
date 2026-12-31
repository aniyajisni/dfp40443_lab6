<?php
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/helpers.php';

// D — DELETE (melalui POST sahaja)
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirectTo('categories.php');
}

try {
    $query = $pdo->prepare('DELETE FROM categories WHERE id = ?');
    $query->execute([(int) filter_input(INPUT_POST, 'id')]);
    redirectTo('categories.php?status=deleted');
} catch (PDOException $error) {
    error_log($error->getMessage()); // FK RESTRICT jika kategori masih ada peralatan
    redirectTo('categories.php?status=in_use');
}