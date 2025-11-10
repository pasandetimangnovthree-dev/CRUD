<?php
include 'db.php';
$data = json_decode(file_get_contents("php://input"));

if (!empty($data->username) && !empty($data->email) && !empty($data->password)) {
  $stmt = $conn->prepare("INSERT INTO users (username, email, password) VALUES (?, ?, ?)");
  $stmt->bind_param("sss", $data->username, $data->email, $data->password);

  if ($stmt->execute()) {
    echo json_encode(['message' => 'User berhasil ditambahkan']);
  } else {
    echo json_encode(['error' => 'Gagal menambah user']);
  }
} else {
  echo json_encode(['error' => 'Data tidak lengkap']);
}
?>
