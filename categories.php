<?php
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/helpers.php';

// R — READ (SELECT + WHERE + ORDER BY)
$keyword = trim((string) filter_input(INPUT_GET, 'q'));
$query = $pdo->prepare(
    'SELECT id, name
     FROM categories
     WHERE name LIKE ?
     ORDER BY name'
);
$query->execute(["%$keyword%"]);

$messages = [
    'saved'   => 'Kategori telah disimpan.',
    'deleted' => 'Kategori telah dipadam.',
    'in_use'  => 'Tidak boleh dipadam: kategori ini masih mempunyai peralatan.',
];
$status = (string) filter_input(INPUT_GET, 'status');

$title = 'Senarai Kategori';
require __DIR__ . '/header.php';
?>

<?php if (isset($messages[$status])): ?>
    <p class="alert alert-info"><?= $messages[$status] ?></p>
<?php endif; ?>

<form class="d-flex gap-2 mb-3">
    <input name="q" class="form-control" placeholder="Cari kategori" value="<?= escape($keyword) ?>">
    <button class="btn btn-secondary">Cari</button>
    <a href="category_form.php" class="btn btn-primary">Tambah</a>
</form>

<table class="table">
    <tr>
        <th>Nama Kategori</th>
        <th></th>
    </tr>
    <?php foreach ($query as $category): ?>
        <tr>
            <td><?= escape($category['name']) ?></td>
            <td>
                <form method="post" action="category_delete.php" onsubmit="return confirm('Padam kategori ini?')">
                    <a href="category_form.php?id=<?= $category['id'] ?>">Edit</a>
                    <button name="id" value="<?= $category['id'] ?>" class="btn btn-link">Padam</button>
                </form>
            </td>
        </tr>
    <?php endforeach; ?>
</table>

<?php require __DIR__ . '/footer.php'; ?>