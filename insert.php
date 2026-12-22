<?php
// 1. フォームから送られた値を受け取る
$entry_date = $_POST['entry_date'] ?? '';
$content    = trim($_POST['content'] ?? '');
$content    = str_replace("\r\n", "\n", $content); // 改行を1文字にそろえる

// 2. 値が正しいかチェックする
$date = DateTime::createFromFormat('Y-m-d', $entry_date);
if (!$date || $date->format('Y-m-d') !== $entry_date) {
  exit('日付が正しくありません');
}
if ($content === '') {
  exit('日記を入力してください');
}
if (mb_strlen($content, 'UTF-8') > 200) {
  exit('日記は200文字以内で入力してください');
}

// 3. MySQLに保存する
require_once __DIR__ . '/db.php';
$pdo = db_connect();

$sql = 'INSERT INTO health_diary (entry_date, content) VALUES (:entry_date, :content)';
$stmt = $pdo->prepare($sql);
$stmt->bindValue(':entry_date', $entry_date, PDO::PARAM_STR);
$stmt->bindValue(':content', $content, PDO::PARAM_STR);
$stmt->execute();

// 3-2. 今保存した行の番号（id）を受け取る
$id = (int) $pdo->lastInsertId();

// 3-3. OGARUの返事をもらう（失敗したら null）
require_once __DIR__ . '/ai.php';
$reply = ogaru_reply($content);

// 3-4. 返事があれば、同じ行に書き足す
if ($reply !== null) {
  $sql = 'UPDATE health_diary SET ai_reply = :ai_reply, ai_replied_at = NOW() WHERE id = :id';
  $stmt = $pdo->prepare($sql);
  $stmt->bindValue(':ai_reply', $reply, PDO::PARAM_STR);
  $stmt->bindValue(':id', $id, PDO::PARAM_INT);
  $stmt->execute();
}

// 4. 一覧に移動する
header('Location: select.php');

exit;