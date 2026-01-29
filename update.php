<?php
include('functions.php');
session_start();
check_session_id();

if (
  !isset($_POST['username']) || $_POST['username'] === '' ||
  !isset($_POST['password']) || $_POST['password'] === '' ||
  !isset($_POST['number']) || $_POST['number'] === '' ||
  !isset($_POST['id']) || $_POST['id'] === '' 
) {
  exit('paramError');
}

$username = $_POST['username'];
$password = $_POST['password'];
$number = $_POST['number'];
$id = $_POST['id'];

$pdo = connect_to_db();

$sql = 'UPDATE login_table SET username=:username, password=:password, is_admin=:is_admin, updated_at=now() WHERE id=:id';

$stmt = $pdo->prepare($sql);
$stmt->bindValue(':username', $username, PDO::PARAM_STR);
$stmt->bindValue(':password', $password, PDO::PARAM_STR);
$stmt->bindValue(':is_admin', $number, PDO::PARAM_STR);
$stmt->bindValue(':id', $id, PDO::PARAM_STR);

try {
  $status = $stmt->execute();
} catch (PDOException $e) {
  echo json_encode(["sql error" => "{$e->getMessage()}"]);
  exit();
}

header("Location:read.php");
exit();