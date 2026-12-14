<!DOCTYPE html>
<html lang="ja">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>アンケート集計</title>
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
    <section class="welcome" aria-labelledby="welcome-title">
      <p class="eyebrow">PHP QUESTIONNAIRE</p>
      <h2 id="welcome-title">アンケート集計ページ</h2>
      <p class="welcome-copy">アンケートの入力や、これまでに登録された回答の確認ができます。</p>

      <div class="page-links">
        <a class="page-card" href="input.php">
          <span class="card-label">回答を登録する</span>
          <span class="card-title">入力フォーム</span>
          <span class="card-description">アンケートに回答して送信します。</span>
          <span class="card-arrow" aria-hidden="true">→</span>
        </a>
        <a class="page-card" href="read.php">
          <span class="card-label">回答を確認する</span>
          <span class="card-title">登録一覧</span>
          <span class="card-description">登録されたアンケートの一覧を確認します。</span>
          <span class="card-arrow" aria-hidden="true">→</span>
        </a>
      </div>
    </section>
  </main>

  <footer class="site-footer">
    <small>アンケート集計</small>
  </footer>
</body>
</html>
