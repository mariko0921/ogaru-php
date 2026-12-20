<?php
// 日本時間にする（これがないと、日付がずれることがある）
date_default_timezone_set('Asia/Tokyo');
$today = date('Y-m-d');
?>
<!DOCTYPE html>
<html lang="ja">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>OGARU ひとこと日記</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@700&family=Shippori+Mincho:wght@600&family=Zen+Maru+Gothic:wght@400;500&display=swap">
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
  <header class="header">
    <div class="header-inner">
      <span class="logo">OGARU</span>
      <a href="https://kadai-wellness-mvp.web.app">ダッシュボードへ</a>
    </div>
  </header>
  <main class="main">
  <h1>ひとこと日記</h1>

  <form class="card" action="insert.php" method="post">
    <p>
      <label>日付<br>
        <input type="date" name="entry_date" value="<?= $today ?>" required>
      </label>
    </p>
    <p>
      <label>きょうの体調や様子<br>
        <textarea name="content" rows="3" maxlength="200" required
          placeholder="例：数値は悪くないのに、なんだか体がだるい"></textarea>
      </label>
    </p>
    <p><button type="submit">記録する</button></p>
  </form>

  <p><a href="select.php">日記の一覧を見る</a></p>
  </main>
</body>
</html>