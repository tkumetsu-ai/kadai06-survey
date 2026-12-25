<?php
require_once(__DIR__ . "/inc/functions.php");

// CSV を読み込む（1行ずつ列に分けた配列になる）
$rows = load_answers("data/data.csv");

// ===== ページ送り =====
$per_page = 10;                                   // 1ページに表示する件数
$total = count($rows);                            // 全件数
$total_pages = max(1, (int)ceil($total / $per_page)); // 全ページ数（0件でも1ページ）

// URL の ?page=2 から今のページ番号を受け取る。数字以外や範囲外は 1〜最終ページに収める
$page = (int)($_GET["page"] ?? 1);
$page = min(max($page, 1), $total_pages);

// 今のページに表示する分だけ取り出す（例：2ページ目なら 11〜20件目）
$start = ($page - 1) * $per_page;
$page_rows = array_slice($rows, $start, $per_page);
?>

<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>回答リスト</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <main class="answer-list">
    <h2>回答一覧</h2>
    <div class="page-links">
        <a href="graph.php">集計グラフを見る</a>
    </div>
    <div class="table-wrap">
    <table class="answer-table">
        <tr>
            <th>区分</th>
            <th>お名前</th>
            <th>Mail</th>
            <th>きっかけ</th>
            <th>志望動機</th>
            <th>詳細</th>
            <th>説明会の候補日時</th>
        </tr>
        <?php foreach ($page_rows as $cols) : ?>
            <?php $seminar_date = $cols[6] ?? ""; // 古い行（6列）には日時が無い ?>
            <tr>
                <?php for ($i = 0; $i < 6; $i++) : ?>
                    <td><?php echo h($cols[$i] ?? ""); ?></td>
                <?php endfor; ?>
                <td class="date-cell"><?php echo $seminar_date !== "" ? h($seminar_date) : "—"; ?></td>
            </tr>
        <?php endforeach; ?>
    </table>
    </div>

    <!-- ページ送り -->
    <p class="page-info">
        全<?php echo $total; ?>件中
        <?php echo $total === 0 ? 0 : $start + 1; ?>〜<?php echo $start + count($page_rows); ?>件を表示
    </p>
    <?php if ($total_pages > 1) : ?>
        <nav class="pagination">
            <?php if ($page > 1) : ?>
                <a href="?page=<?php echo $page - 1; ?>">‹ 前へ</a>
            <?php endif; ?>

            <?php for ($i = 1; $i <= $total_pages; $i++) : ?>
                <?php if ($i === $page) : ?>
                    <span class="current"><?php echo $i; ?></span>
                <?php else : ?>
                    <a href="?page=<?php echo $i; ?>"><?php echo $i; ?></a>
                <?php endif; ?>
            <?php endfor; ?>

            <?php if ($page < $total_pages) : ?>
                <a href="?page=<?php echo $page + 1; ?>">次へ ›</a>
            <?php endif; ?>
        </nav>
    <?php endif; ?>
    </main>
</body>
</html>
