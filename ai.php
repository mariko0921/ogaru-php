<?php
require_once __DIR__ . '/config.php';

// ★ 日記を受け取って、OGARUの返事を返す関数
//    うまくいかなかったときは null（何もない）を返す
function ogaru_reply(string $diary): ?string
{
  // ★ APIキーがない場所（さくら など）では、AIを呼ばずに終わる
  if (!defined('GEMINI_API_KEY') || GEMINI_API_KEY === '') {
    return null;
  }

  // AIへの「役割とルール」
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

  // 送るデータ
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

  // Geminiに送る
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
    CURLOPT_TIMEOUT => 90, // ★ 昨日は54秒かかったので、少し長めに待つ
  ]);
  $response = curl_exec($ch);
  $status = curl_getinfo($ch, CURLINFO_HTTP_CODE);

  // ★ 失敗したら、記録だけ残して null を返す（画面は止めない）
  if ($response === false || $status !== 200) {
    error_log("Gemini error: status={$status} " . curl_error($ch));
    return null;
  }

  // 返事の文章だけを取り出す
  $result = json_decode($response, true);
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

  $reply = trim($reply);
  return $reply !== '' ? $reply : null; // ★ 空っぽなら null
}