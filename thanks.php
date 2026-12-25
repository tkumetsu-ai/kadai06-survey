<?php
// 送信完了画面（write.php からリダイレクトされてくる）
require_once(__DIR__ . "/inc/functions.php");
session_start();

// write.php がセッションに入れた入力内容を受け取る
$answer = $_SESSION["answer"] ?? null;

// まだ送信していないのに直接開かれたら、入力画面に戻す
if ($answer === null) {
    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>送信完了</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <main class="confirm">
        <h2>送信が完了しました</h2>
        <p class="confirm-lead">ご回答ありがとうございました。以下の内容で受け付けました。</p>

        <dl class="confirm-list">
            <dt>お問い合わせ区分</dt>
            <dd><?php echo h($answer["inquiry_type"]); ?></dd>

            <?php if ($answer["seminar_date"] !== "") : ?>
                <dt>説明会の候補日時</dt>
                <dd><?php echo h($answer["seminar_date"]); ?></dd>
            <?php endif; ?>

            <dt>お名前</dt>
            <dd><?php echo h($answer["name"]); ?></dd>

            <dt>Mail</dt>
            <dd><?php echo h($answer["email"]); ?></dd>

            <dt>きっかけ</dt>
            <dd><?php echo h($answer["trigger"]); ?></dd>

            <dt>志望動機</dt>
            <dd><?php echo $answer["motive"] !== "" ? h($answer["motive"]) : "—"; ?></dd>

            <dt>詳細</dt>
            <dd><?php echo nl2br(h($answer["message"])); ?></dd>
        </dl>

        <div class="confirm-links">
            <a href="index.php">フォームに戻る</a>
        </div>
    </main>
</body>
</html>
