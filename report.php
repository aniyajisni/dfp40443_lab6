<?php
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/helpers.php';

// Jadual 1: LEFT JOIN mengekalkan kategori tanpa peralatan
$rows = $pdo->query(
    'SELECT c.name, COUNT(e.id) AS types, COALESCE(SUM(e.quantity), 0) AS units
     FROM categories c
     LEFT JOIN equipment e ON e.category_id = c.id
     GROUP BY c.id, c.name
     ORDER BY units DESC'
)->fetchAll();

// Jadual 2 (Tugasan 5): 5 peralatan paling banyak dipinjam
// Nota: semak nama lajur kuantiti dalam jadual loan_items anda (cth: quantity atau qty)
$topBorrowed = $pdo->query(
    'SELECT e.name, SUM(li.quantity) AS total_borrowed
     FROM equipment e
     JOIN loan_items li ON li.equipment_id = e.id
     GROUP BY e.id, e.name
     ORDER BY total_borrowed DESC
     LIMIT 5'
)->fetchAll();

$title = 'Laporan Mengikut Kategori';
require __DIR__ . '/header.php';
?>

<table class="table mb-5">
    <tr>
        <th>Kategori</th>
        <th>Jenis peralatan</th>
        <th>Jumlah unit</th>
    </tr>
    <?php foreach ($rows as $row): ?>
        <tr>
            <td><?= escape($row['name']) ?></td>
            <td><?= $row['types'] ?></td>
            <td><?= $row['units'] ?></td>
        </tr>
    <?php endforeach; ?>
</table>

<h2 class="h4 mb-3">5 Peralatan Paling Banyak Dipinjam</h2>
<table class="table">
    <tr>
        <th>Nama Peralatan</th>
        <th>Jumlah Unit Dipinjam</th>
    </tr>
    <?php foreach ($topBorrowed as $item): ?>
        <tr>
            <td><?= escape($item['name']) ?></td>
            <td><?= $item['total_borrowed'] ?></td>
        </tr>
    <?php endforeach; ?>
</table>

<?php require __DIR__ . '/footer.php'; ?>