<?php
require_once '../config.php';
include_once 'Admin_inc/Admin_head.php';
include_once 'Admin_inc/Admin_nav.php';
include_once 'Admin_inc/Admin_side-nav.php';
?>

<div id="layoutSidenav_content">
  <main>
    <div class="container-fluid px-4">
      <h1 class="mt-4">All Posts</h1>
      <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item active">Manage Posts</li>
      </ol>

      <?php
      try {
        $sql = "
              SELECT posts.*, categories.cat_name 
              FROM posts 
              LEFT JOIN categories ON posts.category_id = categories.cat_id 
              ORDER BY posts.created_at DESC
          ";
        $stmt = $pdo->query($sql);
        $posts = $stmt->fetchAll(PDO::FETCH_ASSOC);
      } catch (PDOException $e) {
        echo "<div class='alert alert-danger'>Database Error: " . htmlspecialchars($e->getMessage()) . "</div>";
        $posts = [];
      }
      ?>

      <div class="card mb-4">
        <div class="card-header" style="background: linear-gradient(90deg, #F7A8A1, #DC143C); color: white;">
          <i class="fas fa-table me-1"></i> All Posts
        </div>
        <div class="card-body table-responsive">
          <table class="table table-bordered table-hover align-middle text-center">
            <thead style="background-color: #5D688A; color: white;">
              <tr>
                <th>#</th>
                <th>Image</th>
                <th>Title</th>
                <th>Content</th>
                <th>Category</th>
                <th>Status</th>
                <th>Views</th>
                <th>Created</th>
                <th>Actions</th>
              </tr>
            </thead>
            <tbody>
              <?php if (count($posts) > 0): ?>
                <?php foreach ($posts as $index => $p): ?>
                  <tr>
                    <td><?= $index + 1 ?></td>
                    <td>
                      <img src="../uploads/<?= htmlspecialchars($p['post_image']); ?>"
                        alt="Post Image" width="80" height="60" class="rounded">
                    </td>
                    <td><strong><?= htmlspecialchars($p['post_title']); ?></strong></td>

                    <td style="max-width: 250px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                      <?= htmlspecialchars(substr($p['post_content'], 0, 100)) . '...'; ?>
                    </td>

                    <td><?= htmlspecialchars($p['cat_name'] ?? 'Uncategorized'); ?></td>

                    <td>
                      <?php if ($p['post_statues'] === 'published'): ?>
                        <span class="badge bg-success">Published</span>
                      <?php elseif ($p['post_statues'] === 'draft'): ?>
                        <span class="badge bg-warning text-dark">Draft</span>
                      <?php else: ?>
                        <span class="badge bg-secondary">Other</span>
                      <?php endif; ?>
                    </td>

                    <td><?= htmlspecialchars($p['post_views']); ?></td>
                    <td><?= htmlspecialchars($p['created_at']); ?></td>

                    <td class="text-center" style="white-space: nowrap;">
  <a href="edit_post.php?id=<?= $p['post_id']; ?>" 
     class="badge bg-primary text-decoration-none px-3 py-2 me-1"
     style="cursor:pointer; font-size: 0.85rem; display:inline-block;">
      Edit
  </a>

  <a href="delete_post.php?id=<?= $p['post_id']; ?>" 
     onclick="return confirm('Are you sure you want to delete this post? 🥺');" 
     class="badge bg-danger text-decoration-none px-3 py-2"
     style="cursor:pointer; font-size: 0.85rem; display:inline-block;">
      Delete
  </a>
</td>


                  </tr>
                <?php endforeach; ?>
              <?php else: ?>
                <tr>
                  <td colspan="9" class="text-center text-muted">No posts found.</td>
                </tr>
              <?php endif; ?>
            </tbody>
          </table>
        </div>
      </div>

    </div>
  </main>
</div>

<style>
  .table .btn {
    width: 32px;
    height: 32px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    border-radius: 50%;
    transition: all 0.2s ease-in-out;
  }

  .table .btn i {
    font-size: 14px;
  }

  .table .btn-outline-primary:hover {
    background-color: #0d6efd;
    color: #fff;
  }

  .table .btn-outline-danger:hover {
    background-color: #dc3545;
    color: #fff;
  }
</style>

<?php include_once 'Admin_inc/Admin_footer.php'; ?>