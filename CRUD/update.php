<?php
include 'db.php';
$data = json_decode(file_get_contents("php://input"));

if (!empty($_GET['id'])) {
  $id = intval($_GET['id']);
  $stmt = $conn->prepare("UPDATE users SET username=?, email=?, password=? WHERE id=?");
  $stmt->bind_param("sssi", $data->username, $data->email, $data->password, $id);

  if ($stmt->execute()) {
    echo json_encode(['message' => 'User berhasil diperbarui']);
  } else {
    echo json_encode(['error' => 'Gagal memperbarui user']);
  }
} else {
  echo json_encode(['error' => 'Parameter ID diperlukan']);
}
?>
