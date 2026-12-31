<?php
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/helpers.php';

$id = (int) filter_input(INPUT_GET, 'id'); // 0 = kategori baharu
$category = ['name' => ''];
$error = '';

if ($id > 0) {
    $query = $pdo->prepare('SELECT id, name FROM categories WHERE id = ?');
    $query->execute([$id]);
    $category = $query->fetch();
    if (!$category) {
        redirectTo('categories.php');
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $category['name'] = trim((string) filter_input(INPUT_POST, 'name'));

    if ($category['name'] === '') {
        $error = 'Masukkan nama kategori.';
    } else {
        try {
            if ($id > 0) {
                // U — UPDATE
                $query = $pdo->prepare('UPDATE categories SET name = ? WHERE id = ?');
                $query->execute([$category['name'], $id]);
            } else {
                // C — CREATE (INSERT)
                $query = $pdo->prepare('INSERT INTO categories (name) VALUES (?)');
                $query->execute([$category['name']]);
            }
            redirectTo('categories.php?status=saved');
        } catch (PDOException $exception) {
            error_log($exception->getMessage());
            $error = ($exception->errorInfo[1] ?? 0) === 1062
                ? 'Nama kategori ini telah digunakan.'
                : 'Rekod tidak dapat disimpan.';
        }
    }
}

$title = $id > 0 ? 'Kemas Kini Kategori' : 'Tambah Kategori';
require __DIR__ . '/header.php';
?>

<?= $error !== '' ? '<p class="alert alert-danger">' . escape($error) . '</p>' : '' ?>

<form method="post" class="col-md-6">
    <label class="form-label" for="name">Nama Kategori</label>
    <input class="form-control mb-3" id="name" name="name" maxlength="100"
           value="<?= escape($category['name']) ?>">

    <button class="btn btn-primary">Simpan</button>
    <a href="categories.php" class="btn btn-secondary">Batal</a>
</form>

<?php require __DIR__ . '/footer.php'; ?>