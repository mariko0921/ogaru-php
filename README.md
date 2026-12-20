# ①課題名

OGARU ひとこと日記（PHP + MySQL版）

## ②課題内容（どんな作品か）

- 「数値は悪くないのに体がだるい」など、数値では表せない体や心の感覚を、ひとことで残す日記アプリ。
- 以前制作した、健康データのダッシュボード「[OGARU](https://kadai-wellness-mvp.web.app)」を発展させるための第一歩として、PHPとMySQLで作成した。
- フォームから登録した日記をMySQLに保存し、新しい順に一覧表示する。

## ③アプリのデプロイURL

https://ogaru.sakura.ne.jp/ogaru-php/

## ④アプリのログイン用IDまたはPassword（ある場合）

なし（動作確認用のため、架空の日記のみを登録）

## ⑤工夫した点・こだわった点

- 表示時に `htmlspecialchars()` を通し、XSSを防いだ。
- 日付・未入力・文字数を、ブラウザ側だけでなくPHP側でもチェックした。
- DBの接続情報を `config.php` に分け、GitHubに含めないようにした。
- 以前制作したOGARUと色や文字をそろえた。

## ⑥難しかった点・次回トライしたいこと（又は機能）

- 日記を読んで、あたたかい言葉を返すAI機能（`ai_test.php` で練習中）
- Oura Ringの健康データをMySQLに蓄積して日記と並べて表示すること
- ログイン機能を付けて以前制作したOGARUと連携すること

## ファイル構成

| ファイル | 役割 |
|---|---|
| `index.php` | 日記の入力フォーム |
| `insert.php` | 入力チェックとMySQLへの保存 |
| `select.php` | 日記の一覧表示 |
| `db.php` | MySQLへの接続 |
| `config.example.php` | 設定ファイルの見本 |
| `sql/schema.sql` | テーブル定義 |
| `ai_test.php` | AIの返事の練習用（アプリ本体では未使用） |
