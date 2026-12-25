<?php
require_once(__DIR__ . "/inc/functions.php");
// フォームを通さずに直接開かれたら、入力画面に戻す
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.php");
    exit;
}

// 入力内容の受信（ここではまだファイルに書き込まない）
$inquiry_type = $_POST["inquiry_type"] ?? "";
$seminar_date = $_POST["seminar_date"] ?? "";
$name = $_POST["name"] ?? "";
$email = $_POST["email"] ?? "";
$trigger = $_POST["trigger"] ?? "";
$motive_arr = $_POST["motive"] ?? [];
$message = $_POST["message"] ?? "";

?>

<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>入力内容の確認</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <main class="confirm">
        <h2>入力内容の確認</h2>
        <p class="confirm-lead">以下の内容でよろしければ「確定する」を押してください。</p>

        <dl class="confirm-list">
            <dt>お問い合わせ区分</dt>
            <dd><?php echo h($inquiry_type); ?></dd>

            <?php if ($seminar_date !== "") : ?>
                <dt>説明会の候補日時</dt>
                <dd><?php echo h($seminar_date); ?></dd>
            <?php endif; ?>

            <dt>お名前</dt>
            <dd><?php echo h($name); ?></dd>

            <dt>Mail</dt>
            <dd><?php echo h($email); ?></dd>

            <dt>きっかけ</dt>
            <dd><?php echo h($trigger); ?></dd>

            <dt>志望動機</dt>
            <dd><?php echo $motive_arr ? h(implode("/", $motive_arr)) : "—"; ?></dd>

            <dt>詳細</dt>
            <dd><?php echo nl2br(h($message)); ?></dd>
        </dl>

        <!-- 確定ボタンで write.php に同じ内容を送る。値は hidden で持ち回す -->
        <form action="write.php" method="post">
            <input type="hidden" name="inquiry_type" value="<?php echo h($inquiry_type); ?>">
            <input type="hidden" name="seminar_date" value="<?php echo h($seminar_date); ?>">
            <input type="hidden" name="name" value="<?php echo h($name); ?>">
            <input type="hidden" name="email" value="<?php echo h($email); ?>">
            <input type="hidden" name="trigger" value="<?php echo h($trigger); ?>">
            <?php foreach ($motive_arr as $motive) : ?>
                <input type="hidden" name="motive[]" value="<?php echo h($motive); ?>">
            <?php endforeach; ?>
            <input type="hidden" name="message" value="<?php echo h($message); ?>">

            <div class="confirm-links">
                <!-- 戻るとブラウザが入力内容を覚えているので、そのまま修正できる -->
                <button type="button" class="btn-back" onclick="history.back()">修正する</button>
                <button type="submit" class="btn-submit">確定する</button>
            </div>
        </form>
    </main>
</body>
</html>
