<?php
mb_internal_encoding("utf8");

// DB接続（lesson1）
$pdo = new PDO(
  "mysql:dbname=lesson1;host=localhost;charset=utf8",
  "root",
  ""
);

// 画像ファイル名を取得
$result = $pdo->query("SELECT image FROM img_upload");

foreach ($result as $row) {
  $uploaded_img = $row['image'];
  $image_path = "./image/" . $uploaded_img;
}
?>

<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title>画像アップロード</title>
</head>
<body>

<img src="<?php echo $image_path; ?>">

</body>
</html>
