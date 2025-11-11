<?php
require_once '../config.php';
include_once 'Admin_inc/Admin_head.php';
include_once 'Admin_inc/Admin_nav.php';
include_once 'Admin_inc/Admin_side-nav.php';
?>

<div id="layoutSidenav_content">
  <main>
    <div class="container-fluid px-4">
      <h1 class="mt-4">Comments</h1>
      <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item active">Manage Comments</li>
      </ol>

      <?php
      // ===== FETCH ALL COMMENTS =====
      $all_comments = [];
      try {
        $stmt = $pdo->query("
        SELECT comments.*, posts.post_title 
        FROM comments 
        LEFT JOIN posts ON comments.post_id = posts.post_id
        ORDER BY created_at DESC
    ");
        $all_comments = $stmt->fetchAll(PDO::FETCH_ASSOC);
      } catch (PDOException $e) {
        echo "<div class='alert alert-danger'>Error: " . htmlspecialchars($e->getMessage()) . "</div>";
      }

      // ===== FETCH APPROVED COMMENTS =====
      $approved_comments = [];
      try {
        $stmt = $pdo->query("
        SELECT comments.*, posts.post_title 
        FROM comments 
        LEFT JOIN posts ON comments.post_id = posts.post_id
        WHERE comment_status = 'approved'
        ORDER BY created_at DESC
    ");
        $approved_comments = $stmt->fetchAll(PDO::FETCH_ASSOC);
      } catch (PDOException $e) {
        echo "<div class='alert alert-danger'>Error: " . htmlspecialchars($e->getMessage()) . "</div>";
      }

      // ===== FETCH REJECTED COMMENTS =====
      $rejected_comments = [];
      try {
        $stmt = $pdo->query("
        SELECT comments.*, posts.post_title 
        FROM comments 
        LEFT JOIN posts ON comments.post_id = posts.post_id
        WHERE comment_status = 'rejected'
        ORDER BY created_at DESC
    ");
        $rejected_comments = $stmt->fetchAll(PDO::FETCH_ASSOC);
      } catch (PDOException $e) {
        echo "<div class='alert alert-danger'>Error: " . htmlspecialchars($e->getMessage()) . "</div>";
      }
      ?>

      <!-- ✅ TOTAL COMMENTS -->
      <div class="card mb-4">
        <div class="card-header bg-info text-white">
          <i class="fas fa-comments me-1"></i> Total Comments
        </div>

        <div class="card-body table-responsive">
          <table class="table table-bordered table-hover align-middle text-center">
            <thead class="table-info">
              <tr>
                <th>#</th>
                <th>Post</th>
                <th>User</th>
                <th>Email</th>
                <th>Comment</th>
                <th>Status</th>
                <th>Created At</th>
                <th>Actions</th>
              </tr>
            </thead>

            <tbody>
              <?php if ($all_comments): ?>
                <?php foreach ($all_comments as $i => $c): ?>
                  <tr>
                    <td><?= $i + 1 ?></td>

                    <td>
                      <a href="../postdetails.php?id=<?= $c['post_id'] ?>" target="_blank">
                        <?= htmlspecialchars($c['post_title']) ?>
                      </a>
                    </td>

                    <td><?= htmlspecialchars($c['comment_username']) ?></td>
                    <td><?= htmlspecialchars($c['comment_useremial']) ?></td>
                    <td><?= nl2br(htmlspecialchars($c['comment_content'])) ?></td>

                    <td>
                      <?php
                      $status = $c['comment_status'];
                      if ($status == 'approved') echo "<span class='badge bg-success'>Approved</span>";
                      elseif ($status == 'rejected') echo "<span class='badge bg-danger'>Rejected</span>";
                      else echo "<span class='badge bg-warning text-dark'>Pending</span>";
                      ?>
                    </td>

                    <td><?= htmlspecialchars($c['created_at']) ?></td>

                    <td class="text-center">
                      <div class="d-flex justify-content-center gap-2">
                        <a href="comment_action.php?action=approve&id=<?= $c['comment_id'] ?>"
                          class="badge bg-success text-decoration-none px-3 py-2">
                          Approve
                        </a>
                        <a href="comment_action.php?action=reject&id=<?= $c['comment_id'] ?>"
                          class="badge bg-danger text-decoration-none px-3 py-2">
                          Reject
                        </a>
                      </div>
                    </td>
                  </tr>
                <?php endforeach; ?>
              <?php else: ?>
                <tr>
                  <td colspan="8" class="text-muted">No comments found.</td>
                </tr>
              <?php endif; ?>
            </tbody>
          </table>
        </div>
      </div>


      <!-- ✅ APPROVED COMMENTS -->
      <div class="card mb-4">
        <div class="card-header bg-success text-white">
          <i class="fas fa-check-circle me-1"></i> Approved Comments
        </div>

        <div class="card-body table-responsive">
          <table class="table table-bordered table-hover align-middle text-center">
            <thead class="table-success">
              <tr>
                <th>#</th>
                <th>Post</th>
                <th>User</th>
                <th>Email</th>
                <th>Comment</th>
                <th>Approved At</th>
              </tr>
            </thead>

            <tbody>
              <?php if ($approved_comments): ?>
                <?php foreach ($approved_comments as $i => $c): ?>
                  <tr>
                    <td><?= $i + 1 ?></td>
                    <td>
                      <a href="../postdetails.php?id=<?= $c['post_id'] ?>" target="_blank">
                        <?= htmlspecialchars($c['post_title']) ?>
                      </a>
                    </td>
                    <td><?= htmlspecialchars($c['comment_username']) ?></td>
                    <td><?= htmlspecialchars($c['comment_useremial']) ?></td>
                    <td><?= nl2br(htmlspecialchars($c['comment_content'])) ?></td>
                    <td><?= htmlspecialchars($c['created_at']) ?></td>
                  </tr>
                <?php endforeach; ?>
              <?php else: ?>
                <tr>
                  <td colspan="6" class="text-muted">No approved comments.</td>
                </tr>
              <?php endif; ?>
            </tbody>
          </table>
        </div>
      </div>


      <!-- ✅ REJECTED COMMENTS -->
      <div class="card mb-4">
        <div class="card-header bg-danger text-white">
          <i class="fas fa-ban me-1"></i> Rejected Comments
        </div>

        <div class="card-body table-responsive">
          <table class="table table-bordered table-hover align-middle text-center">
            <thead class="table-danger">
              <tr>
                <th>#</th>
                <th>Post</th>
                <th>User</th>
                <th>Email</th>
                <th>Comment</th>
                <th>Rejected At</th>
              </tr>
            </thead>

            <tbody>
              <?php if ($rejected_comments): ?>
                <?php foreach ($rejected_comments as $i => $c): ?>
                  <tr>
                    <td><?= $i + 1 ?></td>
                    <td>
                      <a href="../postdetails.php?id=<?= $c['post_id'] ?>" target="_blank">
                        <?= htmlspecialchars($c['post_title']) ?>
                      </a>
                    </td>
                    <td><?= htmlspecialchars($c['comment_username']) ?></td>
                    <td><?= htmlspecialchars($c['comment_useremial']) ?></td>
                    <td><?= nl2br(htmlspecialchars($c['comment_content'])) ?></td>
                    <td><?= htmlspecialchars($c['created_at']) ?></td>
                  </tr>
                <?php endforeach; ?>
              <?php else: ?>
                <tr>
                  <td colspan="6" class="text-muted">No rejected comments.</td>
                </tr>
              <?php endif; ?>
            </tbody>
          </table>
        </div>
      </div>

    </div>
  </main>
</div>

<?php include_once 'Admin_inc/Admin_footer.php'; ?>