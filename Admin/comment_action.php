<?php
require_once '../config.php';

if (!isset($_GET['id']) || !isset($_GET['action'])) {
    header("Location: comments.php");
    exit;
}

$id = intval($_GET['id']);
$action = $_GET['action'];

if ($action == "approve") {
    $status = "approved";
} elseif ($action == "reject") {
    $status = "rejected";
} else {
    header("Location: comments.php");
    exit;
}

try {
    $stmt = $pdo->prepare("UPDATE comments SET comment_status = ? WHERE comment_id = ?");
    $stmt->execute([$status, $id]);

    echo "<script>
        alert('Comment updated!');
        window.location.href = 'comments.php';
    </script>";

} catch (PDOException $e) {
    echo "<script>
        alert('Error: " . htmlspecialchars($e->getMessage()) . "');
        window.location.href = 'comments.php';
    </script>";
}
?>
