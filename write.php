<?php
// 確認画面の「確定する」から送られた内容を CSV に書き込み、完了画面へリダイレクトする
// （PRG パターン：Post → Redirect → Get）
// このファイルは画面を表示しない。表示は thanks.php が担当する

session_start(); // 完了画面に入力内容を渡すためにセッションを使う

// 確認画面の「確定する」以外から開かれたら、入力画面に戻す
// （直接開いて「,,,,,」のような空の行が書き込まれるのを防ぐ）
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.php");
    exit;
}

//送信内容の受信（確認画面の hidden から届く）
$inquiry_type = $_POST["inquiry_type"] ?? "";
$seminar_date = $_POST["seminar_date"] ?? "";  // 「お問い合わせ」のときは送られないので空にする
$name = $_POST["name"] ?? "";
$email = $_POST["email"] ?? "";
$trigger = $_POST["trigger"] ?? "";
$motive_arr = $_POST["motive"] ?? [];
$motive = implode("/", $motive_arr);
$message = $_POST["message"] ?? "";
$message_csv = str_replace(["\r\n","\r","\n"]," ",$message); // CSV 用に改行をスペースへ

$c = ",";
$str = $inquiry_type.$c.$name.$c.$email.$c.$trigger.$c.$motive.$c.$message_csv.$c.$seminar_date;

//File書き込み
$file = fopen("data/data.csv","a");	// 追記モードで開く
fwrite($file, $str."\n");
fclose($file);

// 完了画面で表示する内容をセッションに保存（リダイレクトすると $_POST は消えるため）
$_SESSION["answer"] = [
    "inquiry_type" => $inquiry_type,
    "seminar_date" => $seminar_date,
    "name" => $name,
    "email" => $email,
    "trigger" => $trigger,
    "motive" => $motive,
    "message" => $message,
];

// 完了画面へリダイレクト。ここで F5 を押されても、再読み込みされるのは thanks.php（GET）だけ
header("Location: thanks.php");
exit;
