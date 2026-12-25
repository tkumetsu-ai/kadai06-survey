    <form class="contact-form" action="confirm.php" method="post">
        <dl>
        <!-- お問い合わせ区分 -->
        <dt>
            <span id="inquiry-type-label">お問い合わせ区分</span>
            <span class="required-badge">必須</span>
        </dt>
        <dd class="radio-inline" role="radiogroup" aria-labelledby="inquiry-type-label">
            <label><input type="radio" name="inquiry_type" value="seminar" required>説明会お申し込み</label>
            <label><input type="radio" name="inquiry_type" value="contact">お問い合わせ</label>
        </dd>

        <!-- 説明会の候補日時（「説明会お申し込み」を選んだときだけ表示） -->
        <dt class="seminar-row" hidden>
            <span id="seminar-date-label">説明会の候補日時</span>
            <span class="required-badge">必須</span>
        </dt>
        <dd class="seminar-row" role="radiogroup" aria-labelledby="seminar-date-label" hidden>
            <?php // 候補日時は inc/seminar_dates.php の一覧から作る ?>
            <?php foreach (require(__DIR__ . "/seminar_dates.php") as $value => $label) : ?>
                <label><input type="radio" name="seminar_date" value="<?php echo $value; ?>"><?php echo $label; ?></label>
            <?php endforeach; ?>
        </dd>

        <dt>
            <label for="name">お名前</label>
            <span class="required-badge">必須</span>
        </dt>
        <dd><input type="text" id="name" name="name" required placeholder="例）山田 太郎" autocomplete="name"></dd>
        <dt>
            <label for="email">メールアドレス</label>
            <span class="required-badge">必須</span>
        </dt>
        <dd><input type="email" id="email" name="email" required placeholder="例）cheese@example.com" autocomplete="email"></dd>

        <dt>
            <label for="trigger">チーズアカデミーを<br>知ったきっかけ</label>
            <span class="required-badge">必須</span>
        </dt>
        <dd>
            <select id="trigger" name="trigger" required>
            <option value="">選択してください</option>
            <option value="google検索">google検索</option>
            <option value="SNS">SNS</option>
            <option value="紹介">紹介</option>
            <option value="たまたま通りかかった">たまたま通りかかった</option>
            <option value="その他">その他</option>
            </select>
        </dd>

        <dt>志望動機</dt>
        <dd>
            <label><input type="checkbox" name="motive[]" value="起業をしたい">起業をしたい</label>
            <label><input type="checkbox" name="motive[]" value="チーズ系企業に就職・転職したい">チーズ系企業に就職・転職したい</label>
            <label><input type="checkbox" name="motive[]" value="チーズと関わる仕事をしており、仕事に生かしたい">チーズと関わる仕事をしており、仕事に生かしたい</label>
            <label><input type="checkbox" name="motive[]" value="チーズの教養を身につけたい">チーズの教養を身につけたい</label>
            <label><input type="checkbox" name="motive[]" value="その他">その他</label>

        </dd>

        <dt>
            <label for="message">詳細</label>
            <span class="required-badge">必須</span>
        </dt>
        <dd><textarea id="message" name="message" rows="6" required></textarea></dd>
        </dl>
        <button type="submit" class="contact-submit">確認画面へ</button>
    </form>

    <script>
        // 「説明会お申し込み」を選んだときだけ候補日時の欄を表示し、必須にする
        const seminarRows = document.querySelectorAll('.seminar-row');
        const seminarDates = document.querySelectorAll('input[name="seminar_date"]');

        document.querySelectorAll('input[name="inquiry_type"]').forEach(radio => {
            radio.addEventListener('change', () => {
                const show = radio.value === 'seminar' && radio.checked;
                seminarRows.forEach(row => row.hidden = !show);
                seminarDates.forEach(date => {
                    date.required = show;
                    if (!show) date.checked = false; // 隠したら選択を解除
                });
            });
        });
    </script>   
