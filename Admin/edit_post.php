<?php
require_once '../config.php';
include_once 'Admin_inc/Admin_head.php';
include_once 'Admin_inc/Admin_nav.php';
include_once 'Admin_inc/Admin_side-nav.php';

if (!isset($_GET['id']) || empty($_GET['id'])) {
    echo "<script>alert('Invalid request'); window.location='display_all_pages.php';</script>";
    exit;
}

$id = $_GET['id'];

//   بيانات البوست
$stmt = $pdo->prepare("SELECT * FROM posts WHERE post_id = ?");
$stmt->execute([$id]);
$post = $stmt->fetch();

if (!$post) {
    echo "<script>alert('Post not found'); window.location='display_all_pages.php';</script>";
    exit;
}

//   كل الكاتيجوريز
$categories = $pdo->query("SELECT * FROM categories ORDER BY cat_id ASC")->fetchAll();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = $_POST['post_title'];
    $content = $_POST['post_content'];
    $cat_id = $_POST['cat_id'];
    $status = $_POST['post_status'];

    // الصورة القديمة
    $image = $post['post_image'];

    //  لو المستخدم اختار صورة جديدة
    if (!empty($_FILES['post_image']['name'])) {
        $image = $_FILES['post_image']['name'];
        move_uploaded_file($_FILES['post_image']['tmp_name'], "../uploads/" . $image);
    }

    $update = $pdo->prepare("UPDATE posts SET post_title=?, post_content=?, 
    post_image=?, category_id=?, post_statues=? WHERE post_id=?");
    $update->execute([$title, $content, $image, $cat_id, $status, $id]);

    echo "<script>alert('✅ Post updated successfully'); 
    window.location='display_all_pages.php';</script>";
    exit;
}
?>

<div id="layoutSidenav_content">
    <main>
        <div class="container-fluid px-4">
            <h1 class="mt-4 text-primary fw-bold">Edit Post 📝</h1>
            <ol class="breadcrumb mb-4">
                <li class="breadcrumb-item active">Modify your post</li>
            </ol>

            <div class="card shadow-lg border-0 rounded-4 mb-5">
                <div class="card-body p-4">
                    <form method="POST" enctype="multipart/form-data">

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Post Title</label>
                            <input type="text" name="post_title" class="form-control" value="<?= htmlspecialchars($post['post_title']) ?>" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Post Content</label>
                            <textarea name="post_content" class="form-control" rows="6" required><?= htmlspecialchars($post['post_content']) ?></textarea>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Current Image</label><br>
                            <img src="../uploads/<?= htmlspecialchars($post['post_image']) ?>" alt="Post Image" class="rounded-3 shadow-sm" style="max-width: 180px; height:auto;">
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Change Image</label>
                            <input type="file" name="post_image" class="form-control">
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Category</label>
                            <select name="cat_id" class="form-select" required>
                                <option value="">-- Select Category --</option>
                                <?php foreach ($categories as $cat): ?>
                                    <option value="<?= $cat['cat_id'] ?>" <?= $cat['cat_id'] == $post['category_id'] ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($cat['cat_name']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Post Status</label>
                            <select name="post_status" class="form-select" required>
                                <option value="published" <?= $post['post_statues'] == 'published' ? 'selected' : '' ?>>Published</option>
                                <option value="draft" <?= $post['post_statues'] == 'draft' ? 'selected' : '' ?>>Draft</option>
                            </select>
                        </div>

                        <div class="text-end">
                            <button type="submit" class="btn btn-success px-4">💾 Update Post</button>
                            <a href="display_all_pages.php" class="btn btn-outline-secondary px-4">⬅ Back</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </main>
</div>

<?php include_once 'Admin_inc/Admin_footer.php'; ?>
