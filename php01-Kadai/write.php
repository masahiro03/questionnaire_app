<?php
require_once __DIR__ . '/functions.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
  header('Location: input.php');
  exit;
}

$name = $_POST['name'];
$mail = $_POST['mail'];
$score = $_POST['score'];
$comment = $_POST['comment'];
$errorMessage = '';
$saved = false;
$containsSeparator = strpbrk($name . $mail . $comment, ",\r\n") !== false;

if (
  $name === '' ||
  !filter_var($mail, FILTER_VALIDATE_EMAIL) ||
  !in_array($score, ['1', '2', '3', '4', '5'], true) ||
  $comment === ''
) {
  http_response_code(400);
  $errorMessage = '入力内容を確認してください。すべての項目を正しく入力してください。';
} elseif ($containsSeparator) {
  http_response_code(400);
  $errorMessage = '簡易CSV形式のため、名前・Email・感想にカンマや改行は入力できません。';
} else {
  $file = fopen(__DIR__ . '/data/data.csv', 'a');

  if ($file === false) {
    http_response_code(500);
    $errorMessage = 'CSVファイルを開けませんでした。dataフォルダの書き込み権限を確認してください。';
  } else {
    $line = implode(',', [$name, $mail, $score, $comment]) . "\n";
    $written = fwrite($file, $line);
    $closed = fclose($file);

    if ($written === false || $closed === false) {
      http_response_code(500);
      $errorMessage = 'CSVファイルへの書き込みに失敗しました。';
    } else {
      $saved = true;
    }
  }
}
?>
<!DOCTYPE html>
<html lang="ja">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>登録完了</title>
  <link rel="stylesheet" href="css/index.css">
</head>
<body>
  <header class="site-header">
    <h1 class="site-logo">アンケート集計</h1>
    <nav class="site-nav" aria-label="メインナビゲーション">
      <ul>
        <li><a href="input.php">入力フォーム</a></li>
        <li><a href="read.php">登録一覧</a></li>
      </ul>
    </nav>
  </header>

  <main>
    <section class="content-panel" aria-labelledby="page-title">
      <p class="eyebrow">QUESTIONNAIRE</p>
      <h2 class="page-title" id="page-title"><?= $saved ? '登録しました。' : '登録できませんでした。' ?></h2>
      <p class="page-intro"><?= $saved ? 'アンケートの登録が完了しました。' : '入力内容またはCSVファイルを確認してください。' ?></p>
      <?php if ($errorMessage !== ''): ?>
        <p class="feedback-message error-message" role="alert"><?= h($errorMessage) ?></p>
      <?php endif; ?>
      <div class="page-actions">
        <a href="read.php">登録一覧を見る</a>
        <a href="input.php"><?= $saved ? '続けて入力する' : '入力画面に戻る' ?></a>
        <a href="index.php">トップページへ戻る</a>
      </div>
    </section>
  </main>

  <footer class="site-footer">
    <small>アンケート集計</small>
  </footer>
</body>
</html>
