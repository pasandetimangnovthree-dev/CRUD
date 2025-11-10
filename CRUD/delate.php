<?php
include 'db.php';

if (!empty($_GET['id'])) {
  $id = intval($_GET['id']);
  $stmt = $conn->prepare("DELETE FROM users WHERE id=?");
  $stmt->bind_param("i", $id);

  if ($stmt->execute()) {
    echo json_encode(['message' => 'User berhasil dihapus']);
  } else {
    echo json_encode(['error' => 'Gagal menghapus user']);
  }
} else {
  echo json_encode(['error' => 'Parameter ID diperlukan']);
}
?>
