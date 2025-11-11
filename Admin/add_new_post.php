<?php
require_once '../config.php';
include_once 'Admin_inc/Admin_head.php';
include_once 'Admin_inc/Admin_nav.php';
include_once 'Admin_inc/Admin_side-nav.php';
?>

<div id="layoutSidenav_content">
    <main>
        <div class="container-fluid px-4">
            <h1 class="mt-4">Add New Post</h1>
            <ol class="breadcrumb mb-4">
                <li class="breadcrumb-item active">Add new post</li>
            </ol>

            <?php
            if (isset($_POST['add_post'])) {
                $post_title   = $_POST['post_title'];
                $post_content = $_POST['post_content'];
                $cat_id       = $_POST['cat_id'];
                $post_status  = $_POST['post_status'];
                $post_views   = 0;

                // رفع الصورة
                $post_image = $_FILES['post_image']['name'];
                $tmp_name   = $_FILES['post_image']['tmp_name'];
                $upload_dir = "../uploads/";
                $target = $upload_dir . basename($post_image);

                if (move_uploaded_file($tmp_name, $target)) {

                 $sql = "INSERT INTO posts (post_title, post_content, post_image, category_id, post_views, post_statues, created_at)
                            VALUES (?, ?, ?, ?, ?, ?, NOW())";
                    $stmt = $pdo->prepare($sql);
                    $stmt->execute([$post_title, $post_content, $post_image, $cat_id, $post_views, $post_status]);

                    echo "<div class='alert alert-success mt-3'>✅ Post added successfully!</div>";
                } else {
                    echo "<div class='alert alert-danger mt-3'>⚠️ Failed to upload image.</div>";
                }
            }

            $categories = $pdo->query("SELECT * FROM categories ORDER BY cat_name ASC")
            ->fetchAll(PDO::FETCH_ASSOC);
            ?>

            <div class="card mb-4">
                <div class="card-header bg-danger text-white fw-bold">
                    Create a New Post
                </div>
                <div class="card-body">
                    <form action="" method="POST" enctype="multipart/form-data">
                        <div class="mb-3">
                            <label class="form-label">Post Title</label>
                            <input type="text" name="post_title" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Post Content</label>
                            <textarea name="post_content" class="form-control" rows="5" required></textarea>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Post Image</label>
                            <input type="file" name="post_image" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Category</label>
                            <select name="cat_id" class="form-select" required>
                                <option value="">-- Select Category --</option>
                                <?php foreach ($categories as $cat): ?>
                                    <option value="<?= $cat['cat_id']; ?>">
                                    <?= $cat['cat_name']; ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Post Status</label>
                            <select name="post_status" class="form-select" required>
                                <option value="published">Published</option>
                                <option value="draft">Draft</option>
                            </select>
                        </div>

                        <button type="submit" name="add_post" class="btn btn-danger">Add Post</button>
                    </form>
                </div>
            </div>

        </div>
    </main>
</div>

<?php include_once 'Admin_inc/Admin_footer.php'; ?>
