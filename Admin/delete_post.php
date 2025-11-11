<?php
require_once '../config.php';

if (isset($_GET['id'])) {
    $post_id = (int) $_GET['id'];

    try {
        $check = $pdo->prepare("SELECT post_image FROM posts WHERE post_id = ?");
        $check->execute([$post_id]);

        if ($check->rowCount() > 0) {
            $post = $check->fetch(PDO::FETCH_ASSOC);
            $image_path = "../uploads/" . $post['post_image'];

            $delete = $pdo->prepare("DELETE FROM posts WHERE post_id = ?");
            $delete->execute([$post_id]);

            if (!empty($post['post_image']) && file_exists($image_path)) {
                unlink($image_path);
            }

            echo "<script>
                    alert('✅ Post deleted successfully!');
                    window.location.href = 'display_all_pages.php?msg=deleted';
                  </script>";
        } else {
            echo "<script>
                    alert('⚠️ Post not found!');
                    window.location.href = 'display_all_pages.php';
                  </script>";
        }
    } catch (PDOException $e) {
        echo "<script>
                alert('❌ Error deleting post: " .
            htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8') . "');
                window.location.href = 'display_all_pages.php';
              </script>";
    }
} else {
    echo "<script>
            alert('⚠️ Invalid request!');
            window.location.href = 'display_all_pages.php';
          </script>";
}
