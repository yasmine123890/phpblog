<?php
require_once '../config.php';

// جلب البيانات الحالية
if (isset($_GET['id'])) {
    $cat_id = intval($_GET['id']);

    $stmt = $pdo->prepare("SELECT * FROM categories WHERE cat_id = :id");
    $stmt->execute(['id' => $cat_id]);

    if ($stmt->rowCount() > 0) {
        $category = $stmt->fetch(PDO::FETCH_ASSOC);
    } else {
        echo "<script>alert('⚠️ Category not found!'); window.location.href='categories.php';</script>";
        exit;
    }
} else {
    echo "<script>window.location.href='categories.php';</script>";
    exit;
}

//  تحديث البيانات   
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $desc = trim($_POST['description']);

    if (!empty($name) && !empty($desc)) {
        try {
            $update = $pdo->prepare("UPDATE categories SET cat_name = :name, cat_desc = :desc WHERE cat_id = :id");
            $update->execute([
                'name' => $name,
                'desc' => $desc,
                'id'   => $cat_id
            ]);

            echo "<script>
                    alert('✅ Category updated successfully!');
                    window.location.href = 'categories.php?msg=updated_success';
                  </script>";
        } catch (PDOException $e) {
            echo "<script>
                    alert('❌ Update failed: " . htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8') . "');
                    window.location.href = 'categories.php?msg=error';
                  </script>";
        }
    } else {
        echo "<script>
                alert('⚠️ Please fill in all fields!');
                window.location.href = 'update_category.php?id=$cat_id';
              </script>";
    }
}
?>

<?php include_once 'Admin_inc/Admin_head.php'; ?>
<?php include_once 'Admin_inc/Admin_nav.php'; ?>
<?php include_once 'Admin_inc/Admin_side-nav.php'; ?>

<div id="layoutSidenav_content">
    <main class="container mt-5">
        <div class="card shadow-sm border-0 rounded-4 p-4">
            <h3 class="mb-4 text-secondary"><i class="bi bi-pencil-square"></i> Edit Category</h3>

            <form method="POST">
                <div class="mb-3">
                    <label class="form-label">Category Name</label>
                    <input type="text" name="name" class="form-control" value="<?= htmlspecialchars($category['cat_name']) ?>" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Description</label>
                    <textarea name="description" class="form-control" rows="4" required><?= htmlspecialchars($category['cat_desc']) ?></textarea>
                </div>

                <button type="submit" class="btn text-white" style="background-color:#c67f8e;">
                    <i class="bi bi-save"></i> Save Changes
                </button>
                <a href="categories.php" class="btn btn-secondary ms-2">
                    <i class="bi bi-arrow-left"></i> Back
                </a>
            </form>
        </div>
    </main>
</div>

<?php include_once 'Admin_inc/Admin_footer.php'; ?>
