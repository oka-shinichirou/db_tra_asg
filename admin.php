<?php
include("functions.php");
session_start();
check_session_id();
check_admin();
?>


<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>管理者ページ</title>
</head>
<body>
    <h1>管理者ページ</h1>
    <p>一般ユーザーはアクセスできません。</p>
    <a href="read.php">一覧画面</a>
    
</body>
</html>