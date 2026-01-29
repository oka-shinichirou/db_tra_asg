<?php
include("functions.php");
session_start();
check_session_id();

$id = $_GET['id'];

$pdo = connect_to_db();

$sql = 'SELECT * FROM users_table WHERE id=:id';

$stmt = $pdo->prepare($sql);
$stmt->bindValue(':id', $id, PDO::PARAM_INT);

try {
  $status = $stmt->execute();
} catch (PDOException $e) {
  echo json_encode(["sql error" => "{$e->getMessage()}"]);
  exit();
}

$record = $stmt->fetch(PDO::FETCH_ASSOC);

?>


<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
      <form action="update.php" method="POST">
    <input type="hidden" name="id" value="<?= $record['id']?>">
    <fieldset>
      <legend>DB連携型顧客情報リスト（編集画面）</legend>
      <a href="read.php">一覧画面</a>
      <div>
        ユーザーネーム: <input type="text" name="username" value="<?= $record['username'] ?>">
      </div>
       <div>
        パスワード: <input type="text" name="password" value="<?= $record['password'] ?>">
      </div>
       <div>
        <label>
          一般ユーザー: <input type="radio" name="number" value="0"
          <?= ($record['is_admin'] == 0) ? 'checked' : '' ?>>
        </label>

        <label>
          管理者: <input type="radio" name="number" value="1"
           <?= ($record['is_admin'] == 1) ? 'checked' : '' ?>>
        </label>
      </div>
      <div>
        <button>送信</button>
      </div>
    </fieldset>
  </form>
    
</body>
</html>