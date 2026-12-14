<?php
require_once __DIR__ . '/functions.php';

$responses = [];
$readError = '';
$csvPath = __DIR__ . '/data/data.csv';

if (is_file($csvPath)) {
  $file = fopen($csvPath, 'r');

  if ($file === false) {
    http_response_code(500);
    $readError = 'CSVファイルを開けませんでした。読み込み権限を確認してください。';
  } else {
    while (($line = fgets($file)) !== false) {
      $line = trim($line);
      if ($line === '') {
        continue;
      }

      $row = explode(',', $line);
      if (count($row) !== 4) {
        http_response_code(500);
        $readError = 'CSVに形式が正しくない行があります。';
        break;
      }

      $responses[] = $row;
    }
    fclose($file);
  }
}
?>
<!DOCTYPE html>
<html lang="ja">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>アンケート一覧</title>
  <link rel="stylesheet" href="css/index.css">
</head>
<body>
  <header class="site-header">
    <h1 class="site-logo">アンケート集計</h1>
    <nav class="site-nav" aria-label="メインナビゲーション">
      <ul>
        <li><a href="input.php">入力フォーム</a></li>
        <li><a href="read.php" aria-current="page">登録一覧</a></li>
      </ul>
    </nav>
  </header>

  <main>
    <section class="content-panel content-panel-wide" aria-labelledby="page-title">
      <p class="eyebrow">RESPONSES</p>
      <h2 class="page-title" id="page-title">アンケート一覧</h2>
      <p class="page-intro">登録されたアンケートの内容を確認できます。</p>
      <?php if ($readError !== ''): ?>
        <p class="feedback-message error-message" role="alert"><?= h($readError) ?></p>
      <?php endif; ?>

      <div class="table-wrap">
        <table class="response-table">
          <thead>
            <tr><th scope="col">お名前</th><th scope="col">Email</th><th scope="col">満足度</th><th scope="col">感想</th></tr>
          </thead>
          <tbody>
            <?php if ($responses === []): ?>
              <tr><td colspan="4">まだアンケートの登録はありません。</td></tr>
            <?php else: ?>
              <?php foreach ($responses as $response): ?>
                <tr>
                  <td><?= h($response[0]) ?></td>
                  <td><?= h($response[1]) ?></td>
                  <td><?= h($response[2]) ?></td>
                  <td><?= h($response[3]) ?></td>
                </tr>
              <?php endforeach; ?>
            <?php endif; ?>
          </tbody>
        </table>
      </div>

      <div class="page-actions">
        <a href="input.php">アンケートを入力する</a>
        <a href="index.php">トップページへ戻る</a>
      </div>
    </section>
  </main>

  <footer class="site-footer">
    <small>アンケート集計</small>
  </footer>
</body>
</html>
