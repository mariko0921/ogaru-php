-- OGARU（PHP版）のテーブル定義
-- phpMyAdmin でデータベース（ogaru_db）を選んでから、SQLタブで実行する

CREATE TABLE health_diary (
  id            INT UNSIGNED NOT NULL AUTO_INCREMENT,
  entry_date    DATE         NOT NULL,
  content       VARCHAR(200) NOT NULL,
  ai_reply      TEXT         NULL,
  ai_replied_at DATETIME     NULL,
  created_at    DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at    DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  INDEX idx_entry_date (entry_date)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
