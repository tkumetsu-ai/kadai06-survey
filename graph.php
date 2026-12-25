<?php
// 回答の集計グラフ
require_once(__DIR__ . "/inc/functions.php");

// CSV を読み込む（1行ずつ列に分けた配列になる）
$rows = load_answers("data/data.csv");

$trigger_count = [];  // きっかけ別の件数   例：["SNS" => 3, "紹介" => 1]
$motive_count  = [];  // 志望動機別の件数
// 説明会の日程別の参加者数  例：["2026-12-05 13:00" => 2]
// 候補日時の一覧から、全日程を 0人 で用意しておく（申し込みが無い日程もグラフに出すため）
$seminar_dates = require(__DIR__ . "/inc/seminar_dates.php");
$seminar_count = array_fill_keys(array_keys($seminar_dates), 0);

foreach ($rows as $cols) {
    // きっかけ（4列目 = $cols[3]）
    $trigger = $cols[3] ?? "";
    if ($trigger !== "") {
        $trigger_count[$trigger] = ($trigger_count[$trigger] ?? 0) + 1;
    }

    // 志望動機（5列目 = $cols[4]）は「/」区切りで複数入っているので分けて数える
    if (($cols[4] ?? "") !== "") {
        foreach (explode("/", $cols[4]) as $motive) {
            $motive_count[$motive] = ($motive_count[$motive] ?? 0) + 1;
        }
    }

    // 説明会の候補日時（7列目 = $cols[6]）。「お問い合わせ」の行や古い行は空なので数えない
    // 今の候補日時の一覧（seminar_dates.php）に無い日程（過去の日程など）も数えない
    $seminar_date = $cols[6] ?? "";
    if (isset($seminar_count[$seminar_date])) {
        $seminar_count[$seminar_date] = ($seminar_count[$seminar_date] ?? 0) + 1;
    }
}

// 多い順に並べる（グラフが見やすくなる）
arsort($trigger_count);
arsort($motive_count);

// 説明会は日付の順に並べる（キーが「2026-12-05 13:00」の形なので文字列の順 = 日付の順）
ksort($seminar_count);

// グラフのラベルを「12/5(土) 13:00」の形にする
$week = ["日", "月", "火", "水", "木", "金", "土"];
$seminar_labels = [];
foreach (array_keys($seminar_count) as $date) {
    $time = strtotime($date);
    $seminar_labels[] = date("n/j", $time) . "(" . $week[date("w", $time)] . ") " . date("H:i", $time);
}
?>

<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>集計グラフ</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <main class="answer-list">
    <h2>集計グラフ</h2>
    <div class="page-links">
        <a href="read.php">回答一覧に戻る</a>
    </div>
    <p class="chart-note">回答数：<?php echo count($rows); ?>件</p>
    <div class="chart-area">
        <div class="chart-box"><canvas id="triggerChart"></canvas></div>
        <div class="chart-box"><canvas id="motiveChart"></canvas></div>
        <div class="chart-box chart-box-wide"><canvas id="seminarChart"></canvas></div>
    </div>
    </main>

    <!-- Chart.js をインターネットから読み込む -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4"></script>
    <script>
        // PHP の配列を JavaScript のオブジェクトに変換して受け取る
        //  JSON_HEX_TAG：回答に終了タグが含まれていてもスクリプトが途中で終わらないようにする
        const triggerData = <?php echo json_encode($trigger_count, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG); ?>;
        const motiveData  = <?php echo json_encode($motive_count,  JSON_UNESCAPED_UNICODE | JSON_HEX_TAG); ?>;
        const seminarLabels = <?php echo json_encode($seminar_labels, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG); ?>;
        const seminarValues = <?php echo json_encode(array_values($seminar_count)); ?>;

        // きっかけ：ドーナツ型の円グラフ
        new Chart(document.getElementById('triggerChart'), {
            type: 'doughnut',
            data: {
                labels: Object.keys(triggerData),               // ["google検索", "SNS", ...]
                datasets: [{
                    data: Object.values(triggerData),           // [3, 1, ...]
                    backgroundColor: ['#f5b301', '#e07b39', '#8cb369', '#5b8e7d', '#bc4b51', '#a0a0a0']
                }]
            },
            options: {
                maintainAspectRatio: false,
                plugins: { title: { display: true, text: '知ったきっかけ', font: { size: 16 } } }
            }
        });

        // 志望動機：横向きの棒グラフ（選択肢の文が長いので横向きが読みやすい）
        new Chart(document.getElementById('motiveChart'), {
            type: 'bar',
            data: {
                labels: Object.keys(motiveData),
                datasets: [{ label: '人数', data: Object.values(motiveData), backgroundColor: '#f5b301' }]
            },
            options: {
                indexAxis: 'y',
                maintainAspectRatio: false,
                scales: { x: { beginAtZero: true, ticks: { stepSize: 1 } } },  // 人数なので目盛りは整数に
                plugins: {
                    legend: { display: false },
                    title: { display: true, text: '志望動機（複数回答）', font: { size: 16 } }
                }
            }
        });

        // 説明会の日程別の参加者数：縦向きの棒グラフ（日付順）
        new Chart(document.getElementById('seminarChart'), {
            type: 'bar',
            data: {
                labels: seminarLabels,                         // ["12/5(土) 13:00", ...]
                datasets: [{ label: '参加者数', data: seminarValues, backgroundColor: '#e07b39' }]
            },
            options: {
                maintainAspectRatio: false,
                scales: { y: { beginAtZero: true, ticks: { stepSize: 1 } } },  // 人数なので目盛りは整数に
                plugins: {
                    legend: { display: false },
                    title: { display: true, text: '説明会の日程別 参加者数', font: { size: 16 } }
                }
            }
        });
    </script>

</body>
</html>
