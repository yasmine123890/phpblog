<?php
require_once '../config.php';
// الاتصال بالـ PDO

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $name = trim($_POST['name']);
  $desc = trim($_POST['description']);

  if (!empty($name) && !empty($desc)) {
    try {
      $sql = "INSERT INTO categories (cat_name, cat_desc) VALUES (:name, :desc)";
      $stmt = $pdo->prepare($sql);
      $stmt->execute([
        ':name' => $name,
        ':desc' => $desc
      ]);

      echo "<script>
                    alert('✅ Category added successfully!');
                    window.location.href = 'categories.php?msg=added_success';
                  </script>";
    } catch (PDOException $e) {
      $error_message = htmlspecialchars($e->getMessage(),
       ENT_QUOTES, 'UTF-8');
      echo "<script>
            alert('❌ Database Error: $error_message');
            window.location.href = 'categories.php?msg=error';
          </script>";
    }
  } else {
    echo "<script>
                alert('⚠️ Please fill in all fields!');
                window.location.href = 'categories.php?msg=empty';
              </script>";
  }
} else {
  echo "<script>
            window.location.href = 'categories.php';
          </script>";
}
