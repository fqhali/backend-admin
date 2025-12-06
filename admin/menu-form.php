<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

require_admin();

$editing = false;
$menu = [
    'id' => '',
    'name' => '',
    'price' => '',
    'category' => '',
    'description' => '',
    'image' => ''
];

if (isset($_GET['id'])) {
    $id = (int) $_GET['id'];
    $stmt = $pdo->prepare("SELECT * FROM menus WHERE id = ?");
    $stmt->execute([$id]);
    $menu = $stmt->fetch();

    if ($menu) $editing = true;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id          = $_POST['id'] ?? null;
    $name        = $_POST['name'] ?? '';
    $price       = (int) ($_POST['price'] ?? 0);
    $category    = $_POST['category'] ?? '';
    $description = $_POST['description'] ?? '';

    if ($id) {
        // UPDATE
        $stmt = $pdo->prepare("UPDATE menus SET name=?, price=?, category=?, description=? WHERE id=?");
        $stmt->execute([$name, $price, $category, $description, $id]);

        // Image update
        if (!empty($_FILES['image']) && $_FILES['image']['error'] !== UPLOAD_ERR_NO_FILE) {
            $newImage = upload_image($_FILES['image']);

            if ($newImage) {
                $pdo->prepare("UPDATE menus SET image=? WHERE id=?")->execute([$newImage, $id]);

                // optional: delete old file
            }
        }

        flash("success", "Menu berhasil diperbarui.");
        header("Location: menus.php");
        exit;
    } 
    else {
        // INSERT
        $stmt = $pdo->prepare("INSERT INTO menus (name, price, category, description) VALUES (?,?,?,?)");
        $stmt->execute([$name, $price, $category, $description]);

        $newId = $pdo->lastInsertId();

        if (!empty($_FILES['image']) && $_FILES['image']['error'] !== UPLOAD_ERR_NO_FILE) {
            $newImage = upload_image($_FILES['image']);
            if ($newImage) {
                $pdo->prepare("UPDATE menus SET image=? WHERE id=?")->execute([$newImage, $newId]);
            }
        }

        flash("success", "Menu berhasil ditambahkan.");
        header("Location: menus.php");
        exit;
    }
}
?>
<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<title><?= $editing ? "Edit Menu" : "Tambah Menu" ?></title>
<link rel="stylesheet" href="<?= BASE_URL ?>public/style.css">
</head>
<body>

<main class="container">
    <h2><?= $editing ? "Edit Menu" : "Tambah Menu" ?></h2>

    <form action="" method="post" enctype="multipart/form-data" style="max-width:500px;">
        
        <input type="hidden" name="id" value="<?= $menu['id'] ?>">

        <label>Nama Menu</label>
        <input type="text" name="name" value="<?= e($menu['name']) ?>" required>

        <label>Harga</label>
        <input type="number" name="price" value="<?= e($menu['price']) ?>" required>

        <label>Kategori</label>
        <input type="text" name="category" value="<?= e($menu['category']) ?>" required>

        <label>Deskripsi</label>
        <textarea name="description" required><?= e($menu['description']) ?></textarea>

        <label>Foto Menu</label>
        <?php if (!empty($menu['image'])): ?>
            <div>
                <img src="<?= UPLOAD_URL . $menu['image'] ?>" style="height:80px;">
            </div>
        <?php endif; ?>

        <input type="file" name="image">

        <button class="btn" type="submit"><?= $editing ? "Update" : "Tambah" ?></button>
    </form>
</main>

</body>
</html>
