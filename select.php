<?php
require_once __DIR__ . '/db.php';
$pdo = db_connect();

// 日記を新しい順に取り出す
$sql = 'SELECT id, entry_date, content, ai_reply FROM health_diary ORDER BY entry_date DESC, id DESC';
$stmt = $pdo->prepare($sql);
$stmt->execute();

// 文字を安全に表示するための関数
function h(string $str): string
{
  return htmlspecialchars($str, ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="ja">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>OGARU 日記の一覧</title>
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
  <h1>日記の一覧</h1>
  <p><a href="index.php">日記を書く</a></p>

  <?php while ($row = $stmt->fetch()): ?>
    <article class="card">
      <h2><?= h($row['entry_date']) ?></h2>
      <p><?= nl2br(h($row['content'])) ?></p>
      <?php if ($row['ai_reply'] !== null): ?>
        <p class="reply">OGARUより：<?= nl2br(h($row['ai_reply'])) ?></p>
      <?php endif; ?>
    </article>
  <?php endwhile; ?>
  </main>
</body>
</html>