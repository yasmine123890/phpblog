<?php
require_once 'config.php';

// ✅ تأكد من وجود ID في الرابط
if (!isset($_GET['id']) || empty($_GET['id'])) {
    echo "<div class='alert alert-danger text-center my-5'>❌ No post ID provided!</div>";
    exit;
}

$post_id = intval($_GET['id']);

// ✅ تحديث عدد المشاهدات
$update_views = $pdo->prepare("UPDATE posts SET post_views = post_views + 1 WHERE post_id = ?");
$update_views->execute([$post_id]);

// ✅ جلب بيانات البوست
$stmt = $pdo->prepare("SELECT * FROM posts WHERE post_id = ?");
$stmt->execute([$post_id]);
$post = $stmt->fetch(PDO::FETCH_ASSOC);

// ✅ لو البوست مش موجود
if (!$post) {
    echo "<div class='alert alert-danger text-center my-5'>❌ Post not found!</div>";
    exit;
}

// ✅ إضافة تعليق جديد
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $comment = trim($_POST['comment']);

    if (!empty($name) && !empty($email) && !empty($comment)) {
        try {
            $insert = $pdo->prepare("
                INSERT INTO comments (post_id, comment_username, comment_useremial, comment_content, comment_status) 
                VALUES (?, ?, ?, ?, 'pending')
            ");
            $insert->execute([$post_id, $name, $email, $comment]);

            echo "<script>alert('✅ Comment added successfully! Pending admin approval.');</script>";
        } catch (PDOException $e) {
            echo "<div class='alert alert-danger'>Database Error: " . htmlspecialchars($e->getMessage()) . "</div>";
        }
    } else {
        echo "<script>alert('⚠️ Please fill all fields!');</script>";
    }
}

// ✅ جلب الكومنتات المعتمدة فقط
$comments_stmt = $pdo->prepare("
    SELECT * FROM comments 
    WHERE post_id = ? AND comment_status = 'approved' 
    ORDER BY created_at DESC
");
$comments_stmt->execute([$post_id]);
$comments = $comments_stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($post['post_title']); ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Arial', sans-serif;
            background-color: #f5f6fa;
            color: #333;
        }

        /* Post Card */
        .post-card {
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
            transition: transform 0.3s ease;
            margin-bottom: 40px;
            background: #fff;
        }

        .post-card:hover {
            transform: translateY(-5px);
        }

        .post-image {
            width: auto;
            max-width: 90%;
            max-height: 350px;
            object-fit: cover;
            display: block;
            margin: 20px auto;
            border-radius: 12px;
            box-shadow: 0 6px 15px rgba(0,0,0,0.1);
            transition: transform 0.3s ease;
        }

        .post-card:hover .post-image {
            transform: scale(1.03);
        }

        .post-title {
            font-weight: 700;
            font-size: 1.9rem;
            margin-bottom: 15px;
        }

        .post-meta span {
            margin-right: 20px;
            font-size: 0.9rem;
            color: #666;
        }

        /* Comments Card */
        .comment-card {
            border-radius: 12px;
            box-shadow: 0 6px 20px rgba(0,0,0,0.05);
            background: #fff;
            padding: 25px;
            margin-bottom: 30px;
        }

        .comment-card .border-bottom {
            border-color: #e0e0e0 !important;
        }

        /* Buttons */
        .btn-modern {
            background: linear-gradient(90deg, #c67f8e, #f2a1b5);
            color: #fff;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .btn-modern:hover {
            background: linear-gradient(90deg, #f2a1b5, #c67f8e);
            color: #fff;
        }

        /* Form Inputs */
        .form-control:focus {
            box-shadow: 0 0 0 3px rgba(198,127,142,0.3);
            border-color: #c67f8e;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .post-title {
                font-size: 1.6rem;
            }

            .post-image {
                max-width: 100%;
                max-height: 250px;
            }
        }
    </style>
</head>
<body>

<div class="container my-5">

    <!-- Post Details -->
    <div class="card post-card">
        <img src="uploads/<?= htmlspecialchars($post['post_image']); ?>" 
             class="post-image" 
             alt="<?= htmlspecialchars($post['post_title']); ?>">

        <div class="card-body text-center">
            <h2 class="post-title"><?= htmlspecialchars($post['post_title']); ?></h2>
            <p><?= nl2br(htmlspecialchars($post['post_content'])); ?></p>

            <div class="mt-4 pt-2 post-meta text-center">
                <span><i class="bi bi-calendar-event"></i> <?= htmlspecialchars(date('F j, Y', strtotime($post['created_at']))); ?></span>
                <span><i class="bi bi-eye"></i> <?= htmlspecialchars($post['post_views']); ?> views</span>
                <span><i class="bi bi-flag"></i> <?= ucfirst(htmlspecialchars($post['post_statues'])); ?></span>
            </div>
        </div>
    </div>

    <!-- Comments Section -->
    <div class="comment-card">
        <h4 class="mb-4">💬 Comments</h4>

        <?php if (!empty($comments)): ?>
            <?php foreach ($comments as $c): ?>
                <div class="border-bottom mb-3 pb-2">
                    <strong><?= htmlspecialchars($c['comment_username']); ?></strong>
                    <p class="mb-1"><?= nl2br(htmlspecialchars($c['comment_content'])); ?></p>
                    <small class="text-muted"><?= htmlspecialchars($c['created_at']); ?></small>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p class="text-muted">No approved comments yet.</p>
        <?php endif; ?>
    </div>

    <!-- Add Comment Form -->
    <div class="comment-card">
        <h4 class="mb-4">📝 Add a Comment</h4>
        <form method="POST">
            <div class="mb-3">
                <input type="text" name="name" class="form-control" placeholder="Your Name" required>
            </div>
            <div class="mb-3">
                <input type="email" name="email" class="form-control" placeholder="Your Email" required>
            </div>
            <div class="mb-3">
                <textarea name="comment" class="form-control" rows="4" placeholder="Your Comment" required></textarea>
            </div>
            <button type="submit" class="btn btn-modern w-100">Submit Comment</button>
        </form>
    </div>

    <div class="mb-5 text-center">
        <a href="index.php" class="btn btn-modern"><i class="bi bi-arrow-left"></i> Back to Home</a>
    </div>

</div>

</body>
</html>
