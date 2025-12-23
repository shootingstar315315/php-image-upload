<?php

// 一時ファイル名を取得
$temp_pic_name = $_FILES['upfile']['tmp_name'];

// 元のファイル名を取得
$original_pic_name = $_FILES['upfile']['name'];

// imageフォルダへ移動
move_uploaded_file($temp_pic_name, './image/' . $original_pic_name);

// DB接続（lesson1）
$pdo = new PDO(
  "mysql:dbname=lesson1;host=localhost;charset=utf8",
  "root",
  ""
);

// DBへファイル名を保存
$pdo->exec(
  "INSERT INTO img_upload (image) VALUES ('" . $original_pic_name . "')"
);

?>
