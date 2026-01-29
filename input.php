<?php
include('functions.php');
session_start();
check_session_id();
?>

<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DB連携型顧客情報リスト（入力画面）</title>
</head>

<body>
  <form action="create.php" method="POST">
    <fieldset>
      <legend>DB連携型顧客情報リスト（入力画面）</legend>
      <a href="read.php">一覧画面</a>
      <div>
        ユーザーネーム: <input type="text" name="username">
      </div>
       <div>
        パスワード: <input type="text" name="password">
      </div>
       <div>
        <label>
          一般ユーザー: <input type="radio" name="number" value="0">
        </label>

        <label>
          管理者: <input type="radio" name="number" value="1">
        </label>
      </div>
      <div>
        <button>送信</button>
      </div>
    </fieldset>
  </form>

    
</body>
</html>