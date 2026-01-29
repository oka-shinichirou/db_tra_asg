<?php
include('functions.php');
session_start();
check_session_id();

if (
  !isset($_POST['username']) || $_POST['username'] === '' ||
  !isset($_POST['password']) || $_POST['password'] === '' ||
  !isset($_POST['number']) || $_POST['number'] === ''
) {
  exit('paramError');
}

$username = $_POST['username'];
$password = $_POST['password'];
$number = $_POST['number'];

//ハッシュ化（DBにはハッシュだけ保存）
$hashed_password = password_hash($password, PASSWORD_DEFAULT);

$pdo = connect_to_db();

$sql = 'INSERT INTO login_table (id, username, password, is_admin, created_at, updated_at, deleted_at) VALUES(NULL, :username, :password, :is_admin, now(), now(), now())';

//// INSERT（password にはハッシュを入れる）
$stmt = $pdo->prepare($sql);
$stmt->bindValue(':username', $username, PDO::PARAM_STR);
$stmt->bindValue(':password', $hashed_password, PDO::PARAM_STR);
$stmt->bindValue(':is_admin', $number, PDO::PARAM_STR);

try {
  $status = $stmt->execute();
} catch (PDOException $e) {
  echo json_encode(["sql error" => "{$e->getMessage()}"]);
  exit();
}

header("Location:input.php");
exit();
