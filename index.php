<?php
require_once 'config.php';

$stmt = $pdo->query("SELECT * FROM posts WHERE post_statues = 'published' ORDER BY post_id DESC");
$posts = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Home | My Blog</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body style="background-color:#f8f9fa;">

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark" style="background-color:#c67f8e;">
  <div class="container">
    <a class="navbar-brand fw-bold" href="#">MyBlog</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
      <ul class="navbar-nav">
        <li class="nav-item"><a class="nav-link active" href="#">Home</a></li>
        <li class="nav-item"><a class="nav-link" href="#">About</a></li>
        <li class="nav-item"><a class="nav-link" href="#">Contact</a></li>
        <li class="nav-item"><a class="nav-link" href="login.php">Login</a></li>
      </ul>
    </div>
  </div>
</nav>

<!-- Welcome Section -->
<section class="py-5 text-center text-dark">
  <div class="container">
    <h1 class="fw-bold mb-3">Welcome to My Blog 🩷</h1>
    <p class="lead">Explore the latest posts and stay updated with amazing content.</p>
  </div>
</section>

<!-- Latest Posts Section -->
<section class="py-5">
  <div class="container">
    <h2 class="text-center mb-5 text-secondary">📰 Latest Posts</h2>
    <div class="row g-4">
      <?php if (count($posts) > 0): ?>
        <?php foreach ($posts as $p): ?>
          <div class="col-md-4">
            <div class="card shadow-sm border-0 rounded-4 h-100">
              <?php if (!empty($p['post_image'])): ?>
                <img src="uploads/<?= htmlspecialchars($p['post_image']) ?>" class="card-img-top rounded-top-4"
                  style="width: 100%; height: 360px; object-fit: cover; border-radius: 10px;">
              <?php else: ?>
                <img src="https://via.placeholder.com/400x200?text=No+Image" class="card-img-top rounded-top-4" alt="No image">
              <?php endif; ?>

              <div class="card-body">
                <h5 class="card-title"><?= htmlspecialchars($p['post_title']) ?></h5>
                <p class="card-text text-muted">
                  <?= htmlspecialchars(mb_strimwidth($p['post_content'], 0, 120, '...')) ?>
                </p>
                <a href="postdetails.php?id=<?= $p['post_id'] ?>" class="btn text-white" style="background-color:#c67f8e;">Read More</a>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      <?php else: ?>
        <p class="text-center text-muted">No published posts available yet.</p>
      <?php endif; ?>
    </div>
  </div>
</section>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
