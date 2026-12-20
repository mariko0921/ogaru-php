<?php
require_once __DIR__ . '/config.php';

// 1. 架空の日記（本物の日記は書かない）
$diary = '今日は少し肩がこった。でも夕方の散歩は気持ちよかった。';

// 2. AIへの「役割とルール」
$rules = <<<TEXT
あなたは「OGARU」という日記アプリの、あたたかい聞き手です。
日記を読んで、やさしい敬語で、3行くらいの短い返事を書いてください。
- まず、書かれている気持ちや体の感覚を受け止める
- 病気の診断や、薬についての助言はしない
- 説教をしない。体重や食事の良し悪しを評価しない
- 強い痛みや長く続く不調が書かれているときは、受診をやさしく勧める
- とてもつらい気持ちが書かれているときは、身近な人や相談窓口に話すことをやさしく勧める
- 見出しや箇条書きは使わず、返事の文章だけを書く
TEXT;

// 3. 送るデータを用意する
$data = [
  'model' => 'gemini-3.8-flash',
  'system_instruction' => $rules,
  'input' => $diary,
  'store' => false,
  'generation_config' => [
    'thinking_level' => 'low',
    'max_output_tokens' => 2000,
  ],
];

// 4. Geminiに送る
$ch = curl_init('https://generativelanguage.googleapis.com/v1beta/interactions');
curl_setopt_array($ch, [
  CURLOPT_POST => true,
  CURLOPT_HTTPHEADER => [
    'Content-Type: application/json',
    'Api-Revision: 2026-05-20',
    'x-goog-api-key: ' . GEMINI_API_KEY,
  ],
  CURLOPT_POSTFIELDS => json_encode($data, JSON_UNESCAPED_UNICODE),
  CURLOPT_RETURNTRANSFER => true,
  CURLOPT_TIMEOUT => 60,
]);
$response = curl_exec($ch);
$status = curl_getinfo($ch, CURLINFO_HTTP_CODE);

// 5. 届いた結果を画面に出す
header('Content-Type: text/plain; charset=UTF-8');

if ($response === false) {
  exit('通信できませんでした: ' . curl_error($ch));
}

$result = json_decode($response, true);

if ($status !== 200) {
  $error = $result['error'] ?? $result[0]['error'] ?? [];
  exit("エラー {$status}: " . ($error['message'] ?? '内容不明'));
}

// 6. 返事の文章だけを取り出す
$reply = '';
foreach ($result['steps'] ?? [] as $step) {
  if ($step['type'] !== 'model_output') {
    continue;
  }
  foreach ($step['content'] ?? [] as $part) {
    if ($part['type'] === 'text') {
      $reply .= $part['text'];
    }
  }
}

echo "【日記】\n{$diary}\n\n";
echo "【OGARUより】\n" . ($reply !== '' ? $reply : '返事がありませんでした') . "\n\n";
echo '状態: ' . ($result['status'] ?? '不明') . "\n";
echo '使ったトークン: ' . ($result['usage']['total_tokens'] ?? '不明') . "\n";