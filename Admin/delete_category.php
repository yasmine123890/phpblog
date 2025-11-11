<?php
require_once '../config.php';

if (isset($_GET['id'])) {
    $cat_id = (int) $_GET['id'];

    try {
        $check = $pdo->prepare("SELECT * FROM categories WHERE cat_id = ?");
        $check->execute([$cat_id]);

        if ($check->rowCount() > 0) {
            // حذف الكاتيجوري
            $delete = $pdo->prepare("DELETE FROM categories WHERE cat_id = ?");
            $delete->execute([$cat_id]);

            $count = $pdo->query("SELECT COUNT(*) FROM categories")->fetchColumn();
            if ($count == 0) {
                $pdo->exec("ALTER TABLE categories AUTO_INCREMENT = 1");
            }

            echo "<script>
                    alert('✅ Category deleted successfully!');
                    window.location.href = 'categories.php?msg=deleted';
                  </script>";
        } else {
            echo "<script>
                    alert('⚠️ Category not found!');
                    window.location.href = 'categories.php';
                  </script>";
        }
    } catch (PDOException $e) {
        echo "<script>
                alert('❌ Error deleting category: " .
            htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8') . "');
                window.location.href = 'categories.php';
              </script>";
    }
} else {
    echo "<script>
            alert('⚠️ Invalid request!');
            window.location.href = 'categories.php';
          </script>";
}
