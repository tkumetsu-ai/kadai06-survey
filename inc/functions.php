<?php
// 共通で使う関数をまとめたファイル
// 使うファイルの先頭で require_once(__DIR__ . "/inc/functions.php"); と読み込む

// HTML に表示する値をエスケープする（XSS 対策）
// < > & " ' を &lt; &gt; &amp; &quot; &#039; に置き換える
function h($str) {
    return htmlspecialchars($str, ENT_QUOTES);
}

// 回答の CSV を読み込み、1行ずつ列に分けた配列にして返す（read.php と graph.php で使う）
// 例：[ ["seminar", "山田", "a@example.com", ...], [...], ... ]
function load_answers($filename) {
    $rows = [];
    foreach (file($filename) as $row) {
        $cols = explode(",", rtrim($row, "\r\n")); // 行末の改行を取ってから列に分ける
        if (implode("", $cols) === "") continue;   // 「,,,,,」のような空の行は飛ばす
        $rows[] = $cols;
    }
    return $rows;
}
