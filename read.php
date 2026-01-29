<?php
include('functions.php');
session_start();
check_session_id();
$pdo = connect_to_db();

$sql = 'SELECT * FROM login_table ORDER BY created_at ASC';

$stmt = $pdo->prepare($sql);

try {
  $status = $stmt->execute();
} catch (PDOException $e) {
  echo json_encode(["sql error" => "{$e->getMessage()}"]);
  exit();
}

$result = $stmt->fetchAll(PDO::FETCH_ASSOC);
$output = "";
foreach ($result as $record) {
  $output .= "
    <tr>
      <td>{$record["username"]}</td>
      <td>{$record["password"]}</td>
      <td>{$record["is_admin"]}</td>
       <td>
        <a href='edit.php?id={$record["id"]}'>更新</a>
      </td>
      <td>
        <a href='delete.php?id={$record["id"]}'>削除</a>
      </td>
    </tr>
  ";
}

?>

<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DocDB連携型顧客情報スト（一覧画面）</title>
</head>
<body>
    <fieldset>
    <legend>DB連携型顧客情報リスト（一覧画面） こんにちは<?= $_SESSION['username'] ?>さん</legend>
    <a href="input.php">入力画面</a>
    <a href="logout.php">ログアウト</a>
    <a href="admin.php">管理者ページ</a>
    <table>
      <thead>
        <tr>
          <th>ユーザーネーム</th>
          <th>パスワード</th>
          <th>識別</th>
          <th></th>
        </tr>
      </thead>
      <tbody>
        <?= $output ?>
      </tbody>
    </table>
  </fieldset>
</body>
</html>

