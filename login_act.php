<?php

session_start();
// データ受け取り
include('functions.php');



// DB接続
$username = $_POST['username'];
$password = $_POST['password'];

//DB接続
$pdo = connect_to_db();

// SQL実行

// username，password，deleted_atの3項目全ての条件満たすデータを抽出する．
$sql = 'SELECT * FROM login_table WHERE username=:username AND password=:password AND deleted_at IS NULL';

$stmt = $pdo->prepare($sql);
$stmt->bindValue(':username', $username, PDO::PARAM_STR);
$stmt->bindValue(':password', $password, PDO::PARAM_STR);

try {
  $status = $stmt->execute();
} catch (PDOException $e) {
  echo json_encode(["sql error" => "{$e->getMessage()}"]);
  exit();
}

$user = $stmt->fetch(PDO::FETCH_ASSOC);

// var_dump($user);
// exit();

// ユーザ有無で条件分岐
if (!$user) {
  echo "<p>ログイン情報に誤りがあります</p>";
  echo "<a href=todo_login.php>ログイン</a>";
  exit();
} else {
  $_SESSION = array();
  $_SESSION['session_id'] = session_id();
  $_SESSION['username'] = $user['username'];
  $_SESSION['is_admin'] = $user['is_admin'];
  header("Location:read.php");
  exit();
}