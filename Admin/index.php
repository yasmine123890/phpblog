<?php 
require_once '../config.php';
include_once 'Admin_inc/Admin_head.php';
include_once 'Admin_inc/Admin_nav.php';
include_once 'Admin_inc/Admin_side-nav.php';

$total_posts = $total_categories = $total_comments = $pending_comments = 0;

try {
    // Total Posts
    $stmt = $pdo->query("SELECT COUNT(*) FROM posts");
    $total_posts = (int) $stmt->fetchColumn();

    // Total Categories
    $stmt = $pdo->query("SELECT COUNT(*) FROM categories");
    $total_categories = (int) $stmt->fetchColumn();

    // Total Comments
    $stmt = $pdo->query("SELECT COUNT(*) FROM comments");
    $total_comments = (int) $stmt->fetchColumn();

    // Pending Comments (where comment_status = 'pending')
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM comments WHERE comment_status = ?");
    $stmt->execute(['pending']);
    $pending_comments = (int) $stmt->fetchColumn();

} catch (PDOException $e) {
    echo "<script>
        alert('❌ Database Error: " . htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8') . "');
        window.location.href = 'your_page.php';
    </script>";
}

?>

<div id="layoutSidenav_content">
  <main>
    <div class="container-fluid px-4">
      <h1 class="mt-4 mb-4">Dashboard</h1>
      <ol class="breadcrumb mb-5">
        <li class="breadcrumb-item active">Dashboard</li>
      </ol>

      <div class="row g-4 justify-content-start" style="max-width:1400px; margin-left:10px;">
        <style>
          /* ===== Cards Styling ===== */
          .stat-card {
            position: relative;
            overflow: hidden;
            border-radius: 20px;
            padding: 1.5px;
            transition: all 0.3s ease;
            width: 100%;
            box-shadow: 0 5px 15px rgba(0,0,0,0.08);
            background: linear-gradient(135deg, #007bff, #6610f2);
            display: flex;
            flex-direction: column;
            flex: 1;
          }

          .stat-card-inner {
            background: white;
            border-radius: 18px;
            flex: 1;
            padding: 1rem 1.6rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
          }

          .stat-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.15);
          }

          .stat-icon {
            padding: 10px ;
            border-radius: 16px;
            flex-shrink: 0;
          }

          .stat-number {
            font-size: 2rem;
            line-height: 1.1;
          }

          /* ===== Color Themes ===== */
          .theme-blue {
            background: linear-gradient(135deg, #2196f3, #3f51b5);
          }

          .theme-green {
            background: linear-gradient(135deg, #4caf50, #2e7d32);
          }

          .theme-cyan {
            background: linear-gradient(135deg, #00bcd4, #0097a7);
          }

          .theme-yellow {
            background: linear-gradient(135deg, #ffeb3b, #fbc02d);
          }

          .theme-blue .stat-card-inner {
            background: linear-gradient(135deg, #e3f2fd, #e8eaf6);
          }

          .theme-green .stat-card-inner {
            background: linear-gradient(135deg, #e8f5e9, #c8e6c9);
          }

          .theme-cyan .stat-card-inner {
            background: linear-gradient(135deg, #e0f7fa, #b2ebf2);
          }

          .theme-yellow .stat-card-inner {
            background: linear-gradient(135deg, #fffde7, #fff9c4);
          }

          /* ===== Equal Height Fix ===== */
          .row.g-4 > [class*='col-'] {
            display: flex;
          }
          .row.g-4 > [class*='col-'] > .stat-card {
            flex: 1;
          }

          /* ===== Responsive ===== */
          @media (max-width: 992px) {
            .col-xl-3 {
              flex: 0 0 48%;
              max-width: 50%;
            }
          }

          @media (max-width: 576px) {
            .col-xl-3 {
              flex: 0 0 100%;
              max-width: 100%;
            }
            .stat-card-inner {
              flex-direction: column;
              align-items: flex-start;
            }
            .stat-icon {
              align-self: flex-end;
            }
          }
        </style>

        <!-- Total Posts -->
        <div class="col-xl-3 col-md-6 col-sm-10">
          <div class="stat-card theme-blue">
            <div class="stat-card-inner">
              <div>
                <h5 class="card-title text-secondary mb-1">Total Posts</h5>
                <h2 class="fw-bold text-dark mb-2 stat-number"><?= $total_posts ?></h2>
                <a href="view_posts.php" class="text-primary small text-decoration-none fw-semibold">View details →</a>
              </div>
              <div class="stat-icon bg-primary bg-opacity-10 text-primary">
                <i class="fas fa-file-alt fa-3x"></i>
              </div>
            </div>
          </div>
        </div>

        <!-- Total Categories -->
        <div class="col-xl-3 col-md-6 col-sm-10">
          <div class="stat-card theme-green">
            <div class="stat-card-inner">
              <div>
                <h5 class="card-title text-secondary mb-1">Total Categories</h5>
                <h2 class="fw-bold text-dark mb-2 stat-number"><?= $total_categories ?></h2>
                <a href="categories.php" class="text-success small text-decoration-none fw-semibold">View details →</a>
              </div>
              <div class="stat-icon bg-success bg-opacity-10 text-success">
                <i class="fas fa-folder-open fa-3x"></i>
              </div>
            </div>
          </div>
        </div>

        <!-- Total Comments -->
        <div class="col-xl-3 col-md-6 col-sm-10">
          <div class="stat-card theme-cyan">
            <div class="stat-card-inner">
              <div>
                <h5 class="card-title text-secondary mb-1">Total Comments</h5>
                <h2 class="fw-bold text-dark mb-2 stat-number"><?= $total_comments ?></h2>
                <a href="comments.php" class="text-info small text-decoration-none fw-semibold">View details →</a>
              </div>
              <div class="stat-icon bg-info bg-opacity-10 text-info">
                <i class="fas fa-comments fa-3x"></i>
              </div>
            </div>
          </div>
        </div>

        <!-- Pending Comments -->
        <div class="col-xl-3 col-md-6 col-sm-10">
          <div class="stat-card theme-yellow">
            <div class="stat-card-inner">
              <div>
                <h5 class="card-title text-secondary mb-1">Pending Comments</h5>
                <h2 class="fw-bold text-dark mb-2 stat-number"><?= $pending_comments ?></h2>
                <a href="comments.php" class="text-warning small text-decoration-none fw-semibold">View details →</a>
              </div>
              <div class="stat-icon bg-warning bg-opacity-10 text-warning">
                <i class="fas fa-hourglass-half fa-3x"></i>
              </div>
            </div>
          </div>
        </div>

      </div>
      <!-- ===== Dashboard Cards End ===== -->
    </div>
  </main>
</div>

<?php include_once 'Admin_inc/Admin_footer.php'; ?>
