<?php
include 'db.php';

if (isset($_GET['id'])) {
  $id = intval($_GET['id']);
  $result = $conn->query("SELECT id, username, email FROM users WHERE id = $id");
  echo json_encode($result->fetch_assoc());
} else {
  $result = $conn->query("SELECT id, username, email FROM users");
  $users = [];
  while ($row = $result->fetch_assoc()) {
    $users[] = $row;
  }
  echo json_encode($users);
}
?>
